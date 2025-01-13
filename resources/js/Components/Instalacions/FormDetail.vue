<script>
export default { name : 'InstalacionFormDetail'}
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            Ver Instalación
        </template>
        <template #form >
            <div class="col-span-6 sm:col-span-6">
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Cliente: {{ form && form.residencia && form.residencia.persona ? form.residencia.persona.nombre_completo : ''}}
                </div>
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Teléfono Personal: {{ form && form.residencia && form.residencia.persona  ? form.residencia.persona.telefonop  : ''}}
                </div>
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Dirección: {{ form && form.residencia ? form.residencia.direccion  : '' }}
                </div>
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Zona: {{ form && form.residencia  ? form.residencia.zona  : ''}}
                </div>
                <div  class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" v-if="form.residencia.uri_foto_fachada">
                    <InputLabel for="uri_foto_fachada" value="Fachada" class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center"/>
                    <img :src="`/storage/${form.residencia.uri_foto_fachada}`" alt="Foto de Fachada" class="mt-2 w-full" />
                </div>
                <!-- IMAGEN DOCUEMENTO -->
                <div  class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" v-if="form.residencia.uri_foto_doc_frente">
                    <InputLabel for="uri_foto_doc_frente" value="Documento lado A" class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" />
                    <!-- Aquí mostrar imagen uri_foto_doc_frente -->
                    <img :src="`/storage/${form.residencia.uri_foto_doc_frente}`" alt="Foto del Documento de Identidad (Frente)" class="mt-2 w-full" />
                </div>
                <!-- Agregar campos adicionales del formulario -->
                <div class="mt-4" >
                    <div id="map" style="height: 450px; width:100 hv; margin: auto;" class="h-screen w-full flex items-center justify-center"></div>
                </div>
                <InputLabel for="estado_cliente" value="Estado como cliente" />
                <TextInput id="estado_cliente" v-model="form.estado_cliente" type="text" readonly autocomplete="estado_cliente" class="mt-1 block w-full"/>
                <InputLabel for="departamento" value="Departamento" />
                <TextInput id="departamento" v-model="form.residencia.departamento" type="text" readonly class="mt-1 block w-full"/>
                <InputLabel for="provincia" value="Provincia" />
                <TextInput id="provincia" v-model="form.residencia.provincia" type="text" readonly class="mt-1 block w-full"/>
                <InputLabel for="distrito" value="Distrito" />
                <TextInput id="distrito" v-model="form.residencia.distrito" type="text" readonly class="mt-1 block w-full"/>
                <InputLabel for="residencia" value=" Zona de residencia" />
                <TextInput id="costo" v-model="form.residencia.zona" type="text" readonly autocomplete="residencia_id" class="mt-1 block w-full"/>
                <InputLabel for="plan_id" value="Detalle del plan requerido" />
                <TextInput id="plan_id" v-model="form.plan.nombre" type="text" readonly  autocomplete="plan_id" class="mt-1 block w-full"/>
                <InputLabel for="telefono_add" value="Teléfono adicional" />
                <TextInput id="telefono_add" v-model="form.telefono_add" type="text" readonly  autocomplete="telefono_add" class="mt-1 block w-full"/>
                <InputLabel for="costo_adicional" value="Costo adicional" />
                <TextInput id="costo_adicional" v-model="form.costo_adicional" type="text" readonly  autocomplete="costo_adicional" class="mt-1 block w-full"/>
                <InputLabel for="descuento" value="Descuento" />
                <TextInput id="descuento" v-model="form.descuento" type="text" readonly  autocomplete="costo_adicional" class="mt-1 block w-full"/>
                <InputLabel for="tipo_instalacion" value="Tipo de instalación" />
                <TextInput id="tipo_instalacion" v-model="form.tipo_instalacion" type="text" readonly  autocomplete="tipo_instalacion" class="mt-1 block w-full"/>
                <InputLabel for="fecha_pactada" value="Fecha pactada" />
                <TextInput id="fecha_pactada" v-model="form.fecha_pactada" type="text" readonly  autocomplete="fecha_pactada" class="mt-1 block w-full"/>
                <InputLabel for="hora_pactada" value="hora pactada" />
                <TextInput id="hora_pactada" v-model="form.hora_pactada" type="text" readonly  autocomplete="hora_pactada" class="mt-1 block w-full"/>
                <InputLabel for="nap" value="NAP" />
                <TextInput id="nap_id" v-model="form.nap.codigo" type="text" readonly  autocomplete="nap_id" class="mt-1 block w-full"/>
                <InputLabel for="nap" value="Nodo" />
                <TextInput id="nap_id" v-model="form.nap.nodo.codigo_interno" type="text" readonly  autocomplete="nap_id" class="mt-1 block w-full"/>
                <InputLabel for="distancia_nap" value="Distancia de residencia a la NAP (metraje)" />
                <TextInput id="distancia_nap" v-model="form.distancia_nap" type="text" readonly  autocomplete="distancia_nap" class="mt-1 block w-full"/>
                <InputLabel for="cid" value="C I D" />
                <TextInput id="cid" v-model="form.cid" type="text" readonly autocomplete="distancia_nap" class="mt-1 block w-full"/>
                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" readonly class="mt-1 block w-full" />
                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" readonly class="mt-1 block w-full" />
                <InputLabel for="observacion" value="Observación" />
                <TextInput id="observacion" v-model="form.observacion" type="text" readonly autocomplete="observacion" class="mt-1 block w-full"/>

                <br>
                <!-- por desarrollar buscar app/Services/PDFservice e implementar-->
                <div class="col-span-6 sm:col-span-6">
                    <SecondaryButton @click="exportPDF" class="bg-white hover:bg-orange-500 text-orange-500 hover:text-white border-orange-500 border-2 font-bold py-1 px-4 rounded focus:outline-none">
                        Exportar orden de Instalacion PDF
                    </SecondaryButton>
                </div>

            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory">
          Regresar a la lista de Instalaciones
        </PrimaryButton>
    </template>
    </FormSection>
