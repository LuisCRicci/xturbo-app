<script>
export default { name : 'InstalacionForm',}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'
import axios from 'axios'
import { ref , reactive, onMounted, watch } from 'vue'
import Modal from '@/Components/Modal.vue';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import 'leaflet-gps';
import 'leaflet-providers';
import 'leaflet-draw/dist/leaflet.draw.css';
import 'leaflet-draw';
import * as turf from '@turf/turf';
const props = defineProps({ form: Object, plans: Object, instalacion: Object, nodos: Object,residencias:Object, naps: Object, zonas:Object})
const emit = defineEmits(['submit'])
const state = reactive({
  selectedZonaId: '',
  filteredNaps: [],
  nextCorrelativo: '',
  generatedCID: '',
  selectedResidencia: { latitud: '', longitud: '',  direccion:'', zona: '',  uri_foto_fachada: '', uri_foto_doc_frente: '', persona: { nombre_completo: '', telefonop: ''} }
})
const showModal = ref(false);
let map = null; // Almacena la referencia al mapa
let napMarkers = []; // Almacena los marcadores de NAPs
let residenciaMarker = null; // Variable global para el marcador de residencia

const actualizarResidencia = () => {
  const selectedResidencia = props.residencias.find(residencia => residencia.id === props.form.residencia_id);
  if (selectedResidencia) {
    state.selectedResidencia = { ...selectedResidencia, persona: selectedResidencia.persona || { nombre_completo: '', telefonop: '' } };
    //// Actualiza el select de la zona automáticamente
    const zonaSeleccionada = props.zonas.find(zona => zona.nombre === selectedResidencia.zona);
    state.selectedZonaId = zonaSeleccionada ? zonaSeleccionada.id : '';
  } else { state.selectedResidencia = { latitud: '', longitud: '', direccion:'', zona: '', uri_foto_fachada: '', uri_foto_doc_frente: '', persona: { nombre_completo: '', telefonop: ''} };
  state.selectedZonaId = '';
  }
};

const fetchingCorrelativo = reactive({ status: false })
const filtrarNapsPorZona = () => {
  if (state.selectedZonaId) {
    axios.post('/filtered-naps', { zona_id: state.selectedZonaId })
      .then((response) => { state.filteredNaps = response.data })
      .catch((error) => {console.error('Error al filtrar NAPs por zona:', error)})
  } else {state.filteredNaps = props.naps }
}
const fetchNextCorrelativo = async () => {
  if (fetchingCorrelativo.status) return
  fetchingCorrelativo.status = true
  try {
    const response = await axios.get(`/get-next-correlativo/${props.form.nodo_id}`)
    state.nextCorrelativo = response.data
  } catch (error) { console.error('Error al obtener el siguiente correlativo:', error)
  } finally { fetchingCorrelativo.status = false}
}
const goBackUsingHistory = () => { window.history.back()}
const openModal = (event) => {
  event.preventDefault();
  showModal.value = true;

  setTimeout(() => {
    try {
      if (!map) {
        inicializarMapa();
      } else {
        actualizarMapa();
      }
      // Limpia los marcadores de NAPs anteriores
      napMarkers.forEach(marker => map.removeLayer(marker));
      napMarkers = [];
      // Agrega marcadores de las NAPs filtradas e implementar un botón para seleccionar la NAP
      state.filteredNaps.forEach(nap => agregarMarcadorNAP(nap));
    } catch (error) {
      console.error('Error al inicializar o actualizar el mapa:', error);
    }
  }, 500);
}
watch(showModal, (newVal) => {
  if (newVal && !map) {
    setTimeout(() => {
      inicializarMapa();
      map.invalidateSize();
    }, 100); // Pequeño retraso para asegurarse de que el modal esté completamente renderizado
  }
});
function inicializarMapa() {
  map = L.map('map').setView([state.selectedResidencia.latitud, state.selectedResidencia.longitud], 17);
  const esriWorldImageryLayer = L.tileLayer.provider('Esri.WorldImagery', { maxZoom: 24, maxNativeZoom: 17 });
  const openStreetMapLayer = L.tileLayer.provider('OpenStreetMap.Mapnik', { maxZoom: 24, maxNativeZoom: 18 });
  const baseLayers = { "OpenStreetMap": openStreetMapLayer, "Esri WorldImagery": esriWorldImageryLayer };
  L.control.layers(baseLayers).addTo(map);
  openStreetMapLayer.addTo(map);

  const IconRes = L.icon({ iconUrl: '/storage/images/pin-yellow.png', iconSize: [40, 45], iconAnchor: [19, 45], popupAnchor: [1, -35] });
  const popupContent = `<div><p>Dirección: ${state.selectedResidencia.direccion}</p></div>`;
  if (state.selectedResidencia.latitud && state.selectedResidencia.longitud) {
    L.marker([state.selectedResidencia.latitud, state.selectedResidencia.longitud], { icon: IconRes, title: 'Residencia' })
      .addTo(map)
      .bindPopup(popupContent);
  }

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
}

