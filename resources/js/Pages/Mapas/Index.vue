<script>
export default {
    name: 'MapasVista',
};
</script>

<template>
  <AppLayout>
    <template #header>
      <h1 class="font-semibold text-xl text-gray-800 leading-tight">
        Mapa de naps y residencias
      </h1>
    </template>
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-2">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="bg-indigo-200 p-2 sm:p-4 rounded-lg shadow-md">
                <h1 class="text-xl sm:text-1xl font-bold mb-4">Leyenda naps</h1>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-1">
                    <!-- Repeat the following block for each item -->
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/pin-tuerca.png" alt="Nap proyectada">
                        <h3 class="ml-1 text-base sm:text-lg">Nap en proyección</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/location-sky-blue.png" alt="Nap menor a 8 puertos">
                        <h3 class="ml-1 text-base sm:text-lg">Nap tipo < 8 puertos</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/location-pin-default.png" alt="Nap de 8 puertos">
                        <h3 class="ml-1 text-base sm:text-lg">Nap tipo 8 puertos</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/location.png" alt="Nap de 16 puertos">
                        <h3 class="ml-1 text-base sm:text-lg">Nap tipo > 8 puertos</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/location-lleno.png" alt="Nap si puertos disponibles">
                        <h3 class="ml-1 text-base sm:text-lg">Nap sin puerto disponible</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/number-one.png" alt="Nap 1 puerto disponible">
                        <h3 class="ml-1 text-base sm:text-lg">Nap 1 puerto disponible</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/number-two.png" alt="Nap de 2 puertos disponibles">
                        <h3 class="ml-1 text-base sm:text-lg">Nap 2 puertos disponibles</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/number-three.png" alt="Nap 3 puertos disponibles ">
                        <h3 class="ml-1 text-base sm:text-lg">Nap 3 puertos disponibles</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/number-four.png" alt="Nap 4 puertos disponibles ">
                        <h3 class="ml-1 text-base sm:text-lg">Nap 4 puertos disponibles</h3>
                    </div>
                    <!-- End of repeating block -->
                </div>
                <hr class="my-1">
                <h1 class="text-xl sm:text-1xl font-bold mb-4">Leyenda residencias</h1>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-1">
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/pin-new.png" alt="Residencia nueva">
                        <h3 class="ml-1 text-base sm:text-lg">Residencia nueva</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/pin-active.png" alt="Residencia actíva">
                        <h3 class="ml-1 text-base sm:text-lg">Residencia actíva</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/pin-suspended.png" alt="Residencia suspendida">
                        <h3 class="ml-1 text-base sm:text-lg">Residencia suspendida</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/inactivo.png" alt="Residencia inactiva">
                        <h3 class="ml-1 text-base sm:text-lg">Residencia inactiva</h3>
                    </div>
                    <div class="flex items-center mb-1">
                        <img class="h-7 w-7" src="/storage/images/deudor.png" alt="Residencia inactiva">
                        <h3 class="ml-1 text-base sm:text-lg">Residencia con deuda</h3>
                    </div>
                </div>
                <div>
                    <InputLabel for="grupo-coordenadas" value="Par de coordenadas(latitud , longitud) GMS o decimal" />
                    <TextInput id="grupo-coordenadas" @input="parseCoordenadas"  type="text" class="mt-1 block w-full" />
                    <InputLabel for="latitud" value="Latitud"/>
                    <TextInput id="latitud" @input="e => parseCoordenadasDecimales(`${e.target.value}, ${document.getElementById('longitud').value}`)" autocomplete="latitud" class="mt-1 block w-full"/>
                    <InputLabel for="longitud"  value="Longitud" />
                    <TextInput id="longitud" @input="e => parseCoordenadasDecimales(`${document.getElementById('latitud').value}, ${e.target.value}`)" autocomplete="longitud" class="mt-1 block w-full"/>
                </div>
            </div>
            <div class="p-6 bg-white border-b border-gray-200">
              <div class="mt-4">
                <div id="map" style="height:70vh; width:100%; margin: auto;" class="h-full w-full flex items-center justify-center"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { onMounted } from 'vue';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import 'leaflet-gps';
