<?php
require_once 'conexion.php';

try {
    $query = "SELECT id, title, description, file_type, url_archive FROM media ORDER BY id DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $results = $stmt->fetchAll();

    echo json_encode(array(
        "status" => "success",
        "data" => $results
    ));

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array("status" => "error", "message" => $e->getMessage()));
}