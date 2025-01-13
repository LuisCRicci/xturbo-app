<script>
export default {name : 'TareaFormDetail'}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import ImageComponent from '@/Components/Common/ImageComponent.vue';
import VideoComponent from '@/Components/Common/VideoComponent.vue';
import { ref, computed, onMounted } from 'vue';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import 'leaflet-gps';
import 'leaflet-providers';

const props = defineProps({
    tarea: { type: Object, required: true, default: () => ({})},
    encargados: { type: Array, required: true, default: () => []},
});
const selectedEncargados = ref(props.tarea.encargado_tareas.map(encargado => encargado.encargado_id || encargado.id));
const imagenDocFrente = ref(props.tarea.instalacion?.residencia?.uri_foto_doc_frente ? `/storage/${props.tarea.instalacion.residencia.uri_foto_doc_frente}` : '');
const imagenDocDorso = ref(props.tarea.instalacion?.residencia?.uri_foto_doc_dorso ? `/storage/${props.tarea.instalacion.residencia.uri_foto_doc_dorso}` : '');
const imagenRecibo = ref(props.tarea.instalacion?.residencia?.uri_foto_recibo ? `/storage/${props.tarea.instalacion.residencia.uri_foto_recibo}` : '');
const imagenFachada = ref(props.tarea.instalacion?.residencia?.uri_foto_fachada ? `/storage/${props.tarea.instalacion.residencia.uri_foto_fachada}` : '');
// Filtrar encargados que tienen el checkbox marcado
const filteredEncargados = computed(() => {
    return props.encargados.filter(encargado => selectedEncargados.value.includes(encargado.id));
});
const getComponentType = (src) => {
  if (src) {
    const extension = src.split('.').pop().toLowerCase();
    if (['jpg', 'jpeg', 'png', 'gif'].includes(extension)) {
      return ImageComponent;
    } else if (['mp4', 'webm', 'ogg'].includes(extension)) {
      return VideoComponent;
    } //else if (['pdf'].includes(extension)) {
      //return PdfComponent;
    // }
  }
  return 'div'; // Default fallback
};
onMounted(() => {
    if (props.tarea.instalacion && props.tarea.instalacion.residencia) {
  const map = L.map('map',).setView([props.tarea.instalacion.residencia.latitud, props.tarea.instalacion.residencia.longitud], 13);
  const esriWorldImageryLayer = L.tileLayer.provider('Esri.WorldImagery',
    {
    maxZoom: 24,
    maxNativeZoom: 17,
    }
  );
  const openStreetMapLayer = L.tileLayer.provider('OpenStreetMap.Mapnik', {
    maxZoom: 24,
    maxNativeZoom: 18,
  });
  const baseLayers = {
    "OpenStreetMap": openStreetMapLayer,
    "Esri WorldImagery": esriWorldImageryLayer,
  };
  L.control.layers(baseLayers).addTo(map);
  // Add default layer to map
  openStreetMapLayer.addTo(map);
  const napIconDefault = L.icon({
    iconUrl: '/storage/images/location-pin-default.png', // Asegúrate de que la ruta sea correcta
    iconSize: [25, 41], // Ajusta el tamaño del icono según sea necesario
    iconAnchor: [12, 41], // Punto donde el icono se ancla en el mapa
    popupAnchor: [1, -34], // Punto donde aparece el popup
  });
  const popupContentn =
`<div>
    <h3>NAP: ${props.tarea.instalacion.nap.codigo}</h3>
    <p>N° puertos: ${props.tarea.instalacion.nap.numero_puertos}</p>
    <p>N° Activos: ${props.tarea.instalacion.nap.activos_count}</p>
</div>`;
const popupContentr =
    `<div>
      <h3>Cliente:${props.tarea.instalacion.residencia.persona.nombre_completo} </h3>
      <p> ${props.tarea.instalacion.residencia.direccion}</p>
      <p>🎫CID: ${props.tarea.instalacion.cid}</p>
    </div>`;
const residenciaIcon = L.icon({
    iconUrl: '/storage/images/pin-yellow.png',
    iconSize: [25, 35], // Ajusta el tamaño del icono según sea necesario
    iconAnchor: [12,35], // Punto donde el icono se ancla en el mapa
    popupAnchor: [1, -30], // Punto donde aparece el popup
});
  // Add fixed marker
  const marker = L.marker([props.tarea.instalacion.residencia.latitud, props.tarea.instalacion.residencia.longitud], { icon: residenciaIcon }).addTo(map).bindPopup(popupContentr);
  const markernap = L.marker([props.tarea.instalacion.nap.latitudn, props.tarea.instalacion.nap.longitudn], { icon: napIconDefault }).addTo(map).bindPopup(popupContentn);
  // Centrar mapa en el marcador
  map.setView([props.tarea.instalacion.residencia.latitud, props.tarea.instalacion.residencia.longitud], 17);
  // Add GPS control
  const gpsControl = new L.control.gps({
    autoactivate: false,
    autocenter: true,
    title: 'GPS',
  }).addTo(map);
}});
const goBackUsingHistory = () => { window.history.back(); };
defineEmits(['submit'])
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            Ver Tarea
        </template>

        <template #form >

            <div class="col-span-6 sm:col-span-6">
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
                    CID: {{ props.tarea.instalacion?  props.tarea.instalacion.cid  : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Fecha de instalación: {{props.tarea.instalacion? props.tarea.instalacion.fecha_pactada  : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Hora de instalación: {{props.tarea.instalacion? props.tarea.instalacion.hora_pactada : ''  }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Cliente: {{ props.tarea.instalacion?.residencia?.persona ? props.tarea.instalacion.residencia.persona.nombre_completo    : ''}}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Telefono Personal: {{  props.tarea.instalacion?.residencia?.persona ? props.tarea.instalacion.residencia.persona.telefonop : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Telefono adicional: {{ props.tarea.instalacion? props.tarea.instalacion.telefono_add : ''}}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Direccion: {{ props.tarea.instalacion?.residencia  ? props.tarea.instalacion.residencia.direccion : ''  }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Zona: {{ props.tarea.instalacion?.residencia ? props.tarea.instalacion.residencia.zona : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Distrito: {{ props.tarea.instalacion?.residencia  ? props.tarea.instalacion.residencia.distrito  : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Provincia: {{ props.tarea.instalacion?.residencia ? props.tarea.instalacion.residencia.provincia : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Departamento: {{ props.tarea.instalacion?.residencia ? props.tarea.instalacion.residencia.departamento : ''}}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    plan: {{ props.tarea.instalacion?.plan ? props.tarea.instalacion.plan.nombre : ''}}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    costo: s/ {{ props.tarea.instalacion?.plan ? props.tarea.instalacion.plan.costo : ''}}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
                    NAP: {{ props.tarea.instalacion?.nap ? props.tarea.instalacion.nap.codigo : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
                    Metraje: {{ props.tarea.instalacion? props.tarea.instalacion.distancia_nap : ''}}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Observacion: {{ props.tarea.instalacion? props.tarea.instalacion.observacion : ''}}
                </div>
                <div>
                    <label for="encargados" class="block text-sm font-medium text-gray-700">Encargados</label>
                    <div v-if="filteredEncargados.length > 0">
                        <div v-for="encargado in filteredEncargados" :key="encargado.id" class="flex items-center mb-2">
                            <input type="checkbox" :id="'encargado-' + encargado.id" :value="encargado.id" v-model="selectedEncargados" disabled/>
                            <label :for="'encargado-' + encargado.id" class="text-white bg-indigo-500 hover:bg-indigo-700 py-2 px-4 rounded ml-1 mt-1 mb-1 cursor-pointer">
                                {{ encargado.name }} / {{ encargado.estado }}
                            </label>
                        </div>
                    </div>
                    <div v-else>
                        <p class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">No se ha asignado encargados a esta tarea</p>
                    </div>
                </div>
                <!-- Agregar campos adicionales del formulario -->
                <InputLabel for="estado" value="Estado de la tarea"  />
                <TextInput id="estado"  v-model="props.tarea.estado" type="text" readonly autocomplete="estado" class="mt-1 block w-full"/>
                <InputLabel for="prioridad" value="Prioridad" />
                <TextInput id="prioridad" v-model="props.tarea.prioridad" type="text" readonly  autocomplete="nombre_cliente" class="mt-1 block w-full"/>
                <InputLabel for="fecha_inicio" value="Fecha Inicio" />
                <TextInput id="fecha_inicio" v-model="props.tarea.fecha_inicio" type="text" readonly  autocomplete="fecha_inicio" class="mt-1 block w-full"/>
                <InputLabel for="hora_inicio" value="Hora Inicio" />
                <TextInput id="hora_inicio" v-model="props.tarea.hora_inicio" type="text" readonly  autocomplete="hora_inicio" class="mt-1 block w-full"/>
                <InputLabel for="fecha_fin" value="Fecha Fin" />
                <TextInput id="fecha_fin" v-model="props.tarea.fecha_fin" type="text" readonly  autocomplete="hora_fin" class="mt-1 block w-full"/>
                <InputLabel for="hora_fin" value="Hora Fin " />
                <TextInput id="hora_fin" v-model="props.tarea.hora_fin" type="text" readonly  autocomplete="hora_fin" class="mt-1 block w-full"/>
                <InputLabel for="observaciones" value="Observaciones" />
                <TextInput id="observaciones" v-model="props.tarea.observaciones" type="text" readonly  autocomplete="observacion" class="mt-1 block w-full"/>
                <InputLabel for="respuesta_cliente" value= "Respuesta" />
                <TextInput id="respuesta_cliente" v-model="props.tarea.respuesta_cliente" type="text" readonly  autocomplete="observacion" class="mt-1 block w-full"/>
                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="props.tarea.created_at" type="text" readonly class="mt-1 block w-full" />
                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="props.tarea.updated_at" type="text" readonly class="mt-1 block w-full" />
                <div class="mt-4" >
                    <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" id="map" style="height: 450px; width:100 hv; margin: auto;" class="h-screen w-full flex items-center justify-center"></div>
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class="mt-4">
                    <!-- EVIDENCIA 1 -->
                    <div class="mt-4" v-if="props.tarea.instalacion.residencia.uri_foto_doc_frente">
                        <InputLabel for="uri_foto_doc_frente" value="Imagen evidencia 1/Documento lado A" />
                        <component :is="getComponentType(props.tarea.instalacion.residencia.uri_foto_doc_frente)" :src="imagenDocFrente"/>
                    </div>
                    <!-- EVIDENCIA 2 -->
                    <div class="mt-4" v-if="props.tarea.instalacion.residencia.uri_foto_doc_dorso">
                        <InputLabel for="uri_foto_doc_dorso" value="Imagen evidencia 2/Documento lado B" />
                        <component :is="getComponentType(props.tarea.instalacion.residencia.uri_foto_doc_dorso)" :src="imagenDocDorso"/>
                    </div>
                    <!-- EVIDENCIA 3 -->
                    <div class="mt-4" v-if="props.tarea.instalacion.residencia.uri_foto_recibo" >
                        <InputLabel for="uri_foto_recibo" value="Imagen evidencia 3/Recibo" />
                        <component :is="getComponentType(props.tarea.instalacion.residencia.uri_foto_recibo)" :src="imagenRecibo"/>
                    </div>
                    <!-- EVIDENCIA 4 -->
                    <div class="mt-4" v-if="props.tarea.instalacion.residencia.uri_foto_fachada">
                        <InputLabel for="uri_foto_fachada" value="Imagen evidencia 4/Fachada" />
                        <component :is="getComponentType(props.tarea.instalacion.residencia.uri_foto_fachada)" :src="imagenFachada"/>
                    </div>
                </div>
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory">
            Regresar a la lista de tareas
        </PrimaryButton>

    </template>

    </FormSection>

</template>
