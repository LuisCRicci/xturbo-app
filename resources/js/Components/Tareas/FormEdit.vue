<script>
export default { name : 'TareaFormEdit'}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'
import { ref, watch } from 'vue';

const props = defineProps({ form : Object, tarea : Object, instalacions : Object, encargados:Array ,encargado_tareas: Array,
    distritoNombre: String , provinciaNombre : String , departamentoNombre: String });
const emit = defineEmits(['submit']);

const selectedEncargados = ref([]);

if (Array.isArray(props.encargado_tareas)) {
    selectedEncargados.value = props.encargado_tareas;
}

// Estar atento a cambios en encargado_tareas para actualizar selectedEncargados
watch(() => props.encargado_tareas, (newEncargado_tareas) => {
    if (Array.isArray(newEncargado_tareas)) {
        selectedEncargados.value = newEncargado_tareas;
    }
});

// Actualiza los encargados del formulario cuando cambie selectedEncargados
watch(selectedEncargados, (newSelectedEncargados) => {
    props.form.encargados = newSelectedEncargados;
});
const goBackUsingHistory = () => {
  window.history.back();
};
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
           Actualizar Tarea
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
               Actualizar Datos de la tarea
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <InputLabel  v-if="props.tarea.instalacion" for="instalacion_id" value="CID  / Estado instalacion/Id Instalacion / id Persona" />
                <select id="nombre_cliente-select" disabled  v-model="form.instalacion_id" v-if="props.tarea.instalacion"
                    class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option value="">CID/estado/Id Instalacion/id persona/Fecha y hora pactada</option>
                    <option v-for="instalacion in instalacions"
                    :value="instalacion.id">
                    🧬{{ instalacion.cid}}  🧖{{instalacion.residencia.persona.nombre_completo}}  🗓️{{ instalacion.fecha_pactada}}⌚{{ instalacion.hora_pactada}} ▶️{{ instalacion.estado_cliente}}
                    </option>
                </select>
                <InputError :message="$page.props.errors.instalacion_id" class="mt-2" />
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
                    CID: {{ props.tarea.instalacion? props.tarea.instalacion.cid: '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Fecha de instalación: {{ props.tarea.instalacion?props.tarea.instalacion.fecha_pactada: '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Hora de instalación: {{ props.tarea.instalacion?props.tarea.instalacion.hora_pactada: '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Cliente: {{ props.tarea.instalacion?.residencia?.persona? props.tarea.instalacion.residencia.persona.nombre_completo: '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Telefono Personal: {{ props.tarea.instalacion?.residencia?.persona? props.tarea.instalacion.residencia.persona.telefonop: '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Telefono adicional: {{ props.tarea.instalacion?props.tarea.instalacion.telefono_add: '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Direccion: {{ props.tarea.instalacion?.residencia ? props.tarea.instalacion.residencia.direccion: '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Zona: {{ props.tarea.instalacion?.residencia ? props.tarea.instalacion.residencia.zona : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                   Distrito: {{ props.distritoNombre }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                   Provincia: {{ props.provinciaNombre }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                   Departamento: {{ props.departamentoNombre }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    plan: {{ props.tarea.instalacion?.plan ? props.tarea.instalacion.plan.nombre : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    costo: s/ {{ props.tarea.instalacion?.plan ? props.tarea.instalacion.plan.costo : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
                    NAP: {{ props.tarea.instalacion?.nap ? props.tarea.instalacion.nap.codigo : '' }}
                </div>
                <div v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" class=" w-full bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
                    Metraje: {{ props.tarea.instalacion? props.tarea.instalacion.distancia_nap: '' }}
                </div>
                <!-- IMAGEN FACHADA -->
                <div  class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" >
                    <InputLabel v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" for="uri_foto_fachada" value="Fachada" class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center"/>
                    <img v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" :src="`/storage/${props.tarea.instalacion.residencia.uri_foto_fachada}`" alt="Foto de Fachada" class="mt-2 w-full" />
                </div>
                <!-- IMAGEN DOCUEMENTO -->
                <div  class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" >
                    <InputLabel v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" for="uri_foto_doc_frente" value="Documento lado A" class="w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center" />
                    <img v-if="props.tarea.instalacion && props.tarea.instalacion.residencia" :src="`/storage/${props.tarea.instalacion.residencia.uri_foto_doc_frente}`" alt="Foto del Documento de Identidad (Frente)" class="mt-2 w-full" />
                </div>
                <!-- Agregar campos adicionales del formulario -->
                <div v-if ="$page.props.user.permissions.includes('create tareas')" >
                    <h1 >🦾👷👷| 👩‍🚀👨‍🚀 🤖</h1>
                    <InputLabel for="nodo" value="Aqui pudes gestionar los encargados de esta tarea " class="text-6xl font-extrabold text-indigo-600 text-center" />
                </div>
                <div v-if ="$page.props.user.permissions.includes('create tareas')">
                    <InputLabel for="name" value="Selecciona los checkbox de los encargados de esta tarea:" />
                    <div >
                        <div v-for="encargado in encargados" :key="encargado.id" class="flex items-center  mb-2 hover:bg-indigo-700">
                            <input type="checkbox"  :value="encargado.id" v-model="selectedEncargados" />
                            <label :for="'encargado' + encargado.id" class="text-white bg-indigo-500 hover:bg-indigo-700 py-2 px-4 rounded ml-1 mt-1 mb-1 cursor-pointer">
                                {{ encargado.name }}/{{ encargado.estado }}
                            </label>
                        </div>
                    </div>
                </div>
                <InputLabel for="estado_tarea" value="Estado de la tarea" />
                <select id="estado-tarea-select" v-model="form.estado" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione estado de la tarea</option>
                  <option value="PENDIENTE">PENDIENTE</option>
                  <option value="EN PROCESO">EN PROCESO</option>
                  <option value="TERMINADA">TERMINADA</option>
                  <option value="DECLINADA">DECLINADA</option>
                </select>
                <InputLabel v-if ="$page.props.user.permissions.includes('create tareas')" for="prioridad" value="Prioridad" />
                <select v-if ="$page.props.user.permissions.includes('create tareas')" id="prioridad-select"
                  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                  v-model="form.prioridad" >
                  <option value="">Seleccione la prioridad</option>
                  <option value="BAJA">BAJA</option>
                  <option value="MEDIA">MEDIA</option>
                  <option value="ALTA">ALTA</option>
                </select>
                <InputError :message="$page.props.errors.prioridad" class="mt-2" />
                <!--seccion de fecha y hora-->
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
         Actualizar
        </PrimaryButton>
    </template>
    </FormSection>
</template>
