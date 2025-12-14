<?php
/**
 * Archivo: save-zonas.php
 * Guarda o actualiza el GeoJSON de zonas de envío en la base de datos de WordPress
 */

require_once dirname(__FILE__, 5) . '/wp-load.php'; // carga el entorno WP

global $wpdb;
$table_name = $wpdb->prefix . 'shipping_zones';

// Headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Verificar método HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido']);
    exit;
}

// Verificar si se envió el parámetro geojson
if (empty($_POST['geojson'])) {
    echo json_encode(['status' => 'error', 'message' => 'No se recibió el GeoJSON']);
    exit;
}

// Limpiar y validar el contenido
$geojson = stripslashes($_POST['geojson']);
$data = json_decode($geojson, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['status' => 'error', 'message' => 'Formato JSON inválido']);
    exit;
}

try {
    // Si la tabla no existe, la creamos automáticamente
    $wpdb->query("
        CREATE TABLE IF NOT EXISTS $table_name (
            id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            geojson LONGTEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) DEFAULT CHARSET=utf8mb4;
    ");

    // Si ya hay registro, actualiza. Si no, inserta.
    $exists = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE id = 1");

    if ($exists) {
        $updated = $wpdb->update(
            $table_name,
            ['geojson' => $geojson],
            ['id' => 1],
            ['%s'],
            ['%d']
        );
    } else {
        $updated = $wpdb->insert(
            $table_name,
            ['id' => 1, 'geojson' => $geojson],
            ['%d', '%s']
        );
    }

    if ($updated !== false) {
        echo json_encode(['status' => 'success', 'message' => 'Zonas guardadas correctamente']);
    } else {
        echo json_encode(['status' => 'warning', 'message' => 'Sin cambios (ya estaba actualizado)']);
    }

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error al guardar: ' . $e->getMessage()
    ]);
}
