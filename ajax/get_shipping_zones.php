<?php
require_once dirname(__FILE__, 5) . '/wp-load.php'; // Ajusta la ruta si es necesario

global $wpdb;

// Nombre de la tabla (sin doble guión bajo)
$table_name = $wpdb->prefix . 'shipping_zones';

// Encabezados HTTP
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

try {
    // Consulta usando $wpdb (segura y nativa)
    $rows = $wpdb->get_results("SELECT geojson FROM $table_name WHERE id = 1");

    if (!empty($rows)) {
        // Construimos la colección GeoJSON
        $features = [];

        foreach ($rows as $row) {
            $geo = json_decode($row->geojson, true);
            if ($geo) {
                $features[] = $geo;
            }
        }

        echo json_encode([
            'type' => 'FeatureCollection',
            'features' => $features
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode([
            'type' => 'FeatureCollection',
            'features' => "No hay Zonas Guardadas"
        ]);
    }

    exit;

} catch (Exception $e) {
    echo json_encode([
        'error' => 'Error al obtener las zonas: ' . $e->getMessage()
    ]);
    exit;
}
