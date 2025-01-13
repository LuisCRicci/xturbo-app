<script>
  export default { name : 'NapFormEdit' }
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link } from '@inertiajs/inertia-vue3';
import 'leaflet-gps';
import { onMounted, watch , ref} from 'vue';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import 'leaflet-providers';

const props =defineProps({ form : Object , zonas:Object , nodos:Object })
defineEmits(['submit'])

let map = ref(null);
let marker = ref(null);
// On mounted
onMounted(() => {
    map.value = L.map('map').setView([props.form.latitud, props.form.longitud], 13);

  // OpenStreetMap layer
  const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 24, maxNativeZoom: 17, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
  }).addTo(map.value);
  // Esri WorldImagery layer
  const esriWorldImageryLayer = L.tileLayer.provider('Esri.WorldImagery', { maxZoom: 24, maxNativeZoom: 17 }).addTo(map.value);
  // Layer control
  const baseMaps = { "OpenStreetMap": osmLayer, "Esri WorldImagery": esriWorldImageryLayer };
  L.control.layers(baseMaps).addTo(map.value);
  // Agregar marcador al mapa
  marker.value = L.marker([props.form.latitud, props.form.longitud], { draggable: true }).addTo(map.value);
    if (marker.value) {
    // Ahora puedes llamar a marker.on
    marker.value.on('dragend', () => {
        const markerLatLng = marker.value.getLatLng();
        props.form.latitud = markerLatLng.lat;
        props.form.longitud = markerLatLng.lng;
    });
    }
  // Centrar el mapa en el marcador
  map.value.setView([props.form.latitud, props.form.longitud], 17);

  // GPS control
  const gpsControl = new L.control.gps({ autoactivate: false, autocenter: true, title: 'GPS' });
  map.value.addControl(gpsControl);
});
const toUpperCase = (event) => { event.target.value = event.target.value.toUpperCase(); };
// Watch for changes in direccion and referencia and convert to uppercase
watch(() => props.form.codigo, (newValue) => {
  if (newValue) { props.form.codigo = newValue.toUpperCase(); } });
  const updateMarkerPosition = () => {
  const lat = props.form.latitud;
  const lng = props.form.longitud;
  if (marker.value) {
    marker.value.setLatLng([lat, lng]);
  }
  map.value.setView([lat, lng], 17);
};
watch(() => props.form.latitud, () => updateMarkerPosition());
watch(() => props.form.longitud, () => updateMarkerPosition());

</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            Actualizar Nap
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                Actualizar los datos de la nap seleccionada
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <InputLabel for="zona_id" value="Zona" />
                <select id="zonas-select"
                  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                  v-model="form.zona_id">
                  <option disabled >Seleccione una Zona</option>
                    <option v-for="zona in zonas"
                    :value="zona.id">🗾 {{ zona.nombre }} -🔠{{ zona.sigla }}</option>
                </select>
                <InputError :message="$page.props.errors.zona_id" class="mt-2" />

                <InputLabel for="nodo_id" value="Nodo" />
                <select id="nodos-select"
                  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                  v-model="form.nodo_id">
                  <option value="">Seleccione una Zona</option>
                  <option v-for="nodo in nodos"
                    :value="nodo.id">❄️ {{ nodo.nombre }}-🔠{{ nodo.codigo_interno }}</option>
                </select>
                <InputError :message="$page.props.errors.nodo_id" class="mt-2" />

                <InputLabel for="codigo" value="Código" />
                <TextInput id="codigo_interno" @input="toUpperCase" v-model="form.codigo" type="text" autocomplete="codigo" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.codigo" class="mt-2" />

                <InputLabel for="potencia" value="Potencia de la NAP" />
                <TextInput id="potencia" v-model="form.potencia" type="numeric"  autocomplete="potencia"
                class=" mt-1 block w-full"/>
                <InputError :message="$page.props.errors.potencia" class="mt-2" />

                <InputLabel for="numero_puertos" value="N° Puertos" />
                <TextInput id="numero_puertos" v-model="form.numero_puertos" type="text" autocomplete="numero_puertos" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.numero_puertos" class="mt-2" />

                <InputLabel for="latitud" value="Latitud" />
                <TextInput id="latitud" @input="updateMarkerPosition" v-model="form.latitud" type="text" autocomplete="latitud" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.latitud" class="mt-2" />

                <InputLabel for="longitud" value="Longitud" />
                <TextInput id="longitud" @input="updateMarkerPosition" v-model="form.longitud"  type="text" autocomplete="longitud" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.longitud" class="mt-2" />
                <br>
                <div>
                    <div id="map" style="height: 450px; width:100 hv; margin: auto;" class="h-screen w-full flex items-center justify-center"></div>
                </div>

                <select
                  id="status-select" v-model="form.estado" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione un estado</option>
                  <option value="ACTIVA">ACTIVA</option>
                  <option value="PROYECTADA">PROYECTADA</option>
                </select>
            </div>

        </template>

        <template #actions>
            <PrimaryButton  class="mr-6">
                <Link href="/naps">REGRESAR</Link>
            </PrimaryButton>

            <PrimaryButton @click="$emit('submit')" >
                Actualizar
            </PrimaryButton>


        </template>
    </FormSection>
</template>
