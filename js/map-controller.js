// Variables globales
let map;
let drawnItems = new L.FeatureGroup();
localStorage.setItem("drawnItems", JSON.stringify(drawnItems));
let features = [];
let drawControl;
let lastDrawnPolygon = null;
let editFeature = null;
let firstZone = [];
// Inicializar el mapa
let stop = false;
function initMap() {
    if (stop) {
        $("#panel-control").html("hola");
        return true;
    }
    console.log(location.href);
    console.log(location.pathname);
    // Crear mapa centrado en Argentina por defecto
    map = L.map('map').setView([-34.6037, -58.3816], 12); // Buenos Aires
    
    // Añadir capa base
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    
    // Añadir capa para los elementos dibujados
    drawnItems.addTo(map);
    
    // Configurar controles de dibujo
    initializeDrawControls();
    
    // Manejar eventos del mapa
    setupMapEvents();
    
    // Actualizar lista de features
    updateFeaturesList();
    
    // Mostrar/ocultar sidebar cuando se dibuja
    updateSidebarVisibility();
	$.ajax({
		url: geturl() + "/wp-content/plugins/woo-tienda-pro/ajax/get_shipping_zones.php",
		method: 'GET',
		dataType: 'json',
		success: function(data) {
		    
		    if (data.features.length > 0) {
		        features = JSON.parse(data.features[0]);
			    // Cargar features guardados al inicio
			    //if (features.length > 0) {
			        features.forEach(feature => {
			            const layer = L.geoJSON(feature).getLayers()[0];
			            if (layer) {
			                layer.feature = feature;
			                drawnItems.addLayer(layer);
			            }
			        });
			        updateFeaturesList();
			        updateSidebarVisibility();
					setWiewFirstzone({"lat":features[0].geometry.coordinates[0][0][0], "lng": features[0].geometry.coordinates[0][0][1]});
			    //}
		    }
		},
		error: function() {
		    console.error('Error al recuperar zonas desde WordPress');
		}
	});
}

// Configurar controles de dibujo
function initializeDrawControls() {
    drawControl = new L.Control.Draw({
        draw: {
            polygon: {
                allowIntersection: false,
                drawError: {
                    color: '#b00b00',
                    message: 'No se permiten polígonos que se intersectan'
                },
                shapeOptions: {
                    color: '#3388ff',
                    fillOpacity: 0.3
                }
            },
            polyline: false,
            rectangle: false,
            circle: false,
            marker: false,
            circlemarker: false
        },
        edit: false
    });
    
    map.addControl(drawControl);
}

// Configurar eventos del mapa
function setupMapEvents() {
    map.on('draw:created', function(e) {
        const layer = e.layer;
        lastDrawnPolygon = layer;
        
        // Guardar el polígono dibujado
        drawnItems.addLayer(layer);
        
        // Crear nueva feature GeoJSON
        const feature = {
            type: 'Feature',
            properties: {
                name: 'Nueva zona sin nombre',
                id: Date.now().toString()
            },
            geometry: layer.toGeoJSON().geometry
        };
        
        // Guardar referencia al feature en la capa
        layer.feature = feature;
        features.push(feature);
        
        // Actualizar lista y guardar en localStorage
        updateFeaturesList();
        //saveShipingZonesShop(features);
        
        // Mostrar sidebar
        updateSidebarVisibility();
        
        // Seleccionar automáticamente la nueva zona
        selectFeature(feature);
        
        // Habilitar botones
        document.getElementById('btn-editar').disabled = false;
        document.getElementById('btn-eliminar').disabled = false;
    });
    
    map.on('draw:drawstart', function() {
        // Desactivar edición si estaba activa
        if (editFeature) {
            L.DomEvent.stop(e);
        }
    });
    
    // Manejar clic en el mapa (para deseleccionar)
    map.on('click', function() {
        if (editFeature) {
            deselectFeature();
        }
    });
}

// Actualizar la lista de features
function updateFeaturesList() {
    const list = document.getElementById('features-list');
    list.innerHTML = '';
    
    features.forEach(feature => {
        const item = document.createElement('div');
        item.className = 'feature-item';
        item.textContent = feature.properties.name || 'Zona sin nombre';
        item.dataset.id = feature.properties.id;
        
        item.addEventListener('click', function() {
            selectFeature(feature);
        });
        
        list.appendChild(item);
        //saveShipingZonesShop(features);
    }); 
}

