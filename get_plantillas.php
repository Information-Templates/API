<?php
require_once 'conexion.php';

try {
    $query = "SELECT id, brand, category, subcategory, title, content
            FROM template
            ORDER BY brand ASC, category ASC, subcategory ASC";

    $stmt = $conn->prepare($query);
    $stmt->execute();
    $resultados = $stmt->fetchAll();

    echo json_encode(array(
        "status" => "success",
        "data" => $resultados
    ));

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array("status" => "error", "message" => $e->getMessage()));
}
?>