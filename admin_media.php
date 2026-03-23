<?php
require_once 'conexion.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;
        if (!$id) throw new Exception("Se requiere el ID.");

        $stmt_get = $conn->prepare("SELECT url_archive FROM media WHERE id = ?");
        $stmt_get->execute([$id]);
        $file = $stmt_get->fetch(PDO::FETCH_ASSOC);

        if ($file) {
            $oldUrl = $file['url_archive'];

            if (strpos($oldUrl, 'uploads/') !== false) {
                $filename = basename($oldUrl);

                $uploadDir = '../../uploads/';
                $filePath = $uploadDir . $filename;

                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $sql = "DELETE FROM media WHERE id = ?";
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

        if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
            
            if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                $codigoError = $_FILES['file']['error'];
                $mensaje = "Error al subir. Código: $codigoError.";
                if ($codigoError == UPLOAD_ERR_INI_SIZE) $mensaje = "El archivo excede upload_max_filesize en php.ini.";
                throw new Exception($mensaje);
            }

            $uploadDir = __DIR__ . '/uploads/';

            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0777, true)) {
                    throw new Exception("No se pudo crear la carpeta 'uploads' en el servidor.");
                }
            }

            $fileName = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", basename($_FILES['file']['name']));
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
                $url_archive = $_ENV['API_URL'] . '/uploads/' . $fileName;
            } else {
                throw new Exception("Error interno al mover el archivo a la carpeta final.");
            }
        }

        if ($id && $id !== 'null' && $id !== '') { // Edit
            $stmt_get_old = $conn->prepare("SELECT url_archive FROM media WHERE id = ?");
            $stmt_get_old->execute([$id]);
            $oldFile = $stmt_get_old->fetch(PDO::FETCH_ASSOC);

            if ($oldFile) {
                $oldUrl = $oldFile['url_archive'] ?? '';
                
                if ($oldUrl !== '' && $oldUrl !== $url_archive && strpos($oldUrl, 'uploads/') !== false) {
                    $oldFileName = basename($oldUrl);
                    $oldFilePath = __DIR__ . '/uploads/' . $oldFileName;

                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
            }

            $sql = "UPDATE media SET title = ?, description = ?, file_type = ?, url_archive = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$title, $description, $file_type, $url_archive, $id]);
            echo json_encode(["status" => "success", "message" => "Recurso actualizado"]);

        } else { //CREATE
            $sql = "INSERT INTO media (title, description, file_type, url_archive) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$title, $description, $file_type, $url_archive]);
            echo json_encode(["status" => "success", "message" => "Recurso creado con éxito."]);
        }
    }

} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}