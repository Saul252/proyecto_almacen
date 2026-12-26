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
