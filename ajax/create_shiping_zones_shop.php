<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/comedor/wp-load.php');

$zone_name = $_GET['zone_name'];

crear_zona_envio_personalizada($zone_name);

function crear_zona_envio_personalizada($zone_name) {
    // Evitamos crearla más de una vez
    $exists = false;

    $zones = WC_Shipping_Zones::get_zones();
    foreach ($zones as $zone) {
        if ($zone['zone_name'] === $zone_name) {
            $exists = true;
            break;
        }
    }

    if (!$exists) {
        // Crear zona
        $zone = new WC_Shipping_Zone();
        $zone->set_zone_name($zone_name);
        $zone->set_zone_order(1);
        $zone_id = $zone->save();

        // Definir regiones de la zona (ej: Argentina - AR)
        $zone->add_location('AR', 'country'); // cambia el código de país si querés
        $zone->add_location('AR-S', 'state'); // Santa Fe
        $zone->add_location('Rosario', 'city'); // Rosario
		$zone->add_location('2000', 'postcode'); // CP Rosario


        // Agregar método de envío (ej: tarifa plana)
        $zone->add_shipping_method($zone_name);

        // Si querés, también podés agregar envío gratis o retiro local
        // $zone->add_shipping_method('free_shipping');
        // $zone->add_shipping_method('local_pickup');
    }
}
