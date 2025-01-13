<script>
export default { name : 'NapFormCreate'}
</script>

<script setup>
import FormSection from '@/Components/FormSection.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link } from '@inertiajs/inertia-vue3';
import { onMounted, watch , ref } from 'vue';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import 'leaflet-gps';
import 'leaflet-providers';

const props = defineProps({  form : {  type: Object, required: true },  zonas:{ type: Object, required: false },  nodos:{ type: Object, required: false }})
defineEmits(['submit'])
const goBackUsingHistory = () => { window.history.back();};
let map = ref(null);
let marker = ref(null);
const grupoCoordenadasInput = ref(null);
const parsearCoordenadas = (coordenadas) => {
  const regexDecimal = /^(-?\d{1,3}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)$/;
  const regexGMS = /^(\d{1,3})°\s*(\d{1,2})'\s*(\d{1,2}\.\d+)"\s*([NS])\s+(\d{1,3})°\s*(\d{1,2})'\s*(\d{1,2}\.\d+)"\s*([EW])$/;
  let match;
  if ((match = coordenadas.match(regexDecimal))) {
    return [parseFloat(match[1]), parseFloat(match[2])];
  } else if ((match = coordenadas.match(regexGMS))) {
    const lat = parseFloat(match[1]) + parseFloat(match[2]) / 60 + parseFloat(match[3]) / 3600;
    const lng = parseFloat(match[5]) + parseFloat(match[6]) / 60 + parseFloat(match[7]) / 3600;
    return [
      match[4] === 'S' ? -lat : lat,
      match[8] === 'W' ? -lng : lng,
    ];
  }
  throw new Error('Formato inválido');
};
const updateMarkerPosition = () => {
  const lat = parseFloat(props.form.latitud);
  const lng = parseFloat(props.form.longitud);

  if (isNaN(lat) || isNaN(lng)) return;

  if (!marker.value) {
    marker.value = L.marker([lat, lng], { draggable: true }).addTo(map.value);
    marker.value.on('dragend', () => {
      const { lat, lng } = marker.value.getLatLng();
      props.form.latitud = lat.toFixed(15);
      props.form.longitud = lng.toFixed(15);
    });
  } else { marker.value.setLatLng([lat, lng]); }
  map.value.setView([lat, lng]);
};

// Map setup
onMounted(() => {
    map.value = L.map('map', {
        center: [-6.484464, -76.366309],
        zoom: 13,
        zoomControl: true,
        minZoom: 1.5
    });

  // OpenStreetMap layer
  const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 24,
        maxNativeZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    });

  // Esri WorldImagery layer
  const esriWorldImageryLayer = L.tileLayer.provider('Esri.WorldImagery', {
        maxZoom: 24,
        maxNativeZoom: 17,
    });


    // Agregar capas al mapa
    osmLayer.addTo(map.value);

  /// Control de capas
    const baseMaps = {
        "OpenStreetMap": osmLayer,
        "Esri WorldImagery": esriWorldImageryLayer
    };
    L.control.layers(baseMaps).addTo(map.value);

     // Listener para mantener el marcador en la posición correcta cuando cambia la capa
     map.value.on('baselayerchange', () => {
        updateMarkerPosition();
    });


  // GPS control
  const gpsControl = new L.control.gps({ autoactivate: false, autocenter: true, title: 'GPS' });
    map.value.addControl(gpsControl);


  // Double-click event to add a marker
  map.value.on('dblclick', (event) => {
        const latlng = event.latlng;
        // Crear o actualizar el marcador
        if (!marker.value) {
            marker.value = L.marker(latlng, { draggable: true }).addTo(map.value);
            marker.value.on('dragend', () => {
                const markerLatLng = marker.value.getLatLng();
                props.form.latitud = markerLatLng.lat;
                props.form.longitud = markerLatLng.lng;
            });
        } else {
            marker.value.setLatLng(latlng);
        }

        props.form.latitud = latlng.lat;
        props.form.longitud = latlng.lng;
        map.value.setView(latlng);
    });

    // Actualizar marcador al iniciar el mapa
    updateMarkerPosition();

    grupoCoordenadasInput.value = document.getElementById('grupo-coordenadas');
    grupoCoordenadasInput.value.addEventListener('input', (event) => {
        const valor = event.target.value.trim();
        if (valor) {
        try {
            const [lat, lng] = parsearCoordenadas(valor);
            props.form.latitud = lat.toFixed(12);
            props.form.longitud = lng.toFixed(12);
            updateMarkerPosition();
        } catch (error) {
            console.error(error.message);
        }
        }
    });
});
const toUpperCase = (event) => { event.target.value = event.target.value.toUpperCase(); };
// Watch for changes in direccion and referencia and convert to uppercase
watch(() => props.form.codigo, (newValue) => {
  if (newValue) {  props.form.codigo = newValue.toUpperCase(); } });

