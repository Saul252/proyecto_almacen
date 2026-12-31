<?php
class ProductosMasivoModel
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    /**
     * Guarda un producto y sus precios generales para todos los almacenes
     */
    /**
     * Lee un archivo CSV y devuelve filas asociativas listas para carga masiva.
     * Soporta delimitador coma (,) o punto y coma (;), y UTF-8 con BOM.
     *
     * @param string $rutaArchivo
     * @param int    $almacenPorDefecto Si el CSV no trae columna `almacen`, se asigna este ID.
     * @return array<int, array<string, mixed>>
     */
    public function csvProd_leerArchivo(string $rutaArchivo, int $almacenPorDefecto = 0): array
    {
        if (!is_readable($rutaArchivo)) {
            throw new Exception("No se puede leer el archivo CSV.");
        }

        $handle = fopen($rutaArchivo, 'r');
        if ($handle === false) {
            throw new Exception("Error al abrir el archivo CSV.");
        }

        $primeraLinea = fgets($handle);
        if ($primeraLinea === false) {
            fclose($handle);
            return [];
        }

        // Quitar BOM UTF-8 si existe
        $primeraLinea = preg_replace('/^\xEF\xBB\xBF/', '', $primeraLinea);
        $delimitador = (substr_count($primeraLinea, ';') > substr_count($primeraLinea, ',')) ? ';' : ',';

        $encabezados = str_getcsv($primeraLinea, $delimitador);
        $encabezados = array_map(static function ($col) {
            return strtolower(trim((string) $col));
        }, $encabezados);

        $filas = [];
        while (($datosFila = fgetcsv($handle, 0, $delimitador)) !== false) {
            // Saltar filas completamente vacías
            if (count(array_filter($datosFila, static fn($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $filaAssoc = [];
            foreach ($encabezados as $i => $columna) {
                if ($columna === '') {
                    continue;
                }
                $filaAssoc[$columna] = isset($datosFila[$i]) ? trim((string) $datosFila[$i]) : '';
            }

            if ($almacenPorDefecto > 0 && (!isset($filaAssoc['almacen']) || $filaAssoc['almacen'] === '')) {
                $filaAssoc['almacen'] = $almacenPorDefecto;
            }

            $filas[] = $filaAssoc;
        }

        fclose($handle);
        return $filas;
    }

    /**
     * Inserta un producto proveniente de CSV dentro de una transacción ya iniciada.
     */
    private function csvProd_insertarFilaEnTransaccion(array $datos, array $stmts): int
    {
        $sku = trim((string) ($datos['sku'] ?? ''));
        $nombre = trim((string) ($datos['nombre'] ?? ''));
        $descripcion = (string) ($datos['descripcion'] ?? '');
        $unidadMedida = trim((string) ($datos['unidad_medida'] ?? ''));
        $unidadReporte = trim((string) ($datos['unidad_reporte'] ?? $unidadMedida));
        $factor = floatval($datos['factor_conversion'] ?? 1);
        $fiscalProd = (string) ($datos['fiscal_clave_prod'] ?? '');
        $fiscalUnidad = (string) ($datos['fiscal_clave_unidad'] ?? '');
        $precioAdq = floatval($datos['precio_adquisicion'] ?? 0);
        $iva = floatval($datos['impuesto_iva'] ?? 0);
        $categoriaId = intval($datos['categoria_id'] ?? 0);
        $imagen = ''; // Sin imagen en carga masiva

        if ($sku === '' || $nombre === '') {
            throw new Exception("SKU y nombre son obligatorios.");
        }
        if ($factor <= 0) {
            throw new Exception("El factor de conversión debe ser mayor a 0.");
        }

        $almacenId = intval($datos['almacen'] ?? 0);
        if ($almacenId <= 0) {
            throw new Exception("No se recibió un almacén válido.");
        }

        // Validar almacén activo
        $stmts['almacen']->bind_param("i", $almacenId);
        if (!$stmts['almacen']->execute()) {
            throw new Exception("Error al validar almacén: " . $stmts['almacen']->error);
        }
        $resAlmacen = $stmts['almacen']->get_result();
        if (!$resAlmacen || $resAlmacen->num_rows === 0) {
            throw new Exception("El almacén {$almacenId} no existe o está inactivo.");
        }

        // 1. Producto
        $stmts['prod']->bind_param(
            "sssssdssddis",
            $sku,
            $nombre,
            $descripcion,
            $unidadMedida,
            $unidadReporte,
            $factor,
            $fiscalProd,
            $fiscalUnidad,
            $precioAdq,
            $iva,
            $categoriaId,
            $imagen
        );
        if (!$stmts['prod']->execute()) {
            throw new Exception("Error al insertar producto ({$sku}): " . $stmts['prod']->error);
        }
        $productoId = (int) $this->db->insert_id;

        // 2. Opciones de medida
        $medidas = ($factor == 1.0)
            ? [['nombre' => $unidadMedida, 'equivalencia' => 1]]
            : [
                ['nombre' => $unidadReporte, 'equivalencia' => 1 / $factor],
                ['nombre' => $unidadMedida, 'equivalencia' => 1],
            ];

        foreach ($medidas as $medida) {
            $this->guardarOpcionMedida([
                'producto_id' => $productoId,
                'nombre' => $medida['nombre'],
                'equivalencia' => $medida['equivalencia'],
            ]);
        }

        // 3. Precios en ese almacén
        $precioMin = floatval($datos['precio_minorista'] ?? 0);
        $precioMay = floatval($datos['precio_mayorista'] ?? 0);
        $precioDis = floatval($datos['precio_distribuidor'] ?? 0);

        $stmts['precios']->bind_param(
            "iiddd",
            $productoId,
            $almacenId,
            $precioMin,
            $precioMay,
            $precioDis
        );
        if (!$stmts['precios']->execute()) {
            throw new Exception("Error al insertar precios ({$sku}): " . $stmts['precios']->error);
        }

        // 4. Inventario inicial en ese almacén
        $stock = floatval($datos['stock'] ?? 0);
        $stockMin = floatval($datos['stock_minimo'] ?? 0);

        $stmts['inv']->bind_param(
            "iidd",
            $almacenId,
            $productoId,
            $stock,
            $stockMin
        );
        if (!$stmts['inv']->execute()) {
            throw new Exception("Error al insertar inventario ({$sku}): " . $stmts['inv']->error);
        }

        return $productoId;
    }

    /**
     * Guarda masivamente productos leídos desde CSV.
     *
     * @param string $rutaArchivo
     * @param int    $almacenPorDefecto
     * @param bool   $atomico true = todo o nada; false = guarda válidos y reporta errores por fila
     * @return array{ok:bool, insertados:int, ids:int[], errores:array<int,array{fila:int,sku:string,error:string}>}
     */
    public function csvProd_guardarMasivoMultiAlmacen(string $rutaArchivo, int $almacenPorDefecto = 0, bool $atomico = true): array
    {
        $resultado = [
            'ok' => false,
            'insertados' => 0,
            'ids' => [],
            'errores' => [],
        ];

        $stmts = [];

        try {
            $productos = $this->csvProd_leerArchivo($rutaArchivo, $almacenPorDefecto);

            if (empty($productos)) {
                $resultado['errores'][] = [
                    'fila' => 0,
                    'sku' => '',
                    'error' => 'El CSV no contiene filas de productos.',
                ];
                return $resultado;
            }

            $stmts['almacen'] = $this->db->prepare("
                SELECT id FROM almacenes WHERE activo = 1 AND id = ?
            ");
            $stmts['prod'] = $this->db->prepare("
                INSERT INTO productos (
                    sku, nombre, descripcion, unidad_medida, unidad_reporte,
                    factor_conversion, fiscal_clave_prod, fiscal_clave_unidad,
                    precio_adquisicion, impuesto_iva, categoria_id, imagen, activo
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
            ");
            $stmts['precios'] = $this->db->prepare("
                INSERT INTO precios_producto (
                    producto_id, almacen_id, precio_minorista, precio_mayorista, precio_distribuidor
                ) VALUES (?, ?, ?, ?, ?)
            ");
            $stmts['inv'] = $this->db->prepare("
                INSERT INTO inventario (
                    almacen_id, producto_id, stock, stock_minimo
                ) VALUES (?, ?, ?, ?)
            ");

            foreach ($stmts as $key => $stmt) {
                if (!$stmt) {
                    throw new Exception("Error prepare ({$key}): " . $this->db->error);
                }
            }

            $this->db->begin_transaction();

            foreach ($productos as $idx => $datos) {
                $fila = $idx + 2; // +2 considerando encabezado en fila 1
                $sku = trim((string) ($datos['sku'] ?? ''));

                try {
                    if ($atomico) {
                        $id = $this->csvProd_insertarFilaEnTransaccion($datos, $stmts);
                        $resultado['ids'][] = $id;
                        $resultado['insertados']++;
                    } else {
                        $sp = "csvprod_sp_{$fila}";
                        $this->db->query("SAVEPOINT {$sp}");
                        try {
                            $id = $this->csvProd_insertarFilaEnTransaccion($datos, $stmts);
                            $resultado['ids'][] = $id;
                            $resultado['insertados']++;
                            $this->db->query("RELEASE SAVEPOINT {$sp}");
                        } catch (Exception $eFila) {
                            $this->db->query("ROLLBACK TO SAVEPOINT {$sp}");
                            $resultado['errores'][] = [
                                'fila' => $fila,
                                'sku' => $sku,
                                'error' => $eFila->getMessage(),
                            ];
                        }
                    }
                } catch (Exception $e) {
                    if ($atomico) {
                        throw $e;
                    }
                    $resultado['errores'][] = [
                        'fila' => $fila,
                        'sku' => $sku,
                        'error' => $e->getMessage(),
                    ];
                }
            }

            $this->db->commit();
            $resultado['ok'] = $atomico ? true : ($resultado['insertados'] > 0);
            return $resultado;

        } catch (Exception $e) {
            $this->db->rollback();
            error_log("ERROR csvProd_guardarMasivoMultiAlmacen: " . $e->getMessage());

            $resultado['ok'] = false;
            $resultado['insertados'] = 0;
            $resultado['ids'] = [];
            $resultado['errores'][] = [
                'fila' => 0,
                'sku' => '',
                'error' => $e->getMessage(),
            ];
            return $resultado;

        } finally {
            foreach ($stmts as $stmt) {
                if ($stmt instanceof mysqli_stmt) {
                    $stmt->close();
                }
            }
        }
    }
    public function guardarOpcionMedida($datos)
    {

        $sqlOpcionesMedida = "
        INSERT INTO opciones_de_medida_adicional 
        (
            producto_id,
            nombre,
            equivalencia
        )
        VALUES (?, ?, ?)
    ";

        $stmtOpcionesMedida = $this->db->prepare($sqlOpcionesMedida);

        if (!$stmtOpcionesMedida) {

            return [
                'success' => false,
                'message' => 'Error al preparar consulta'
            ];
        }

        $producto_id = intval($datos['producto_id'] ?? 0);
        $nombre = trim($datos['nombre'] ?? '');
        $equivalencia = floatval($datos['equivalencia'] ?? 0);

        // VALIDACIONES
        if ($producto_id <= 0) {

            return [
                'success' => false,
                'message' => 'Producto inválido'
            ];
        }

        if ($nombre === '') {

            return [
                'success' => false,
                'message' => 'Nombre requerido'
            ];
        }

        // Evitar equivalencia 0
        if ($equivalencia <= 0) {

            return [
                'success' => false,
                'message' => 'La equivalencia debe ser mayor a 0'
            ];
        }

        $stmtOpcionesMedida->bind_param(
            "isd",
            $producto_id,
            $nombre,
            $equivalencia
        );

        if ($stmtOpcionesMedida->execute()) {

            return [
                'success' => true,
                'message' => 'Opción de medida registrada',
                'id' => $stmtOpcionesMedida->insert_id
            ];
        }

        return [
            'success' => false,
            'message' => $stmtOpcionesMedida->error
        ];
    }

}