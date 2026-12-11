<?php

class TransmutacionesModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // =====================================================================
    // 🍳 RECETAS
    // =====================================================================

    /**
     * Guarda una receta (cabecera + detalle).
     * $items: [['tipo'=>'ingrediente'|'resultado','producto_id'=>int,'cantidad'=>float,'porcentaje_costo'=>float|null], ...]
     */
    public function guardarReceta($almacen_id, $nombre, $usuario_id, array $items, $notas = '')
    {
        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare("INSERT INTO recetas_transmutacion (almacen_id, nombre, usuario_id, notas) VALUES (?,?,?,?)");
            $stmt->bind_param("isis", $almacen_id, $nombre, $usuario_id, $notas);
            if (!$stmt->execute()) {
                throw new Exception("Error al crear receta: " . $stmt->error);
            }
            $rid = $this->db->insert_id;

            $stmtD = $this->db->prepare("INSERT INTO recetas_transmutacion_detalle (receta_id, tipo, producto_id, cantidad, porcentaje_costo) VALUES (?,?,?,?,?)");
            foreach ($items as $i) {
                $tipo = $i['tipo'];
                $prod = (int) $i['producto_id'];
                $cant = (float) $i['cantidad'];
                $pct = ($i['tipo'] === 'resultado') ? $i['porcentaje_costo'] : null; // null o float
                $stmtD->bind_param("isidd", $rid, $tipo, $prod, $cant, $pct);
                if (!$stmtD->execute()) {
                    throw new Exception("Error en detalle de receta: " . $stmtD->error);
                }
            }

            $this->db->commit();
            return ['status' => 'success', 'message' => '✅ Receta guardada correctamente'];
        } catch (Exception $e) {
            $this->db->rollback();
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function obtenerRecetas($almacen_id)
    {
        $stmt = $this->db->prepare("SELECT id, nombre FROM recetas_transmutacion WHERE almacen_id = ? AND activo = 1 ORDER BY nombre");
        $stmt->bind_param("i", $almacen_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Convención del front: 'entrada' = ingrediente que se consume, 'salida' = producto obtenido.
     */
    public function obtenerReceta($id)
    {
        $stmt = $this->db->prepare("
            SELECT CASE d.tipo WHEN 'ingrediente' THEN 'entrada' ELSE 'salida' END AS tipo,
                   d.producto_id, d.cantidad, d.porcentaje_costo,
                   p.sku, p.nombre, p.unidad_medida
            FROM recetas_transmutacion_detalle d
            JOIN productos p ON p.id = d.producto_id
            WHERE d.receta_id = ?
            ORDER BY d.tipo, d.id");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return ['items' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC)];
    }

    /**
     * Lista de recetas agrupadas (para la guía de equivalencias).
     * @param int $almacen_id 0 = todas
     */
    public function listarRecetas($almacen_id = 0)
    {
        try {
            $sql = "SELECT r.id, r.nombre, r.almacen_id, a.nombre AS almacen,
                           d.tipo, d.cantidad, p.sku, p.nombre AS producto, p.unidad_medida
                    FROM recetas_transmutacion r
                    JOIN almacenes a ON a.id = r.almacen_id
                    JOIN recetas_transmutacion_detalle d ON d.receta_id = r.id
                    JOIN productos p ON p.id = d.producto_id
                    WHERE r.activo = 1" . ($almacen_id > 0 ? " AND r.almacen_id = ?" : "") . "
                    ORDER BY a.nombre, r.nombre, d.tipo, d.id";

            $stmt = $this->db->prepare($sql);
            if ($almacen_id > 0) {
                $stmt->bind_param("i", $almacen_id);
            }
            $stmt->execute();

            $recetas = [];
            foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
                $id = $row['id'];
                if (!isset($recetas[$id])) {
                    $recetas[$id] = [
                        'id' => $id,
                        'nombre' => $row['nombre'],
                        'almacen' => $row['almacen'],
                        'ingredientes' => [],
                        'resultados' => []
                    ];
                }
                $recetas[$id][$row['tipo'] === 'ingrediente' ? 'ingredientes' : 'resultados'][] = $row;
            }
            return array_values($recetas);
        } catch (Exception $e) {
            error_log("Error en listarRecetas: " . $e->getMessage());
            return [];
        }
    }

    /** Baja lógica: las transmutaciones ya realizadas no se afectan. */
    public function eliminarReceta($id)
    {
        $stmt = $this->db->prepare("UPDATE recetas_transmutacion SET activo = 0 WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // =====================================================================
    // 🔄 REGISTRO DE TRANSMUTACIÓN (varios ingredientes → varios resultados)
    // =====================================================================

    /**
     * $d = [
     *   'almacen_id','receta_id','multiplicador','observaciones','usuario_id','responsable',
     *   'items' => [['tipo'=>'ingrediente'|'resultado','producto_id','lote_id','cantidad','porcentaje_costo'], ...]
     * ]
     */
    public function registrarTransmutacionMultiple($d)
    {
        $this->db->begin_transaction();
        try {
            $ingredientes = array_values(array_filter($d['items'], fn($i) => $i['tipo'] === 'ingrediente'));
            $resultados = array_values(array_filter($d['items'], fn($i) => $i['tipo'] === 'resultado'));

            if (!$ingredientes || !$resultados) {
                throw new Exception("Debe haber al menos un ingrediente y un producto obtenido.");
            }

            // 1. Cabecera
            $stmtC = $this->db->prepare("INSERT INTO `transmutaciones` (`usuario_id`, `almacen_id`, `observaciones`, `receta_id`, `multiplicador`) VALUES (?,?,?,?,?)");
            $rid = ($d['receta_id'] > 0) ? $d['receta_id'] : null;
            $stmtC->bind_param("iisid", $d['usuario_id'], $d['almacen_id'], $d['observaciones'], $rid, $d['multiplicador']);
            if (!$stmtC->execute()) {
                throw new Exception("Error en cabecera: " . $stmtC->error);
            }
            $t_id = $this->db->insert_id;

            // 2. Ingredientes (salidas). Se valida contra BD, nunca se confía en el front.
            $costoTotal = 0;
            $stmtLock = $this->db->prepare("SELECT producto_id, almacen_id, cantidad_actual, precio_compra_unitario FROM lotes_stock WHERE id = ? FOR UPDATE");

            foreach ($ingredientes as $ing) {
                $stmtLock->bind_param("i", $ing['lote_id']);
                $stmtLock->execute();
                $lote = $stmtLock->get_result()->fetch_assoc();

                if (!$lote) {
                    throw new Exception("Lote de ingrediente no encontrado.");
                }
                if ((int) $lote['producto_id'] !== (int) $ing['producto_id'] || (int) $lote['almacen_id'] !== (int) $d['almacen_id']) {
                    throw new Exception("Un lote no corresponde al producto/almacén.");
                }
                if ((float) $lote['cantidad_actual'] + 0.0001 < $ing['cantidad']) {
                    throw new Exception("Stock insuficiente en el lote del ingrediente (ID producto {$ing['producto_id']}).");
                }

                $costo = (float) $lote['precio_compra_unitario'];
                $costoTotal += $ing['cantidad'] * $costo;

                $m = $this->registrarMovimientoKardex(
                    $ing['producto_id'],
                    'salida',
                    $ing['cantidad'],
                    $d['almacen_id'],
                    $d['usuario_id'],
                    $d['responsable'],
                    "Salida Transmutación #$t_id"
                );
                $this->insertarDetalle($t_id, $m, 'salida', $ing['producto_id'], $ing['lote_id'], $ing['cantidad'], $costo);
                $this->actualizarStockSustractivo($ing['producto_id'], $d['almacen_id'], $ing['lote_id'], $ing['cantidad']);
            }

            // 3. Reparto del costo entre resultados:
            //    por porcentaje si todos lo traen y suman ~100; si no, en partes iguales.
            $n = count($resultados);
            $pcts = array_column($resultados, 'porcentaje_costo');
            $usarPct = !in_array(null, $pcts, true) && abs(array_sum($pcts) - 100) < 0.01;

            // 4. Resultados (entradas)
            foreach ($resultados as $idx => $res) {
                $pct = $usarPct ? $res['porcentaje_costo'] : (100 / $n);
                $esExistente = ($res['lote_id'] ?? 0) > 0;

                if ($esExistente) {
                    // Validar que el lote destino corresponda al producto/almacén
                    $stmtLock->bind_param("i", $res['lote_id']);
                    $stmtLock->execute();
                    $loteDest = $stmtLock->get_result()->fetch_assoc();
                    if (
                        !$loteDest ||
                        (int) $loteDest['producto_id'] !== (int) $res['producto_id'] ||
                        (int) $loteDest['almacen_id'] !== (int) $d['almacen_id']
                    ) {
                        throw new Exception("Un lote destino no corresponde al producto/almacén.");
                    }

                    $costoUnit = (float) $loteDest['precio_compra_unitario'];
                    $l_id = (int) $res['lote_id'];
                } else {
                    $costoUnit = ($res['cantidad'] > 0) ? (($costoTotal * $pct / 100) / $res['cantidad']) : 0;
                    $l_id = $this->obtenerOCrearLoteDestino([
                        'producto_destino_id' => $res['producto_id'],
                        'almacen_id' => $d['almacen_id'],
                        'cant_destino' => $res['cantidad'],
                        'sufijo' => $idx + 1 // evita códigos de lote repetidos
                    ], $costoUnit);
                }

                $m = $this->registrarMovimientoKardex(
                    $res['producto_id'],
                    'entrada',
                    $res['cantidad'],
                    $d['almacen_id'],
                    $d['usuario_id'],
                    $d['responsable'],
                    "Entrada Transmutación #$t_id"
                );
                $this->insertarDetalle($t_id, $m, 'entrada', $res['producto_id'], $l_id, $res['cantidad'], $costoUnit);

                if ($esExistente) {
                    $this->actualizarStockAditivo($res['producto_id'], $d['almacen_id'], $l_id, $res['cantidad']);
                } else {
                    // El lote nuevo ya nace con su stock; solo sumamos al inventario general
                    $this->actualizarInventarioGeneral($res['producto_id'], $d['almacen_id'], $res['cantidad'], 'suma');
                }
            }

            $this->db->commit();
            return ['status' => 'success', 't_id' => $t_id];

        } catch (Exception $e) {
            $this->db->rollback();
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * LEGADO: transmutación simple 1 → 1. Se conserva por compatibilidad.
     */
    public function registrarTransmutacion($datos)
    {
        $this->db->begin_transaction();
        try {
            // 0. Obtener costo base del lote de origen
            $costo_origen = $this->obtenerCostoLote($datos['lote_origen_id']);

            // 1. INSERTAR CABECERA
            $sqlC = "INSERT INTO `transmutaciones` (`usuario_id`, `almacen_id`, `observaciones`) VALUES (?, ?, ?)";
            $stmtC = $this->db->prepare($sqlC);
            $stmtC->bind_param("iis", $datos['usuario_id'], $datos['almacen_id'], $datos['observaciones']);
            $stmtC->execute();
            $t_id = $this->db->insert_id;

            // 2. PROCESAR SALIDA (Materia Prima)
            $m_salida = $this->registrarMovimientoKardex(
                $datos['producto_origen_id'],
                'salida',
                $datos['cant_origen'],
                $datos['almacen_id'],
                $datos['usuario_id'],
                $datos['responsable'],
                "Salida Transmutación #$t_id"
            );

            $this->insertarDetalle($t_id, $m_salida, 'salida', $datos['producto_origen_id'], $datos['lote_origen_id'], $datos['cant_origen'], $costo_origen);
            $this->actualizarStockSustractivo($datos['producto_origen_id'], $datos['almacen_id'], $datos['lote_origen_id'], $datos['cant_origen']);

            // 3. DETERMINAR COSTO Y LOTE DE ENTRADA (Producto Terminado)
            if (!empty($datos['lote_destino_id']) && $datos['lote_destino_id'] > 0) {
                $costo_destino = $this->obtenerCostoLote($datos['lote_destino_id']);
                $l_dest_id = $datos['lote_destino_id'];
            } else {
                $costo_destino = ($datos['cant_destino'] > 0) ? (($datos['cant_origen'] * $costo_origen) / $datos['cant_destino']) : 0;
                $l_dest_id = $this->obtenerOCrearLoteDestino($datos, $costo_destino);
            }

            // 4. PROCESAR ENTRADA
            $m_entrada = $this->registrarMovimientoKardex(
                $datos['producto_destino_id'],
                'entrada',
                $datos['cant_destino'],
                $datos['almacen_id'],
                $datos['usuario_id'],
                $datos['responsable'],
                "Entrada Transmutación #$t_id"
            );

            $this->insertarDetalle($t_id, $m_entrada, 'entrada', $datos['producto_destino_id'], $l_dest_id, $datos['cant_destino'], $costo_destino);

            if (!empty($datos['lote_destino_id']) && $datos['lote_destino_id'] > 0) {
                $this->actualizarStockAditivo($datos['producto_destino_id'], $datos['almacen_id'], $l_dest_id, $datos['cant_destino']);
            } else {
                $this->actualizarInventarioGeneral($datos['producto_destino_id'], $datos['almacen_id'], $datos['cant_destino'], 'suma');
            }

            $this->db->commit();
            return ['status' => 'success', 't_id' => $t_id];

        } catch (Exception $e) {
            $this->db->rollback();
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    // =====================================================================
    // ✍️ MÉTODOS DE ESCRITURA (helpers privados)
    // =====================================================================

    private function registrarMovimientoKardex($p_id, $tipo, $cant, $a_id, $u_id, $resp, $obs)
    {
        $colAlmacen = ($tipo === 'salida') ? 'almacen_origen_id' : 'almacen_destino_id';
        $sql = "INSERT INTO `movimientos` 
                (`producto_id`, `tipo`, `cantidad`, `$colAlmacen`, `usuario_registra_id`, `origen_movimiento`, `observaciones`) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("isdiiss", $p_id, $tipo, $cant, $a_id, $u_id, $resp, $obs);
        if (!$stmt->execute()) {
            throw new Exception("Error en Kardex: " . $stmt->error);
        }
        return $this->db->insert_id;
    }

    private function insertarDetalle($t_id, $m_id, $tipo, $p_id, $l_id, $cant, $costo)
    {
        // Se inserta en ambas columnas de costo para evitar errores de restricción NOT NULL
        $sql = "INSERT INTO `transmutacion_detalle` 
                (`transmutacion_id`, `movimiento_id`, `tipo`, `producto_id`, `lote_id`, `cantidad`, `costo_unitario`, `costo_unitario_historico`) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iisiiddd", $t_id, $m_id, $tipo, $p_id, $l_id, $cant, $costo, $costo);
        if (!$stmt->execute()) {
            throw new Exception("Error en Detalle: " . $stmt->error);
        }
    }

    private function actualizarStockSustractivo($p_id, $a_id, $l_id, $cant)
    {
        $l_id = (int) $l_id;

        $stmt = $this->db->prepare("UPDATE lotes_stock SET cantidad_actual = cantidad_actual - ? WHERE id = ?");
        $stmt->bind_param("di", $cant, $l_id);
        if (!$stmt->execute()) {
            throw new Exception("Error al descontar lote: " . $stmt->error);
        }

        $this->actualizarInventarioGeneral($p_id, $a_id, $cant, 'resta');
        $this->db->query("UPDATE lotes_stock SET estado_lote = 'agotado' WHERE id = $l_id AND cantidad_actual <= 0.001");
    }

    private function actualizarStockAditivo($p_id, $a_id, $l_id, $cant)
    {
        $stmt = $this->db->prepare("UPDATE lotes_stock SET cantidad_actual = cantidad_actual + ?, estado_lote = 'activo' WHERE id = ?");
        $stmt->bind_param("di", $cant, $l_id);
        if (!$stmt->execute()) {
            throw new Exception("Error al sumar al lote: " . $stmt->error);
        }

        $this->actualizarInventarioGeneral($p_id, $a_id, $cant, 'suma');
    }

    private function actualizarInventarioGeneral($p_id, $a_id, $cant, $operacion)
    {
        $signo = ($operacion === 'suma') ? "+" : "-";
        $sql = "UPDATE inventario SET stock = stock $signo ? WHERE almacen_id = ? AND producto_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("dii", $cant, $a_id, $p_id);
        if (!$stmt->execute()) {
            throw new Exception("Error al actualizar inventario global");
        }

        // Con recetas es probable que el producto obtenido sea nuevo en el almacén:
        // si no existía la fila de inventario, la creamos.
        if ($operacion === 'suma' && $stmt->affected_rows === 0) {
            $stmtChk = $this->db->prepare("SELECT 1 FROM inventario WHERE almacen_id = ? AND producto_id = ? LIMIT 1");
            $stmtChk->bind_param("ii", $a_id, $p_id);
            $stmtChk->execute();
            $existe = $stmtChk->get_result()->fetch_row();

            if (!$existe) {
                // ⚠️ Si tu tabla `inventario` tiene otras columnas NOT NULL sin default, agrégalas aquí.
                $stmtIns = $this->db->prepare("INSERT INTO inventario (almacen_id, producto_id, stock) VALUES (?, ?, ?)");
                $stmtIns->bind_param("iid", $a_id, $p_id, $cant);
                if (!$stmtIns->execute()) {
                    throw new Exception("Error al crear registro de inventario: " . $stmtIns->error);
                }
            }
        }
    }

    private function obtenerOCrearLoteDestino($datos, $costo)
    {
        $nuevoCod = "TR-" . date('ymd') . "-" . strtoupper(substr(uniqid(), -4)) . ($datos['sufijo'] ?? '');
        $sql = "INSERT INTO lotes_stock (producto_id, almacen_id, codigo_lote, cantidad_inicial, cantidad_actual, precio_compra_unitario, estado_lote) 
                VALUES (?, ?, ?, ?, ?, ?, 'activo')";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iisddd", $datos['producto_destino_id'], $datos['almacen_id'], $nuevoCod, $datos['cant_destino'], $datos['cant_destino'], $costo);
        if (!$stmt->execute()) {
            throw new Exception("Error al crear Lote: " . $stmt->error);
        }
        return $this->db->insert_id;
    }

    // =====================================================================
    // 🔎 MÉTODOS DE CONSULTA
    // =====================================================================

    public function obtenerCostoLote($l_id)
    {
        $sql = "SELECT `precio_compra_unitario` FROM `lotes_stock` WHERE `id` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $l_id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();

        return (float) ($res['precio_compra_unitario'] ?? 0);
    }

    /** LEGADO: reglas 1 → 1 */
    public function obtenerDestinosCompatibles($producto_origen_id)
    {
        $sql = "SELECT p.id, p.nombre, p.unidad_medida, p.sku, c.rendimiento_teorico 
                FROM config_transmutaciones c
                INNER JOIN productos p ON c.producto_destino_id = p.id
                WHERE c.producto_origen_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $producto_origen_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /** LEGADO: reglas 1 → 1 */
    public function agregarConfiguracion($almacen_id, $origen, $destino, $factor, $usuario_id, $notas)
    {
        $sql = "INSERT INTO config_transmutaciones 
            (almacen_id, producto_origen_id, producto_destino_id, rendimiento_teorico, usuario_id, notas) 
            VALUES (?, ?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE 
            rendimiento_teorico = ?, 
            usuario_id = ?, 
            notas = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "iiididsis",
            $almacen_id,
            $origen,
            $destino,
            $factor,
            $usuario_id,
            $notas,
            $factor,
            $usuario_id,
            $notas
        );

        return $stmt->execute();
    }

    /**
     * Historial de transmutaciones.
     * Los ingredientes y resultados se devuelven concatenados como "nombre::cantidad::unidad||..."
     * para soportar N líneas por operación sin multiplicar filas.
     */
    public function listarTransmutaciones($filtros = [], $rol_id = 1, $almacen_sesion = 0)
    {
        $where = " WHERE 1=1 ";

        // 1. Seguridad por Almacén / Filtro de Almacén
        if ($rol_id != 1) {
            $where .= " AND t.almacen_id = " . intval($almacen_sesion) . " ";
        } elseif (!empty($filtros['almacen'])) {
            $where .= " AND t.almacen_id = " . intval($filtros['almacen']) . " ";
        }

        // 2. Filtro por Producto (en cualquier línea de la operación)
        if (!empty($filtros['producto'])) {
            $pid = intval($filtros['producto']);
            $where .= " AND EXISTS (SELECT 1 FROM transmutacion_detalle x WHERE x.transmutacion_id = t.id AND x.producto_id = $pid) ";
        }

        // 3. Buscador general (ID, observaciones, receta o nombre de cualquier producto)
        if (!empty($filtros['search'])) {
            $s = $this->db->real_escape_string($filtros['search']);
            $where .= " AND (t.id LIKE '%$s%' 
                        OR t.observaciones LIKE '%$s%' 
                        OR r.nombre LIKE '%$s%'
                        OR EXISTS (SELECT 1 FROM transmutacion_detalle x
                                   JOIN productos px ON px.id = x.producto_id
                                   WHERE x.transmutacion_id = t.id AND px.nombre LIKE '%$s%')) ";
        }

        // 4. Rango de fechas
        if (!empty($filtros['rango']) && $filtros['rango'] !== 'todos') {
            $where .= $this->construirFiltroFecha($filtros, 't.fecha');
        }

        $sql = "SELECT t.id, t.fecha AS fecha_registro, t.observaciones, t.multiplicador,
                       u.nombre AS usuario_nombre, a.nombre AS almacen, r.nombre AS receta,
                       (SELECT GROUP_CONCAT(CONCAT(p.nombre,'::',ROUND(td.cantidad,2),'::',p.unidad_medida) ORDER BY td.id SEPARATOR '||')
                          FROM transmutacion_detalle td
                          JOIN productos p ON p.id = td.producto_id
                         WHERE td.transmutacion_id = t.id AND td.tipo = 'salida') AS origenes,
                       (SELECT GROUP_CONCAT(CONCAT(p.nombre,'::',ROUND(td.cantidad,2),'::',p.unidad_medida) ORDER BY td.id SEPARATOR '||')
                          FROM transmutacion_detalle td
                          JOIN productos p ON p.id = td.producto_id
                         WHERE td.transmutacion_id = t.id AND td.tipo = 'entrada') AS destinos
                FROM transmutaciones t
                LEFT JOIN usuarios u ON u.id = t.usuario_id
                JOIN almacenes a ON a.id = t.almacen_id
                LEFT JOIN recetas_transmutacion r ON r.id = t.receta_id
                $where
                ORDER BY t.fecha DESC";

        $res = $this->db->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    private function construirFiltroFecha($f, $campoFecha = 't.fecha')
    {
        if (empty($f['rango']) || $f['rango'] === 'todos') {
            return "";
        }

        switch ($f['rango']) {
            case 'hoy':
                return " AND DATE($campoFecha) = CURDATE() ";
            case 'ayer':
                return " AND DATE($campoFecha) = SUBDATE(CURDATE(), 1) ";
            case 'semana':
                return " AND YEARWEEK($campoFecha, 1) = YEARWEEK(CURDATE(), 1) ";
            case 'mes':
                return " AND MONTH($campoFecha) = MONTH(CURDATE()) AND YEAR($campoFecha) = YEAR(CURDATE()) ";
            case 'personalizado':
                if (!empty($f['inicio']) && !empty($f['fin'])) {
                    $ini = $this->db->real_escape_string($f['inicio']);
                    $fin = $this->db->real_escape_string($f['fin']);
                    return " AND DATE($campoFecha) BETWEEN '$ini' AND '$fin' ";
                }
                return "";
            default:
                return "";
        }
    }

    /**
     * LEGADO: reglas 1 → 1 configuradas.
     * @param int $almacen_id Si es 0, actúa como SuperAdmin y trae todas.
     */
    public function listarConfiguraciones($almacen_id = 0)
    {
        try {
            $sql = "SELECT 
                    ct.id,
                    ct.almacen_id, 
                    a.nombre AS almacen,
                    p1.sku AS sku_origen,
                    p1.nombre AS producto_origen,
                    p2.sku AS sku_destino,
                    p2.nombre AS producto_destino,
                    ct.rendimiento_teorico,
                    p1.unidad_medida AS unidad,
                    ct.notas
                FROM config_transmutaciones ct
                JOIN almacenes a ON ct.almacen_id = a.id
                JOIN productos p1 ON ct.producto_origen_id = p1.id
                JOIN productos p2 ON ct.producto_destino_id = p2.id";

            if ($almacen_id > 0) {
                $sql .= " WHERE ct.almacen_id = ?";
            }

            $sql .= " ORDER BY a.nombre ASC";

            $stmt = $this->db->prepare($sql);

            if ($almacen_id > 0) {
                $stmt->bind_param("i", $almacen_id);
            }

            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        } catch (Exception $e) {
            error_log("Error en listarConfiguraciones: " . $e->getMessage());
            return [];
        }
    }

    // =====================================================================
    // ♻️ REVERSIÓN (funciona con N líneas por transmutación)
    // =====================================================================

    public function eliminarTransmutacion($transmutacion_id)
    {
        $t_id = (int) $transmutacion_id;
        if ($t_id <= 0) {
            return ['status' => 'error', 'message' => 'ID de transmutación no válido.'];
        }

        $this->db->begin_transaction();

        try {
            // 1. Verificar cabecera y bloquear fila
            $stmtCab = $this->db->prepare("SELECT `id`, `almacen_id` FROM `transmutaciones` WHERE `id` = ? FOR UPDATE");
            $stmtCab->bind_param("i", $t_id);
            $stmtCab->execute();
            $cabecera = $stmtCab->get_result()->fetch_assoc();

            if (!$cabecera) {
                throw new Exception("La transmutación #$t_id no existe.");
            }

            $almacen_id = (int) $cabecera['almacen_id'];

            // 2. Obtener detalles
            $stmtDet = $this->db->prepare("
                SELECT `id`, `movimiento_id`, `tipo`, `producto_id`, `lote_id`, `cantidad`
                FROM `transmutacion_detalle`
                WHERE `transmutacion_id` = ?
            ");
            $stmtDet->bind_param("i", $t_id);
            $stmtDet->execute();
            $detalles = $stmtDet->get_result()->fetch_all(MYSQLI_ASSOC);

            if (empty($detalles)) {
                throw new Exception("La transmutación #$t_id no tiene detalles para revertir.");
            }

            $movimiento_ids = [];
            $lotes_creados_a_eliminar = [];

            // 3. Revertir cada detalle ('salida' = ingrediente devuelto; 'entrada' = resultado revertido)
            foreach ($detalles as $det) {
                $tipo = $det['tipo'];
                $producto_id = (int) $det['producto_id'];
                $lote_id = (int) $det['lote_id'];
                $cantidad = (float) $det['cantidad'];

                if (!empty($det['movimiento_id'])) {
                    $movimiento_ids[] = (int) $det['movimiento_id'];
                }

                if ($tipo === 'salida') {
                    $this->revertirSalidaEnLoteEInventario($producto_id, $almacen_id, $lote_id, $cantidad);
                } elseif ($tipo === 'entrada') {
                    $loteCreadoId = $this->revertirEntradaEnLoteEInventario($producto_id, $almacen_id, $lote_id, $cantidad);
                    if ($loteCreadoId > 0) {
                        $lotes_creados_a_eliminar[] = $loteCreadoId;
                    }
                } else {
                    throw new Exception("Tipo de detalle desconocido ('$tipo') en transmutación #$t_id.");
                }
            }

            $movimiento_ids = array_values(array_unique($movimiento_ids));

            // 4. Eliminar registros de kardex_movimientos_lotes vinculados
            $obsLike = "%Transmutación #$t_id%";
            if (!empty($movimiento_ids)) {
                $placeholders = implode(',', array_fill(0, count($movimiento_ids), '?'));
                $types = str_repeat('i', count($movimiento_ids)) . 's';
                $params = array_merge($movimiento_ids, [$obsLike]);

                $stmtDelKml = $this->db->prepare("
                    DELETE FROM `kardex_movimientos_lotes`
                    WHERE `movimiento_id` IN ($placeholders) OR `observaciones` LIKE ?
                ");
                $stmtDelKml->bind_param($types, ...$params);
            } else {
                $stmtDelKml = $this->db->prepare("
                    DELETE FROM `kardex_movimientos_lotes`
                    WHERE `observaciones` LIKE ?
                ");
                $stmtDelKml->bind_param("s", $obsLike);
            }

            if (!$stmtDelKml->execute()) {
                throw new Exception("Error al eliminar movimientos en kardex_movimientos_lotes: " . $stmtDelKml->error);
            }

            // 5. Eliminar detalles (libera FK hacia movimientos / lotes_stock)
            $stmtDelDet = $this->db->prepare("DELETE FROM `transmutacion_detalle` WHERE `transmutacion_id` = ?");
            $stmtDelDet->bind_param("i", $t_id);
            if (!$stmtDelDet->execute()) {
                throw new Exception("Error al eliminar detalles de la transmutación: " . $stmtDelDet->error);
            }

            // 6. Eliminar movimientos
            if (!empty($movimiento_ids)) {
                $placeholders = implode(',', array_fill(0, count($movimiento_ids), '?'));
                $types = str_repeat('i', count($movimiento_ids));

                $stmtDelMov = $this->db->prepare("DELETE FROM `movimientos` WHERE `id` IN ($placeholders)");
                $stmtDelMov->bind_param($types, ...$movimiento_ids);
                if (!$stmtDelMov->execute()) {
                    throw new Exception("Error al eliminar movimientos: " . $stmtDelMov->error);
                }
            }

            // 7. Eliminar los lotes creados por la transmutación
            if (!empty($lotes_creados_a_eliminar)) {
                $lotes_creados_a_eliminar = array_values(array_unique($lotes_creados_a_eliminar));
                foreach ($lotes_creados_a_eliminar as $loteElimId) {
                    $stmtDelLote = $this->db->prepare("DELETE FROM `lotes_stock` WHERE `id` = ?");
                    $stmtDelLote->bind_param("i", $loteElimId);
                    if (!$stmtDelLote->execute()) {
                        throw new Exception("No se pudo eliminar el lote creado #$loteElimId de lotes_stock: " . $stmtDelLote->error);
                    }
                }
            }

            // 8. Eliminar cabecera
            $stmtDelCab = $this->db->prepare("DELETE FROM `transmutaciones` WHERE `id` = ?");
            $stmtDelCab->bind_param("i", $t_id);
            if (!$stmtDelCab->execute()) {
                throw new Exception("Error al eliminar la cabecera de la transmutación: " . $stmtDelCab->error);
            }

            $this->db->commit();
            return [
                'status' => 'success',
                't_id' => $t_id,
                'message' => "Transmutación #$t_id revertida y eliminada correctamente."
            ];

        } catch (Exception $e) {
            $this->db->rollback();
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Devuelve al lote de origen (reactivándolo si estaba agotado) y suma al inventario general.
     */
    private function revertirSalidaEnLoteEInventario($producto_id, $almacen_id, $lote_id, $cantidad)
    {
        if ($lote_id > 0) {
            $stmtLock = $this->db->prepare("SELECT `cantidad_actual`, `estado_lote` FROM `lotes_stock` WHERE `id` = ? FOR UPDATE");
            $stmtLock->bind_param("i", $lote_id);
            $stmtLock->execute();
            $lote = $stmtLock->get_result()->fetch_assoc();

            if (!$lote) {
                throw new Exception("No se encontró el lote de origen #$lote_id en lotes_stock.");
            }

            $nuevaCantidad = (float) $lote['cantidad_actual'] + $cantidad;
            $nuevoEstado = ($nuevaCantidad > 0.001) ? 'activo' : 'agotado';

            $stmtUpdLote = $this->db->prepare("
                UPDATE `lotes_stock`
                SET `cantidad_actual` = ?, `estado_lote` = ?
                WHERE `id` = ?
            ");
            $stmtUpdLote->bind_param("dsi", $nuevaCantidad, $nuevoEstado, $lote_id);
            if (!$stmtUpdLote->execute()) {
                throw new Exception("Error al restaurar el lote #$lote_id: " . $stmtUpdLote->error);
            }
        }

        $this->actualizarInventarioGeneral($producto_id, $almacen_id, $cantidad, 'suma');
    }

    /**
     * Resta de inventario general lo que se había agregado al convertir;
     * si el lote fue creado en la transmutación, retorna su ID para eliminarlo.
     */
    private function revertirEntradaEnLoteEInventario($producto_id, $almacen_id, $lote_id, $cantidad)
    {
        $this->actualizarInventarioGeneral($producto_id, $almacen_id, $cantidad, 'resta');

        if ($lote_id <= 0) {
            return 0;
        }

        $stmtLock = $this->db->prepare("
            SELECT `id`, `codigo_lote`, `cantidad_inicial`, `cantidad_actual`
            FROM `lotes_stock`
            WHERE `id` = ? FOR UPDATE
        ");
        $stmtLock->bind_param("i", $lote_id);
        $stmtLock->execute();
        $lote = $stmtLock->get_result()->fetch_assoc();

        if (!$lote) {
            return 0;
        }

        // Heurística: lote creado por la transmutación (código TR-... y cantidad inicial igual a lo ingresado)
        $esLoteCreado = (
            strpos((string) $lote['codigo_lote'], 'TR-') === 0 &&
            abs((float) $lote['cantidad_inicial'] - $cantidad) <= 0.001
        );

        if ($esLoteCreado) {
            return (int) $lote['id'];
        }

        // Lote preexistente: restar la cantidad agregada
        $nuevaCantidad = (float) $lote['cantidad_actual'] - $cantidad;
        if ($nuevaCantidad < 0) {
            $nuevaCantidad = 0;
        }

        $stmtUpdLote = $this->db->prepare("UPDATE `lotes_stock` SET `cantidad_actual` = ? WHERE `id` = ?");
        $stmtUpdLote->bind_param("di", $nuevaCantidad, $lote_id);
        if (!$stmtUpdLote->execute()) {
            throw new Exception("Error al restar cantidad del lote #$lote_id: " . $stmtUpdLote->error);
        }

        $stmtAgotado = $this->db->prepare("
            UPDATE `lotes_stock`
            SET `estado_lote` = 'agotado'
            WHERE `id` = ? AND `cantidad_actual` <= 0.001
        ");
        $stmtAgotado->bind_param("i", $lote_id);
        $stmtAgotado->execute();

        return 0;
    }
}