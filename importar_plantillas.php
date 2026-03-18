<?php 
require_once 'conexion.php';

$data = 'data_plantillas.csv';

if (($handle = fopen($data, "r")) != FALSE) {
    fgetcsv($handle, 1000, ",");

    $sql = "INSERT INTO template (brand, category, subcategory, title, content)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $contador = 0;

    while (($fila = fgetcsv($handle, 1000, ",")) !== FALSE) {
        $brand = isset($fila[0]) ? trim($fila[0]) : '';
        $category = isset($fila[1]) ? trim($fila[1]) : '';
        $subcategory = isset($fila[2]) ? trim($fila[2]) : '';
        $title = isset($fila[3]) ? trim($fila[3]) : '';
        $content = isset($fila[4]) ? trim($fila[4]) : '';

        if (empty($brand) && empty($title)) continue;

        try {
            $stmt->execute([
                $brand, $category, $subcategory, $title, $content
            ]);
            $contador++;
        } catch(PDOException $e) {
            echo "Error al insertar la plantilla '$title': " . $e->getMessage() . "<br>";
        }
    }

    fclose($handle);
    echo "<h2>¡Éxito! Se importaron $contador plantillas correctamente a la base de datos.</h2>";

} else {
    echo "No se pudo abrir el archivo $archivo_csv. Asegúrate de haberlo guardado";
}