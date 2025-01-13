<script >
export default { name : 'ResidenciaForm' }
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Input from '@/Components/Common/Input.vue';
import { Link } from '@inertiajs/inertia-vue3';
import { ref, onMounted , watch } from 'vue';
import axios from 'axios';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import 'leaflet-gps';
import 'leaflet-providers';

const props = defineProps({ form: Object, departamentos: Array, provincias: Array, distritos: Array, zonas: Array,
    plans: Array, personas: Array, medio_ventas: Array });
const emit = defineEmits(['submit', 'form-error']);
const selectedDepartamentoId = ref('');
const selectedProvinciaId = ref('');
const selectedDistritoId = ref('');
const departamentos = ref([]);
const provincias = ref([]);
const distritos = ref([]);
const zonas = ref([]);
const processing = ref(false);
const imagenDocFrente = ref('');
const imagenDocDorso = ref('');
const imagenRecibo = ref('');
const imagenFachada = ref('');
const VALID_FILE_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml'];
const MAX_FILE_SIZE = 10240 * 1024; // 10 MB
const form = ref({ latitud: '', longitud: '' });
const residencia = ref({ coordenadas: '' });
// Función para convertir coordenadas de GMS a decimales
function gmsToDecimal(coordinate, direction) {
    const regex = /(\d+)°(\d+)'([\d.]+)"/;
    const match = coordinate.match(regex);
    if (match) {
        const degrees = parseFloat(match[1]);
        const minutes = parseFloat(match[2]);
        const seconds = parseFloat(match[3]);
        let decimal = degrees + minutes / 60 + seconds / 3600;
        if (direction === 'S' || direction === 'W') decimal *= -1;
        return decimal;
    }
    return null;
}
// Función para convertir y establecer coordenadas en los campos correspondientes
function convertirCoordenadas() {
    const input = residencia.value.coordenadas.trim();
    // Verificar si el formato es decimal (lat, lng)
    const decimalPattern = /^-?\d+(\.\d+)?\s*,\s*-?\d+(\.\d+)?$/;
    if (decimalPattern.test(input)) {
        const [lat, lng] = input.split(',').map(coord => parseFloat(coord));
        form.value.latitud = lat;
        form.value.longitud = lng;
        updateMarkerPosition(); // Actualiza el marcador en el mapa
        return;
    }
    // Verificar si el formato es GMS
    const gmsPattern = /(\d+°\d+'[\d.]+")([NS])\s+(\d+°\d+'[\d.]+")([EW])/;
    const match = input.match(gmsPattern);

    if (match) {
        const latDecimal = gmsToDecimal(match[1], match[2]);
        const lngDecimal = gmsToDecimal(match[3], match[4]);

        if (latDecimal !== null && lngDecimal !== null) {
            form.value.latitud = latDecimal;
            form.value.longitud = lngDecimal;
            updateMarkerPosition(); // Actualiza el marcador en el mapa
        } else {
            alert("Error en el formato de coordenadas GMS");
        }
    } else {
        alert("Formato de coordenadas no válido");
    }
}
// Ejecutar la conversión cuando se cambia el campo de coordenadas
watch(() => residencia.value.coordenadas, convertirCoordenadas);
async function fetchDepartamentos() {
    try {
        const response = await axios.get('/departamentos-residencias');
        departamentos.value = response.data;
    } catch (error) {
        console.error('Error al obtener departamentos:', error);
    }
}
async function fetchProvincias() {
  try {
    selectedProvinciaId.value = ''; // Resetear la provincia seleccionada
    selectedDistritoId.value = '';
    zonas.value = [];
    distritos.value = [];
    const response = await axios.get('/get-provincias', {
      params: { departamento_id: selectedDepartamentoId.value }
    });
    provincias.value = response.data;
  } catch (error) {
    console.error('Error al obtener provincias:', error);
  }
}
async function fetchDistritos() {
  try {
    selectedDistritoId.value = '';
    zonas.value = [];
    const response = await axios.get('/get-distritos', {
      params: { provincia_id: selectedProvinciaId.value }
    });
    distritos.value = response.data;
  } catch (error) {
    console.error('Error al obtener distritos:', error);
  }
}
async function fetchZonas() {
  try {
    const response = await axios.get('/get-zonas', {
      params: { distrito_id: selectedDistritoId.value }
    });
    zonas.value = response.data;
  } catch (error) {
    console.error('Error al obtener zonas:', error);
  }
}
// On mounted
onMounted(() => {
    fetchDepartamentos();
  if (props.provincias) { provincias.value = props.provincias; } else { fetchProvincias(); }
  if (props.distritos) { distritos.value = props.distritos; } else { fetchDistritos(); }
  if (props.zonas) { zonas.value = props.zonas; } else { fetchZonas();}
  if (props.form.distrito_id) {
    const distrito = props.distritos.find(dist => dist.id === props.form.distrito_id);
    if (distrito) {
        const provincia = props.provincias.find(p => p.id === distrito.provincia_id);
        if (provincia) { selectedDepartamentoId.value = provincia.departamento_id;
            selectedProvinciaId.value = provincia.id;
        }
    }
  }
});
const obtenerYcargarImagen = (e, imagenKey, formKey) => {
  let file = e.target.files[0];
  if (file && VALID_FILE_TYPES.includes(file.type) && file.size <= MAX_FILE_SIZE) {
    props.form[formKey] = file;
    cargarImagen(file, imagenKey);
  } else { alert('El archivo debe ser una imagen (jpg, jpeg, png, gif, svg) y no debe exceder los 10 MB'); }
};
const cargarImagen = (file, imagenKey) => {
    let reader = new FileReader();
    reader.onload = (e) => { imagenKey.value = e.target.result; };
    reader.readAsDataURL(file);
};
const ObtenerFotoDocFrente = (e) => obtenerYcargarImagen(e, imagenDocFrente, 'uri_foto_doc_frente');
const ObtenerFotoDocDorso = (e) => obtenerYcargarImagen(e, imagenDocDorso, 'uri_foto_doc_dorso');
const ObtenerFotoRecibo = (e) => obtenerYcargarImagen(e, imagenRecibo, 'uri_foto_recibo');
const ObtenerFotoFachada = (e) => obtenerYcargarImagen(e, imagenFachada, 'uri_foto_fachada');
let map = ref(null);
let marker = ref(null);
// Map setup
onMounted(() => {
    map.value = L.map('map', {  center: [-6.484464, -76.366309],  zoom: 13, zoomControl: true,  minZoom: 1.5});
  // OpenStreetMap layer
  const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 24, maxNativeZoom: 18, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
  }).addTo(map.value);
  // Esri WorldImagery layer
  const esriWorldImageryLayer = L.tileLayer.provider('Esri.WorldImagery',{ maxZoom: 24, maxNativeZoom: 17,}).addTo(map.value);
  // Layer control
  const baseMaps = { "OpenStreetMap": osmLayer, "Esri WorldImagery": esriWorldImageryLayer };
  L.control.layers(baseMaps).addTo(map.value);
  // GPS control
  const gpsControl = new L.control.gps({ autoactivate: false, autocenter: true, title: 'GPS'});
  map.value.addControl(gpsControl);
  // Double-click event to add a marker
  map.value.on('dblclick', (event) => {
        const latlng = event.latlng;
        if (!marker.value) {
            marker.value = L.marker(latlng, { draggable: true }).addTo(map.value);
            marker.value.on('dragend', () => {
                const markerLatLng = marker.value.getLatLng();
                props.form.latitud = markerLatLng.lat;
                props.form.longitud = markerLatLng.lng;
            });
        } else { marker.value.setLatLng(latlng); }
        props.form.latitud = latlng.lat;
        props.form.longitud = latlng.lng;
        map.value.setView(latlng, 17);
    });
});
// Actualizar la posición del marcador en el mapa
const updateMarkerPosition = () => {
    const lat = parseFloat(form.value.latitud);
    const lng = parseFloat(form.value.longitud);
    if (!isNaN(lat) && !isNaN(lng)) {
        if (marker.value) {
            marker.value.setLatLng([lat, lng]);
        } else {
            marker.value = L.marker([lat, lng], { draggable: true }).addTo(map.value);
            marker.value.on('dragend', () => {
                const markerLatLng = marker.value.getLatLng();
                form.value.latitud = markerLatLng.lat;
                form.value.longitud = markerLatLng.lng;
                residencia.value.coordenadas = `${markerLatLng.lat}, ${markerLatLng.lng}`; // Actualizar coordenadas en el campo
            });
        }
        map.value.setView([lat, lng], 17);
    }
};
// Watchers para actualizar el mapa cuando cambian las coordenadas en el formulario
watch(() => form.value.latitud, updateMarkerPosition);
watch(() => form.value.longitud, updateMarkerPosition);
const goBackUsingHistory = () => { window.history.back(); };
const toUpperCase = (event) => { event.target.value = event.target.value.toUpperCase(); };
// Watch for changes in direccion and referencia and convert to uppercase
watch(() => props.form.direccion, (newValue) => { if (newValue) { props.form.direccion = newValue.toUpperCase();}});
watch(() => props.form.referencia, (newValue) => { if (newValue) {  props.form.referencia = newValue.toUpperCase();}});

