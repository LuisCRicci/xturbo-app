<script>
export default { name : 'InstalacionFormEdit',}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'
import axios from 'axios';
import { ref , reactive, onMounted, watch , computed} from 'vue'
import Modal from '@/Components/Modal.vue';
import 'leaflet/dist/leaflet.css';
import L, { Point } from 'leaflet';
import 'leaflet-gps';
import 'leaflet-providers';
import 'leaflet-draw/dist/leaflet.draw.css';
import 'leaflet-draw';
import * as turf from '@turf/turf';

const props = defineProps({ form: Object, plans: Object, instalacion: Object, nodos: Object, residencias: Object, naps:Object, zonas: Object})
const emit = defineEmits(['submit'])
const state = reactive({
  selectedZonaId: null,
  filteredNaps: [],
  nextCorrelativo: '',
  selectedResidencia: { latitud: '', longitud: '',  direccion:'', zona: '',  uri_foto_fachada: '', uri_foto_doc_frente: '', persona: { nombre_completo: '', telefonop: ''} }
})
const showModal = ref(false);
const actualizarResidencia = () => {
  const selectedResidencia = props.residencias.find(residencia => residencia.id === props.form.residencia_id);
  if (selectedResidencia) {
    state.selectedResidencia = { ...selectedResidencia, persona: selectedResidencia.persona || { nombre_completo: '', telefonop: '' } };
  } else {
    state.selectedResidencia = { latitud: '', longitud: '', direccion:'', zona: '', uri_foto_fachada: '', uri_foto_doc_frente: '', persona: { nombre_completo: '', telefonop: ''} };
  }
};
const fetchingCorrelativo = reactive({ status: false })
const filtrarNapsPorZona = () => {
  if (state.selectedZonaId) {
    axios.post('/filtered-naps', { zona_id: state.selectedZonaId })
      .then((response) => { state.filteredNaps = response.data })
      .catch((error) => { console.error('Error al filtrar NAPs por zona:', error)})
  } else { state.filteredNaps = props.naps}
}
const fetchNextCorrelativo = async () => {
  if (fetchingCorrelativo.status) return
  fetchingCorrelativo.status = true
  try {
    const response = await axios.get(`/get-next-correlativo/${props.form.nodo_id}`)
    state.nextCorrelativo = response.data
  } catch (error) { console.error('Error al obtener el siguiente correlativo:', error)
  } finally { fetchingCorrelativo.status = false }
}

window.selectNapFromMap = async(event, napId,map) => {
    event.preventDefault(); // Prevenir el envío del formulario
    if (typeof napId !== 'number') {
        console.error('El tipo de napId es inválido, se esperaba un número');
        return;
    }
    // Buscar la NAP seleccionada
    const selectedNap = state.filteredNaps.find(nap => nap.id === napId);
    if (!selectedNap) {
        console.error('NAP seleccionada no encontrada.');
        return;
    }
    // Establecer el valor de nap_id en el formulario
    props.form.nap_id = napId;
    // Cerrar el modal
    showModal.value = false;
    //map.closePopup();
};

