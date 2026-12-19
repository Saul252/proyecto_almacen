<?php

// 🔧 SESSION_START SIEMPRE PRIMERO
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ob_start();

require_once __DIR__ . '/../controllers/LayoutController.php';

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../models/valesModel.php';
require_once __DIR__ . '/../models/almacen_model.php';
$almacenModel = new AlmacenModel($conexion);
$valesModel = new ValesModel($conexion);
// $paginaActual = 'vales';
// protegerPagina('vales');

// ========================================
// HELPERS
// ========================================

/**
 * Limpia buffers, envía JSON y termina la ejecución.
 */
function responderJson(array $payload): void
{
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

/**
 * Convierte '2025-01-31T10:30' (datetime-local) o '2025-01-31' a formato MySQL.
 * Devuelve '' si viene vacío (el modelo lo convierte a NULL).
 */
function normalizarFecha(?string $fecha): string
{
    $fecha = trim((string) $fecha);
    if ($fecha === '') {
        return '';
    }
    $fecha = str_replace('T', ' ', $fecha);
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
        $fecha .= ' 23:59:59'; // solo fecha: vence al final del día
    } elseif (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $fecha)) {
        $fecha .= ':00';
    }
    return $fecha;
}

// ========================================
// ACTION
// ========================================

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ========================================
    // LISTAR VALES (con filtros opcionales)
    // ========================================
    case 'listarVales':
        try {
            $filtros = [
                'estado' => $_GET['estado'] ?? '',
                'codigo' => $_GET['codigo'] ?? '',
                'fecha_inicio' => $_GET['fecha_inicio'] ?? '',
                'fecha_fin' => $_GET['fecha_fin'] ?? '',
                'cliente_id' => $_GET['cliente_id'] ?? '',
                'usado_por' => $_GET['usado_por'] ?? '',
                'almacen_id' => $_GET['almacen_id'] ?? ''   // ✅ soportado por el modelo
            ];

            responderJson([
                'status' => 'success',
                'data' => $valesModel->listarVales($filtros)
            ]);
        } catch (Exception $e) {
            responderJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    // ========================================
    // OBTENER UN VALE POR ID
    // ========================================
    case 'obtenerVale':
        try {
            $id = intval($_GET['id'] ?? 0);
            if ($id <= 0) {
                throw new Exception("ID inválido");
            }

            $vale = $valesModel->obtenerVale($id);
            if (!$vale) {
                throw new Exception("El vale no existe");
            }

            responderJson(['status' => 'success', 'data' => $vale]);
        } catch (Exception $e) {
            responderJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    // ========================================
    // OBTENER UN VALE POR CÓDIGO
    // ========================================
    case 'obtenerValePorCodigo':
        try {
            $cupon = strtoupper(trim($_GET['cupon'] ?? ''));
            if ($cupon === '') {
                throw new Exception("Código de cupón inválido");
            }

            $vale = $valesModel->obtenerValePorCodigo($cupon);
            if (!$vale) {
                throw new Exception("El vale no existe");
            }

            responderJson(['status' => 'success', 'data' => $vale]);
        } catch (Exception $e) {
            responderJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    // ========================================
    // CREAR VALE
    // ========================================
    case 'crearVale':
        try {
            $codigo = strtoupper(trim($_POST['codigo_cupon'] ?? ''));

            // Si no envían código o envían AUTO, se genera automáticamente
            if ($codigo === '' || $codigo === 'AUTO') {
                $codigo = $valesModel->generarCodigoUnico('VALE');
            }

            $data = [
                'codigo_cupon' => $codigo,
                'monto' => floatval($_POST['monto'] ?? 0),
                'fecha_expiracion' => normalizarFecha($_POST['fecha_expiracion'] ?? ''),
                'estado' => $_POST['estado'] ?? 'activo',
                'observaciones' => trim($_POST['observaciones'] ?? ''),
                'cliente_id' => $_POST['cliente_id'] ?? null, // opcional
                'almacen_id' => intval($_POST['almacen_id_crear'] ?? 0) // opcional
            ];

            if ($data['monto'] <= 0) {
                throw new Exception("El monto debe ser mayor a 0");
            }

            // El almacén lo toma el modelo desde $_SESSION['almacen_id']
            $resultado = $valesModel->crearVale($data);

            responderJson([
                'status' => $resultado['success'] ? 'success' : 'error',
                'message' => $resultado['message'],
                'id' => $resultado['id'] ?? null,
                'codigo' => $codigo
            ]);
        } catch (Exception $e) {
            responderJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    // ========================================
    // ACTUALIZAR VALE
    // ========================================
    case 'actualizarVale':
        try {
            $data = [
                'id' => intval($_POST['id'] ?? 0),
                'codigo_cupon' => trim($_POST['codigo_cupon'] ?? ''),
                'monto' => floatval($_POST['monto'] ?? 0),
                'fecha_expiracion' => normalizarFecha($_POST['fecha_expiracion'] ?? ''),
                'observaciones' => trim($_POST['observaciones'] ?? '')
            ];

            // ✅ Solo enviar estado si viene en el POST; si no, el modelo conserva el actual
            if (isset($_POST['estado']) && $_POST['estado'] !== '') {
                $data['estado'] = $_POST['estado'];
            }

            if ($data['id'] <= 0) {
                throw new Exception("ID inválido");
            }

            $resultado = $valesModel->actualizarVale($data);

            responderJson([
                'status' => $resultado['success'] ? 'success' : 'error',
                'message' => $resultado['message']
            ]);
        } catch (Exception $e) {
            responderJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    // ========================================
    // MARCAR VALE COMO USADO (manual)
    // ========================================
    case 'marcarValeUsado':
        try {
            $usuarioId = intval($_SESSION['usuario_id'] ?? 0);
            if ($usuarioId <= 0) {
                throw new Exception("Sesión no válida o expirada.");
            }

            $data = [
                'id' => intval($_POST['id'] ?? 0),
                'usado_por' => $usuarioId
            ];

            if ($data['id'] <= 0) {
                throw new Exception("ID de vale inválido.");
            }

            $resultado = $valesModel->marcarValeUsado($data);

            responderJson([
                'status' => $resultado['success'] ? 'success' : 'error',
                'message' => $resultado['message']
            ]);
        } catch (Exception $e) {
            responderJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    // ========================================
    // ELIMINAR VALE
    // ========================================
    case 'eliminarVale':
        try {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new Exception("ID inválido");
            }

            $resultado = $valesModel->eliminarVale($id);

            responderJson([
                'status' => $resultado['success'] ? 'success' : 'error',
                'message' => $resultado['message']
            ]);
        } catch (Exception $e) {
            responderJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    // ========================================
    // VALIDAR CÓDIGO (para UI antes de aplicar)
    // ========================================
    case 'validarVale':
        try {
            $codigo = strtoupper(trim($_POST['codigo'] ?? $_GET['codigo'] ?? ''));
            if ($codigo === '') {
                throw new Exception("Ingrese un código de cupón");
            }

            $resultado = $valesModel->validarVale($codigo);

            if (!$resultado['success']) {
                responderJson(['status' => 'error', 'message' => $resultado['message']]);
            }

            responderJson(['status' => 'success', 'data' => $resultado['vale']]);
        } catch (Exception $e) {
            responderJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    // ========================================
    // REDIMIR VALE (aplicar a una venta)
    // ========================================
    case 'redimirVale':
        try {
            $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
            $venta_id = $_POST['venta_id'] ?? null;
            $cliente_id = $_POST['cliente_id'] ?? null;
            $usuario_id = intval($_SESSION['usuario_id'] ?? 0);

            if ($codigo === '') {
                throw new Exception("Ingrese un código de cupón");
            }
            if ($usuario_id <= 0) {
                throw new Exception("Sesión inválida. Vuelva a iniciar sesión.");
            }

            $resultado = $valesModel->redimirVale($codigo, $usuario_id, $venta_id, $cliente_id);

            responderJson([
                'status' => $resultado['success'] ? 'success' : 'error',
                'message' => $resultado['message']
            ]);
        } catch (Exception $e) {
            responderJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    // ========================================
    // GENERAR CÓDIGO ÚNICO (para el form de alta)
    // ========================================
    case 'generarCodigo':
        try {
            $prefijo = preg_replace('/[^A-Z0-9]/', '', strtoupper($_GET['prefijo'] ?? 'VALE')) ?: 'VALE';

            responderJson([
                'status' => 'success',
                'codigo' => $valesModel->generarCodigoUnico($prefijo)
            ]);
        } catch (Exception $e) {
            responderJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;

    // ========================================
    // DEFAULT (vista)
    // ========================================
    default:

        $almacen_sesion = $_SESSION['almacen_id'] ?? 0;
        $listaAlmacenes = $almacenModel->getAlmacenes($almacen_sesion);
        require_once __DIR__ . '/../views/vales_view.php';
        exit;
}