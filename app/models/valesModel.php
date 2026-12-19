<?php
class ValesModel
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    // =====================================================
    // ALMACÉN ACTUAL (desde sesión, por defecto 1)
    // =====================================================
    private function obtenerAlmacenId(): int
    {

        $almacenId = intval($_SESSION['almacen_id'] ?? 0);
        return $almacenId > 0 ? $almacenId : 1;
    }

    // =====================================================
    // LISTAR CON FILTROS
    // =====================================================
    public function listarVales($filtros = [])
    {
        $sql = "SELECT * FROM vales WHERE 1";
        $params = [];
        $types = "";

        if (!empty($filtros['estado'])) {
            $sql .= " AND estado = ?";
            $params[] = $filtros['estado'];
            $types .= "s";
        }
        if (!empty($filtros['codigo'])) {
            $sql .= " AND codigo_cupon LIKE ?";
            $params[] = '%' . $filtros['codigo'] . '%';
            $types .= "s";
        }
        if (!empty($filtros['fecha_inicio'])) {
            $sql .= " AND DATE(fecha_creacion) >= ?";
            $params[] = $filtros['fecha_inicio'];
            $types .= "s";
        }
        if (!empty($filtros['fecha_fin'])) {
            $sql .= " AND DATE(fecha_creacion) <= ?";
            $params[] = $filtros['fecha_fin'];
            $types .= "s";
        }
        if (!empty($filtros['cliente_id'])) {
            $sql .= " AND cliente_id = ?";
            $params[] = intval($filtros['cliente_id']);
            $types .= "i";
        }
        if (!empty($filtros['usado_por'])) {
            $sql .= " AND usado_por = ?";
            $params[] = intval($filtros['usado_por']);
            $types .= "i";
        }
        if (!empty($filtros['almacen_id'])) {
            $sql .= " AND almacen_id = ?";
            $params[] = intval($filtros['almacen_id']);
            $types .= "i";
        }

        $sql .= " ORDER BY fecha_creacion DESC";

        $stmt = $this->db->prepare($sql);
        if (!$stmt)
            throw new Exception($this->db->error);
        if (!empty($params))
            $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // =====================================================
    // OBTENER UNO POR ID
    // =====================================================
    public function obtenerVale($id)
    {
        $sql = "SELECT * FROM vales WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        if (!$stmt)
            return null;
        $id = intval($id);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // =====================================================
    // OBTENER POR CÓDIGO (para validación / redención)
    // =====================================================
    public function obtenerValePorCodigo($codigo)
    {
        $codigo = trim($codigo);
        $almacenId = isset($_SESSION['almacen_id']) ? (int) $_SESSION['almacen_id'] : 0;

        if ($almacenId === 0) {
            $sql = "SELECT * FROM vales WHERE codigo_cupon = ? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            if (!$stmt) {
                return null;
            }
            $stmt->bind_param("s", $codigo);
        } else {
            $sql = "SELECT * FROM vales WHERE codigo_cupon = ? AND almacen_id = ? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            if (!$stmt) {
                return null;
            }
            $stmt->bind_param("si", $codigo, $almacenId);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // =====================================================
    // CREAR
    // =====================================================
    public function crearVale($data)
    {
        try {
            $codigo = strtoupper(trim($data['codigo_cupon'] ?? ''));
            $monto = floatval($data['monto'] ?? 0);
            $fecha_expiracion = !empty($data['fecha_expiracion']) ? $data['fecha_expiracion'] : null;
            $observaciones = $data['observaciones'] ?? '';
            $estado = $data['estado'] ?? 'activo';

            // Cliente al que se asocia el vale
            $cliente_id = !empty($data['cliente_id']) ? intval($data['cliente_id']) : null;

            // Almacén desde la sesión (1 por defecto si es 0 o no existe)
            $almacen_id = $data['almacen_id'] ?? intval($_SESSION['almacen_id'] ?? 0);

            if ($codigo === '')
                throw new Exception("El código del cupón es obligatorio.");
            if ($monto <= 0)
                throw new Exception("El monto debe ser mayor a 0.");
            if (!in_array($estado, ['activo', 'inactivo'], true))
                $estado = 'activo';

            if ($cliente_id !== null && $cliente_id <= 0)
                $cliente_id = null;

            // Verificar duplicado
            $chk = $this->obtenerValePorCodigo($codigo);
            if ($chk)
                throw new Exception("Ya existe un vale con ese código.");

            $sql = "INSERT INTO vales (codigo_cupon, monto, fecha_expiracion, estado, observaciones, cliente_id, almacen_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            if (!$stmt)
                throw new Exception("Error al preparar: " . $this->db->error);

            // s d s s s i i  (cliente_id admite NULL)
            $stmt->bind_param("sdsssii", $codigo, $monto, $fecha_expiracion, $estado, $observaciones, $cliente_id, $almacen_id);
            if (!$stmt->execute())
                throw new Exception("Error al guardar: " . $stmt->error);

            return ['success' => true, 'id' => $stmt->insert_id, 'message' => 'Vale creado correctamente.'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // =====================================================
    // ACTUALIZAR (solo mientras no haya sido usado)
    // =====================================================
    public function actualizarVale($data)
    {
        try {
            $id = intval($data['id'] ?? 0);
            if ($id <= 0)
                throw new Exception("ID inválido.");

            $vale = $this->obtenerVale($id);
            if (!$vale)
                throw new Exception("El vale no existe.");
            if ($vale['estado'] === 'usado')
                throw new Exception("Un vale ya utilizado no se puede editar.");

            $codigo = strtoupper(trim($data['codigo_cupon'] ?? ''));
            $monto = floatval($data['monto'] ?? 0);
            $fecha_expiracion = !empty($data['fecha_expiracion']) ? $data['fecha_expiracion'] : null;
            $observaciones = $data['observaciones'] ?? '';
            $estado = $data['estado'] ?? $vale['estado'];

            if ($codigo === '')
                throw new Exception("El código es obligatorio.");
            if ($monto <= 0)
                throw new Exception("El monto debe ser mayor a 0.");
            if (!in_array($estado, ['activo', 'inactivo'], true))
                $estado = $vale['estado'];

            // Verificar que el nuevo código no choque con otro vale
            $otro = $this->obtenerValePorCodigo($codigo);
            if ($otro && (int) $otro['id'] !== $id)
                throw new Exception("El código ya está en uso por otro vale.");

            // No se modifica almacen_id: se conserva el almacén de origen
            $sql = "UPDATE vales SET codigo_cupon = ?, monto = ?, fecha_expiracion = ?, estado = ?, observaciones = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            if (!$stmt)
                throw new Exception("Error al preparar: " . $this->db->error);

            $stmt->bind_param("sdsssi", $codigo, $monto, $fecha_expiracion, $estado, $observaciones, $id);
            if (!$stmt->execute())
                throw new Exception("Error al actualizar: " . $stmt->error);

            return ['success' => true, 'message' => 'Vale actualizado correctamente.'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // =====================================================
    // MARCAR COMO USADO
    // =====================================================
    public function marcarValeUsado(array $data): array
    {
        try {
            $id = intval($data['id'] ?? 0);
            if ($id <= 0) {
                throw new Exception("ID inválido.");
            }

            $usadoPor = intval($data['usado_por'] ?? 0);
            if ($usadoPor <= 0) {
                throw new Exception("ID de usuario inválido.");
            }

            $vale = $this->obtenerVale($id);
            if (!$vale) {
                throw new Exception("El vale no existe.");
            }

            if ($vale['estado'] === 'usado') {
                throw new Exception("El vale ya está marcado como usado.");
            }

            if ($vale['estado'] !== 'activo') {
                throw new Exception("Solo se pueden marcar como usados los vales activos.");
            }

            $fechaActual = date('Y-m-d H:i:s');

            $sql = "UPDATE vales SET estado = 'usado',  usado_por = ?, updated_at = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error al preparar: " . $this->db->error);
            }

            $stmt->bind_param("isi", $usadoPor, $fechaActual, $id);
            if (!$stmt->execute()) {
                throw new Exception("Error al actualizar el estado: " . $stmt->error);
            }

            return ['success' => true, 'message' => 'Vale marcado como usado correctamente.'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // =====================================================
    // ELIMINAR (solo si no ha sido usado)
    // =====================================================
    public function eliminarVale($id)
    {
        try {
            $id = intval($id);
            if ($id <= 0)
                throw new Exception("ID inválido.");

            $vale = $this->obtenerVale($id);
            if (!$vale)
                throw new Exception("El vale no existe.");
            if ($vale['estado'] === 'usado') {
                throw new Exception("No se puede eliminar un vale ya utilizado. Puede marcarlo como inactivo.");
            }

            $sql = "DELETE FROM vales WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            if (!$stmt)
                throw new Exception("Error al preparar: " . $this->db->error);
            $stmt->bind_param("i", $id);
            if (!$stmt->execute())
                throw new Exception("Error al eliminar: " . $stmt->error);

            return ['success' => true, 'message' => 'Vale eliminado correctamente.'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // =====================================================
    // VALIDAR CÓDIGO (para UI antes de aplicar)
    // =====================================================
    public function validarVale($codigo)
    {
        $vale = $this->obtenerValePorCodigo($codigo);
        if (!$vale)
            return ['success' => false, 'message' => 'Cupón inválido.'];
        if ($vale['estado'] === 'usado')
            return ['success' => false, 'message' => 'Este cupón ya fue utilizado.'];
        if ($vale['estado'] === 'inactivo')
            return ['success' => false, 'message' => 'Cupón deshabilitado.'];
        if (!empty($vale['fecha_expiracion']) && strtotime($vale['fecha_expiracion']) < time()) {
            return ['success' => false, 'message' => 'Cupón expirado.'];
        }
        return ['success' => true, 'vale' => $vale];
    }

    // =====================================================
    // REDIMIR (UPDATE condicional atómico: evita doble uso)
    // =====================================================
    public function redimirVale($codigo, $usuario_id, $venta_id = null, $cliente_id = null)
    {
        try {
            $codigo = strtoupper(trim($codigo));
            if ($codigo === '')
                throw new Exception("Código vacío.");
            $usuario_id = intval($usuario_id);
            if ($usuario_id <= 0)
                throw new Exception("Usuario inválido.");
            $venta_id = ($venta_id !== null && $venta_id !== '') ? intval($venta_id) : null;
            $cliente_id = ($cliente_id !== null && $cliente_id !== '') ? intval($cliente_id) : null;

            $sql = "UPDATE vales
                    SET estado = 'usado', usado_en = NOW(), usado_por = ?, venta_id = ?, cliente_id = ?
                    WHERE codigo_cupon = ?
                      AND estado = 'activo'
                      AND (fecha_expiracion IS NULL OR fecha_expiracion >= NOW())";

            $stmt = $this->db->prepare($sql);
            if (!$stmt)
                throw new Exception("Error al preparar: " . $this->db->error);

            $stmt->bind_param("iiis", $usuario_id, $venta_id, $cliente_id, $codigo);
            if (!$stmt->execute())
                throw new Exception("Error al redimir: " . $stmt->error);

            // Si no afectó filas: no existe, ya se usó, está inactivo o expiró
            if ($stmt->affected_rows === 0) {
                throw new Exception("El vale no existe, ya fue usado, está inactivo o expiró.");
            }

            return ['success' => true, 'message' => 'Vale redimido correctamente.'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // =====================================================
    // GENERAR CÓDIGO ÚNICO (opcional, para crear cupones)
    // =====================================================
    public function generarCodigoUnico($prefijo = 'VALE')
    {
        do {
            $codigo = $prefijo . '-' . strtoupper(bin2hex(random_bytes(4))); // ej. VALE-A1B2C3D4
            $existe = $this->obtenerValePorCodigo($codigo);
        } while ($existe);
        return $codigo;
    }
}