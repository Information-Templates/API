<?php 
require_once 'conexion.php';

try {
    $query = "SELECT 
                s.id, 
                s.zone_id,
                s.center, 
                s.name, 
                s.service, 
                s.address, 
                s.city, 
                s.manager , 
                s.boss, 
                s.email,
                z.area_code,
                z.phone,
                z.coordinator 
            FROM store s LEFT JOIN zone z ON s.zone_id = z.id 
            ORDER BY z.area_code ASC, s.name ASC";

    $stmt = $conn->prepare($query);
    $stmt->execute();

    $resultados = $stmt->fetchAll();

    foreach ($resultados as &$fila) {
        $fila['manager'] = $fila['manager'] ? json_decode($fila['manager']) : [];
        $fila['boss'] = $fila['boss'] ? json_decode($fila['boss']) : [];
        $fila['email'] = $fila['email'] ? json_decode($fila['email']) : [];
    }

    echo json_encode(array(
        "status" => "success",
        "data" => $resultados
    ));
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array(
        "status" => "error",
        "message" => "Error al obtener contactos: " . $e->getMessage()
    ));
}