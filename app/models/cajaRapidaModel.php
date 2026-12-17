<?php

class cajaRapidaModel
{

    /**
     * Obtiene productos con su stock y precios específicos por almacén.
     */
    public static function obtenerProductos($conexion, $almacen_id = 0)
    {
        $sql = "SELECT 
                    p.id, 
                    p.sku, 
                    p.nombre, 
                    p.unidad_medida, 
                    p.unidad_reporte, 
                    p.factor_conversion, 
                    p.categoria_id,
                    i.stock, 
                    i.almacen_id, 
                    a.nombre AS almacen_nombre,
                    pp.precio_minorista, 
                    pp.precio_mayorista, 
                    pp.precio_distribuidor
                FROM productos p
                INNER JOIN inventario i ON p.id = i.producto_id
                INNER JOIN almacenes a ON i.almacen_id = a.id
                LEFT JOIN precios_producto pp ON (p.id = pp.producto_id AND i.almacen_id = pp.almacen_id)
                WHERE p.activo = 1";

        if ($almacen_id > 0) {
            $sql .= " AND i.almacen_id = " . intval($almacen_id);
        }

        $sql .= " ORDER BY a.nombre ASC, p.nombre ASC";

        return $conexion->query($sql);
    }

    /**
     * Procesa una venta rápida validando stock en tiempo real.
     * Solo entrega lo que existe en inventario.
     */
    public static function guardarVentaRapida($conexion, $data)
    {
        $conexion->begin_transaction();

        try {
            $vendedor_id = intval($data['id_vendedor'] ?? 0);
            $id_usuario = intval($_SESSION['usuario_id'] ?? 1);
            $id_cliente = intval($data['id_cliente'] ?? 0);
            $descuento = floatval($data['descuento'] ?? 0);
            $obs = $data['observaciones'] ?? '';
            $carrito = $data['carrito'] ?? [];

            if (empty($carrito) || !is_array($carrito)) {
                throw new Exception("No hay productos para procesar");
            }

            $monto_pagado = floatval($data['monto_pagado'] ?? 0);
            $metodo_pago = $data['metodo_pago'] ?? 'Efectivo';
            $efectivoPagado = ($metodo_pago === 'Efectivo')
                ? $monto_pagado
                : floatval($data['efectivoPagado'] ?? 0);
            $monto_favor = floatval($data['monto_usado_favor'] ?? 0);

            // 1. VALIDACIÓN DE STOCK Y CÁLCULO DE TOTALES
            $subtotal = 0;
            $total_vendido_global = 0;
            $total_entregado_global = 0;

            foreach ($carrito as $key => $item) {
                $p_id = intval($item['producto_id'] ?? 0);
                $alm_id = intval($item['almacen_id'] ?? 0);
                $entrega_solicitada = floatval($item['entrega_hoy'] ?? 0);

                // Bloqueo de fila para evitar ventas duplicadas simultáneas
                $stmtS = $conexion->prepare("SELECT stock FROM inventario WHERE producto_id = ? AND almacen_id = ? FOR UPDATE");
                $stmtS->bind_param("ii", $p_id, $alm_id);
                $stmtS->execute();
                $resStock = $stmtS->get_result()->fetch_assoc();
                $stmtS->close();
                $stockActual = floatval($resStock['stock'] ?? 0);

                // Solo se entrega lo que hay en existencias
                if ($entrega_solicitada > $stockActual) {
                    $carrito[$key]['entrega_hoy'] = $stockActual;
                }

                $subtotal += floatval($item['subtotal'] ?? 0);
                $total_vendido_global += floatval($item['cantidad'] ?? 0);
                $total_entregado_global += floatval($carrito[$key]['entrega_hoy'] ?? 0);
            }

            $total = $subtotal - $descuento;

            // 2. FOLIO POR ALMACÉN (consecutivo compartido entre VCR, VC, V, VR)
            $primerItem = reset($carrito);
            $id_almacen_vta = intval($primerItem['almacen_id'] ?? 0);

            if ($id_almacen_vta <= 0) {
                $id_almacen_vta = intval($_SESSION['almacen_id'] ?? 0);
            }
            if ($id_almacen_vta <= 0) {
                throw new Exception("No se pudo determinar el almacén de la venta");
            }

            $stmtF = $conexion->prepare("
            SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(folio, '-', -1) AS UNSIGNED)), 0) AS ultimo_folio
            FROM ventas
            WHERE almacen_id = ?
            FOR UPDATE
        ");
            if (!$stmtF) {
                throw new Exception("Error preparando folio: " . $conexion->error);
            }
            $stmtF->bind_param("i", $id_almacen_vta);
            $stmtF->execute();
            $filaFolio = $stmtF->get_result()->fetch_assoc();
            $stmtF->close();