import 'leaflet-providers';
import 'leaflet.smooth_marker_bouncing';
import 'leaflet-draw/dist/leaflet.draw.css';
import 'leaflet-draw';
import 'leaflet-easybutton';
import 'leaflet-easybutton/src/easy-button.css';
import InputLabel from '@/Components/InputLabel.vue'
import TextInput from '@/Components/TextInput.vue'
import * as turf from '@turf/turf';
const props = defineProps({ puntos: { type: Array, required: true }, casas: { type: Array, required: true } });
let map;
let marker;
let drawnItems;

/********* MARCADOR CASA ********   */
const parseCoordenadasGMS = (value) => {
    const regex = /(-?\d+)°(\d+)'(\d+(?:\.\d+)?)"[NS],?\s*(-?\d+)°(\d+)'(\d+(?:\.\d+)?)"[EW]/i;
    const match = value.match(regex);
    if (!match) return;
    // Latitud
    let lat = parseFloat(match[1]) + parseFloat(match[2]) / 60 + parseFloat(match[3]) / 3600;
    if (/S/i.test(value)) lat *= -1;
    // Longitud
    let lon = parseFloat(match[4]) + parseFloat(match[5]) / 60 + parseFloat(match[6]) / 3600;
    if (/W/i.test(value)) lon *= -1;
    setCoordinates(lat, lon);
};

const clearCoordinates = () => {
    const latInput = document.getElementById('latitud');
    const lonInput = document.getElementById('longitud');
    latInput.value = '';
    lonInput.value = '';
    if (marker) {
        map.removeLayer(marker);
        marker = null;
    }
};

const parseCoordenadasDecimales = (value) => {
    const coords = value.split(',').map(coord => parseFloat(coord.trim()));
    if (coords.length === 2 && !isNaN(coords[0]) && !isNaN(coords[1])) {
        setCoordinates(coords[0], coords[1]);
    } else {
        clearCoordinates();
    }
};

const centrarMapa = (lat, lon) => {
    if (map) {
        map.flyTo([lat, lon], 16, { animate: true, duration: 2.5 });
    }
};
const setCoordinates = (lat, lon) => {
    const latInput = document.getElementById('latitud');
    const lonInput = document.getElementById('longitud');
    latInput.value = lat.toFixed(12);
    lonInput.value = lon.toFixed(12);
    agregarPin(lat, lon);
    centrarMapa(lat, lon);
};

const parseCoordenadas = (e) => {
    const value = e.target.value.trim();
    if (!value) {
        clearCoordinates();
        return;
    }
    if (value.includes(',')) {
        parseCoordenadasDecimales(value);
    } else {
        parseCoordenadasGMS(value);
    }
};
const agregarPin = (lat, lon) => {
    if (marker) { map.removeLayer(marker); }
    const pinIcon = L.icon({ iconUrl: '/storage/images/pin-rojo.png',iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34] });
    marker = L.marker([lat, lon], { icon: pinIcon }).addTo(map);
};

