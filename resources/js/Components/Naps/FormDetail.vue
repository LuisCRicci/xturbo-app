<script>
    export default { name : 'NapFormDetail',}
</script>

<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import 'leaflet-gps';
import { onMounted } from 'vue';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import 'leaflet-providers';

const props = defineProps({ form : {  type: Object, required: true }})
defineEmits(['submit'])
// modificar la funcion para que vuelva a la pagina anterior
const goBackUsingHistory = () => { window.history.back(); };
onMounted(() => {
  const map = L.map('map',).setView([props.form.latitud, props.form.longitud], 13);
  const esriWorldImageryLayer = L.tileLayer.provider('Esri.WorldImagery',{ maxZoom: 24, maxNativeZoom: 17 } );
  const openStreetMapLayer = L.tileLayer.provider('OpenStreetMap.Mapnik', { maxZoom: 24, maxNativeZoom: 18});
  const baseLayers = { "OpenStreetMap": openStreetMapLayer, "Esri WorldImagery": esriWorldImageryLayer };
  L.control.layers(baseLayers).addTo(map);
  // Add default layer to map
  openStreetMapLayer.addTo(map);
  // Add fixed marker
  const marker = L.marker([props.form.latitud, props.form.longitud]).addTo(map);
  // Center map on the marker
  map.setView([props.form.latitud, props.form.longitud], 17);
  // Add GPS control
  const gpsControl = new L.control.gps({ autoactivate: false, autocenter: true, title: 'GPS' }).addTo(map); });
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
           Ver Nap
        </template>
        <template #form >
            <div class="col-span-6 sm:col-span-6">

                <InputLabel for="estado" value="Estado" />
                <TextInput id="estado" v-model="form.estado" type="text" readonly autocomplete="codigo" class="mt-1 block w-full"/>

                <InputLabel for="codigo" value="Código" />
                <TextInput id="codigo" v-model="form.codigo" type="text" readonly autocomplete="codigo" class="mt-1 block w-full"/>

                <InputLabel for="potencia" value="Potencia en la NAP"/>
                <TextInput id="poencia"  v-model="form.potencia" readonly autocomplete="potencia" class="mt-1 block w-full"/>

                <InputLabel for="numero_puertos" value="Numero de Puertos"/>
                <TextInput id="numero_puertos"  v-model="form.numero_puertos" readonly autocomplete="numero_puertos" class="mt-1 block w-full"/>

                <InputLabel for="zona_id" value="Zona"/>
                <TextInput  id="zona_id" v-model="form.zona.nombre"  type="text" readonly autocomplete="zona_id"  class="mt-1 block w-full"/>

                <InputLabel for="nodo_id" value="Nodo"/>
                <TextInput id="zona_id" v-model="form.nodo.codigo_interno" type="text" readonly autocomplete="zona_id" class="mt-1 block w-full"/>

                <InputLabel for="latitud" value="Latitud"/>
                <TextInput id="latitud"  v-model="form.latitud" type="text" readonly autocomplete="latitud" class="mt-1 block w-full"/>

                <InputLabel for="longitud" value="Longitud" />
                <TextInput id="longitud" v-model="form.longitud" type="text" readonly autocomplete="longitud" class="mt-1 mb-2 block w-full"/>

                <div>
                    <div id="map" style="height: 450px; width:100 hv; margin: auto;" class="h-screen w-full flex items-center justify-center"></div>
                </div>

                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" readonly class=" block w-full" />

                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" readonly class="mt-1 block w-full" />
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory">
            Regresar a la lista de naps
        </PrimaryButton>
    </template>

    </FormSection>

</template>




