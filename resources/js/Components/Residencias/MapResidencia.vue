<script>
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet-gps';
import 'leaflet-providers';
import 'leaflet';

export default {
  name: 'MapResidencia',
  props: {
    latModel: {  type: Number, required: true },
    lngModel: {  type: Number, required: true}
  },

  emits: ['update:latModel', 'update:lngModel'],
  mounted() {


    const lat = isNaN(this.latModel) ? 0 : this.latModel;
    const lng = isNaN(this.lngModel) ? 0 : this.lngModel;


    //this.map = L.map('map').setView([this.latModel, this.lngModel], 13);

    if (!isNaN(this.latModel) && !isNaN(this.lngModel)) {
    this.map = L.map('map').setView([this.latModel, this.lngModel], 17);
    // ...
    }
    const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 24,
      maxNativeZoom: 18,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(this.map);

    const esriWorldImageryLayer = L.tileLayer.provider('Esri.WorldImagery', {
      maxZoom: 24,
      maxNativeZoom: 17,
    }).addTo(this.map);

    const baseMaps = {
      "OpenStreetMap": osmLayer,
      "Esri WorldImagery": esriWorldImageryLayer
    };
    L.control.layers(baseMaps).addTo(this.map);

    const gpsControl = new L.control.gps({
      autoactivate: false,
      autocenter: true,
      title: 'GPS'
    });
    this.map.addControl(gpsControl);

    this.marker = L.marker([this.latModel, this.lngModel], {
      draggable: true
    }).addTo(this.map);

    this.marker.on('dragend', (event) => {
      const lat = event.target.getLatLng().lat;
      const lng = event.target.getLatLng().lng;
      this.$emit('update:latModel', lat);
      this.$emit('update:lngModel', lng);
    });
  },
  watch: {
    latModel(newLat) {
      this.marker.setLatLng([newLat, this.lngModel]);
      this.map.setView([newLat, this.lngModel], this.map.getZoom());
    },
    lngModel(newLng) {
      this.marker.setLatLng([this.latModel, newLng]);
      this.map.setView([this.latModel, newLng], this.map.getZoom());
    }
  }
};
</script>
<template>
    <div class="mt-4">
        <div id="map" style="height: 450px; width:100 hv; margin: auto;" class="h-screen w-full flex items-center justify-center"></div>
    </div>
  </template>

  <style scoped>
  #map {
    width: 100%;
    height: 400px;
  }
  </style>
