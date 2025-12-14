<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function mc_pagina_configuracion() {
    ?>
    <div class="wrap">
        <h1>Configuración del Controlador</h1>
        <p>Desde aquí podrás configurar los parámetros generales del plugin.</p>

        <form method="post" action="options.php">
            <?php
            settings_fields( 'mc_config_group' );
            do_settings_sections( 'mc_config_group' );
            ?>
            <table class="form-table">
                <tr>
                    <th scope="row">API Key</th>
                    <td>
                        <input type="text" name="mc_api_key" value="<?php echo esc_attr( get_option('mc_api_key') ); ?>" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Modo debug</th>
                    <td>
                        <label><input type="checkbox" name="mc_debug" value="1" <?php checked( get_option('mc_debug'), 1 ); ?>> Activar depuración</label>
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// Registrar opciones
add_action('admin_init', function() {
    register_setting('mc_config_group', 'mc_api_key');
    register_setting('mc_config_group', 'mc_debug');
});