// Watcher para las coordenadas de residencia, ejecuta la conversión cuando se cambia
watch(() => residencia.value.coordenadas, convertirCoordenadas);

watch(selectedDepartamentoId, fetchProvincias);
watch(selectedProvinciaId, fetchDistritos);
watch(selectedDistritoId, fetchZonas);
// Función para manejar el envío del formulario
const handleSubmit = async () => {
  processing.value = true;
  try {
    emit('submit');
    await new Promise((resolve) => setTimeout(resolve, 10000));
  } catch (error) {
    console.error("Error al procesar el formulario:", error);
    emit('form-error', error);
  } finally { processing.value = false; }
};
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            Crear Residencia
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                Crea nueva Residencia
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <!-- Agregar campos adicionales del formulario -->
                <InputLabel for="persona_id" value="Persona Interesada" />
                <select id="persona-select" v-model="form.persona_id"  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">DNI / N° Documento / Nombre</option>
                  <option v-for="persona in personas" :value="persona.id"> {{ persona.tipo_documento}} 🪪 {{ persona.numero_documento}} / {{ persona.nombre_completo}} </option>
                </select>
                <InputError :message="$page.props.errors.persona_id" class="mt-2" />
                <InputLabel for="medio_venta_id" value="Vendedor" />
                <select id="vendedor-select" v-model="form.medio_venta_id" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione al vendedor </option>
                  <option v-for="medio_venta in medio_ventas" :value="medio_venta.id">🗣️ {{ medio_venta.nombre}} </option>
                </select>
                <InputError :message="$page.props.errors.medio_venta_id" class="mt-2" />
                <InputLabel for="departamento" value="Departamento" />
                <select v-model="selectedDepartamentoId" @change="fetchProvincias" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option value="">Selecciona un departamento</option>
                    <option v-for="departamento in departamentos" :key="departamento.id" :value="departamento.id">
                        {{ departamento.nombre }}
                    </option>
                </select>
                <InputError :message="$page.props.errors.departamento" class="mt-2" />
                <InputLabel for="provincia" value="Provincia" />
                <select v-model="selectedProvinciaId" @change="fetchDistritos" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500" >
                    <option value="">Selecciona una provincia</option>
                    <option v-for="provincia in provincias" :key="provincia.id" :value="provincia.id">
                        {{ provincia.nombre }}
                    </option>
                </select>
                <InputError :message="$page.props.errors.provincia" class="mt-2" />
                <InputLabel for="distrito" value="Distrito" />
                <select v-model="selectedDistritoId" @change="fetchZonas" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option value="">Selecciona un distrito</option>
                    <option v-for="distrito in distritos" :key="distrito.id" :value="distrito.id">
                        {{ distrito.nombre }}
                    </option>
                </select>
                <InputError :message="$page.props.errors.distrito" class="mt-2" />
                <InputLabel for="zona" value="Zona" />
                <select v-model="form.zona" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option value="">Selecciona una zona</option>
                    <option v-for="zona in zonas" :key="zona.id" :value="zona.id">
                        {{ zona.nombre }}
                    </option>
                </select>
                <InputError :message="$page.props.errors.zona" class="mt-2" />
                <InputLabel for="direccion" value="Direccion" />
                <TextInput @input="toUpperCase" id="direccion" v-model="form.direccion" type="text"  autocomplete="direccion" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.direccion" class="mt-2" />
                <InputLabel for="referencia" value="Referencia" />
                <TextInput @input="toUpperCase" id="referencia" v-model="form.referencia" type="text"  autocomplete="referencia" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.referencia" class="mt-2" />
                <InputLabel for="tipo" value="Tipo de residencia" />
                <select id="tipo-select" v-model="form.tipo" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione un estado</option>
                  <option value="PROPIA">PROPIA</option>
                  <option value="ALQUILADA">ALQUILADA</option>
                  <option value="PRESTADA">PRESTADA</option>
                </select>
                <InputError :message="$page.props.errors.tipo" class="mt-2" />
                <!--EVIDENCIAS A CARGAR -->
                <div class="col-span-6 sm:col-span-6 mt-5">
                    <InputLabel for="uri_foto_doc_frente" value="Imagen/Documento A" />
                    <Input id="uri_foto_doc_frente" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoDocFrente"
                    v-model="form.uri_foto_doc_frente"
                    :error="$page.props.errors.uri_foto_doc_frente" />
                </div>
                <div class="mt-6" >
                    <InputLabel for="uri_foto_doc_dorso" value="Imagen/Documento B" />
                    <Input id="uri_foto_doc_dorso" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoDocDorso" v-model="form.uri_foto_doc_dorso" :error="$page.props.errors.uri_foto_doc_dorso" />
                </div>
                <div class="mt-6" >
                    <InputLabel for="uri_foto_recibo" value="Imagen/Recibo " />
                    <Input id="uri_foto_recibo" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoRecibo" v-model="form.uri_foto_recibo" :error="$page.props.errors.uri_foto_recibo" />
                </div>
                <div class="mt-4" >
                    <InputLabel for="uri_foto_fachada" value="Imagen/Fachada" />
                    <Input id="uri_foto_fachada" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoFachada" v-model="form.uri_foto_fachada" :error="$page.props.errors.uri_foto_fachada"  />
                </div>
                <InputLabel for="plans" value="Plan solicitado" />
                <!--SELECTOR DE PLAN-->
                <select id="plans-select" v-model="form.detalle_plan"  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione un plan</option>
                  <option v-for="plan in plans"
                  :value="plan.nombre">{{ plan.nombre }}/ {{ plan.estado }} </option>
                </select>
                <InputError :message="$page.props.errors.detalle_plan" class="mt-2" />

                <!-- aqui implementar el ingreso de coordenadas en grupo , tambien se ´puede recibir coordenadas mercator en grados minutos y segundos y se conviertan en coordenadas decimales y lo ingrese automaticamente de forma individual en los input respectivos -->
                <div class="col-span-6 sm:col-span-6">
                    <InputLabel for="grupo-coordenadas" value="Par de coordenadas(latitud , longitud) GMS o decimal" />
                    <TextInput id="grupo-coordenadas"  v-model="residencia.coordenadas" type="text" class="mt-1 block w-full" />
                </div>
                <InputLabel for="latitud" value="Latitud" />
                <TextInput id="latitud"  v-model="form.latitud" type="text" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.latitud" class="mt-2" />
                <InputLabel for="longitud" value="Longitud" />
                <TextInput id="longitud" v-model="form.longitud"   type="text" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.longitud" class="mt-2" />
                <div class="mt-4">
                    <div id="map" style="height: 450px; width:100%; margin: auto;" ></div>
                </div>
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory" class="mr-6 mt-2 ">
            <Link href="/residencias">REGRESAR</Link>
        </PrimaryButton>
        <PrimaryButton @click="handleSubmit" class="mt-2" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
            Crear
        </PrimaryButton>
    </template>
    </FormSection>
</template>
<style>
#map {
  height: 100%;
}
</style>
