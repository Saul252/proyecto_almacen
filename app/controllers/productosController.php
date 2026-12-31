<?php

// 🔧 SESSION_START SIEMPRE PRIMERO
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ob_start();

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../models/mermasModel.php';
require_once __DIR__ . '/../models/almacen_model.php';
require_once __DIR__ . '/../models/almacen/productosModel.php';
require_once __DIR__ . '/../models/almacen/productosMasivoModel.php';

$productosMasivoModel = new ProductosMasivoModel($conexion);
$productosModel = new ProductoModel($conexion);
$mermasModel = new MermasModel($conexion);
$almacenModel = new AlmacenModel($conexion);


// ========================================
// ACTION
// ========================================

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ========================================
    // GUARDAR OPCIÓN DE MEDIDA
    // ========================================

    case 'guardarOpcionMedida':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $data = [
                'producto_id' => intval($_POST['producto_id'] ?? 0),
                'nombre' => trim($_POST['nombre'] ?? ''),
                'equivalencia' => floatval($_POST['equivalencia'] ?? 0)
            ];

            if ($data['producto_id'] <= 0) {
                throw new Exception("Producto inválido");
            }

            if ($data['nombre'] === '') {
                throw new Exception("Nombre requerido");
            }

            if ($data['equivalencia'] <= 0) {
                throw new Exception("Equivalencia inválida");
            }

            $resultado = $productosModel->guardarOpcionMedida($data);

            echo json_encode($resultado);

        } catch (Exception $e) {

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }

        exit;



    // ========================================
    // OBTENER DETALLE PRODUCTO
    // ========================================

    case 'obtenerProductoDetalle':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        try {

            $id = intval($_GET['id'] ?? 0);
            $almacen_id = intval($_GET['almacen_id'] ?? 0);

            if ($id <= 0 || $almacen_id <= 0) {

                echo json_encode([
                    'status' => 'error',
                    'message' => 'Parámetros incompletos'
                ]);

                exit;
            }

            $resultado = $productosModel
                ->obtenerProductoPorAlmacen($id, $almacen_id);

            if ($resultado['status']) {

                echo json_encode([
                    'status' => 'success',
                    'producto' => $resultado['data']
                ]);

            } else {

                echo json_encode([
                    'status' => 'error',
                    'message' => $resultado['msg']
                ]);
            }

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;

    case 'guardarProducto':
        while (ob_get_level())
            ob_end_clean(); // Asegurar respuesta limpia, quitar despues para un solo almacen ya que este es para cf
        header('Content-Type: application/json');
        $factor_conversion = floatval($_POST['factor_conversion'] ?? 1);
        if ($factor_conversion <= 0)
            $factor_conversion = 1;

        $p_minorista = floatval($_POST['precio_minorista'] ?? 0);
        $p_mayorista = floatval($_POST['precio_mayorista'] ?? 0);
        $p_distribuidor = floatval($_POST['precio_distribuidor'] ?? 0);

        $pmin = $p_minorista > 0 ? ($p_minorista / $factor_conversion) : 0;
        $pmay = $p_mayorista > 0 ? ($p_mayorista / $factor_conversion) : 0;
        $pdi = $p_distribuidor > 0 ? ($p_distribuidor / $factor_conversion) : 0;

        // Imagen: si llega archivo, convertir a WebP comprimido; si no llega o falla, generar una por defecto en WebP
        $rutaImagen = '';
        $dirRelativo = 'public/uploads/productos/';
        $dirAbsoluto = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\') . '/myvet/' . $dirRelativo;

        if (!is_dir($dirAbsoluto)) {
            @mkdir($dirAbsoluto, 0775, true);
        }

        $imagenProcesada = false;

        if (
            !empty($_FILES['imagen']) &&
            ($_FILES['imagen']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK &&
            extension_loaded('gd')
        ) {
            $tmpPath = $_FILES['imagen']['tmp_name'];
            $size = (int) ($_FILES['imagen']['size'] ?? 0);
            $maxBytes = 10 * 1024 * 1024; // 10 MB de entrada antes de comprimir

            if ($size > 0 && $size <= $maxBytes && is_uploaded_file($tmpPath)) {
                $rawBytes = @file_get_contents($tmpPath);
                $srcImg = $rawBytes !== false ? @imagecreatefromstring($rawBytes) : false;

                if ($srcImg !== false) {
                    $origW = imagesx($srcImg);
                    $origH = imagesy($srcImg);
                    $maxDim = 1000; // Limite para catálogo/POS

                    if ($origW > $maxDim || $origH > $maxDim) {
                        $ratio = min($maxDim / $origW, $maxDim / $origH);
                        $newW = max(1, (int) round($origW * $ratio));
                        $newH = max(1, (int) round($origH * $ratio));
                    } else {
                        $newW = $origW;
                        $newH = $origH;
                    }

                    $dstImg = imagecreatetruecolor($newW, $newH);
                    imagealphablending($dstImg, false);
                    imagesavealpha($dstImg, true);
                    $transparent = imagecolorallocatealpha($dstImg, 0, 0, 0, 127);
                    imagefilledrectangle($dstImg, 0, 0, $newW, $newH, $transparent);
                    imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

                    if (is_dir($dirAbsoluto)) {
                        $baseName = uniqid('prod_', true);
                        if (function_exists('imagewebp')) {
                            $nombreArchivo = $baseName . '.webp';
                            $destino = $dirAbsoluto . $nombreArchivo;
                            if (@imagewebp($dstImg, $destino, 78)) {
                                $rutaImagen = $dirRelativo . $nombreArchivo;
                                $imagenProcesada = true;
                            }
                        } else {
                            // Respaldo si GD no compila WebP
                            $bg = imagecreatetruecolor($newW, $newH);
                            $white = imagecolorallocate($bg, 255, 255, 255);
                            imagefilledrectangle($bg, 0, 0, $newW, $newH, $white);
                            imagecopy($bg, $dstImg, 0, 0, 0, 0, $newW, $newH);
                            $nombreArchivo = $baseName . '.jpg';
                            $destino = $dirAbsoluto . $nombreArchivo;
                            if (@imagejpeg($bg, $destino, 80)) {
                                $rutaImagen = $dirRelativo . $nombreArchivo;
                                $imagenProcesada = true;
                            }
                            imagedestroy($bg);
                        }
                    }

                    imagedestroy($dstImg);
                    imagedestroy($srcImg);
                }
            }
        }

        // Respaldo: si no llegó imagen o falló la subida/conversión, crear una imagen por defecto en WebP
        if (!$imagenProcesada && is_dir($dirAbsoluto) && extension_loaded('gd')) {
            $w = 600;
            $h = 600;
            $defImg = imagecreatetruecolor($w, $h);
            imagealphablending($defImg, false);
            imagesavealpha($defImg, true);

            $bg = imagecolorallocate($defImg, 241, 245, 249);
            $primary = imagecolorallocate($defImg, 13, 110, 253);
            $muted = imagecolorallocate($defImg, 100, 116, 139);
            $white = imagecolorallocate($defImg, 255, 255, 255);

            imagefilledrectangle($defImg, 0, 0, $w, $h, $bg);
            imagefilledrectangle($defImg, 150, 150, 450, 450, $white);
            imagerectangle($defImg, 150, 150, 450, 450, $primary);

            $skuTexto = substr(trim($_POST['sku'] ?? 'PROD'), 0, 14);
            imagestring($defImg, 5, 220, 275, 'SIN IMAGEN', $primary);
            imagestring($defImg, 3, 220, 310, $skuTexto, $muted);

            $baseName = uniqid('prod_default_', true);
            if (function_exists('imagewebp')) {
                $nombreArchivo = $baseName . '.webp';
                $destino = $dirAbsoluto . $nombreArchivo;
                if (@imagewebp($defImg, $destino, 78)) {
                    $rutaImagen = $dirRelativo . $nombreArchivo;
                }
            } else {
                $nombreArchivo = $baseName . '.jpg';
                $destino = $dirAbsoluto . $nombreArchivo;
                if (@imagejpeg($defImg, $destino, 80)) {
                    $rutaImagen = $dirRelativo . $nombreArchivo;
                }
            }

            imagedestroy($defImg);
        }

        $datos = [
            'sku' => trim($_POST['sku'] ?? ''),
            'nombre' => trim($_POST['nombre'] ?? ''),
            'categoria_id' => $_POST['categoria_id'] ?? null,
            'unidad_medida' => $_POST['unidad_medida'] ?? 'PZA',
            'unidad_reporte' => $_POST['unidad_reporte'] ?? '',
            'factor_conversion' => floatval($_POST['factor_conversion'] ?? 1),
            'precio_adquisicion' => 0,
            'impuesto_iva' => floatval($_POST['impuesto_iva'] ?? 16.00),
            'descripcion' => $_POST['description'] ?? '',
            'fiscal_clave_prod' => $_POST['fiscal_clave_prod'] ?? '',
            'fiscal_clave_unidad' => $_POST['fiscal_clave_unidad'] ?? '',
            'precio_minorista' => $pmin,
            'precio_mayorista' => $pmay,
            'precio_distribuidor' => $pdi,
            'imagen' => $rutaImagen,
            'almacen' => $_POST['select_almacen_id'] ?? 1
        ];

        if (empty($datos['sku']) || empty($datos['nombre'])) {
            echo json_encode(['status' => 'error', 'message' => 'SKU y Nombre son obligatorios']);
            exit;
        }
        //$nuevoId = $this->productoModel->guardarCompleto($datos);//este es el original para un solo almacen
        $nuevoId = $productosModel->guardarCompletoMultiALmacen($datos);

        if ($nuevoId) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Producto registrado exitosamente',
                'id' => $nuevoId,
                'imagen' => $rutaImagen
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error al guardar el producto.']);
        }
        exit;


    case 'getCategoriasJSON':
        while (ob_get_level())
            ob_end_clean();
        header('Content-Type: application/json; charset=utf-8');
        try {
            $almacen = intval($_GET['almacenId'] ?? 1);
            $categorias = $almacenModel->getCategoriasAlmacen($almacen);
            echo json_encode($categorias ?: []);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;

    case 'getUnidadesMedidaJSON':
        while (ob_get_level())
            ob_end_clean();
        header('Content-Type: application/json; charset=utf-8');
        try {
            $unidadesMedida = $almacenModel->getUnidadesMedida();
            echo json_encode($unidadesMedida ?: []);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;

    // Añade este método antes del final de la llave de la clase }


    case 'obtnerMedidas':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        try {

            $id = intval($_GET['id'] ?? 0);

            if ($id <= 0) {

                echo json_encode([
                    'status' => 'error',
                    'message' => 'Parámetros incompletos'
                ]);

                exit;
            }

            $medidas = $productosModel
                ->listarMedidas($id);

            if ($medidas['status']) {

                echo json_encode([
                    'status' => 'success',
                    'producto' => $medidas
                ]);

            } else {

                echo json_encode([
                    'status' => 'error',
                    'message' => $medidas['msg']
                ]);
            }

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;

    // ========================================
    // ACTUALIZAR MEDIDA
    // ========================================

    case 'actualizarMedidaAdicional':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        try {

            $id = intval($_POST['id'] ?? 0);
            $producto_id = intval($_POST['producto_id'] ?? 0);
            $nombre = trim($_POST['nombre_edit'] ?? '');
            $rawEquiv = floatval($_POST['equivalencia'] ?? 0);
            $base = floatval($_POST['base'] ?? 0);
            $equivalencia = ($rawEquiv != 0) ? (1 / $rawEquiv) : 0;

            if ($id <= 0) {
                throw new Exception("ID inválido");
            }

            if ($producto_id <= 0) {
                throw new Exception("Producto inválido");
            }

            if ($nombre === '') {
                throw new Exception("Nombre requerido");
            }

            if ($equivalencia <= 0) {
                throw new Exception("Equivalencia inválida");
            }
            if ($base > 1) {
                $equivalenciaFinal = 1 / $base;

            } else {
                $equivalenciaFinal = 1 / $equivalencia;

            }

            $resultado = $productosModel->actualizarMedidaAdicional(
                $id,
                $producto_id,
                $nombre,
                $equivalenciaFinal
            );

            echo json_encode($resultado);

        } catch (Exception $e) {

            echo json_encode([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }

        exit;



    // ========================================
    // ELIMINAR MEDIDA
    // ========================================

    case 'eliminarMedidaAdicional':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        try {

            $id = intval($_POST['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception("ID inválido");
            }

            $resultado = $productosModel->eliminarMedidaAdicional($id);

            echo json_encode($resultado);

        } catch (Exception $e) {

            echo json_encode([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }

        exit;


    case 'guardarProductosCsv':
        while (ob_get_level()) {
            ob_end_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $responder = static function (int $httpCode, array $payload): void {
            http_response_code($httpCode);
            echo json_encode($payload, JSON_UNESCAPED_UNICODE);
            exit;
        };

        // ------------------------------------------------------------------
        // 1. Validar llegada de archivo CSV
        // ------------------------------------------------------------------
        if (empty($_FILES['archivo_csv']) || !is_array($_FILES['archivo_csv'])) {
            $responder(400, [
                'status' => 'error',
                'message' => 'No se recibió el archivo CSV (campo esperado: archivo_csv).',
                'motivo' => 'archivo_faltante',
                'errores' => [],
            ]);
        }

        $archivo = $_FILES['archivo_csv'];
        $errorUpload = (int) ($archivo['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($errorUpload !== UPLOAD_ERR_OK) {
            $mensajesUpload = [
                UPLOAD_ERR_INI_SIZE => 'El archivo excede upload_max_filesize en php.ini.',
                UPLOAD_ERR_FORM_SIZE => 'El archivo excede el tamaño máximo permitido por el formulario.',
                UPLOAD_ERR_PARTIAL => 'El archivo se subió de forma incompleta.',
                UPLOAD_ERR_NO_FILE => 'No se seleccionó ningún archivo.',
                UPLOAD_ERR_NO_TMP_DIR => 'Falta la carpeta temporal en el servidor.',
                UPLOAD_ERR_CANT_WRITE => 'No se pudo escribir el archivo en disco.',
                UPLOAD_ERR_EXTENSION => 'Una extensión de PHP detuvo la subida.',
            ];
            $responder(400, [
                'status' => 'error',
                'message' => $mensajesUpload[$errorUpload] ?? 'Error desconocido al subir el archivo.',
                'motivo' => 'error_upload_' . $errorUpload,
                'errores' => [],
            ]);
        }

        $tmpPath = (string) ($archivo['tmp_name'] ?? '');
        $nombreOriginal = (string) ($archivo['name'] ?? '');
        $tamBytes = (int) ($archivo['size'] ?? 0);
        $maxBytes = 5 * 1024 * 1024; // 5 MB

        if ($tamBytes <= 0 || $tamBytes > $maxBytes || !is_uploaded_file($tmpPath)) {
            $responder(400, [
                'status' => 'error',
                'message' => $tamBytes > $maxBytes
                    ? 'El archivo supera el límite permitido de 5 MB.'
                    : 'Archivo inválido o no subido por HTTP.',
                'motivo' => 'archivo_invalido',
                'errores' => [],
            ]);
        }

        $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
        if ($ext !== 'csv') {
            $responder(400, [
                'status' => 'error',
                'message' => 'Solo se permiten archivos con extensión .csv.',
                'motivo' => 'extension_invalida',
                'errores' => [],
            ]);
        }

        // ------------------------------------------------------------------
        // 2. Parámetros de importación
        //    Almacén por defecto: POST → SESIÓN → 1  (si ≤ 0, forzar 1)
        //    IVA por defecto: POST → 16%
        //    Modo: 'validar' | 'guardar_parcial' | 'guardar_atomico'
        // ------------------------------------------------------------------
        $almacenSesion = (int) ($_SESSION['almacen_id'] ?? 0);
        $almacenPorDefecto = (int) ($_POST['select_almacen_id'] ?? $_POST['almacen_id'] ?? $almacenSesion);
        if ($almacenPorDefecto <= 0) {
            $almacenPorDefecto = 1;
        }

        $modo = strtolower(trim((string) ($_POST['modo'] ?? 'guardar_atomico')));
        if (!in_array($modo, ['validar', 'guardar_parcial', 'guardar_atomico'], true)) {
            $modo = 'guardar_atomico';
        }

        $ivaDefecto = isset($_POST['impuesto_iva']) && $_POST['impuesto_iva'] !== ''
            ? (float) $_POST['impuesto_iva']
            : 16.0;
        if ($ivaDefecto < 0) {
            $ivaDefecto = 16.0;
        }

        // ------------------------------------------------------------------
        // 3. Leer y auditar filas del CSV antes de guardar
        // ------------------------------------------------------------------
        try {
            $filasRaw = $productosMasivoModel->csvProd_leerArchivo($tmpPath, $almacenPorDefecto);
        } catch (Throwable $e) {
            $responder(400, [
                'status' => 'error',
                'message' => 'No se pudo leer el CSV: ' . $e->getMessage(),
                'motivo' => 'lectura_csv',
                'errores' => [],
            ]);
        }

        if (empty($filasRaw)) {
            $responder(400, [
                'status' => 'error',
                'message' => 'El CSV está vacío o no tiene filas de productos.',
                'motivo' => 'csv_vacio',
                'errores' => [],
            ]);
        }

        $erroresValidacion = [];
        $filasNormalizadas = [];
        $skusVistosEnCsv = [];

        foreach ($filasRaw as $idx => $raw) {
            $filaNum = $idx + 2; // fila 1 = encabezados
            $motivosFila = [];

            $sku = trim((string) ($raw['sku'] ?? ''));
            $nombre = trim((string) ($raw['nombre'] ?? ''));

            // ---- Almacén por fila: CSV si viene > 0, si no default (sesión/POST/1) ----
            $almacenFila = isset($raw['almacen']) && trim((string) $raw['almacen']) !== ''
                ? (int) $raw['almacen']
                : $almacenPorDefecto;
            if ($almacenFila <= 0) {
                $almacenFila = $almacenPorDefecto; // garantizado ≥ 1
            }

            $unidadMedida = trim((string) ($raw['unidad_medida'] ?? 'PZA'));
            $unidadReporte = trim((string) ($raw['unidad_reporte'] ?? $unidadMedida));

            $factorRaw = str_replace(',', '.', trim((string) ($raw['factor_conversion'] ?? '1')));
            $factor = is_numeric($factorRaw) ? (float) $factorRaw : 0.0;

            $parsePrecio = static function ($val): float {
                $limpio = str_replace(['$', ',', ' '], ['', '', ''], trim((string) $val));
                return is_numeric($limpio) ? (float) $limpio : -1.0;
            };

            $pMinRaw = $parsePrecio($raw['precio_minorista'] ?? 0);
            $pMayRaw = $parsePrecio($raw['precio_mayorista'] ?? 0);
            $pDisRaw = $parsePrecio($raw['precio_distribuidor'] ?? 0);

            // ---- IVA por fila: CSV si viene, si no default (16%) ----
            $ivaRaw = isset($raw['impuesto_iva']) && trim((string) $raw['impuesto_iva']) !== ''
                ? $parsePrecio($raw['impuesto_iva'])
                : $ivaDefecto;

            // ---- Validaciones ----
            if ($sku === '') {
                $motivosFila[] = 'Falta SKU.';
            } else {
                $skuKey = mb_strtolower($sku);
                if (isset($skusVistosEnCsv[$skuKey])) {
                    $motivosFila[] = "SKU duplicado dentro del CSV (repetido en fila {$skusVistosEnCsv[$skuKey]}).";
                } else {
                    $skusVistosEnCsv[$skuKey] = $filaNum;
                }
            }

            if ($nombre === '')
                $motivosFila[] = 'Falta el nombre del producto.';
            if ($unidadMedida === '')
                $motivosFila[] = 'Falta unidad_medida.';
            if ($factor <= 0)
                $motivosFila[] = 'factor_conversion debe ser un número mayor a 0.';
            if ($pMinRaw < 0 || $pMayRaw < 0 || $pDisRaw < 0) {
                $motivosFila[] = 'Uno o más precios no son numéricos o son negativos.';
            }
            if ($ivaRaw < 0)
                $motivosFila[] = 'impuesto_iva inválido.';

            if (!empty($motivosFila)) {
                $erroresValidacion[] = [
                    'fila' => $filaNum,
                    'sku' => $sku,
                    'nombre' => $nombre,
                    'errores' => $motivosFila,
                    'detalle' => implode(' ', $motivosFila),
                ];
                continue;
            }

            // Misma conversión de precios que guardarProducto individual
            $pMin = $pMinRaw > 0 ? ($pMinRaw / $factor) : 0.0;
            $pMay = $pMayRaw > 0 ? ($pMayRaw / $factor) : 0.0;
            $pDis = $pDisRaw > 0 ? ($pDisRaw / $factor) : 0.0;

            $categoriaId = isset($raw['categoria_id']) && trim((string) $raw['categoria_id']) !== ''
                ? (int) $raw['categoria_id']
                : 0;

            $filasNormalizadas[] = [
                'fila_original' => $filaNum,
                'sku' => $sku,
                'nombre' => $nombre,
                'categoria_id' => $categoriaId,
                'unidad_medida' => $unidadMedida,
                'unidad_reporte' => $unidadReporte,
                'factor_conversion' => $factor,
                'precio_adquisicion' => 0,
                'impuesto_iva' => $ivaRaw,
                'descripcion' => trim((string) ($raw['descripcion'] ?? '')),
                'fiscal_clave_prod' => trim((string) ($raw['fiscal_clave_prod'] ?? '')),
                'fiscal_clave_unidad' => trim((string) ($raw['fiscal_clave_unidad'] ?? '')),
                'precio_minorista' => $pMin,
                'precio_mayorista' => $pMay,
                'precio_distribuidor' => $pDis,
                'stock' => 0,
                'stock_minimo' => isset($raw['stock_minimo']) && is_numeric($raw['stock_minimo'])
                    ? (float) $raw['stock_minimo'] : 0.0,
                'imagen' => '',
                'almacen' => $almacenFila,
            ];
        }

        // ------------------------------------------------------------------
        // 4. Modo PRE-VALIDACIÓN (reportar errores antes de guardar)
        // ------------------------------------------------------------------
        if ($modo === 'validar') {
            $tieneErrores = !empty($erroresValidacion);
            $responder($tieneErrores ? 422 : 200, [
                'status' => $tieneErrores ? 'warning' : 'success',
                'phase' => 'preview',
                'message' => $tieneErrores
                    ? sprintf(
                        'Se encontraron %d fila(s) con errores y %d lista(s) para importar. Revisa antes de confirmar.',
                        count($erroresValidacion),
                        count($filasNormalizadas)
                    )
                    : sprintf('Archivo válido: %d producto(s) listos para guardar.', count($filasNormalizadas)),
                'resumen' => [
                    'total_filas' => count($filasRaw),
                    'validas' => count($filasNormalizadas),
                    'con_error' => count($erroresValidacion),
                ],
                'errores' => $erroresValidacion,
            ]);
        }

        // Guardado atómico: si hay errores de validación, no tocar BD
        if ($modo === 'guardar_atomico' && !empty($erroresValidacion)) {
            $responder(422, [
                'status' => 'error',
                'phase' => 'validation_failed',
                'message' => 'No se guardó ningún producto porque el CSV contiene errores de validación.',
                'motivo' => 'errores_en_csv',
                'resumen' => [
                    'total_filas' => count($filasRaw),
                    'validas' => count($filasNormalizadas),
                    'con_error' => count($erroresValidacion),
                ],
                'errores' => $erroresValidacion,
            ]);
        }

        if (empty($filasNormalizadas)) {
            $responder(422, [
                'status' => 'error',
                'message' => 'Ninguna fila pasó la validación; no se guardó ningún producto.',
                'motivo' => 'sin_filas_validas',
                'errores' => $erroresValidacion,
            ]);
        }

        // ------------------------------------------------------------------
        // 5. Escribir CSV temporal normalizado para reutilizar
        //    csvProd_guardarMasivoMultiAlmacen()
        // ------------------------------------------------------------------
        $tmpNormalizado = tempnam(sys_get_temp_dir(), 'csvprod_norm_');
        if ($tmpNormalizado === false) {
            $responder(500, [
                'status' => 'error',
                'message' => 'No se pudo preparar el archivo temporal para guardar.',
                'motivo' => 'tempnam_error',
                'errores' => $erroresValidacion,
            ]);
        }

        $fp = fopen($tmpNormalizado, 'w');
        $headers = array_keys($filasNormalizadas[0]);
        fputcsv($fp, $headers);
        foreach ($filasNormalizadas as $row) {
            fputcsv($fp, array_values($row));
        }
        fclose($fp);

        $atomico = ($modo === 'guardar_atomico');
        $resModelo = $productosMasivoModel->csvProd_guardarMasivoMultiAlmacen(
            $tmpNormalizado,
            $almacenPorDefecto,
            $atomico
        );
        @unlink($tmpNormalizado);

        // Combinar errores previos de validación + errores de BD por fila
        $erroresBD = [];
        foreach (($resModelo['errores'] ?? []) as $err) {
            $idxNorm = max(0, ((int) ($err['fila'] ?? 2)) - 2);
            $filaReal = $filasNormalizadas[$idxNorm]['fila_original'] ?? ($err['fila'] ?? 0);
            $erroresBD[] = [
                'fila' => $filaReal,
                'sku' => $err['sku'] ?? '',
                'errores' => [$err['error'] ?? 'Error al insertar en base de datos.'],
                'detalle' => $err['error'] ?? 'Error al insertar en base de datos.',
            ];
        }

        $todosErrores = array_merge($erroresValidacion, $erroresBD);
        $insertados = (int) ($resModelo['insertados'] ?? 0);

        if (!empty($resModelo['ok']) && $insertados > 0) {
            $parcial = !empty($todosErrores);
            $responder(200, [
                'status' => $parcial ? 'partial' : 'success',
                'phase' => 'saved',
                'message' => $parcial
                    ? "Se guardaron {$insertados} producto(s), pero hubo " . count($todosErrores) . ' incidencia(s).'
                    : "Se registraron {$insertados} producto(s) exitosamente.",
                'resumen' => [
                    'total_filas' => count($filasRaw),
                    'insertados' => $insertados,
                    'errores' => count($todosErrores),
                ],
                'ids' => $resModelo['ids'] ?? [],
                'errores' => $todosErrores,
            ]);
        }

        $motivoPrincipal = $todosErrores[0]['detalle']
            ?? ($resModelo['errores'][0]['error'] ?? 'Error desconocido al guardar en base de datos.');

        $responder(500, [
            'status' => 'error',
            'phase' => 'save_failed',
            'message' => 'No se pudo guardar la carga masiva: ' . $motivoPrincipal,
            'motivo' => $motivoPrincipal,
            'resumen' => [
                'total_filas' => count($filasRaw),
                'insertados' => 0,
                'errores' => count($todosErrores),
            ],
            'errores' => $todosErrores,
        ]);
        exit;
    // ========================================
    // DEFAULT
    // ========================================

    default:

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        echo json_encode([
            'status' => false,
            'message' => 'Acción no válida'
        ]);

        exit;
}