            $proximo_folio = intval($filaFolio['ultimo_folio'] ?? 0) + 1;
            $folio = "VCR-" . str_pad($proximo_folio, 2, "0", STR_PAD_LEFT);

            $estado_entrega_vta = ($total_entregado_global >= $total_vendido_global)
                ? 'entregado'
                : (($total_entregado_global > 0) ? 'parcial' : 'pendiente');
            $estado_pago = ($monto_pagado >= floatval(number_format($total, 2, '.', '')))
                ? 'pagado'
                : (($monto_pagado > 0) ? 'parcial' : 'pendiente');

            // --- SANITIZACIÓN ---
            $subtotal = floatval($subtotal);
            $descuento = floatval($descuento);
            $total = floatval($total);

            if (is_array($obs)) {
                $obs = isset($obs['observaciones']) ? strval($obs['observaciones']) : implode(' ', $obs);
            } else {
                $obs = strval($obs ?? '');
            }

            // 3. INSERTAR CABECERA DE VENTA
            $sqlV = "INSERT INTO ventas (folio, id_cliente, almacen_id, usuario_id, subtotal, descuento, total, estado_pago, estado_entrega, estado_general, observaciones, vendedor_id) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'activa', ?, ?)";
            $stmtV = $conexion->prepare($sqlV);
            if (!$stmtV) {
                throw new Exception("Error en la preparación del SQL de venta: " . $conexion->error);
            }

            $stmtV->bind_param(
                "siiidddsssi",
                $folio,
                $id_cliente,
                $id_almacen_vta,
                $id_usuario,
                $subtotal,
                $descuento,
                $total,
                $estado_pago,
                $estado_entrega_vta,
                $obs,
                $vendedor_id
            );
            if (!$stmtV->execute()) {
                throw new Exception("Error al insertar la venta: " . $stmtV->error);
            }
            $stmtV->close();
            $id_venta = $conexion->insert_id;