onMounted(() => {
    // Crear el mapa
  map = L.map('map', { center: [-6.487727, -76.359855], zoom: 13, zoomControl: true, minZoom: 1.5 });
  // OpenStreetMap layer
  const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 24, maxNativeZoom: 18,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors' }).addTo(map);
  // Esri WorldImagery layer
  const esriWorldImageryLayer = L.tileLayer.provider('Esri.WorldImagery', { maxZoom: 24, maxNativeZoom: 17}).addTo(map);
  // Layer control
  const baseMaps = { "OpenStreetMap": osmLayer, "Esri WorldImagery": esriWorldImageryLayer };
  // Create layer groups for NAPs and residencias
  const napsLayer = L.layerGroup();
  const residenciasLayer = L.layerGroup();
  const residenciasDeudorInactivoLayer = L.layerGroup();
  // Iconos personalizados para NAPs
  const napIconDefault = L.icon({
    iconUrl: '/storage/images/location-pin-default.png',
    iconSize: [25, 41], // Ajusta el tamaño del icono según sea necesario
    iconAnchor: [12, 41], // Punto donde el icono se ancla en el mapa
    popupAnchor: [1, -34], // Punto donde aparece el popup
  });
  const napIconMin = L.icon({iconUrl: '/storage/images/location-sky-blue.png',iconSize: [25, 41], iconAnchor: [12, 41],popupAnchor: [1, -34]});
  const napIconMax = L.icon({iconUrl: '/storage/images/location.png', iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34]});
  const napIconFull = L.icon({iconUrl: '/storage/images/location-lleno.png', iconSize: [30, 41], iconAnchor: [12, 41],popupAnchor: [1, -34] });
  const napIconOne = L.icon({ iconUrl: '/storage/images/number-one.png',iconSize: [25, 41],iconAnchor: [12, 41],popupAnchor: [1, -34]});
  const napIconTwo = L.icon({iconUrl: '/storage/images/number-two.png', iconSize: [25, 41],iconAnchor: [12, 41],popupAnchor: [1, -34] });
  const napIconThree = L.icon({ iconUrl: '/storage/images/number-three.png',iconSize: [28, 41],iconAnchor: [12, 41],popupAnchor: [1, -34] });
  const napIconFour = L.icon({iconUrl: '/storage/images/number-four.png',iconSize: [25, 41],iconAnchor: [12, 41],popupAnchor: [1, -34]});
  const napIconProyectada = L.icon({iconUrl: '/storage/images/pin-tuerca.png',iconSize: [25, 41], iconAnchor: [12, 41],popupAnchor: [1, -34]});
    const animateMarkers = (codigo) => {
    const numberOfBounces = 7; // Número de rebotes deseados
    const checkLayerAndAnimate = (layer) => {
        if (map.hasLayer(layer)) {
        layer.eachLayer(marker => {
            if (marker.options.codigoNap === codigo) {
            marker.bounce(numberOfBounces);
            }
        });
        }
    };
  checkLayerAndAnimate(residenciasLayer);
  checkLayerAndAnimate(residenciasDeudorInactivoLayer);
};
    // Añadir marcadores de NAPs al grupo de capas de NAPs con la lógica condicional
  props.puntos.forEach(punto => {
    const popupContent = `
      <div>
        <p style="font-weight: bold; color: blue;">Zona ${punto.zona ? punto.zona.nombre : 'Sin asignar'}</p>
        <h3>NAP: ${punto.codigo}</h3>
        <p>N° puertos: ${punto.numero_puertos}</p>
        <p>N° Activos: ${punto.activos_count}</p>
        <p>Estado: ${punto.estado}</p>
        <p>Potencia: ${punto.potencia}</p>
        <p>Detalle: ${punto.detalle}</p>
      </div>`;
    let icon;
    const difference = punto.numero_puertos - punto.activos_count;


    if (punto.estado === 'PROYECTADA') {  icon = napIconProyectada;
    } else if (difference === 0) { icon = napIconFull;
    } else if (difference === 1) { icon = napIconOne;
    } else if (difference === 2) { icon = napIconTwo;
    } else if (difference === 3) { icon = napIconThree;
    } else if (difference === 4) { icon = napIconFour;
    } else {
      if (punto.numero_puertos < 8) { icon = napIconMin;
      } else if (punto.numero_puertos > 8) { icon = napIconMax;
      } else { icon = napIconDefault;}
    }
    const marker = L.marker([punto.latitud, punto.longitud], { title: punto.codigo, icon: icon , codigo: punto.codigo })
      .addTo(napsLayer)
      .bindPopup(popupContent);
    marker.on('dblclick', () => {
      animateMarkers(punto.codigo);
    });
  });
    // Iconos personalizados para residencias
    const residenciaIconNew = L.icon({
        iconUrl: '/storage/images/pin-new.png',
        iconSize: [20, 35], // Ajusta el tamaño del icono según sea necesario
        iconAnchor: [10,35], // Punto donde el icono se ancla en el mapa
        popupAnchor: [1, -30], // Punto donde aparece el popup
    });
    const residenciaIconActive = L.icon({
    iconUrl: '/storage/images/pin-active.png',iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34]});
    const residenciaIconSuspended = L.icon({
    iconUrl: '/storage/images/pin-suspended.png',iconSize: [25, 41],iconAnchor: [12, 41],popupAnchor: [1, -34],});
    const IconDeudor = L.icon({
    iconUrl: '/storage/images/deudor.png',iconSize: [25, 41], iconAnchor: [12, 41],popupAnchor: [1, -34] });
    const IconInactivo = L.icon({
    iconUrl: '/storage/images/inactivo.png',iconSize: [25, 41],iconAnchor: [12, 41], popupAnchor: [1, -34]});
    // Añadir marcadores de residencias al grupo de capas de residencias
  props.casas.forEach(casa => {
    let popupContent =
      `<div>
      <p> ${casa.direccion}</p>
      <p> ${casa.tipo}</p>`;
    casa.instalacions.forEach(instalacion => {
      popupContent +=
        `<p>🎫CID: ${instalacion.cid}</p>
        <p>▶️Estado: ${instalacion.estado_cliente}</p>
        <p> NAP: ${instalacion.nap.codigo}</p>
        <p>Observación: ${instalacion.observacion ? instalacion.observacion : 'Sin observaciones'}</p>`;
        ;
      // Selecciona el icono basado en el estado del cliente
      let icon;
      let targetLayer;
      switch (instalacion.estado_cliente) {
        case 'NUEVO':
          icon = residenciaIconNew;
          targetLayer = residenciasLayer;
          break;
        case 'ACTIVO':
          icon = residenciaIconActive;
          targetLayer = residenciasLayer;
          break;
        case 'SUSPENDIDO':
          icon = residenciaIconSuspended;
          targetLayer = residenciasLayer;
          break;
        case 'DEUDOR':
          icon = IconDeudor;
          targetLayer = residenciasDeudorInactivoLayer;
          break;
        case 'INACTIVO':
          icon = IconInactivo;
          targetLayer = residenciasDeudorInactivoLayer;
          break;
        default:
          // Si el estado no es uno de estos, puedes asignar un icono por defecto o simplemente omitirlo
          return;
      }
      // Agrega el marcador con el icono seleccionado al layer correspondiente
      const marker = L.marker([casa.latitud, casa.longitud], { title:instalacion.cid , icon, codigoNap: instalacion.nap.codigo }).addTo(targetLayer).bindPopup(popupContent);
    });
  });
  // Añadir control de capas
  const overlayMaps = {
    "NAPs": napsLayer,
    "Residencias(N,A,S)": residenciasLayer,
    "Deudores/Inactivos": residenciasDeudorInactivoLayer
  };
  L.control.layers(baseMaps, overlayMaps).addTo(map);
  // GPS control
  const gpsControl = new L.control.gps({ autoactivate: false, autocenter: true, title: 'GPS'});
  map.addControl(gpsControl);
  // polilineas
