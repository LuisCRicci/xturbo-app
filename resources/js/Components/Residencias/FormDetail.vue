<script>
export default { name : 'ResidenciaFormDetail' }
</script>

<script setup>
import {  onMounted } from 'vue';
import FormSection from '@/Components/FormSection.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import ImageComponent from '@/Components/Common/ImageComponent.vue';
import VideoComponent from '@/Components/Common/VideoComponent.vue';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import 'leaflet-gps';
import 'leaflet-providers';

const props = defineProps({
  form: {type: Object, required: true},
});

const emit = defineEmits(['submit']);

// Function to go back
const goBackUsingHistory = () => {
  window.history.back();
};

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
  const map = L.map('map',).setView([props.form.latitud, props.form.longitud], 13);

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

  // Add fixed marker
  const marker = L.marker([props.form.latitud, props.form.longitud]).addTo(map);

  // Center map on the marker
  map.setView([props.form.latitud, props.form.longitud], 17);

  // Add GPS control
  const gpsControl = new L.control.gps({
    autoactivate: false,
    autocenter: true,
    title: 'GPS',
  }).addTo(map);
});
</script>

<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            Ver Residencia
        </template>

        <template #form >
            <div class="col-span-6 sm:col-span-6">
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Nombre Completo: {{
                        form && form.persona
                            ? form.persona.nombre_completo
                            : ''
                    }}
                </div>
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Teléfono Personal: {{
                     form.persona
                            ? form.persona.telefonop
                            : ''
                    }}
                </div>
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Número de Identificación: {{
                     form.persona
                            ? form.persona.numero_documento
                            : ''
                    }}
                </div>
                <!-- Agregar campos adicionales del formulario -->
                <InputLabel for="cid" value="CID" />
                <div id="cid">
                    <ul v-if="form.instalacions && form.instalacions.length > 0">
                        <li v-for="instalacion in form.instalacions" :key="instalacion.id">
                            <TextInput :id="'cid-' + instalacion.id" v-model="instalacion.cid" type="text" readonly autocomplete="cid" class="mt-1 block w-full"/>
                        </li>
                    </ul>
                    <p v-else>Residencia en espera de instalación</p>
                </div>

                <InputLabel for="tipo" value="tipo" />
                <TextInput id="tipo" v-model="form.tipo" type="text" readonly autocomplete="tipo" class="mt-1 block w-full"/>

                <InputLabel for="departamento" value="Departamento" />
                <TextInput id="departamento"  v-model="form.departamento" type="text" readonly autocomplete="departamento" class="mt-1 block w-full"/>

                <InputLabel for="provincia" value="Provincia" />
                <TextInput id="provincia" v-model="form.provincia" type="text" readonly autocomplete="provincia" class="mt-1 block w-full"/>

                <InputLabel for="distrito" value="Distrito" />
                <TextInput id="nodo" v-model="form.distrito" type="text" readonly autocomplete="distrito" class="mt-1 block w-full"/>

                <InputLabel for="zona" value="Zona" />
                <TextInput id="zona" v-model="form.zona" type="text" readonly autocomplete="zona" class="mt-1 block w-full"/>

                <InputLabel for="direccion" value="Direccion" />
                <TextInput id="direccion" v-model="form.direccion" type="text" readonly autocomplete="direccion" class="mt-1 block w-full"/>

                <InputLabel for="referencia" value="Referencia" />
                <TextInput id="referencia" v-model="form.referencia" type="text" readonly autocomplete="referencia" class="mt-1 block w-full"/>

                <InputLabel for="detalle_plan" value="Plan" />
                <TextInput id="detalle_plan" v-model="form.detalle_plan" type="text" readonly autocomplete="detalle_plan" class="mt-1 block w-full"/>

                <InputLabel for="latitud" value="latitud" />
                <TextInput id="latitud" v-model="form.latitud" type="text" readonly autocomplete="latitud" class="mt-1 block w-full"/>

                <InputLabel for="longitud" value="Longitud" />
                <TextInput id="longitud" v-model="form.longitud" type="text" readonly autocomplete="longitud" class="mt-1 block w-full"/>

                <InputLabel for="medio_venta_id" value="Vendedor" />
                <TextInput
                id="medio_venta_id"
                v-model="form.medio_venta.nombre"
                type="text"
                readonly
                autocomplete="medio_venta_id"class="mt-1 block w-full" />

                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" readonly class="mt-1 block w-full" />

                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" readonly class="mt-1 block w-full" />

                <div class="mt-4" >
                    <div id="map" style="height: 450px; width:100 hv; margin: auto;" class="h-screen w-full flex items-center justify-center"></div>
                </div>
                <!--EVIDENCIAS A CARGAR -->

                <!-- EVIDENCIA 1 -->
                <div class="mt-4">
                    <InputLabel for="uri_foto_doc_frente" value="Imagen evidencia 1/Documento lado A" />
                    <component :is="getComponentType(form.uri_foto_doc_frente)" :src="'/storage/' + form.uri_foto_doc_frente"/>
                </div>

                <!-- EVIDENCIA 2 -->
                <div class="mt-4">
                    <InputLabel for="uri_foto_doc_dorso" value="Imagen evidencia 2/Documento lado B" />
                    <component :is="getComponentType(form.uri_foto_doc_dorso)" :src="'/storage/' + form.uri_foto_doc_dorso"/>
                </div>

                <!-- EVIDENCIA 3 -->
                <div class="mt-4">
                    <InputLabel for="uri_foto_recibo" value="Imagen evidencia 3/Recibo" />
                    <component :is="getComponentType(form.uri_foto_recibo)" :src="'/storage/' + form.uri_foto_recibo"/>
                </div>

                <!-- EVIDENCIA 4 -->
                <div class="mt-4">
                    <InputLabel for="uri_foto_fachada" value="Imagen evidencia 4/Fachada" />
                    <component :is="getComponentType(form.uri_foto_fachada)" :src="'/storage/' + form.uri_foto_fachada"/>
                </div>

            </div>
        </template>
        <template #actions>
            <PrimaryButton @click="goBackUsingHistory">
                Regresar a la lista de Residencias
            </PrimaryButton>
        </template>
    </FormSection>
</template>