            // 4. REGISTRAR PAGO (con almacen_id y folio de pago por almacén)
            if ($monto_pagado > 0) {
                $monto_favor_valor = $monto_favor;
                $referencia = strval($data['referencia'] ?? '');

                // Almacén de la sesión; si es 0 o no existe, se usa 1
                $almacen_pago = intval($_SESSION['almacen_id'] ?? 0);
                if ($almacen_pago <= 0) {
                    $almacen_pago = 1;
                }

                $stmtFP = $conexion->prepare("
                SELECT COALESCE(MAX(folio), 0) AS ultimo_folio
                FROM historial_pagos
                WHERE almacen_id = ?
                FOR UPDATE
            ");
                if (!$stmtFP) {
                    throw new Exception("Error preparando folio de pago: " . $conexion->error);
                }
                $stmtFP->bind_param("i", $almacen_pago);
                $stmtFP->execute();
                $filaFP = $stmtFP->get_result()->fetch_assoc();
                $stmtFP->close();

                $folio_pago = intval($filaFP['ultimo_folio'] ?? 0) + 1;

                $stmtP = $conexion->prepare("
                INSERT INTO historial_pagos
                (venta_id, usuario_id, monto, saldo_favor, metodo_pago, efectivoPagado, referencia, almacen_id, folio)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
                if (!$stmtP) {
                    throw new Exception("Error preparando pago: " . $conexion->error);
                }

                $stmtP->bind_param(
                    "iiddsdsii",
                    $id_venta,
                    $id_usuario,
                    $monto_pagado,
                    $monto_favor_valor,
                    $metodo_pago,
                    $efectivoPagado,
                    $referencia,
                    $almacen_pago,
                    $folio_pago
                );

                if (!$stmtP->execute()) {
                    throw new Exception("Error al registrar el pago: " . $stmtP->error);
                }
                $stmtP->close();
            }

            // 5. CABECERA DE ENTREGA FÍSICA
            $dat0 = $data['observaciones_entrega'] ?? '';
            if (is_array($dat0)) {
                $dat0 = implode(' ', $dat0);
            }

            $id_entrega_maestro = null;
            if ($total_entregado_global > 0) {

                // Almacén de la venta
                $almacen_entrega = $id_almacen_vta;

                // Folio de entrega consecutivo por almacén
                $stmtFE = $conexion->prepare("
        SELECT COALESCE(MAX(folio), 0) AS ultimo_folio
        FROM entregas_venta
        WHERE almacen_id = ?
        FOR UPDATE
    ");
                if (!$stmtFE) {
                    throw new Exception("Error preparando folio de entrega: " . $conexion->error);
                }
                $stmtFE->bind_param("i", $almacen_entrega);
                $stmtFE->execute();
                $filaFE = $stmtFE->get_result()->fetch_assoc();
                $stmtFE->close();

                $folio_entrega = intval($filaFE['ultimo_folio'] ?? 0) + 1;

                // INSERT con almacen_id y folio
                $stmtE = $conexion->prepare("
        INSERT INTO entregas_venta (venta_id, usuario_id, fecha, observaciones, almacen_id, folio)
        VALUES (?, ?, NOW(), ?, ?, ?)
    ");
                if (!$stmtE) {
                    throw new Exception("Error preparando entrega: " . $conexion->error);
                }

                $obs_e = $dat0;
                $stmtE->bind_param("iisii", $id_venta, $id_usuario, $obs_e, $almacen_entrega, $folio_entrega);

                if (!$stmtE->execute()) {
                    throw new Exception("Error al registrar la entrega: " . $stmtE->error);
                }
                $stmtE->close();
                $id_entrega_maestro = $conexion->insert_id;
            }

            // 6. DETALLES, INVENTARIO Y MOVIMIENTOS
            foreach ($carrito as $item) {
                $p_id = intval($item['producto_id'] ?? 0);
                $alm_id = intval($item['almacen_id'] ?? 0);
                $cant_ped = floatval($item['cantidad'] ?? 0);
                $idunidadMedida = floatval($item['idunidadMedida'] ?? 0);
                $cant_real = floatval($item['entrega_hoy'] ?? 0);
                $prec = floatval($item['precio_unitario'] ?? 0);
                $subt = floatval($item['subtotal'] ?? 0);

                $st_fila = ($cant_real >= $cant_ped) ? 'entregado' : (($cant_real > 0) ? 'parcial' : 'pendiente');

                // Normalización de tipo de precio para el ENUM
                $raw_tp = strtolower(strval($item['tipo_precio'] ?? ''));
                $tp = (strpos($raw_tp, 'dist') !== false) ? 'distribuidor' : ((strpos($raw_tp, 'may') !== false) ? 'mayorista' : 'minorista');

                $stmtD = $conexion->prepare("INSERT INTO detalle_venta (venta_id, producto_id, cantidad, unidadMedida, cantidad_entregada, precio_unitario, tipo_precio, subtotal, estado_entrega) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmtD->bind_param("iiddddsds", $id_venta, $p_id, $cant_ped, $idunidadMedida, $cant_real, $prec, $tp, $subt, $st_fila);
                $stmtD->execute();
                $id_detalle_venta = $conexion->insert_id;
                $stmtD->close();

                if ($cant_real > 0 && $id_entrega_maestro) {
                    // Detalle entrega
                    $stmtDE = $conexion->prepare("INSERT INTO detalle_entrega (entrega_id, detalle_venta_id, cantidad) VALUES (?, ?, ?)");
                    $stmtDE->bind_param("iid", $id_entrega_maestro, $id_detalle_venta, $cant_real);
                    $stmtDE->execute();
                    $stmtDE->close();

                    // Descontar inventario
                    $stmtInv = $conexion->prepare("UPDATE inventario SET stock = stock - ? WHERE producto_id = ? AND almacen_id = ?");
                    $stmtInv->bind_param("dii", $cant_real, $p_id, $alm_id);
                    $stmtInv->execute();
                    $stmtInv->close();

                    // Movimiento Kardex
                    $mov_obs = "Salida por venta rápida folio: $folio. Entregado: $cant_real de $cant_ped";
                    $stmtMov = $conexion->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, almacen_origen_id, usuario_registra_id, referencia_id, observaciones, entrega_id) VALUES (?, 'salida', ?, ?, ?, ?, ?, ?)");
                    $stmtMov->bind_param("idiiisi", $p_id, $cant_real, $alm_id, $id_usuario, $id_venta, $mov_obs, $id_entrega_maestro);
                    $stmtMov->execute();
                    $stmtMov->close();
                }
            }

            $conexion->commit();
            return [
                'status' => 'success',
                'id_venta' => $id_venta,
                'folio' => $folio,
                'total_entregado' => $total_entregado_global,
                'total_pedido' => $total_vendido_global
            ];

        } catch (Exception $e) {
            $conexion->rollback();
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Cancela una venta y devuelve el stock al inventario.
     */
    public static function cancelarVenta($conexion, $id_venta, $id_usuario, $motivo = 'Cancelación de venta')
    {
        $conexion->begin_transaction();

        try {
            $stmtV = $conexion->prepare("SELECT estado_general, folio, almacen_id FROM ventas WHERE id = ? FOR UPDATE");
            $stmtV->bind_param("i", $id_venta);
            $stmtV->execute();
            $venta = $stmtV->get_result()->fetch_assoc();

            if (!$venta)
                throw new Exception("La venta no existe.");
            if ($venta['estado_general'] === 'cancelada')
                throw new Exception("Esta venta ya ha sido cancelada.");

            $folio = $venta['folio'];
            $id_almacen = $venta['almacen_id'];

            $stmtD = $conexion->prepare("SELECT producto_id, cantidad_entregada FROM detalle_venta WHERE venta_id = ?");
            $stmtD->bind_param("i", $id_venta);
            $stmtD->execute();
            $detalles = $stmtD->get_result();

            while ($item = $detalles->fetch_assoc()) {
                $p_id = $item['producto_id'];
                $cant_entregada = floatval($item['cantidad_entregada']);

                if ($cant_entregada > 0) {
                    // A. Reingreso al inventario
                    $stmtInv = $conexion->prepare("UPDATE inventario SET stock = stock + ? WHERE producto_id = ? AND almacen_id = ?");
                    $stmtInv->bind_param("dii", $cant_entregada, $p_id, $id_almacen);
                    $stmtInv->execute();

                    // B. Registro Kardex (Entrada por cancelación)
                    $mov_obs = "REINGRESO POR CANCELACIÓN - Folio: $folio. Motivo: $motivo";
                    $stmtMov = $conexion->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, almacen_origen_id, usuario_registra_id, referencia_id, observaciones) 
                                                   VALUES (?, 'entrada', ?, ?, ?, ?, ?)");
                    $stmtMov->bind_param("idiiss", $p_id, $cant_entregada, $id_almacen, $id_usuario, $id_venta, $mov_obs);
                    $stmtMov->execute();
                }
            }

            $stmtUpd = $conexion->prepare("UPDATE ventas SET estado_general = 'cancelada',  observaciones = ? WHERE id = ?");
            $stmtUpd->bind_param("si", $motivo, $id_venta);
            $stmtUpd->execute();
            $conexion->commit();
            return ['status' => 'success', 'message' => "Venta $folio cancelada correctamente 2."];

        } catch (Exception $e) {
            $conexion->rollback();
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}