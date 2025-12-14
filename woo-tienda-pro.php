<?php
/*
Plugin Name: woo-tienda-pro
Description: Ejemplo funcional de integración entre jQuery y AJAX en WordPress.
Version: 1.0
Author: Ramiro P
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // seguridad
}

/**
 * Definir rutas y cargar archivos
 */
define( 'MC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * 🔸 ACTIVACIÓN DEL PLUGIN: Crear tabla personalizada
 */
register_activation_hook( __FILE__, 'set_table_shipping_zones' );

function set_table_shipping_zones() {
    global $wpdb;
    $tabla = $wpdb->prefix . '_shipping_zones';
    $charset_collate = $wpdb->get_charset_collate();

    $sql_c = "CREATE TABLE IF NOT EXISTS $tabla (
        id int(99) NOT NULL AUTO_INCREMENT,
        geojson text NULL,
        PRIMARY KEY  (id)
    ) $charset_collate";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql_c );


    $sql_i = "INSERT INTO `$tabla` (`id`, `geojson`) VALUES (NULL, 'null')";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql_i );

}

// Incluir el controlador AJAX (si existe)
add_action( 'plugins_loaded', function() {
    $file = MC_PLUGIN_DIR . 'includes/controlador-ajax.php';
    if ( file_exists( $file ) ) {
        include_once $file;
    }
});

/**
 * Encolar scripts frontend
 */



add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_script(
        'mc-controlador-js',
        MC_PLUGIN_URL . 'js/controlador.js',
        [ 'jquery' ],
        '1.0',
        true
    );

    wp_localize_script( 'mc-controlador-js', 'miControlador', [
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'mi_controlador_nonce' ),
    ] );
});

add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_script(
        'map-controller-js',
        MC_PLUGIN_URL . 'js/map-controller.js',
        [ 'jquery' ], // depende de jQuery también
        '1.0',
        true
    );

    wp_localize_script( 'map-controller-js', 'mapController', [
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'mi_controlador_secundario_nonce' ),
    ] );
});


/**
 * 🔹 Ejemplo de limpieza de datos
 * Acá podés borrar opciones, meta, tablas personalizadas, etc.
 */

// 1. Borrar opciones guardadas (si las hubiera)
delete_option( 'mi_controlador_opcion' );
delete_option( 'mi_controlador_settings' );

// 2. Borrar meta de usuario (si creaste alguna)
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE '_mi_controlador_%'" );

// 3. Borrar meta de posts (si fuera necesario)
$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '_mi_controlador_%'" );

// 4. Si hubieras creado tablas personalizadas
/*
$tabla = $wpdb->prefix . 'mi_controlador_log';
$wpdb->query( "DROP TABLE IF EXISTS $tabla" );
*/

// 🔸 Listo: al eliminar el plugin, se limpian sus rastros

/**
 * Menú de configuración en el panel de administración
 */
add_action( 'admin_menu', 'mc_agregar_menu_admin' );

function mc_agregar_menu_admin() {

    // 🔹 Ícono personalizado (puede ser dashicon o base64 SVG)
    $icono_store = 'data:image/svg+xml;base64,' . base64_encode('
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#2271b1">
            <path xmlns="http://www.w3.org/2000/svg" d="M19.148 2.971A2.008 2.008 0 0 0 17.434 2H6.566c-.698 0-1.355.372-1.714.971L2.143 7.485A.995.995 0 0 0 2 8a3.97 3.97 0 0 0 1 2.618V19c0 1.103.897 2 2 2h14c1.103 0 2-.897 2-2v-8.382A3.97 3.97 0 0 0 22 8a.995.995 0 0 0-.143-.515l-2.709-4.514zm.836 5.28A2.003 2.003 0 0 1 18 10c-1.103 0-2-.897-2-2 0-.068-.025-.128-.039-.192l.02-.004L15.22 4h2.214l2.55 4.251zM10.819 4h2.361l.813 4.065C13.958 9.137 13.08 10 12 10s-1.958-.863-1.993-1.935L10.819 4zM6.566 4H8.78l-.76 3.804.02.004C8.025 7.872 8 7.932 8 8c0 1.103-.897 2-2 2a2.003 2.003 0 0 1-1.984-1.749L6.566 4zM10 19v-3h4v3h-4zm6 0v-3c0-1.103-.897-2-2-2h-4c-1.103 0-2 .897-2 2v3H5v-7.142c.321.083.652.142 1 .142a3.99 3.99 0 0 0 3-1.357c.733.832 1.807 1.357 3 1.357s2.267-.525 3-1.357A3.99 3.99 0 0 0 18 12c.348 0 .679-.059 1-.142V19h-3z"/>
        </svg>
    ');

    // 🔹 Agregar menú principal
    add_menu_page(
        'woo-tienda-pro',                // Título de la página
        'woo-tienda-pro',                // Título del menú
        'manage_options',             // Capacidad requerida
        'mc-configuracion',           // Slug
        'mc_pagina_configuracion',    // Función callback
        $icono_store,                // Ícono personalizado (SVG)
        56                            // Posición en el menú (opcional)
    );

    // 🔹 Submenú: Zonas de Envío
    add_submenu_page(
        'mc-configuracion',           // Slug del menú padre
        'Zonas de Envío',             // Título de la página
        'Zonas de Envío',             // Texto en el submenú
        'manage_options',             // Capacidad
        'mc-zonas-envio',             // Slug
        'mc_pagina_zonas_envio'       // Callback
    );
}

/**
 * Página principal del plugin
 */
function wtp_pagina_configuracion() {
    echo '<div class="wrap"><h1>Configuración de Woo Tienda Pro</h1><p>Bienvenido al panel de configuración.</p></div>';
}

/**
 * Página "Zonas de Envío"
 */
function wtp_pagina_zonas_envio() {
    $archivo = WTP_PLUGIN_DIR . 'zonas.html';
    if ( file_exists( $archivo ) ) {
        // Cargar contenido del HTML
        echo '<div class="wrap">';
        include $archivo;
        echo '</div>';
    } else {
        echo '<div class="error"><p><strong>Error:</strong> No se encontró el archivo <code>zonas.html</code>.</p></div>';
    }
}

// Incluir las páginas del panel admin
require_once MC_PLUGIN_DIR . 'includes/admin/pagina-configuracion.php';
require_once MC_PLUGIN_DIR . 'includes/admin/pagina-zonas-envio.php';
