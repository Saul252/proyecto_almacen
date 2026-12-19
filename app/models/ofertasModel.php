<?php
class OfertaModel
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    // Listar todas las ofertas
    // Listar ofertas (opcionalmente filtradas por almacén)
    public function listar($almacen_id = null)
    {
        $sql = "SELECT o.id, o.producto_id, o.almacen_id, o.descuento, o.cantidad,
                   p.nombre AS producto, p.unidad_medida AS um,
                   p.unidad_reporte AS ur, p.factor_conversion AS factor
            FROM ofertas o
            LEFT JOIN productos p ON p.id = o.producto_id";

        $items = [];

        if (!empty($almacen_id)) {
            $almacen_id = intval($almacen_id);
            $stmt = $this->db->prepare($sql . " WHERE o.almacen_id = ? ORDER BY o.id DESC");
            $stmt->bind_param("i", $almacen_id);
            $stmt->execute();
            $res = $stmt->get_result();
        } else {
            $res = $this->db->query($sql . " ORDER BY o.id DESC");
        }

        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $items[] = $row;
            }
        }
        return $items;
    }

    // Buscar ofertas por término (ID, producto_id, almacen_id o nombre), con filtro opcional de almacén
    public function buscar($termino, $almacen_id = null)
    {
        $termino = trim($termino);
        if ($termino === '') {
            return $this->listar($almacen_id);
        }

        $like = "%{$termino}%";
        $sql = "
        SELECT o.id, o.producto_id, o.almacen_id, o.descuento, o.cantidad,
               p.nombre AS producto, p.unidad_medida AS um,
               p.unidad_reporte AS ur, p.factor_conversion AS factor
        FROM ofertas o
        LEFT JOIN productos p ON p.id = o.producto_id
        WHERE (CAST(o.id AS CHAR) LIKE ?
           OR CAST(o.producto_id AS CHAR) LIKE ?
           OR CAST(o.almacen_id AS CHAR) LIKE ?
           OR p.nombre LIKE ?)";

        if (!empty($almacen_id)) {
            $almacen_id = intval($almacen_id);
            $stmt = $this->db->prepare($sql . " AND o.almacen_id = ? ORDER BY o.id DESC");
            $stmt->bind_param("ssssi", $like, $like, $like, $like, $almacen_id);
        } else {
            $stmt = $this->db->prepare($sql . " ORDER BY o.id DESC");
            $stmt->bind_param("ssss", $like, $like, $like, $like);
        }

        $stmt->execute();
        $res = $stmt->get_result();

        $items = [];
        while ($row = $res->fetch_assoc()) {
            $items[] = $row;
        }
        return $items;
    }
    // Obtener una oferta por ID
    public function obtenerPorId($id)
    {
        $id = intval($id);
        $stmt = $this->db->prepare("SELECT id, producto_id, almacen_id, descuento, cantidad FROM ofertas WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Verificar si ya existe una oferta para un producto (excluyendo un ID al editar)
    public function existePorProducto($producto_id, $excluirId = null)
    {
        $producto_id = intval($producto_id);
        if ($excluirId !== null) {
            $excluirId = intval($excluirId);
            $stmt = $this->db->prepare("SELECT id FROM ofertas WHERE producto_id = ? AND id != ? LIMIT 1");
            $stmt->bind_param("ii", $producto_id, $excluirId);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM ofertas WHERE producto_id = ? LIMIT 1");
            $stmt->bind_param("i", $producto_id);
        }
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // Crear oferta
    public function guardar($producto_id, $descuento = 0, $cantidad = 0, $almacen_id = 1)
    {
        $producto_id = intval($producto_id);
        $descuento = floatval($descuento);
        $cantidad = floatval($cantidad);
        $almacen_id = intval($almacen_id) > 0 ? intval($almacen_id) : 1;

        $stmt = $this->db->prepare("INSERT INTO ofertas (producto_id, almacen_id, descuento, cantidad) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iidd", $producto_id, $almacen_id, $descuento, $cantidad);
        if ($stmt->execute()) {
            return $this->db->insert_id;
        }
        return false;
    }

    // Actualizar oferta
    public function actualizar($id, $producto_id, $descuento = 0, $cantidad = 0, $almacen_id = 1)
    {
        $id = intval($id);
        $producto_id = intval($producto_id);
        $descuento = floatval($descuento);
        $cantidad = floatval($cantidad);
        $almacen_id = intval($almacen_id) > 0 ? intval($almacen_id) : 1;

        $stmt = $this->db->prepare("UPDATE ofertas SET producto_id = ?, almacen_id = ?, descuento = ?, cantidad = ? WHERE id = ?");
        $stmt->bind_param("iiddi", $producto_id, $almacen_id, $descuento, $cantidad, $id);
        return $stmt->execute();
    }

    // Eliminar oferta
    public function eliminar($id)
    {
        $id = intval($id);
        $stmt = $this->db->prepare("DELETE FROM ofertas WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}