function actualizarMapa() {
  if (!map) return;

  // Eliminar marcador anterior si existe
  if (residenciaMarker) {
    map.removeLayer(residenciaMarker);
  }

  // Verificar si hay coordenadas válidas
  if (state.selectedResidencia.latitud && state.selectedResidencia.longitud) {
    const IconRes = L.icon({
      iconUrl: '/storage/images/pin-yellow.png',
      iconSize: [40, 45],
      iconAnchor: [19, 45],
      popupAnchor: [1, -35],
    });

    const popupContent = `<div><p>Dirección: ${state.selectedResidencia.direccion}</p></div>`;

    // Crear un nuevo marcador y agregarlo al mapa
    residenciaMarker = L.marker(
      [state.selectedResidencia.latitud, state.selectedResidencia.longitud],
      { icon: IconRes, title: 'Residencia' }
    ).addTo(map).bindPopup(popupContent);

    // Centrar el mapa en el nuevo marcador
    map.setView([state.selectedResidencia.latitud, state.selectedResidencia.longitud], 17);
  }
}


/*
function actualizarMapa() {
  map.setView([state.selectedResidencia.latitud, state.selectedResidencia.longitud], 17);
}
*/

function agregarMarcadorNAP(nap) {
  const popupContent = `
    <div>
      <h3>NAP: ${nap.codigo}</h3>
      <p style="font-weight: bold; color: blue;">Estado: ${nap.estado}</p>
      <p>N° puertos: ${nap.numero_puertos}</p>
      <p>N° Activos: ${nap.activos_count}</p>
      <p>N° Nuevas: ${nap.nuevas_instalaciones_count}</p>
      <p>N° Reactivación: ${nap.reactivaciones_count}</p>
      <p>N° Suspensión: ${nap.suspendidos_count}</p>
      <p>Nodo: ${nap.nodo.nombre}-(${nap.nodo.id})-${nap.nodo.codigo_interno}</p>
      <button
        class="select-nap-btn bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
        onclick="selectNapFromMap(event, ${nap.id})"
      >
        Seleccionar NAP
      </button>
    </div>`;

  const marcador = L.marker([nap.latitud, nap.longitud], { title: nap.codigo })
    .addTo(map)
    .bindPopup(popupContent);
  napMarkers.push(marcador);
}
const closeModal = (event) => {
    event.preventDefault();
  showModal.value = false;
};

window.selectNapFromMap = async(event, napId) => {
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
    // Establecer el valor del nodo en el select correspondiente
    props.form.nodo_id = selectedNap.nodo.id;
    // Obtener el correlativo
    await fetchNextCorrelativo();
    // Generar el CID utilizando el nodo seleccionado
    const cid = `${state.nextCorrelativo}-${selectedNap.nodo.codigo_interno}`;
    props.form.cid = cid;
    state.generatedCID = cid; // Asigna el valor al estado reactivo
    // Actualizar el campo en la interfaz
    document.getElementById('cid').value = cid;
    // Cerrar el modal
    showModal.value = false;
    map.closePopup();
};


onMounted(() => {

  if (props.form.nodo_id) { fetchNextCorrelativo() }
  if (props.form.residencia_id) { actualizarResidencia(); }
  window.selectNapFromMap = selectNapFromMap;
})
watch(() => props.form.residencia_id, actualizarResidencia); actualizarMapa(); // Actualiza el mapa después de cambiar la residencia
watch(() => props.naps, filtrarNapsPorZona)
watch(() => state.selectedZonaId, filtrarNapsPorZona)

