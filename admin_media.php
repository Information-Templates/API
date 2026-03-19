<?php
require_once 'conexion.php';

$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, TRUE);
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;
        if (!$id) throw new Exception("Se requiere el ID.");


        $sql = "DELETE FROM medi WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
        echo json_encode(["status" => "success", "message" => "Recurso Eliminado"]);
        exit;
    }

    if ($method === 'POST') {
        $id = $_POST['id'] ?? null;
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $file_type = $_POST['file_type'] ?? '';
        $url_archive = $_POST['url_archive'] ?? '';

        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/';

            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $fileName = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", basename($_FILES['file']['name']));
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
                $url_archive = 'http://localhost:8000/' . $targetPath;
            } else {
                throw new Exception("Error al mover el archivo subido.");
            }
        }

        if ($id && $id !== 'null' && $id !== '') {
            $sql = "UPDATE media SET title = ?, description = ?, file_type = ?, url_archive = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$title, $description, $file_type, $url_archive, $id]);
            echo json_encode(["status" => "success", "message" => "Recurso actualizado"]);
        } else {
            $sql = "INSERT INTO media (title, description, file_type, url_archive) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$title, $description, $file_type, $url_archive]);
            echo json_encode(["status" => "success", "message" => "Recurso creado con exito."]);
        }
    }

} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}