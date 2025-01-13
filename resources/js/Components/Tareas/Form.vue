<script>
export default { name : 'TareaForm'}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'
import CollectionSelector from '@/Components/Common/CollectionSelector.vue';
import { ref , watch} from 'vue'

const props = defineProps({ form :Object, instalacions : Object, encargados : Object});
const emit = defineEmits(['submit']);
const selectedEncargados = ref([]);
watch(() => props.form.instalacion_id, (newInstalacionId) => {
    if (newInstalacionId) {
        selectedInstalacion.value = props.instalacions.find(instalacion => instalacion.id === newInstalacionId);
    } else { selectedInstalacion.value = null; }
});
const selectedInstalacion = ref(null);
const handleSubmit = () => {
    props.form.encargados = selectedEncargados.value.map(item => item.id);
    emit('submit');
};
const goBackUsingHistory = () => {
  window.history.back();
};
</script>
<template>
    <FormSection @submitted="handleSubmit">
        <template #title>
            Crear Tarea
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                Crea nueva tarea
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <InputLabel for="instalacion_id" value="Asociar la instalación: CID/Persona/Fecha y hora pactada /Estado instalacion" />
                <select id="Instalacion-select" v-model="form.instalacion_id" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option value="">CID / Persona / Fecha y hora pactada / Estado</option>
                    <option v-for="instalacion in instalacions" :value="instalacion.id">
                    🧬{{ instalacion.cid}}  🧖{{instalacion.residencia.persona.nombre_completo}}  🗓️{{ instalacion.fecha_pactada}} ⌚{{ instalacion.hora_pactada}} ▶️{{ instalacion.estado_cliente}}
                    </option>
                </select>
                <InputError :message="$page.props.errors.instalacion_id" class="mt-2" />
                <div v-if="selectedInstalacion">
                    <div class="w-full bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
                        CID: {{ selectedInstalacion.cid }}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Fecha Acordada: {{ selectedInstalacion.fecha_pactada }}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Hora Acordada: {{ selectedInstalacion.hora_pactada }}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Cliente: {{ selectedInstalacion.residencia.persona.nombre_completo }}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Telefono Personal: {{ selectedInstalacion.residencia.persona.telefonop }}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Telefono adicional: {{ selectedInstalacion.telefono_add }}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Departamento: {{ selectedInstalacion.residencia.departamento_nombre}}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Provincia: {{ selectedInstalacion.residencia.provincia_nombre }}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Distrito: {{ selectedInstalacion.residencia.distrito_nombre }}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Zona: {{ selectedInstalacion.residencia.zona }}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Direccion: {{ selectedInstalacion.residencia.direccion }}
                    </div>

                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Plan: {{ selectedInstalacion.plan.nombre }}
                    </div>
                    <div class="w-full bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
                        Nap: {{ selectedInstalacion.nap.codigo }}
                    </div>
                    <div class="w-full bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
                        Metraje: {{ selectedInstalacion.distancia_nap }}
                    </div>
                    <div class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                        Observacion: {{ selectedInstalacion.observacion }}
                    </div>
                    <!-- IMAGEN FACHADA -->
                    <div  class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" >
                        <InputLabel for="uri_foto_fachada" value="Fachada" class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center"/>
                        <img :src="`/storage/${selectedInstalacion.residencia.uri_foto_fachada}`" alt="Foto de Fachada" class="mt-2 w-full" />
                    </div>
                    <!-- IMAGEN DOCUEMENTO -->
                    <div  class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" >
                        <InputLabel for="uri_foto_doc_frente" value="Documento lado A" class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" />
                        <!-- Aquí mostrar imagen uri_foto_doc_frente -->
                        <img :src="`/storage/${selectedInstalacion.residencia.uri_foto_doc_frente}`" alt="Foto del Documento de Identidad (Frente)" class="mt-2 w-full" />
                    </div>
                </div>
                <div class="mt-8">
                    <h1 class=" text-center">🦾👷👷| 👩‍🚀👨‍🚀 🤖</h1>
                    <InputLabel for="encargados"  value="AQUI PUEDE GESTIONAR LOS ENCARGADOS DE ESTA TAREA" class="text-6xl font-extrabold text-indigo-600 text-center" />
                </div>
                <div>
                    <CollectionSelector  :collection="encargados" v-model:selectedItems = "selectedEncargados"/>
                </div>
                <InputLabel for="estado_tarea" value="Estado de la tarea" />
                <select id="estado-tarea-select" v-model="form.estado" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione estado de la tarea</option>
                  <option value="PENDIENTE">PENDIENTE</option>
                  <option value="EN PROCESO">EN PROCESO</option>
                  <option value="TERMINADA">TERMINADA</option>
                  <option value="DECLINADA">DECLINADA</option>
                </select>
                <InputError :message="$page.props.errors.estado" class="mt-2" />
                <InputLabel for="prioridad" value="Prioridad" />
                <select id="prioridad-select" v-model="form.prioridad" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione la prioridad</option>
                  <option value="BAJA">BAJA</option>
                  <option value="MEDIA">MEDIA</option>
                  <option value="ALTA">ALTA</option>
                </select>
                <InputError :message="$page.props.errors.prioridad" class="mt-2" />
                <InputLabel for="fecha_inicio" value="Fecha Inicio" />
                <TextInput id="fecha_inicio" v-model="form.fecha_inicio" type="date"  autocomplete="fecha_inicio" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.fecha_inicio" class="mt-2" />
                <InputLabel for="hora_inicio" value="Hora Inicio" />
                <TextInput id="hora_inicio" v-model="form.hora_inicio" type="time"  autocomplete="hora_inicio" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.hora_inicio" class="mt-2" />
                <InputLabel for="fecha_fin" value="Fecha Fin" />
                <TextInput id="fecha_fin" v-model="form.fecha_fin" type="date"  autocomplete="fecha_fin" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.fecha_fin" class="mt-2" />
                <InputLabel for="hora_fin" value="Hora Fin " />
                <TextInput id="hora_fin" v-model="form.hora_fin" type="time"  autocomplete="hora_fin" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.hora_fin" class="mt-2" />
                <InputLabel for="observaciones" value="Observaciones" />
                <TextInput id="observaciones" v-model="form.observaciones" type="text"  autocomplete="observaciones" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.observaciones" class="mt-2" />
                <InputLabel for="respuesta_cliente" value= "Respuesta del cliente" />
                <TextInput id="respuesta_cliente" v-model="form.respuesta_cliente" type="text"  autocomplete="respuesta_cliente" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.respuesta_cliente" class="mt-2" />
            </div>
        </template>
        <template #actions>
            <PrimaryButton @click="goBackUsingHistory" class="mr-6">
                <Link href="/tareas">REGRESAR</Link>
            </PrimaryButton>
            <PrimaryButton >
                Crear
            </PrimaryButton>
        </template>
    </FormSection>
</template>
