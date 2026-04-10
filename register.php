<?php

require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    $data = json_decode(file_get_contents("php://input"));

    // Validar que los datos existan
    if (!isset($data->firstname) || !isset($data->lastname) || !isset($data->role) || !isset($data->email) || !isset($data->password)) {
        throw new Exception("Por favor, llena todos los campos requeridos.");
    }

    $firstname = trim($data->firstname);
    $lastname = trim($data->lastname);
    $email = trim($data->email);
    $role = $data->role;
    $password = $data->password;
    $employeed_code = null;
    if (isset($data->employeed_code) && trim($data->employeed_code) !== '') {
        $employeed_code = trim($data->employeed_code);
    }

    // 1. Verificar si el correo ya existe
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt_check->execute([$email]);
    
    if ($stmt_check->rowCount() > 0) {
        throw new Exception("Este correo electrónico ya está registrado.");
    }

    // 2. Encriptar la contraseña (¡Nunca guardar en texto plano!)
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // 3. Insertar el nuevo usuario
    $sql = "INSERT INTO users (firstname, lastname, role, employeed_code, email, password) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$firstname, $lastname, $role, $employeed_code, $email, $hashed_password]);

    echo json_encode(["status" => "success", "message" => "Usuario registrado correctamente."]);

} catch (Exception $e) {
    http_response_code(400); // Bad Request
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>