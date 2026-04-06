<?php
header('Content-Type: application/json');
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    switch ($method) {
        case 'GET':
            if ($action === 'list') {
                // Obtener todos los productos
                $result = $conn->query("SELECT * FROM productos ORDER BY id DESC");
                $productos = [];
                while ($row = $result->fetch_assoc()) {
                    $productos[] = $row;
                }
                echo json_encode(['success' => true, 'data' => $productos]);
            } elseif ($action === 'get' && isset($_GET['id'])) {
                // Obtener un producto por id
                $id = intval($_GET['id']);
                $stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                $producto = $result->fetch_assoc();
                if ($producto) {
                    echo json_encode(['success' => true, 'data' => $producto]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
                }
                $stmt->close();
            }
            break;

        case 'POST':
            if ($action === 'add') {
                // Agregar producto
                $data = json_decode(file_get_contents('php://input'), true);
                $nombre = $data['nombre'];
                $categoria = $data['categoria'];
                $cantidad = intval($data['cantidad']);
                $precio = floatval($data['precio']);
                $fecha_registro = date('Y-m-d H:i:s');

                $stmt = $conn->prepare("INSERT INTO productos (nombre, categoria, cantidad, precio, fecha_registro) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("ssidd", $nombre, $categoria, $cantidad, $precio, $fecha_registro);
                if ($stmt->execute()) {
                    $id = $stmt->insert_id;
                    echo json_encode(['success' => true, 'message' => 'Producto agregado correctamente', 'id' => $id]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al agregar producto']);
                }
                $stmt->close();
            }
            break;

        case 'PUT':
            if ($action === 'edit') {
                // Editar producto
                $data = json_decode(file_get_contents('php://input'), true);
                $id = intval($data['id']);
                $nombre = $data['nombre'];
                $categoria = $data['categoria'];
                $cantidad = intval($data['cantidad']);
                $precio = floatval($data['precio']);

                $stmt = $conn->prepare("UPDATE productos SET nombre=?, categoria=?, cantidad=?, precio=? WHERE id=?");
                $stmt->bind_param("ssidi", $nombre, $categoria, $cantidad, $precio, $id);
                if ($stmt->execute()) {
                    echo json_encode(['success' => true, 'message' => 'Producto actualizado correctamente']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al actualizar producto']);
                }
                $stmt->close();
            }
            break;

        case 'DELETE':
            if ($action === 'delete' && isset($_GET['id'])) {
                $id = intval($_GET['id']);
                $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
                $stmt->bind_param("i", $id);
                if ($stmt->execute()) {
                    echo json_encode(['success' => true, 'message' => 'Producto eliminado correctamente']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al eliminar producto']);
                }
                $stmt->close();
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>