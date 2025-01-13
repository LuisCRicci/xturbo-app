<script>
export default { name: 'MapComponent'};
</script>
<template>
    <div class="mt-4">
      <div :id="mapId" style="height: 450px; width: 100%; margin: auto;" class="h-screen w-full flex items-center justify-center"></div>
    </div>
  </template>
  <script setup>
  import { ref, watch, onMounted } from 'vue';
  import L from 'leaflet';
  import 'leaflet/dist/leaflet.css';
  import 'leaflet-gps';
  import 'leaflet-providers';
  const props = defineProps({
    mapId: String,
    initialLat: { type: [String, Number], required: true },
    initialLng: { type: [String, Number], required: true },
    latModel: String,
    lngModel: String
  });
  const emit = defineEmits(['update:latModel', 'update:lngModel', 'update-coordinates']);
  const map = ref(null);
  const marker = ref(null);
  const isValidLatLng = (lat, lng) => {
    return (
        !isNaN(lat) && lat >= -90 && lat <= 90 &&
        !isNaN(lng) && lng >= -180 && lng <= 180
    );
};
  const createMarker = (lat, lng) => {
  if (!isValidLatLng(lat, lng)) return;
  if (marker.value) {
    marker.value.setLatLng([lat, lng]); // Actualizar marcador existente
  } else {
    marker.value = L.marker([lat, lng], { draggable: true }).addTo(map.value);
    // Manejar el evento de arrastrar
    marker.value.on('dragend', (e) => {
      const { lat, lng } = e.target.getLatLng();
      emit('update:latModel', lat.toString());
      emit('update:lngModel', lng.toString());
      emit('update-coordinates', lat, lng);
    });
  }
  // Emitir las coordenadas actuales
  emit('update:latModel', lat.toString());
  emit('update:lngModel', lng.toString());
  emit('update-coordinates', lat, lng);
  // Centrar el mapa en el marcador
  map.value.setView([lat, lng], map.value.getZoom());
};
  onMounted(() => {
    if (!map.value) {
      map.value = L.map(props.mapId, { center: [props.initialLat, props.initialLng],  zoomControl: true, zoom: 13, minZoom: 2,maxZoom: 24, });
    }
    const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 24, maxNativeZoom: 18,attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',}).addTo(map.value);
                //,crs: L.CRS.EPSG3857
    const esriLayer = L.tileLayer.provider('Esri.WorldImagery', { maxZoom: 24, maxNativeZoom: 17 }).addTo(map.value);
    const baseMaps = { "OpenStreetMap": osmLayer, "Esri WorldImagery": esriLayer };
    L.control.layers(baseMaps).addTo(map.value);
    const gpsControl = new L.control.gps({ autoactivate: false, autocenter: true, title: 'GPS' });
    map.value.addControl(gpsControl);
    // Crear marcador inicial si hay coordenadas válidas
    if (isValidLatLng(props.latModel, props.lngModel)) {
      createMarker(parseFloat(props.latModel), parseFloat(props.lngModel));
    }
    // Doble clic para añadir o mover el marcador
    map.value.on('dblclick', (event) => {
      const latlng = event.latlng;
      createMarker(latlng.lat, latlng.lng);
    });
    map.value.on('zoomend', () => {
    if (map.value && marker.value) {
        const latlng = marker.value.getLatLng();
        const currentZoom = map.value.getZoom();
        // Ajustar el zoom si excede el máximo permitido
        const maxZoomAllowed = map.value.options.maxZoom || 24;
        const maxNativeZoom = layer?.options?.maxNativeZoom || 17;
        const adjustedZoom = Math.min(currentZoom, maxZoomAllowed, maxNativeZoom);
        // Ajustar el zoom al valor máximo permitido y actualizar la vista
        if (currentZoom !== adjustedZoom) {
        map.value.setZoom(adjustedZoom);
        }
        // Asegurarse de que el marcador esté centrado después de ajustar el zoom
        if (isValidLatLng(latlng.lat, latlng.lng)) {
        map.value.setView(latlng, adjustedZoom);
        }
    }
    });
    map.value.on('baselayerchange', (event) => {
        const layer = event.layer;
        if (layer && layer.options) { map.value.options.maxNativeZoom = layer.options.maxNativeZoom || 17; }
        map.value.options.maxZoom = 24;
        if (marker.value) {
            const latlng = marker.value.getLatLng();
            if (isValidLatLng(latlng.lat, latlng.lng)) { map.value.setView(latlng, map.value.getZoom()); }
        }
        // Ajustar zoom según la capa activa
        map.value.on('zoomend', () => {
            const currentZoom = map.value.getZoom();
            const maxNativeZoom = layer.options.maxNativeZoom || (layer === osmLayer ? 18 : 17);
            if (currentZoom > maxNativeZoom) { map.value.setZoom(maxNativeZoom); }
            if (marker.value) { const latlng = marker.value.getLatLng(); map.value.setView(latlng, map.value.getZoom()); }
        });
    });
    watch(
        () => [props.latModel, props.lngModel],
        ([newLat, newLng]) => {
            if (isValidLatLng(newLat, newLng)) { createMarker(parseFloat(newLat), parseFloat(newLng)); }
        }
    );

});
  </script>
  <style scoped>
  #map {
    width: 100%;
    height: 400px;
  }
  </style>
