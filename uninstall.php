<?php
/**
 * Desinstalador del plugin Woo Tienda Pro
 * Borra la tabla de zonas de envío al eliminar el plugin desde el panel.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit; // Seguridad: evita ejecución directa
}

// Acceso a la base de datos de WordPress
global $wpdb;

// Nombre completo de la tabla
$table_name = $wpdb->prefix . '_shipping_zones';

// Eliminar tabla si existe
$wpdb->query( "DROP TABLE IF EXISTS `$table_name`" );
?>