onMounted(() => {
  if (props.form.nodo_id) {
    fetchNextCorrelativo()
  }
  if (props.form.residencia_id) {
    actualizarResidencia();
  }
})
watch(() => props.form.residencia_id, actualizarResidencia)
watch(() => props.naps, filtrarNapsPorZona)
watch(() => state.selectedZonaId, filtrarNapsPorZona)
const goBackUsingHistory = () => {
  window.history.back();
};
const openModal = (event) => {
    event.preventDefault(); // Evitar envío del formulario
    showModal.value = true;
    setTimeout(() => {
        const map = L.map('map').setView([state.selectedResidencia.latitud, state.selectedResidencia.longitud], 17);
        const esriWorldImageryLayer = L.tileLayer.provider('Esri.WorldImagery',{ maxZoom: 24, maxNativeZoom: 17 });
        const openStreetMapLayer = L.tileLayer.provider('OpenStreetMap.Mapnik', { maxZoom: 24, maxNativeZoom: 18});
        const baseLayers = { "OpenStreetMap": openStreetMapLayer,"Esri WorldImagery": esriWorldImageryLayer};
        L.control.layers(baseLayers).addTo(map);
        // Add default layer to map
        openStreetMapLayer.addTo(map);
        const IconRes = L.icon({
            iconUrl: '/storage/images/pin-yellow.png', // Actualiza esta ruta según tu estructura de carpetas
            iconSize: [40, 45],
            iconAnchor: [19,45],
            popupAnchor: [1, -35], // Punto donde aparece el popup
        });
        const popupContentr =
            `<div>
                <p>Dirección: ${state.selectedResidencia.direccion}</p>
            </div>`;
        // Agregar marcador de la residencia seleccionada
        if (state.selectedResidencia.latitud && state.selectedResidencia.longitud) {
        L.marker([state.selectedResidencia.latitud, state.selectedResidencia.longitud], { icon : IconRes , title:'Residencia' }).addTo(map).bindPopup(popupContentr);
        }
        // Agregar marcadores de las NAPs filtradas
        state.filteredNaps.forEach(nap => {
            const popupContent =
            `<div>
                <h3>NAP: ${nap.codigo}</h3>
                <p>N° puertos: ${nap.numero_puertos}</p>
                <p>N° Activos: ${nap.activos_count}</p>
                <p>N° Nuevas: ${nap.nuevas_instalaciones_count}</p>
                <p>N° Reactivacion: ${nap.reactivaciones_count}</p>
                <p>N° suspension: ${nap.suspendidos_count}</p>
                <p>Nodo: ${nap.nodo.codigo_interno} - (${nap.nodo.id})</p>
                <button onclick="selectNapFromMap(event, ${nap.id}, map)" class="select-nap-btn bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Seleccionar NAP
                </button>
                </div>`;
        const marcador = L.marker([nap.latitud, nap.longitud], { title: nap.codigo }, ).addTo(map).bindPopup(popupContent);
        });
        // Configurar y añadir las herramientas de dibujo al mapa
        const drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);
        const drawControl = new L.Control.Draw({
            edit: {
                featureGroup: drawnItems
            },
            draw: {
                polyline: {
                shapeOptions: {
                    color: '#f357a1',
                    weight: 10
                }
                },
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
            // Agrega un evento de click a la polilínea
            layer.on('click', function () {
                // Aquí puedes agregar el código para mostrar el popup
                const latlngs = layer.getLatLngs();
                const line = turf.lineString(latlngs.map(latlng => [latlng.lng, latlng.lat]));
                const length = turf.length(line, { units: 'meters' });
                const popup = L.popup()
                .setLatLng(latlngs[Math.floor(latlngs.length / 2)])
                .setContent(`La longitud de la línea es: ${length.toFixed(2)} metros`)
                .openOn(map);
            });
            // Obtener los puntos de la polilínea
            const latlngs = layer.getLatLngs();
            const line = turf.lineString(latlngs.map(latlng => [latlng.lng, latlng.lat]));
            // Calcular la longitud
            const length = turf.length(line, { units: 'meters' });
            // Mostrar la longitud en un popup
            const popup = L.popup()
                .setLatLng(latlngs[Math.floor(latlngs.length / 2)]) // Mostrar el popup en el medio de la polilínea
                .setContent(`La longitud de la línea es: ${length.toFixed(2)} metros`)
                .openOn(map);
        });

    }, 100);
};
const closeModal = (event) => {
    event.preventDefault(); // Prevenir comportamiento por defecto
    showModal.value = false;
};

