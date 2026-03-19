<?php 
require_once 'conexion.php';

$inputjSON = file_get_contents('php://input');
$data = json_decode($inputjSON, TRUE);
$metodo = $_SERVER['REQUEST_METHOD'];

try {
    switch ($metodo) {
        case 'POST':
            $sql = "INSERT INTO template (brand, category, subcategory, title, content)
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $data['brand'] ?? '',
                $data['category'] ?? '',
                $data['subcategory'] ?? '',
                $data['title'] ?? '',
                $data['content'] ?? ''
            ]);

            echo json_encode(["status" => "success", "message" => "Plantilla creada correctamente", "id" => $conn->lastInsertId()]);
            break;
        

        case 'PUT':
            if (!isset($data['id'])) {
                throw new Exception("Se requiere el ID de la plantilla para actualizarla.");
            }

            $sql = "UPDATE template SET
                    brand = ?, category = ?, subcategory = ?, title = ?, content = ?
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $data['brand'] ?? '',
                $data['category'] ?? '',
                $data['subcategory'] ?? '',
                $data['title'] ?? '',
                $data['content'] ?? '',
                $data['id']
            ]);

            echo json_encode(["status" => "success", "message" => "Plantilla acutalizada correctamente."]);
            break;


        case 'DELETE':
            $id = $_GET['id'] ?? null;

            if (!$id) {
                throw new Exception("Se requiere el ID para eliminar la plantilla.");
            }

            $sql = "DELETE FROM template WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id]);

            echo json_encode(["status" => "success", "message" => "Plantilla eliminada correctamente"]);
            break;

        default:
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Método HTTP no permitido"]);
            break;
    }
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}