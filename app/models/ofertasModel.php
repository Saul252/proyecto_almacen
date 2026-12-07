<?php
class OfertaModel
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    // Listar todas las ofertas
    public function listar()
    {
        $sql = "SELECT o.id, o.producto_id, o.descuento, o.cantidad, p.nombre AS producto, p.unidad_medida as um,p.unidad_reporte as ur,p.factor_conversion as factor
        FROM ofertas o
                LEFT JOIN productos p ON p.id = o.producto_id
                ORDER BY o.id DESC";
        $res = $this->db->query($sql);
        $items = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $items[] = $row;
            }
        }
        return $items;
    }

    // Buscar ofertas por término (ID, producto_id o nombre de producto)
    public function buscar($termino)
    {
        $termino = trim($termino);
        if ($termino === '') {
            return $this->listar();
        }

        $like = "%{$termino}%";
        $stmt = $this->db->prepare("
            SELECT o.id, o.producto_id, o.descuento, o.cantidad, p.nombre AS producto
            FROM ofertas o
            LEFT JOIN productos p ON p.id = o.producto_id
            WHERE CAST(o.id AS CHAR) LIKE ?
               OR CAST(o.producto_id AS CHAR) LIKE ?
               OR p.nombre LIKE ?
            ORDER BY o.id DESC
        ");
        $stmt->bind_param("sss", $like, $like, $like);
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
        $stmt = $this->db->prepare("SELECT id, producto_id, descuento, cantidad FROM ofertas WHERE id = ?");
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
    public function guardar($producto_id, $descuento = 0, $cantidad = 0)
    {
        $producto_id = intval($producto_id);
        $descuento = floatval($descuento);
        $cantidad = floatval($cantidad);

        $stmt = $this->db->prepare("INSERT INTO ofertas (producto_id, descuento, cantidad) VALUES (?, ?, ?)");
        $stmt->bind_param("idd", $producto_id, $descuento, $cantidad);
        if ($stmt->execute()) {
            return $this->db->insert_id;
        }
        return false;
    }

    // Actualizar oferta
    public function actualizar($id, $producto_id, $descuento = 0, $cantidad = 0)
    {
        $id = intval($id);
        $producto_id = intval($producto_id);
        $descuento = floatval($descuento);
        $cantidad = floatval($cantidad);

        $stmt = $this->db->prepare("UPDATE ofertas SET producto_id = ?, descuento = ?, cantidad = ? WHERE id = ?");
        $stmt->bind_param("iddi", $producto_id, $descuento, $cantidad, $id);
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