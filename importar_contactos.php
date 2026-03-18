<?php
// importar.php
require_once 'conexion.php';

// Abrimos el archivo CSV
$archivo_csv = 'data de tiendas.csv';

if (($handle = fopen($archivo_csv, "r")) !== FALSE) {
    
    // Saltamos la primera fila si tiene los títulos de las columnas (headers)
    fgetcsv($handle, 1000, ","); 
    
    // Preparamos la consulta SQL
    $sql = "INSERT INTO store (center, zone_id, name, service, address, city, manager, boss, email) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            manager = VALUES(manager), 
            boss = VALUES(boss), 
            email = VALUES(email)";
            
    $stmt = $conn->prepare($sql);
    
    $contador = 0;

    // Leemos fila por fila
    while (($fila = fgetcsv($handle, 1000, ",")) !== FALSE) {
        
        // Asignamos las columnas básicas que hay en el excel
        $center = isset($fila[0]) ? trim($fila[0]) : '';
        $zone_id = (isset($fila[1]) && trim($fila[1]) !== '') ? trim($fila[1]) : NULL;
        $name = isset($fila[2]) ? trim($fila[2]) : '';
        $service = isset($fila[3]) ? trim($fila[3]) : '';
        $address = isset($fila[4]) ? trim($fila[4]) : '';
        $city = isset($fila[5]) ? trim($fila[5]) : '';
        
        if (empty($center)) continue;
        // --- PROCESAR MANAGERS (Encargados) ---
        $managers_raw = isset($fila[6]) ? trim($fila[6]) : '';
        $managers_array = [];
        if (!empty($managers_raw)) {
            $personas = explode('/', $managers_raw); // Separar por "/"
            foreach ($personas as $persona) {
                $datos = explode('-', $persona); // Separar Nombre - Teléfono
                $managers_array[] = [
                    "nombre" => trim($datos[0] ?? ''),
                    "telefono" => trim($datos[1] ?? '')
                ];
            }
        }
        $managers_json = json_encode($managers_array, JSON_UNESCAPED_UNICODE);

        // --- PROCESAR BOSS (Jefes) ---
        $boss_raw = isset($fila[7]) ? trim($fila[7]) : '';
        $boss_array = [];
        if (!empty($boss_raw)) {
            $personas = explode('/', $boss_raw);
            foreach ($personas as $persona) {
                $datos = explode('-', $persona);
                $boss_array[] = [
                    "cargo" => "Jefe", // Le ponemos "Jefe" por defecto
                    "nombre" => trim($datos[0] ?? ''),
                    "telefono" => trim($datos[1] ?? '')
                ];
            }
        }
        $boss_json = json_encode($boss_array, JSON_UNESCAPED_UNICODE);

        // --- PROCESAR EMAILS (Buzones) ---
        $emails_raw = isset($fila[8]) ? trim($fila[8]) : '';
        $emails_array = [];
        if (!empty($emails_raw)) {
            $correos = explode(',', $emails_raw); // Separar por coma
            foreach ($correos as $correo) {
                $emails_array[] = trim($correo);
            }
        }
        $emails_json = json_encode($emails_array, JSON_UNESCAPED_UNICODE);

        // --- INSERTAR EN BASE DE DATOS ---
        try {
            $stmt->execute([
                $center, $zone_id, $name, $service, $address, $city, 
                $managers_json, $boss_json, $emails_json
            ]);
            $contador++;
        } catch(PDOException $e) {
            echo "Error en la tienda ID $id: " . $e->getMessage() . "<br>";
        }
    }
    
    fclose($handle);
    echo "<h2>¡Éxito! Se importaron/actualizaron $contador tiendas correctamente.</h2>";
    echo "<p>Ya puedes ir a tu Angular y recargar la página para ver los datos.</p>";

} else {
    echo "No se pudo abrir el archivo datos.csv. ¿Seguro que está en la misma carpeta?";
}
?>