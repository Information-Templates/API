<?php
require_once 'conexion.php';

use Firebase\JWT\JWT;

$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, TRUE);
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $user = $data['user'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($user) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Usuario y Contraseña requeridos."]);
        exit;
    }

    try {
        $sql = "SELECT id, firstname, user, password FROM admin WHERE user = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            $secret_key = $_ENV['JWT_SECRET'];

            $issuedAt = time();
            $expirationTime = $issuedAt + (2 * 60 * 60);

            $payload = [
                'iat' => $issuedAt,
                'exp' => $expirationTime,
                'iss' => $_ENV['API_URL'],
                'data' => [
                    'id' => $admin['id'],
                    'user' => $admin['user']
                ]
            ];

            $jwt = JWT::encode($payload, $secret_key, 'HS256');

            echo json_encode([
                "status" => "success",
                "token" => $jwt,
                "firstname" => $admin['firstname']
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Credenciales incorrectas."]);
        }
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Error del servidor: ", $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Método no permitido."]);
}