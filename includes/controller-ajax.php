<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Registrar acciones AJAX
add_action( 'wp_ajax_procesar_retiro', 'mc_procesar_retiro' );
add_action( 'wp_ajax_nopriv_procesar_retiro', 'mc_procesar_retiro' );

function mc_procesar_retiro() {
    check_ajax_referer( 'mi_controlador_nonce', 'nonce' );

    $monto = isset( $_POST['monto'] ) ? floatval( $_POST['monto'] ) : 0;

    if ( $monto <= 0 ) {
        wp_send_json_error( 'Monto inválido.' );
    }

    // Lógica del retiro (ejemplo)
    $respuesta = [
        'mensaje'   => 'Retiro procesado correctamente 💸',
        'monto'     => $monto,
        'timestamp' => current_time( 'mysql' ),
    ];

    wp_send_json_success( $respuesta );
}