// Obtener la fecha actual y formatearla en el formato YYYY-MM-DD
const minDate = computed(() => {
  const today = new Date();
  const year = today.getFullYear();
  const month = String(today.getMonth() + 1).padStart(2, '0');
  const day = String(today.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
});
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
           Actualizar Instalación
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                Actualizar Datos de la instalación
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                 <!-- campos adicionales del formulario -->
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Cliente: {{ state.selectedResidencia.persona.nombre_completo }}
                </div>
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Telefono Personal: {{ state.selectedResidencia.persona.telefonop}}
                </div>
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Dirección: {{ state.selectedResidencia.direccion }}
                </div>
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Zona: {{ state.selectedResidencia.zona }}
                </div>
                <!-- IMAGEN FACHADA -->
                <div  class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" v-if="state.selectedResidencia.uri_foto_fachada">
                    <InputLabel for="uri_foto_fachada" value="Fachada" class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center"/>
                    <img :src="`/storage/${state.selectedResidencia.uri_foto_fachada}`" alt="Foto de Fachada" class="mt-2 w-full" />
                </div>
                <!-- IMAGEN DOCUEMENTO -->
                <div  class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" v-if="state.selectedResidencia.uri_foto_doc_frente">
                    <InputLabel for="uri_foto_doc_frente" value="Documento lado A" class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center"/>
                    <img :src="`/storage/${state.selectedResidencia.uri_foto_doc_frente}`" alt="Foto del Documento de Identidad (Frente)" class="mt-2 w-full" />
                </div>
                <InputLabel for="residencia" value="RESIDENCIA: Zona-Residencia-Persona" />
                <select id="residencia-select" v-model="form.residencia_id"  disabled  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option value="">Zona/Direccion/Nombre </option>
                    <option v-for="residencia in residencias" :value="residencia.id" >
                        🗾{{ residencia.zona }}/🗺️{{ residencia.direccion }} /🧖{{ residencia.persona ? residencia.persona.nombre_completo : 'Sin persona' }}
                    </option>
                </select>
                <InputError :message="$page.props.errors.residencia_id" class="mt-2" />
                <InputLabel for="plan_id" value="Plan solicitado" />
                <select id="plans-select"  v-model="form.plan_id" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione un plan</option>
                  <option v-for="plan in plans" :value="plan.id">{{ plan.nombre }}/{{ plan.estado }}</option>
                </select>
                <InputError :message="$page.props.errors.nap_id" class="mt-2" />
                <InputLabel for="estado_cliente" value="Estado como cliente"  v-if="$page.props.user.permissions.includes('create instalacions')"/>
                <select id="tipo-instalacion-select" v-model="form.estado_cliente" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                  v-if="$page.props.user.permissions.includes('create instalacions')">
                  <option value="">Seleccione estado del cliente</option>
                  <option value="NUEVO">NUEVO</option>
                  <option value="ACTIVO">ACTIVO</option>
                  <option value="SUSPENDIDO">SUSPENDIDO</option>
                  <option value="INACTIVO">INACTIVO</option>
                  <option value="DEUDOR">DEUDOR</option>
                  <option value="REACTIVACION">REACTIVACIÓN</option>
                </select>
                <InputError :message="$page.props.errors.estado_cliente" class="mt-2" />
                <InputLabel for="telefonos" value="Teléfono adicional" />
                <TextInput id="telefonos" v-model="form.telefono_add" type="text"  autocomplete="telefono_add" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.telefono_add" class="mt-2" />
                <InputLabel for="costo_adicional" value="Costo adicional" />
                <TextInput id="costo_adicional" v-model="form.costo_adicional" type="text"  autocomplete="costo_adicional" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.costo_adicional" class="mt-2" />
                <InputLabel for="descuento" value="Descuento" />
                <TextInput id="descuento" v-model="form.descuento" type="text"  autocomplete="descuento" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.descuento" class="mt-2" />
                <InputLabel for="tipo_instalacion" value="Tipo de instalación" />
                <select id="tipo-instalacion-select" v-model="form.tipo_instalacion" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione un tipo instalacion</option>
                  <option value="MENOR A 3 PISOS AEREA">MENOR A 3 PISOS AEREA</option>
                  <option value="MENOR A 3 PISOS ENTUBADA">MENOR A 3 PISOS ENTUBADA</option>
                  <option value="MAYOR A 3 PISOS">MAYOR A 3 PISOS</option>
                </select>
                <InputError :message="$page.props.errors.tipo_instalacion" class="mt-2" />
                <InputLabel for="fecha_pactada" :min="minDate" value="Fecha pactada:  DD-MM-AAAA" />
                <TextInput id="observacion" v-model="form.fecha_pactada" type="date"  autocomplete="fecha_pactada" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.fecha_pactada" class="mt-2" />
                <InputLabel for="hora_pactada" value="hora_pactada : HH:MM" />
                <TextInput id="hora_pactada" v-model="form.hora_pactada" type="time" min="00:00" max="23:59" autocomplete="hora_pactada" class="mt-1 block w-full" />
                <InputError :message="$page.props.errors.hora_pactada" class="mt-2" />
                <InputLabel for="zona" value="Zona" />
                <select id="zona-select" v-model="state.selectedZonaId" @change="filtrarNapsPorZona" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option value="">Filtrar NAPS por Zona</option>
                    <option v-for="zona in zonas" :value="zona.id">{{ zona.nombre }}</option>
                </select>
                <InputLabel for="latitud_residencia" value="Latitud de residencia: " />
                <TextInput id="latitud"  type="text" v-model="state.selectedResidencia.latitud" :readonly="true" autocomplete="latitud" class="mt-1 block w-full"/>
                <InputLabel for="longitud_residencia" value="Longitud de residencia: " />
                <TextInput id="longitud"  type="text" v-model="state.selectedResidencia.longitud" :readonly="true" autocomplete="longitud" class="mt-1 block w-full"/>
                <button id="ubicar-residencia" @click="openModal" class="ml-2 mt-4 mb-2 text-white bg-indigo-500 hover:bg-indigo-700 py-2 px-4 rounded">VER NAPS EN LA ZONA</button>

                <!-- Aquí incluimos el modal -->
                <Modal :show="showModal" @close="closeModal">
                    <template #default>
                        <!-- Contenido del modal -->
                        <h3 class="mt-4 ml-4 text-lg leading-6 font-medium text-gray-900">Ubicación de la residencia</h3>
                        <p class="mt-4 ml-4 text-sm text-gray-500">Ubicar la nap mas cercana para conectar al cliente</p>
                        <!-- Aquí puedes agregar más contenido relevante al modal -->
                        <div class="mt-4" >
                            <div :naps="naps" id="map" style="height: 450px; width:100 hv; margin: auto;" class="h-screen w-full flex items-center justify-center"></div>
                        </div>
                        <!-- opcional-->
                        <PrimaryButton class="ml-2 mt-4 mb-2" @click="closeModal" >Cerrar</PrimaryButton>
                    </template>
                </Modal>
                <InputLabel for="nap" value="NAP/ N° Puertos / N° Activos" />
                <select id="nap-select" v-model="form.nap_id" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-white dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option value="">Seleccione una Nap</option>
                    <option v-for="nap in state.filteredNaps" :value="nap.id">{{ nap.codigo }}  / {{ nap.numero_puertos }} puertos / {{nap.activos_count}} activos</option>
                </select>
                <InputError :message="$page.props.errors.nap_id" class="mt-2" />
                <InputLabel for="distancia_nap" value="Distancia de residencia a la NAP (metraje)" />
                <TextInput id="distancia_nap" v-model="form.distancia_nap" type="text"  autocomplete="distancia_nap" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.distancia_nap" class="mt-2" />
                <InputLabel for="cid" value="C I D" />
                <TextInput id="cid"  v-model="form.cid" type="text" autocomplete="cid" class="mt-1 block w-full" />
                <InputError :message="$page.props.errors.cid" class="mt-2" />

                <InputLabel for="observacion" value="Observación" />
                <TextInput id="observacion" v-model="form.observacion" type="text"  autocomplete="observacion" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.observacion" class="mt-2" />
            </div>
    </template>

    <template #actions>
        <PrimaryButton @click="goBackUsingHistory" class="mr-6">
            <Link href="/instalacions">REGRESAR</Link>
        </PrimaryButton>

        <PrimaryButton>
            Actualizar
        </PrimaryButton>


    </template>

    </FormSection>

</template>




