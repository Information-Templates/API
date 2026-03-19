<?php
require_once 'conexion.php';

//Leer los datos JSON que Angular nos envia
$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, TRUE); //Convertir a arreglo de PHP

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'POST':
            $sql = "INSERT INTO store (center, zone_id, name, service, address, city, manager, boss, email)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);

            $manager_json = json_encode($data['manager'] ?? [], JSON_UNESCAPED_UNICODE);
            $boss_json = json_encode($data['boss'] ?? [], JSON_UNESCAPED_UNICODE);
            $email_json = json_encode($data['email'] ?? [], JSON_UNESCAPED_UNICODE);

            $stmt->execute([
                $data['center'] ?? '',
                $data['zone_id'] ?? NULL,
                $data['name'] ?? '',
                $data['service'] ?? '',
                $data['address'] ?? '',
                $data['city'] ?? '',
                $manager_json,
                $boss_json,
                $email_json
            ]);

            echo json_encode(["status" => "success", "message" => "Tienda creada correctamente", "id" => $conn->lastInsertId()]);
            break;

        case 'PUT':
            if (!isset($data['id'])) {
                throw new Exception("Se requiere el ID de la tienda para actualizar.");
            }

            $sql = "UPDATE store SET
                    center = ?, zone_id = ?, name = ?, service = ?, address = ?, city = ?, manager = ?, boss = ?, email = ?
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);

            $manager_json = json_encode($data['manager'] ?? [], JSON_UNESCAPED_UNICODE);
            $boss_json = json_encode($data['boss'] ?? [], JSON_UNESCAPED_UNICODE);
            $email_json = json_encode($data['email'] ?? [], JSON_UNESCAPED_UNICODE);

            $stmt->execute([
                $data['center'] ?? '',
                $data['zone_id'] ?? NULL,
                $data['name'] ?? '',
                $data['service'] ?? '',
                $data['address'] ?? '',
                $data['city'] ?? '',
                $manager_json,
                $boss_json,
                $email_json,
                $data['id']
            ]);

            echo json_encode(["status" => "success", "message" => "Tienda actualizada correctamente"]);
            break;

        case 'DELETE':
            $id = $_GET['id'] ?? null;

            if (!$id) {
                throw new Exception("Se requiere el ID para eliminar la tienda.");
            }

            $sql = "DELETE FROM store WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id]);

            echo json_encode(["status" => "success", "message" => "Tienda eliminada correctamente"]);
            break;

        default:
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Metodo HTPP no permitido"]);
            break;
    }
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e -> getMessage()]);
}