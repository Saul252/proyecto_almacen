<?php
// 🔧 SESSION_START SIEMPRE PRIMERO
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ob_start();

// Blindaje contra errores: Loguear todo pero no mostrar en pantalla para no romper el JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../models/transmutacionesModelMasivo.php';
require_once __DIR__ . '/../models/almacen_model.php';
require_once __DIR__ . '/../models/mermasModel.php';
require_once __DIR__ . '/../models/almacen/productosModel.php';
require_once __DIR__ . '/../controllers/LayoutController.php';

protegerPagina('transmutacionesMasivo');
$paginaActual = 'transmutacionesMasivo';
$usuario_id = $_SESSION['id'] ?? $_SESSION['usuario_id'] ?? null;

if (!$usuario_id) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['action'])) {
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => '❌ Sesión expirada']);
        exit;
    }
    header('Location: /myvet/login.php');
    exit;
}

$transModel = new TransmutacionesModel($conexion);
$almacenModel = new AlmacenModel($conexion);
$mermasModel = new MermasModel($conexion);
$productoModel = new ProductoModel($conexion);

$action = $_POST['action'] ?? $_GET['action'] ?? 'index';

// ============================================
// 🧰 HELPERS
// ============================================

/**
 * Convención del front:
 *   'entrada' = ingrediente que se consume (sale del inventario)
 *   'salida'  = producto obtenido (entra al inventario)
 * El modelo usa 'ingrediente' / 'resultado'.
 *
 * @param string $json      JSON recibido del front
 * @param bool   $conLotes  true al registrar una operación (exige lote en ingredientes)
 */
function normalizarItems($json, $conLotes)
{
    $map = ['entrada' => 'ingrediente', 'salida' => 'resultado'];
    $items = json_decode($json ?? '[]', true);

    if (!is_array($items) || !$items) {
        throw new Exception("No hay ingredientes ni productos.");
    }

    $out = [];
    foreach ($items as $i) {
        $tipo = $map[$i['tipo'] ?? ''] ?? null;
        $prod = intval($i['producto_id'] ?? 0);
        $cant = floatval($i['cantidad'] ?? 0);

        if (!$tipo || $prod <= 0 || $cant <= 0) {
            throw new Exception("Hay una línea con datos inválidos.");
        }

        $pct = (isset($i['porcentaje_costo']) && $i['porcentaje_costo'] !== '' && $i['porcentaje_costo'] !== null)
            ? floatval($i['porcentaje_costo'])
            : null;

        $row = [
            'tipo' => $tipo,
            'producto_id' => $prod,
            'cantidad' => $cant,
            'porcentaje_costo' => $pct
        ];

        if ($conLotes) {
            $row['lote_id'] = intval($i['lote_id'] ?? 0);
            if ($tipo === 'ingrediente' && $row['lote_id'] <= 0) {
                throw new Exception("Falta seleccionar el lote de un ingrediente.");
            }
        }

        $out[] = $row;
    }
    return $out;
}

/** Devuelve [almacen_sesion, rol_id] aplicando la regla de roles 1 y 3 = ven todo. */
function contextoAlmacen()
{
    $almacen = intval($_SESSION['almacen_id'] ?? 0);
    $rol_id = $_SESSION['rol_id'] ?? 2;

    if (isset($_SESSION['rol_id']) && ($_SESSION['rol_id'] == 1 || $_SESSION['rol_id'] == 3)) {
        $almacen = 0;
        $rol_id = 1;
    }
    return [$almacen, $rol_id];
}