// Watchers to trigger marker update when lat/lng fields change
watch(() => props.form.latitud, updateMarkerPosition);
watch(() => props.form.longitud, updateMarkerPosition);
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
           Crear Nap
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                Crea una nueva nap para el sistema.
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <InputLabel for="zona_id" value="Zona" />
                    <select id="zona-select"
                    class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                    v-model="form.zona_id">
                    <option value="">Seleccione una Zona</option>
                    <option v-for="zona in zonas"
                    :value="zona.id">🗾 {{ zona.nombre }} -🔠{{ zona.sigla }}</option>
                    </select>
                <InputError :message="$page.props.errors.zona_id" class="mt-2" />
                <InputLabel for="nodo_id" value="Nodo" />
                    <select id="nodo-select"
                    class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                    v-model="form.nodo_id">
                    <option value="">Seleccione un nodo</option>
                    <option v-for="nodo in nodos"
                    :value="nodo.id">❄️ {{ nodo.nombre }}- 🔠{{ nodo.codigo_interno }}</option>
                    </select>
                <InputError :message="$page.props.errors.zona_id" class="mt-2" />
                    <!-- Agregar campos adicionales del formulario -->
                <InputLabel for="codigo" value="Código NAP" />
                <TextInput @input="toUpperCase" id="codigo_interno" v-model="form.codigo" type="text" autocomplete="codigo" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.codigo" class="mt-2" />
                <InputLabel for="potencia" value="Potencia de la NAP" />
                <TextInput id="potencia" v-model="form.potencia" type="numeric"  autocomplete="potencia" class=" mt-1 block w-full"/>
                <InputError :message="$page.props.errors.potencia" class="mt-2" />
                <InputLabel for="numero_puertos" value="N° Puertos" />
                <TextInput id="numero_puertos" v-model="form.numero_puertos" type="text" autocomplete="numero_puertos" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.numero_puertos" class="mt-2" />
                <InputLabel for="estado" value="Estado" />
                <select
                  id="status-select" v-model="form.estado" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione un estado</option>
                  <option value="ACTIVA">ACTIVA</option>
                  <option value="PROYECTADA">PROYECTADA</option>
                </select>
                <InputLabel for="detalle" value="MUFA/HILO/DETALLE" />
                <TextInput @input="toUpperCase" id="detalle" v-model="form.detalle" type="text" autocomplete="codigo" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.codigo" class="mt-2" />
                <!-- aqui implementar el ingreso de coordenadas en grupo , tambien se ´puede recibir coordenadas mercator en grados minutos y segundos y se conviertan en coordenadas decimales y lo ingrese automaticamente de forma individual en los input respectivos -->
                <!-- tomar como ejemplo las sigientes coordenadas
                 6°29'10.8"S 76°21'28.1"W
                 61.191964, 112.094212
                 61°11'31.1"N 112°05'39.2"E
                 -6.487250, -76.356725   -->

                <InputLabel for="grupo-coordenadas" value="Par de coordenadas(latitud , longitud) GMS o decimal" />
                    <TextInput id="grupo-coordenadas"
                    @input="updateCoordinates"
                     type="text" class="mt-1 block w-full" />
                <InputLabel for="latitud" value="Latitud" />
                <TextInput id="latitud" @input="updateMarkerPosition" v-model="form.latitud" type="text" autocomplete="latitud" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.latitud" class="mt-2 " />
                <InputLabel for="longitud" value="Longitud" />
                <TextInput id="longitud" @input="updateMarkerPosition" v-model="form.longitud" type="text" autocomplete="longitud" class="mt-1 mb-2 block w-full"/>
                <InputError :message="$page.props.errors.longitud" class="mt-2 mb-2" />
                <div>
                    <div id="map" style="height: 450px; width:100 hv; margin: auto;" class="h-screen w-full flex items-center justify-center"></div>
                </div>
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory" class="mr-6"><Link href="/naps">REGRESAR</Link></PrimaryButton>
        <PrimaryButton >Crear</PrimaryButton>
    </template>

    </FormSection>

</template>

<style>
#map {
  height: 100%;
}
</style>