const drawnItems = new L.FeatureGroup();
  map.addLayer(drawnItems);
const drawControl = new L.Control.Draw({
    edit: { featureGroup: drawnItems },
    draw: {
      polyline: { shapeOptions: { color: '#f357a1', weight: 10 } },
      polygon: false,
      circle: false,
      rectangle: false,
      marker: false,
      circlemarker: false
    }
  });
  map.addControl(drawControl);
  map.on(L.Draw.Event.CREATED, function (event) {
    const layer = event.layer;
    drawnItems.addLayer(layer);
    layer.on('dblclick', function () {
      drawnItems.removeLayer(layer);
    });
    layer.on('click', function () {
      const latlngs = layer.getLatLngs();
      const line = turf.lineString(latlngs.map(latlng => [latlng.lng, latlng.lat]));
      const length = turf.length(line, { units: 'meters' });
      const popup = L.popup()
        .setLatLng(latlngs[Math.floor(latlngs.length / 2)])
        .setContent(`La longitud de la línea es: ${length.toFixed(2)} metros`)
        .openOn(map);
    });
  });
  map.on(L.Draw.Event.DRAWSTOP, function () {
    drawnItems.eachLayer(function (layer) {
      if (layer instanceof L.Polyline) {
        const latlngs = layer.getLatLngs();
        const line = turf.lineString(latlngs.map(latlng => [latlng.lng, latlng.lat]));
        const length = turf.length(line, { units: 'meters' });
        const popup = L.popup()
          .setLatLng(latlngs[Math.floor(latlngs.length / 2)])
          .setContent(`La longitud de la línea es: ${length.toFixed(2)} metros`)
          .openOn(map);
      }
    });
  });
  // Botón para borrar todas las polilíneas
  const clearAllButton = L.easyButton('fa-trash', function () {
    drawnItems.clearLayers();
  }, 'Eliminar todas las polilíneas');
  clearAllButton.addTo(map);
  map.on('dblclick', (e) => {
        const { lat, lng } = e.latlng;

        // Actualizar campos de coordenadas
        setCoordinates(lat, lng);

        // Crear marcador en la ubicación
        agregarPin(lat, lng);

        // Actualizar campo de entrada con formato decimal
        const coordenadasInput = document.getElementById('grupo-coordenadas');
        coordenadasInput.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
    });

});

</script>
