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

$valesModel = new ValesModel($conexion);
// $paginaActual = 'vales';
// protegerPagina('vales');
// ========================================
// ACTION
// ========================================

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ========================================
    // LISTAR VALES (con filtros opcionales)
    // ========================================

    case 'listarVales':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $filtros = [
                'estado' => $_GET['estado'] ?? '',
                'codigo' => $_GET['codigo'] ?? '',
                'fecha_inicio' => $_GET['fecha_inicio'] ?? '',
                'fecha_fin' => $_GET['fecha_fin'] ?? '',
                'cliente_id' => $_GET['cliente_id'] ?? '',
                'usado_por' => $_GET['usado_por'] ?? ''
            ];

            $vales = $valesModel->listarVales($filtros);

            echo json_encode([
                'status' => 'success',
                'data' => $vales
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;


    // ========================================
    // OBTENER UN VALE POR ID
    // ========================================

    case 'obtenerVale':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $id = intval($_GET['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception("ID inválido");
            }

            $vale = $valesModel->obtenerVale($id);

            if (!$vale) {
                throw new Exception("El vale no existe");
            }

            echo json_encode([
                'status' => 'success',
                'data' => $vale
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;
    case 'obtenerValePorCodigo':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $cupon = ($_GET['cupon'] ?? 0);

            if ($cupon <= 0) {
                throw new Exception("ID inválido");
            }

            $vale = $valesModel->obtenerValePorCodigo($cupon);

            if (!$vale) {
                throw new Exception("El vale no existe");
            }

            echo json_encode([
                'status' => 'success',
                'data' => $vale
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;


    // ========================================
    // CREAR VALE
    // ========================================

    case 'crearVale':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $data = [
                'codigo_cupon' => trim($_POST['codigo_cupon'] ?? ''),
                'monto' => floatval($_POST['monto'] ?? 0),
                'fecha_expiracion' => trim($_POST['fecha_expiracion'] ?? ''),
                'estado' => $_POST['estado'] ?? 'activo',
                'observaciones' => trim($_POST['observaciones'] ?? ''),
                // 🔥 NUEVO: cliente_id opcional
                'cliente_id' => $_POST['cliente_id'] ?? null
            ];

            if ($data['codigo_cupon'] === '') {
                throw new Exception("El código del cupón es obligatorio");
            }

            if ($data['monto'] <= 0) {
                throw new Exception("El monto debe ser mayor a 0");
            }

            // Si no envían código, lo generamos automáticamente
            if (($data['codigo_cupon'] ?? '') === 'AUTO') {
                $data['codigo_cupon'] = $valesModel->generarCodigoUnico('VALE');
            }

            $resultado = $valesModel->crearVale($data);

            echo json_encode([
                'status' => $resultado['success'] ? 'success' : 'error',
                'message' => $resultado['message'],
                'id' => $resultado['id'] ?? null
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;


    // ========================================
    // ACTUALIZAR VALE
    // ========================================

    case 'actualizarVale':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $data = [
                'id' => intval($_POST['id'] ?? 0),
                'codigo_cupon' => trim($_POST['codigo_cupon'] ?? ''),
                'monto' => floatval($_POST['monto'] ?? 0),
                'fecha_expiracion' => trim($_POST['fecha_expiracion'] ?? ''),
                'estado' => $_POST['estado'] ?? 'activo',
                'observaciones' => trim($_POST['observaciones'] ?? '')
            ];

            if ($data['id'] <= 0) {
                throw new Exception("ID inválido");
            }

            $resultado = $valesModel->actualizarVale($data);

            echo json_encode([
                'status' => $resultado['success'] ? 'success' : 'error',
                'message' => $resultado['message']
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;
    case 'marcarValeUsado':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            // Ajusta 'usuario_id' según el nombre exacto de tu variable de sesión (ej. $_SESSION['id'] o $_SESSION['user_id'])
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

            echo json_encode([
                'status' => $resultado['success'] ? 'success' : 'error',
                'message' => $resultado['message']
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;

    // ========================================
    // ELIMINAR VALE
    // ========================================

    case 'eliminarVale':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $id = intval($_POST['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception("ID inválido");
            }

            $resultado = $valesModel->eliminarVale($id);

            echo json_encode([
                'status' => $resultado['success'] ? 'success' : 'error',
                'message' => $resultado['message']
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;


    // ========================================
    // VALIDAR CÓDIGO (para UI antes de aplicar)
    // ========================================

    case 'validarVale':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $codigo = trim($_POST['codigo'] ?? $_GET['codigo'] ?? '');

            if ($codigo === '') {
                throw new Exception("Ingrese un código de cupón");
            }

            $resultado = $valesModel->validarVale($codigo);

            if (!$resultado['success']) {

                echo json_encode([
                    'status' => 'error',
                    'message' => $resultado['message']
                ]);

            } else {

                echo json_encode([
                    'status' => 'success',
                    'data' => $resultado['vale']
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
    // REDIMIR VALE (aplicar a una venta)
    // ========================================

    case 'redimirVale':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $codigo = trim($_POST['codigo'] ?? '');
            $venta_id = $_POST['venta_id'] ?? null;
            $cliente_id = $_POST['cliente_id'] ?? null;

            $usuario_id = intval($_SESSION['usuario_id'] ?? 0);

            if ($codigo === '') {
                throw new Exception("Ingrese un código de cupón");
            }

            if ($usuario_id <= 0) {
                throw new Exception("Sesión inválida. Vuelva a iniciar sesión.");
            }

            $resultado = $valesModel->redimirVale(
                $codigo,
                $usuario_id,
                $venta_id,
                $cliente_id
            );

            echo json_encode([
                'status' => $resultado['success'] ? 'success' : 'error',
                'message' => $resultado['message']
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;


    // ========================================
    // GENERAR CÓDIGO ÚNICO (para el form de alta)
    // ========================================

    case 'generarCodigo':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $codigo = $valesModel->generarCodigoUnico('VALE');

            echo json_encode([
                'status' => 'success',
                'codigo' => $codigo
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;


    // ========================================
    // DEFAULT
    // ========================================

    default:


        $almacen_sesion = $_SESSION['almacen_id'] ?? 0;


        require_once __DIR__ . '/../views/vales_view.php';



        exit;
}