<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../controllers/LayoutController.php';

require_once __DIR__ . '/../models/ofertasModel.php';
require_once __DIR__ . '/../models/almacen_model.php';

$almacenModel = new AlmacenModel($conexion);
$ofertaModel = new OfertaModel($conexion);

// Ajusta el nombre del permiso según tu sistema de roles/menú
// $paginaActual = 'ofertas';
// protegerPagina('ofertas');

// Helper local para respuestas JSON limpias
function responderJson($payload, $statusCode = 200)
{
    while (ob_get_level()) {
        ob_end_clean();
    }
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ==========================================================
// 📋 1. LISTAR TODAS LAS OFERTAS
// ==========================================================
if ($action === 'listar') {
    try {
        $almacen_id = $_GET['almacen_id'] ?? $_POST['almacen_id'] ?? '';
        $data = $ofertaModel->listar($almacen_id);
        responderJson([
            'success' => true,
            'data' => $data
        ]);
    } catch (Throwable $e) {
        responderJson([
            'success' => false,
            'message' => $e->getMessage()
        ], 400);
    }
}

// ==========================================================
// 🔎 2. BUSCAR OFERTAS
// ==========================================================
if ($action === 'buscar') {
    try {
        $almacen_id = $_GET['almacen_id'] ?? $_POST['almacen_id'] ?? '';
        $q = $_GET['q'] ?? $_POST['q'] ?? '';
        $data = $ofertaModel->buscar($q, $almacen_id);
        responderJson([
            'success' => true,
            'data' => $data
        ]);
    } catch (Throwable $e) {
        responderJson([
            'success' => false,
            'message' => $e->getMessage()
        ], 400);
    }
}

// ==========================================================
// 🔎 3. OBTENER UNA OFERTA POR ID
// ==========================================================
if ($action === 'obtener') {
    try {
        $id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
        if ($id <= 0) {
            throw new Exception("ID de oferta no válido.");
        }

        $oferta = $ofertaModel->obtenerPorId($id);
        if (!$oferta) {
            throw new Exception("Oferta no encontrada.");
        }

        responderJson([
            'success' => true,
            'data' => $oferta
        ]);
    } catch (Throwable $e) {
        responderJson([
            'success' => false,
            'message' => $e->getMessage()
        ], 400);
    }
}

// ==========================================================
// 💾 4. GUARDAR NUEVA OFERTA
// ==========================================================
if ($action === 'guardar') {
    try {
        $producto_id = intval($_POST['producto_id'] ?? 0);
        $descuento = floatval($_POST['descuento'] ?? 0);
        $cantidad = floatval($_POST['cantidad'] ?? 0);
        $almacen_id = resolverAlmacenId();

        if ($producto_id <= 0) {
            throw new Exception("Producto no válido.");
        }
        if ($descuento < 0) {
            throw new Exception("El descuento no puede ser negativo.");
        }
        if ($cantidad <= 0) {
            throw new Exception("La cantidad debe ser mayor a cero.");
        }

        $idInsertado = $ofertaModel->guardar($producto_id, $descuento, $cantidad, $almacen_id);
        if (!$idInsertado) {
            throw new Exception("No se pudo guardar la oferta.");
        }

        responderJson([
            'success' => true,
            'id' => $idInsertado,
            'message' => 'Oferta guardada correctamente.'
        ]);
    } catch (Throwable $e) {
        responderJson([
            'success' => false,
            'message' => $e->getMessage()
        ], 400);
    }
}
// Almacén recibido por POST; si no viene, usa la sesión; si es 0, usa 1
function resolverAlmacenId(): int
{
    $almacenId = intval($_POST['almacen_id'] ?? 0);
    if ($almacenId <= 0) {
        $almacenId = intval($_SESSION['almacen_id'] ?? 0);
    }
    return $almacenId > 0 ? $almacenId : 1;
}
if ($action === 'actualizar') {
    try {
        $id = intval($_POST['id'] ?? 0);
        $producto_id = intval($_POST['producto_id'] ?? 0);
        $descuento = floatval($_POST['descuento'] ?? 0);
        $cantidad = floatval($_POST['cantidad'] ?? 0);
        $almacen_id = resolverAlmacenId();

        if ($id <= 0) {
            throw new Exception("ID de oferta no válido.");
        }
        if ($producto_id <= 0) {
            throw new Exception("Producto no válido.");
        }
        if ($descuento < 0) {
            throw new Exception("El descuento no puede ser negativo.");
        }
        if ($cantidad <= 0) {
            throw new Exception("La cantidad debe ser mayor a cero.");
        }

        $ok = $ofertaModel->actualizar($id, $producto_id, $descuento, $cantidad, $almacen_id);
        if (!$ok) {
            throw new Exception("No se pudo actualizar la oferta.");
        }

        responderJson([
            'success' => true,
            'message' => 'Oferta actualizada correctamente.'
        ]);
    } catch (Throwable $e) {
        responderJson([
            'success' => false,
            'message' => $e->getMessage()
        ], 400);
    }
}

// ==========================================================
// ✏️ 5. ACTUALIZAR OFERTA
// ==========================================================
if ($action === 'actualizar') {
    try {
        $id = intval($_POST['id'] ?? 0);
        $producto_id = intval($_POST['producto_id'] ?? 0);
        $descuento = floatval($_POST['descuento'] ?? 0);
        $cantidad = floatval($_POST['cantidad'] ?? 0);

        if ($id <= 0) {
            throw new Exception("ID de oferta no válido.");
        }
        if ($producto_id <= 0) {
            throw new Exception("Producto no válido.");
        }
        if ($descuento < 0) {
            throw new Exception("El descuento no puede ser negativo.");
        }
        if ($cantidad <= 0) {
            throw new Exception("La cantidad debe ser mayor a cero.");
        }

        $ok = $ofertaModel->actualizar($id, $producto_id, $descuento, $cantidad);
        if (!$ok) {
            throw new Exception("No se pudo actualizar la oferta.");
        }

        responderJson([
            'success' => true,
            'message' => 'Oferta actualizada correctamente.'
        ]);
    } catch (Throwable $e) {
        responderJson([
            'success' => false,
            'message' => $e->getMessage()
        ], 400);
    }
}

// ==========================================================
// 🗑️ 6. ELIMINAR OFERTA
// ==========================================================
if ($action === 'eliminar') {
    try {
        $id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            throw new Exception("ID de oferta no válido.");
        }

        $ok = $ofertaModel->eliminar($id);
        if (!$ok) {
            throw new Exception("No se pudo eliminar la oferta.");
        }

        responderJson([
            'success' => true,
            'message' => 'Oferta eliminada correctamente.'
        ]);
    } catch (Throwable $e) {
        responderJson([
            'success' => false,
            'message' => $e->getMessage()
        ], 400);
    }
}

// ==========================================================
// 📄 CARGA DE VISTA
// ==========================================================
if ($_SERVER['REQUEST_METHOD'] === 'GET' && empty($action)) {
    $almacen_sesion = $_SESSION['almacen_id'] ?? 0;
    $listaAlmacenes = $almacenModel->getAlmacenes($almacen_sesion);

    require_once __DIR__ . '/../views/ofertas_view.php';
    exit;
}