// ============================================
// 💾 POST: GUARDAR TRANSMUTACIÓN (múltiples ingredientes / resultados)
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'guardar') {
    ob_clean();
    header('Content-Type: application/json');

    try {
        $almacen_id = intval($_POST['almacen_id'] ?? 0);
        if ($almacen_id <= 0) {
            throw new Exception("Error: Almacén no seleccionado.");
        }

        $mult = floatval($_POST['multiplicador'] ?? 1);

        $resultado = $transModel->registrarTransmutacionMultiple([
            'almacen_id' => $almacen_id,
            'receta_id' => intval($_POST['receta_id'] ?? 0),
            'multiplicador' => $mult > 0 ? $mult : 1,
            'observaciones' => trim($_POST['observaciones'] ?? ''),
            'usuario_id' => $usuario_id,
            'responsable' => $_SESSION['nombre'] ?? 'Usuario #' . $usuario_id,
            'items' => normalizarItems($_POST['items'] ?? '[]', true)
        ]);

        echo json_encode($resultado);

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// ============================================
// 🗑️ POST: ELIMINAR (REVERTIR) TRANSMUTACIÓN
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'eliminar') {
    ob_clean();
    header('Content-Type: application/json');

    try {
        $transmutacion_id = intval($_POST['id'] ?? $_POST['transmutacion_id'] ?? 0);

        if ($transmutacion_id <= 0) {
            throw new Exception("Error: ID de transmutación no válido.");
        }

        $resultado = $transModel->eliminarTransmutacion($transmutacion_id);
        echo json_encode($resultado);

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// ============================================
// 🔍 AJAX: LISTAR HISTORIAL CON FILTROS (Para DataTables / Fetch)
// ============================================
if ($action === 'listar') {
    ob_clean();
    header('Content-Type: application/json');

    try {
        $filtros = [
            'search' => $_GET['f_search'] ?? $_GET['search'] ?? '',
            'producto' => $_GET['f_producto'] ?? $_GET['producto'] ?? 0,
            'almacen' => $_GET['f_almacen'] ?? $_GET['almacen_id'] ?? 0,
            'rango' => $_GET['f_rango'] ?? $_GET['rango'] ?? 'todos',
            'inicio' => $_GET['f_inicio'] ?? $_GET['inicio'] ?? '',
            'fin' => $_GET['f_fin'] ?? $_GET['fin'] ?? ''
        ];

        [$id_almacen_usuario, $rol_id] = contextoAlmacen();

        $data = $transModel->listarTransmutaciones($filtros, $rol_id, $id_almacen_usuario);
        echo json_encode($data);

    } catch (Throwable $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// ============================================
// 🔍 AJAX: OBTENER LOTES
// ============================================
if ($action === 'obtenerLotes') {
    ob_clean();
    header('Content-Type: application/json');

    $producto_id = intval($_GET['producto_id'] ?? 0);
    $almacen_id = intval($_GET['almacen_id'] ?? 0);

    echo json_encode(
        ($producto_id > 0 && $almacen_id > 0)
        ? $mermasModel->getLotesPorProducto($almacen_id, $producto_id)
        : []
    );
    exit;
}

// ============================================
// 🔍 AJAX: DESTINOS COMPATIBLES (LEGADO: reglas 1 → 1)
// ============================================
if ($action === 'obtenerDestinosCompatibles') {
    ob_clean();
    header('Content-Type: application/json');

    $producto_id = intval($_GET['producto_id'] ?? 0);
    echo json_encode($producto_id > 0 ? $transModel->obtenerDestinosCompatibles($producto_id) : []);
    exit;
}

// ============================================
// 🍳 RECETAS: LISTAR POR ALMACÉN
// ============================================
if ($action === 'obtenerRecetas') {
    ob_clean();
    header('Content-Type: application/json');

    try {
        echo json_encode($transModel->obtenerRecetas(intval($_GET['almacen_id'] ?? 0)));
    } catch (Throwable $e) {
        echo json_encode([]);
    }
    exit;
}

// ============================================
// 🍳 RECETAS: OBTENER DETALLE DE UNA RECETA
// ============================================
if ($action === 'obtenerReceta') {
    ob_clean();
    header('Content-Type: application/json');

    try {
        echo json_encode($transModel->obtenerReceta(intval($_GET['id'] ?? 0)));
    } catch (Throwable $e) {
        echo json_encode(['items' => []]);
    }
    exit;
}

// ============================================
// 💾 POST: GUARDAR RECETA
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'guardarReceta') {
    ob_clean();
    header('Content-Type: application/json');

    try {
        $almacen_sesion = intval($_SESSION['almacen_id'] ?? 0);
        $almacen_id = ($almacen_sesion === 0) ? intval($_POST['almacen_id'] ?? 0) : $almacen_sesion;
        $nombre = trim($_POST['nombre'] ?? '');

        if ($almacen_id === 0) {
            throw new Exception("Almacén obligatorio.");
        }
        if ($nombre === '') {
            throw new Exception("El nombre de la receta es obligatorio.");
        }

        $items = normalizarItems($_POST['items'] ?? '[]', false);

        $hayIngredientes = !empty(array_filter($items, fn($i) => $i['tipo'] === 'ingrediente'));
        $hayResultados = !empty(array_filter($items, fn($i) => $i['tipo'] === 'resultado'));
        if (!$hayIngredientes || !$hayResultados) {
            throw new Exception("Agrega al menos un ingrediente y un producto obtenido.");
        }

        echo json_encode(
            $transModel->guardarReceta($almacen_id, $nombre, $usuario_id, $items, trim($_POST['notas'] ?? ''))
        );

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// ============================================
// 🗑️ POST: ELIMINAR RECETA (baja lógica)
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'eliminarReceta') {
    ob_clean();
    header('Content-Type: application/json');

    try {
        $id = intval($_POST['id'] ?? 0);
        if ($id <= 0) {
            throw new Exception("ID de receta no válido.");
        }

        $ok = $transModel->eliminarReceta($id);
        echo json_encode([
            'status' => $ok ? 'success' : 'error',
            'message' => $ok ? '✅ Receta eliminada' : 'No se pudo eliminar la receta'
        ]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// ============================================
// 💾 POST: GUARDAR EQUIVALENCIA (LEGADO 1 → 1)
// Se mantiene por compatibilidad con config_transmutaciones.
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'guardarEquivalencia') {
    ob_clean();
    header('Content-Type: application/json');

    try {
        $almacen_sesion = intval($_SESSION['almacen_id'] ?? 0);
        $almacen_id = ($almacen_sesion === 0) ? intval($_POST['almacen_id'] ?? 0) : $almacen_sesion;

        if ($almacen_id === 0) {
            throw new Exception("Almacén obligatorio.");
        }

        $p_origen = intval($_POST['p_origen'] ?? 0);
        $p_destino = intval($_POST['p_destino'] ?? 0);
        $factor = floatval($_POST['factor'] ?? 0);
        $notas = trim($_POST['notas'] ?? '');

        if ($p_origen <= 0 || $p_destino <= 0 || $factor <= 0) {
            throw new Exception("Datos de la regla incompletos.");
        }

        $transModel->agregarConfiguracion($almacen_id, $p_origen, $p_destino, $factor, $usuario_id, $notas);
        echo json_encode(['status' => 'success', 'message' => '✅ Regla guardada correctamente']);

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// ============================================
// 📄 VISTA PRINCIPAL
// ============================================
if ($action === 'index') {
    try {
        [$almacen_sesion, $rol_id] = contextoAlmacen();

        $almacenes = $almacenModel->getAlmacenes($almacen_sesion);
        $todosLosProductos = $productoModel->getProductos() ?: [];

        // Carga inicial (trae el historial con filtro por defecto 'todos')
        $filtrosIniciales = ['rango' => 'todos'];
        $historial = $transModel->listarTransmutaciones($filtrosIniciales, $rol_id, $almacen_sesion);

        $almacen_param = (int) ($_SESSION['almacen_id'] ?? 0);

        // Reglas legadas 1 → 1 (por si alguna vista aún las usa)
        $listaConversiones = $transModel->listarConfiguraciones($almacen_param);

        // Recetas (guía de equivalencias)
        $listaRecetas = $transModel->listarRecetas($almacen_param);

        include __DIR__ . '/../views/transmutacionesMasivo.php';
    } catch (Exception $e) {
        die("Error en el controlador: " . $e->getMessage());
    }
    exit;
}