// Seleccionar un feature
function selectFeature(feature) {
    // Desactivar feature anterior si existe
    if (editFeature) {
        deselectFeature();
    }
    
    // Encontrar y resaltar el layer correspondiente
    drawnItems.eachLayer(layer => {
        if (layer.feature && layer.feature.properties.id === feature.properties.id) {
            layer.setStyle({
                color: '#3ebbd1',
                weight: 3,
                title: "hola",
                fillOpacity: 0.5
            });
            
            // Guardar referencia al feature seleccionado
            editFeature = {
                feature: feature,
                layer: layer
            };
            
            // Desactivar dibujo
            map.removeControl(drawControl);
            
            // Llevar al frente
            layer.bringToFront();
            
            // Centrar el mapa en la feature
            map.fitBounds(layer.getBounds());
            
            // Actualizar nombre en el input
            document.getElementById('nombre-zona').value = feature.properties.name || '';
            
            // Resaltar en la lista
            document.querySelectorAll('.feature-item').forEach(item => {
                item.classList.remove('active-feature');
                if (item.dataset.id === feature.properties.id) {
                    item.classList.add('active-feature');
                }
            });
            
            // Habilitar botones
            document.getElementById('btn-editar').disabled = false;
            document.getElementById('btn-eliminar').disabled = false;
            
            // Cambiar texto del botón de edición
            document.getElementById('btn-editar').textContent = 'Terminar Edición';
        }
    });
}

// Deseleccionar feature actual
function deselectFeature() {
    if (editFeature) {
        // Restaurar estilo original
        editFeature.layer.setStyle({
            color: '#3ebbd1',
            weight: 2,
            fillOpacity: 0.3
        });
        
        // Habilitar controles de dibujo
        map.addControl(drawControl);
        
        // Resetear referencia
        editFeature = null;
        
        // Cambiar texto del botón de edición
        document.getElementById('btn-editar').textContent = 'Editar';
    }
}

// Actualizar visibilidad del sidebar
function updateSidebarVisibility() {
    const sidebar = document.getElementById('sidebar');
    sidebar.style.display = features.length > 0 ? 'block' : 'none';
}

// Exportar a GeoJSON
function exportToGeoJSON() {
    const featureCollection = {
        type: 'FeatureCollection',
        features: features
    };
    
    const geojsonString = JSON.stringify(featureCollection, null, 2);
    document.getElementById('geojson-output').value = geojsonString;
    
    // Mostrar modal con el resultado
    const modal = new bootstrap.Modal(document.getElementById('exportModal'));
    modal.show();
}