</template>
<script setup>
import { Inertia } from '@inertiajs/inertia';
import FormSection from '@/Components/FormSection.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { ref, computed, onMounted } from 'vue';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import 'leaflet-gps';
import 'leaflet-providers';

const props=defineProps({ form : {type: Object,required: true} })
const instalacion = props.form;
onMounted(() => {
  const map = L.map('map',).setView([instalacion.residencia.latitud, instalacion.residencia.longitud], 13);
  const esriWorldImageryLayer = L.tileLayer.provider('Esri.WorldImagery', {  maxZoom: 24, maxNativeZoom: 17});
  const openStreetMapLayer = L.tileLayer.provider('OpenStreetMap.Mapnik', { maxZoom: 24, maxNativeZoom: 18 });
  const baseLayers = { "OpenStreetMap": openStreetMapLayer, "Esri WorldImagery": esriWorldImageryLayer};
  L.control.layers(baseLayers).addTo(map);
  openStreetMapLayer.addTo(map);
  const napIconDefault = L.icon({
    iconUrl: '/storage/images/location-pin-default.png',
    iconSize: [25, 41], // Ajusta el tamaño del icono según sea necesario
    iconAnchor: [12, 41], // Punto donde el icono se ancla en el mapa
    popupAnchor: [1, -34], // Punto donde aparece el popup
  });
  const popupContentn =
`<div>
    <h3>NAP: ${instalacion.nap.codigo}</h3>
    <p>N° puertos: ${instalacion.nap.numero_puertos}</p>
    <p>N° Activos: ${instalacion.nap.activos_count}</p>
</div>`;
const popupContentr =
    `<div>
      <h3>Cliente:${instalacion.residencia.persona.nombre_completo} </h3>
      <p> ${instalacion.residencia.direccion}</p>
      <p>🎫CID: ${instalacion.cid}</p>
    </div>`;
const residenciaIcon = L.icon({
    iconUrl: '/storage/images/pin-yellow.png',
    iconSize: [25, 41], // Ajusta el tamaño del icono según sea necesario
    iconAnchor: [12,41], // Punto donde el icono se ancla en el mapa
    popupAnchor: [1, -30], // Punto donde aparece el popup
});
  const marker = L.marker([instalacion.residencia.latitud, instalacion.residencia.longitud], { icon: residenciaIcon }).addTo(map).bindPopup(popupContentr);
  const markernap = L.marker([instalacion.nap.latitudn, instalacion.nap.longitudn], { icon: napIconDefault }).addTo(map).bindPopup(popupContentn);
  // Center map on the marker
  map.setView([instalacion.residencia.latitud, instalacion.residencia.longitud], 17);
  const gpsControl = new L.control.gps({
    autoactivate: false,
    autocenter: true,
    title: 'GPS',
  }).addTo(map);
});
defineEmits(['submit'])
const goBackUsingHistory = () => {
  window.history.back();
};
const exportPDF = () => { Inertia.get(route('export.installas', props.form.id));};
</script>
