<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function mc_pagina_zonas_envio() {
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABM de Zonas GeoJSON</title>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Bootstrap CSS para mejores estilos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        #map {
            height: 70vh;
            width: 100%;
        }
        #panel-control {
            padding: 15px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        #features-list {
            max-height: 300px;
            overflow-y: auto;
        }
        .feature-item {
            cursor: pointer;
            padding: 8px;
            border-bottom: 1px solid #eee;
        }
        .feature-item:hover {
            background-color: #f0f0f0;
        }
        .active-feature {
            background-color: #d4edff;
        }
        .tool-button {
            margin-bottom: 5px;
        }

        .controlador_page_mc-zonas-envio #wpcontent{
            padding: 0 !important;
        }

        .controlador_page_mc-zonas-envio #wpfooter {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <h4 style="text-align: center;background: #3ebbd1;padding: 1%;color: #fff;">ABM de Zonas de Envíos</h4>
        <div id="panel-control" class="row g-3">
            <div class="col-md-3">
                <div class="input-group">
                    <input type="text" id="nombre-zona" class="form-control" placeholder="Nombre de la zona">
                    <button id="btn-guardar-nombre" class="btn btn-outline-primary"><i class="bi bi-floppy-fill"></i></button>
                </div>
            </div>
            <div class="col-md-7">
                <div class="btn-group">
                    <!-- <button id="btn-guardar-wp" class="btn btn-primary">Guardar en WordPress</button> -->

                    <button id="btn-dibujar" class="btn btn-primary tool-button">Dibujar Zona</button>
                    <button id="btn-editar" class="btn btn-warning tool-button" disabled><i class="bi bi-pencil-fill"></i></button>
                    <button id="btn-eliminar" class="btn btn-danger tool-button" disabled><i class="bi bi-trash-fill"></i></button>
                </div>
                <div class="btn-group ms-3">
                    <button id="btn-importar" class="btn btn-info tool-button">Importar</button>
                    <button id="btn-exportar" class="btn btn-success tool-button">Exportar</button>
                    <button id="btn-limpiar" class="btn btn-secondary tool-button">Limpiar Mapa</button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2" style="display: none;" id="sidebar">
                <div class="p-3">   
                    <h5>Zonas creadas</h5>
                    <div id="features-list"></div>
                </div>
            </div>
            <div class="col-md-10">
                <div id="map"></div>
            </div>
        </div>
    </div>

    <!-- Modal para exportar GeoJSON -->
    <div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">GeoJSON Exportado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <textarea id="geojson-output" class="form-control" rows="10" readonly></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button id="btn-copiar" type="button" class="btn btn-primary">Copiar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Leaflet.draw para dibujar formas -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://estudioazor.com.ar/tienda/wp-content/plugins/woo-tienda-pro/js/map-controller.js"></script>

</body>
</html>


    <?php
}