</script>
<template>
  <FormSection @submitted="$emit('submit')">
    <template #title>
      Crear Instalación
    </template>
    <template #description>
      <div class="mt-2 text-sm text-gray-600">
        Crea una nueva instalación
      </div>
    </template>
    <template #form>
      <div class="col-span-6 sm:col-span-6">
        <InputLabel for="residencia" value="🏠 SELECCIONA UNA RESIDENCIA EN ESPERA:" />
        <select id="residencia-select"
                class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                v-model="form.residencia_id">
          <option value="">Zona/Persona/Direccion/Telefono</option>
          <option v-for="residencia in residencias" :value="residencia.id">
            🗾{{ residencia.zona }}/🧖{{ residencia.persona ? residencia.persona.nombre_completo : 'Sin persona' }} /🗺️{{ residencia.direccion }} /📞{{ residencia.persona ? residencia.persona.telefonop : 'Sin telefono' }}
        </option>
        </select>
        <InputError :message="$page.props.errors.residencia_id" class="mt-2" />

        <div id="datos-persona-residencia" >
            <div  v-if="state.selectedResidencia.persona.nombre_completo" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                Cliente: {{ state.selectedResidencia.persona.nombre_completo }}
            </div>
            <div v-if="state.selectedResidencia.persona.telefonop" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                Telefono Personal: {{ state.selectedResidencia.persona.telefonop }}
            </div>
            <div v-if="state.selectedResidencia.direccion" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                Dirección: {{ state.selectedResidencia.direccion }}
            </div>
            <div v-if="state.selectedResidencia.zona" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                Zona: {{ state.selectedResidencia.zona }}
            </div>
            <div v-if="state.selectedResidencia.detalle_plan" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                Plan venta: {{ state.selectedResidencia.detalle_plan}}
            </div>
            <!-- IMAGEN FACHADA -->
            <div  class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" v-if="state.selectedResidencia.uri_foto_fachada">
                <InputLabel for="uri_foto_fachada" value="Fachada" class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center"/>
                <img :src="`/storage/${state.selectedResidencia.uri_foto_fachada}`" alt="Foto de Fachada" class="mt-2 w-full" />
            </div>
            <!-- IMAGEN DOCUEMENTO -->
            <div  class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" v-if="state.selectedResidencia.uri_foto_doc_frente">
                <InputLabel for="uri_foto_doc_frente" value="Documento lado A" class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" />
                <!-- Aquí mostrar imagen uri_foto_doc_frente -->
                <img :src="`/storage/${state.selectedResidencia.uri_foto_doc_frente}`" alt="Foto del Documento de Identidad (Frente)" class="mt-2 w-full" />
            </div>
        </div>
        <InputLabel for="zona" value="🗾 Zona" />
        <select id="zona-select"  v-model="state.selectedZonaId" @change="filtrarNapsPorZona" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
          <option value="">Seleccione Zona</option>
          <option v-for="zona in zonas" :value="zona.id">{{ zona.nombre }}</option>
        </select>
        <InputLabel for="estado_cliente" value="🎫 Estado como cliente" />
        <select id="tipo-instalacion-select"
                class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                v-model="form.estado_cliente">
          <option value="">Seleccione estado del cliente</option>
          <option value="NUEVO">NUEVO</option>
          <option value="ACTIVO">ACTIVO</option>
          <option value="SUSPENDIDO">SUSPENDIDO</option>
          <option value="INACTIVO">INACTIVO</option>
          <option value="DEUDOR">DEUDOR</option>
          <option value="REACTIVACION">REACTIVACIÓN</option>
        </select>
        <InputError :message="$page.props.errors.estado_cliente" class="mt-2" />
        <InputLabel for="telefono adicional" value="📞 Telefono adicional" />
        <TextInput id="telefonos" v-model="form.telefono_add" type="text" autocomplete="telefono_add" class="mt-1 block w-full" />
        <InputError :message="$page.props.errors.telefono_add" class="mt-2" />

        <InputLabel for="plan_id" value="🚀 Plan solicitado" />
        <select id="plans-select" v-model="form.plan_id" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
          <option value="">Seleccione un plan</option>
          <option v-for="plan in plans" :value="plan.id"> {{ plan.nombre }}/{{ plan.estado }}</option>
        </select>
        <InputError :message="$page.props.errors.plan_id" class="mt-2" />
        <InputLabel for=" tipo_instalacion" value="♦️ Tipo de instalación" />
        <select id="tipo-instalacion-select" v-model="form.tipo_instalacion" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
          <option value="">Seleccione un tipo instalación</option>
          <option value="MENOR A 3 PISOS AEREA">MENOR A 3 PISOS AEREA</option>
          <option value="MENOR A 3 PISOS ENTUBADA">MENOR A 3 PISOS ENTUBADA</option>
          <option value="MAYOR A 3 PISOS">MAYOR A 3 PISOS</option>
        </select>
        <InputError :message="$page.props.errors.tipo_instalacion" class="mt-2" />
        <InputLabel for="fecha_pactada" value="📅 Fecha pactada" />
        <TextInput id="fecha_pactada" v-model="form.fecha_pactada" type="date" :min="minDate" autocomplete="fecha_pactada" class="mt-1 block w-full" />
        <InputError :message="$page.props.errors.fecha_pactada" class="mt-2" />
        <InputLabel for="hora_pactada" value="🕑 hora pactada" />
        <TextInput id="hora_pactada" v-model="form.hora_pactada" type="time" autocomplete="hora_pactada" class="mt-1 block w-full" />
        <InputError :message="$page.props.errors.hora_pactada" class="mt-2" />

        <InputLabel for="latitud_residencia" value="🌐 Latitud de residencia: " />
        <TextInput id="latitud"  type="text" v-model="state.selectedResidencia.latitud" :readonly="true" autocomplete="latitud" class="mt-1 block w-full"/>
        <InputLabel for="longitud_residencia" value="🌐 Longitud de residencia: " />
        <TextInput id="longitud"  type="text" v-model="state.selectedResidencia.longitud" :readonly="true" autocomplete="longitud" class="mt-1 block w-full"/>
        <button id="ubicar-residencia" @click="openModal" class="ml-2 mt-4 mb-2 text-white bg-indigo-500 hover:bg-indigo-700 py-2 px-4 rounded">Seleccionar NAP desde el mapa</button>
        <!-- Aquí incluimos el modal -->
        <Modal :show="showModal" @close="closeModal">
            <template #default>
                <h3 class="mt-4 ml-4 text-lg leading-6 font-medium text-gray-900">Ubicación de la residencia</h3>
                <p class="mt-4 ml-4 text-sm text-gray-500">Ubicar la nap mas cercana para conectar al cliente</p>
                <div class="mt-4" >
                    <div :naps="naps" id="map" style="height: 450px; width:100%; margin: auto;" class="h-screen w-full flex items-center justify-center"></div>
                </div>
                <PrimaryButton class="ml-2 mt-4 mb-2" @click="closeModal">Cerrar</PrimaryButton>
            </template>
        </Modal>
        <InputLabel for="nap" value="🍱 NAP/ N° Puertos / N° Activos" />
        <select id="nap-select" v-model="form.nap_id" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
          <option value="">Seleccione una Nap</option>
          <option v-for="nap in state.filteredNaps" :key="nap.id" :value="nap.id">{{ nap.codigo }}  / {{ nap.numero_puertos }} puertos / {{nap.activos_count}} activos</option>
        </select>
        <InputError :message="$page.props.errors.nap_id" class="mt-2" />
        <InputLabel for="distancia_nap" value="〰️Distancia de residencia a la NAP (metraje)" />
        <TextInput id="distancia_nap" v-model="form.distancia_nap" type="text" autocomplete="distancia_nap" class="mt-1 block w-full" />
        <InputError :message="$page.props.errors.distancia_nap" class="mt-2" />
        <InputLabel for="costo_adicional" value="Costo adicional" />
        <TextInput id="costo_adicional" v-model="form.costo_adicional" type="text" autocomplete="costo_adicional" class="mt-1 block w-full" />
        <InputError :message="$page.props.errors.costo_adicional" class="mt-2" />
        <InputLabel for="descuento" value="Descuento" />
        <TextInput id="descuento" v-model="form.descuento" type="text" autocomplete="descuento" class="mt-1 block w-full" />
        <InputError :message="$page.props.errors.descuento" class="mt-2" />
        <InputLabel for="aviso" value="A TENER EN CUENTA: Al seleccionar el nodo se genera el CID elige correctamente, al seleccionar mas de una vez se generan correlativos sin usar " class="text-6xl font-extrabold text-indigo-600 text-center" />
        <InputLabel for="nodos" value="❄️ Nodo/OLT/Correlativo" />
        <select id="nodos-select" v-model="form.nodo_id" @change="fetchNextCorrelativo" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
          <option value="">Seleccione un Nodo/OLT/Correlativo</option>
          <option v-for="nodo in nodos" :value="nodo.id">{{ nodo.id }} /{{ nodo.nombre }}-{{ nodo.codigo_interno }} / {{ nodo.codigo_correlativo }}</option>
        </select>
        <InputError :message="$page.props.errors.nodo_id" class="mt-2" />
        <div id="cid-generado"class="mt-4 w-full bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
            CID generado: {{ state.generatedCID }}
             <!-- Aquí mostrar el CID generado: opcional
            CID generado: {{ state.nextCorrelativo ? `${state.nextCorrelativo}-${form.nodo_id}` : '' }} -->
        </div>
        <InputLabel for="cid" value="CORRECCION DE ERROR: Si ha tenido un error al seleccionar el nodo inicialmente, terminado este registro debe eliminar el CID generado por error en la tabla nodos" />
        <InputLabel for="cid" value="C I D " />
        <TextInput id="cid" v-model="form.cid" type="text" autocomplete="cid" class="mt-1 block w-full" />
        <InputError :message="$page.props.errors.cid" class="mt-2" />
        <InputLabel for="observacion" value="👁️ Observación" />
        <TextInput id="observacion" v-model="form.observacion" type="text" autocomplete="observacion" class="mt-1 block w-full" />
        <InputError :message="$page.props.errors.observacion" class="mt-2" />
      </div>
    </template>
    <template #actions>
      <SecondaryButton @click="goBackUsingHistory" class="mr-6 bg-gray-200 text-gray-800 hover:bg-gray-500"><Link href="/instalacions" >REGRESAR</Link></SecondaryButton>
      <PrimaryButton>  Crear </PrimaryButton>
    </template>
  </FormSection>
</template>