// Función para importar GeoJSON
function importGeoJSON() {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = '.geojson,.json';
    
    input.onchange = e => {
        const file = e.target.files[0];
        const reader = new FileReader();
        
        reader.onload = event => {
            try {
                const geojson = JSON.parse(event.target.result);
                
                if (!geojson || geojson.type !== 'FeatureCollection' || !Array.isArray(geojson.features)) {
                    throw new Error('Formato GeoJSON inválido');
                }
                
                // Limpiar mapa actual
                drawnItems.clearLayers();
                features = [];
                
                // Procesar cada feature
                geojson.features.forEach(feature => {
                    const layer = L.geoJSON(feature).getLayers()[0];
                    if (layer) {
                        // Asignar ID si no existe
                        if (!feature.properties.id) {
                            feature.properties.id = Date.now().toString();
                        }
                        // Guardar referencia al feature
                        layer.feature = feature;
                        // Añadir al mapa y al array
                        drawnItems.addLayer(layer);
                        features.push(feature);
                    }
                });
                
                // Actualizar UI
                updateFeaturesList();
                updateSidebarVisibility();
                
                if (features.length > 0) {
                    // Centrar en todas las features
                    map.fitBounds(drawnItems.getBounds());
                }
                
                alert(`Se importaron ${geojson.features.length} zonas correctamente`);
                updateFeaturesList()
            } catch (error) {
                alert('Error al importar el archivo: ' + error.message);
            }
        };
        
        reader.readAsText(file);
    };
    
    input.click();
}
$( document ).ready(function() {
    initMap();
    set_btns();
});
// Eventos de los botones
function set_btns() {

    // Botón Importar
    document.getElementById('btn-importar').addEventListener('click', importGeoJSON);
    
    // Botón Dibujar
    document.getElementById('btn-dibujar').addEventListener('click', function() {
        if (editFeature) {
            deselectFeature();
        }
    });
    
    // Botón Editar
    document.getElementById('btn-editar').addEventListener('click', function() {
        const btn = document.getElementById('btn-editar');
        
        //if (!editFeature) {
            // Debería seleccionar un feature primero
            //alert('Selecciona una zona de la lista para editar');
        //} else {
            if (btn.textContent === 'Editar') {
                // Entrar en modo edición
                editFeature.layer.editing.enable();
                btn.textContent = 'Terminar Edición';
            } else {
                // Salir de modo edición
                editFeature.layer.editing.disable();
                btn.textContent = 'Editar';
                
                // Actualizar geometría del feature
                const geoJSON = editFeature.layer.toGeoJSON();
                editFeature.feature.geometry = geoJSON.geometry;
                
                // Actualizar lista y guardar cambios
                updateFeaturesList();
                saveShipingZonesShop(features);
       
                for (var i = 0; i < features.length; i++) {
                    setShipingZonesShop(features[i].properties.name);
                }
            }
        //}
    });
    
    // Botón Eliminar
    document.getElementById('btn-eliminar').addEventListener('click', function() {
        if (editFeature) {
            if (confirm('¿Estás seguro de que quieres eliminar esta zona?')) {
                // Eliminar de la lista de features
                features = features.filter(f => f.properties.id !== editFeature.feature.properties.id);
                
                // Eliminar del mapa
                drawnItems.removeLayer(editFeature.layer);

                // Resetear selección
                editFeature = null;
                
                // Actualizar lista
                updateFeaturesList();
                updateSidebarVisibility();
                
                // Deshabilitar botones
                document.getElementById('btn-editar').disabled = true;
                document.getElementById('btn-eliminar').disabled = true;
                
                // Limpiar input y actualizar storage
                document.getElementById('nombre-zona').value = '';
               // console.log(features)
                
                saveShipingZonesShop(JSON.stringify(features));
       
            }
        }
    });
    
    // Botón Exportar
    document.getElementById('btn-exportar').addEventListener('click', exportToGeoJSON);
    
    // Botón Limpiar
    document.getElementById('btn-limpiar').addEventListener('click', function() {
        if (confirm('¿Estás seguro de que quieres limpiar el mapa? Se perderán todas las zonas.')) {
            // Limpiar features
            features = [];
            
            // Limpiar mapa
            drawnItems.clearLayers();
            
            // Resetear selección
            editFeature = null;
            
            // Actualizar lista y sidebar
            updateFeaturesList();
            updateSidebarVisibility();
            
            // Deshabilitar botones
            document.getElementById('btn-editar').disabled = true;
            document.getElementById('btn-eliminar').disabled = true;
            
            // Limpiar input y localStorage
            saveShipingZonesShop([])
            document.getElementById('nombre-zona').value = '';
   
        }
    });
    
    // Botón Guardar Nombre
    document.getElementById('btn-guardar-nombre').addEventListener('click', function() {
        if (editFeature) {
            const nuevoNombre = document.getElementById('nombre-zona').value.trim();
            
            if (nuevoNombre) {
                editFeature.feature.properties.name = nuevoNombre;
                updateFeaturesList();
       
                saveShipingZonesShop(JSON.stringify(features))
            } else {
                alert('Por favor ingresa un nombre válido');
            }
        } else {
            alert('Selecciona una zona para asignarle un nombre');
        }
    });
    // document.getElementById('btn-guardar-wp').addEventListener('click', function() {
    //     updateFeaturesList()
    //     saveShipingZonesShop(JSON.stringify(features))
    // });


    // Botón Copiar en el modal
    document.getElementById('btn-copiar').addEventListener('click', function() {
        const textarea = document.getElementById('geojson-output');
        textarea.select();
        document.execCommand('copy');
        
        // Mostrar feedback
        const originalText = this.textContent;
        this.textContent = '¡Copiado!';
        setTimeout(() => {
            this.textContent = originalText;
        }, 2000);
    });
};

function setShipingZonesShop(zone_name){
    console.log(zone_name)
    $.ajax({
        url: geturl() + "/wp-content/plugins/woo-tienda-pro/ajax/create_shiping_zones_shop.php",
        method: "GET",
        data: {zone_name: zone_name},
        success: function(json) {
            // Manejar la respuesta exitosa

        },
        error: function(xhr, status, error) {
            // Manejar errores
            $("#resultado").html("Error al obtener los datos: " + error);
        }
    });
}
function setWiewFirstzone(firstZone){
	console.log(firstZone.lat,firstZone.lng)
	map.setView([firstZone.lng, firstZone.lat], 14);
}
function saveShipingZonesShop(geoJSON){
    $.ajax({
        url: geturl() + "/wp-content/plugins/woo-tienda-pro/ajax/save_shipping_zones.php",
        method: "POST",
        data: {geojson: JSON.stringify(geoJSON)},
        success: function(json) {
            // Manejar la respuesta exitosa
            alert("Zonas Guardadas Correctamente.")
        },
        error: function(xhr, status, error) {
            // Manejar errores
            $("#resultado").html("Error al obtener los datos: " + error);
        }
    });
}
function geturl(){
    // Obtener la URL completa (por ejemplo: https://www.midominio.com/tienda/productos)
    var urlCompleta = window.location.origin + window.location.pathname;

    // Dividimos por '/' y tomamos solo la raíz del sitio
    var urlRaiz = window.location.origin;

    // Si tu sitio está en un subdirectorio (por ejemplo /tienda), lo agregamos
    var pathName = window.location.pathname.split('/')[1]; // obtiene el primer directorio después del dominio
    if (pathName !== '') {
        urlRaiz += '/' + pathName;
    }

    return urlRaiz;
}
