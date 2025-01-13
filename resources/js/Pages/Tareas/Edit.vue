<script>
export default { name: 'TareaEdit',};
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import TareaFormEdit from '@/Components/Tareas/FormEdit.vue';
const props = defineProps({  tarea: Object, instalacions: Object,  residencias: Object,  personas:Object, encargados:Object, encargado_tareas : Array,
    departamentoNombre: String, provinciaNombre: String,  distritoNombre: String
});
const form = useForm({
    id: props.tarea ? props.tarea.id : null,
    estado: props.tarea ? props.tarea.estado : '',
    prioridad: props.tarea ? props.tarea.prioridad : '',
    fecha_inicio: props.tarea ? props.tarea.fecha_inicio : '',
    hora_inicio: props.tarea ? props.tarea.hora_inicio : '',
    fecha_fin: props.tarea ? props.tarea.fecha_fin : '',
    hora_fin: props.tarea ? props.tarea.hora_fin : '',
    observaciones: props.tarea ? props.tarea.observaciones : '',
    respuesta_cliente: props.tarea ? props.tarea.respuesta_cliente: '',
    instalacion_id: props.tarea ? props.tarea.instalacion_id: '',
    encargados: props.encargado_tareas || [],
});
// Función para enviar los datos actualizados al controlador
const onSubmit = () => { form.put(route('tareas.update', form.id)); };
</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update tareas')">
                Editar Tarea
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <!-- Bloque para mostrar errores globales -->
                            <div v-if="$page.props.errors.estado" class="mt-4">
                                <div class="text-red-600">
                                    {{ $page.props.errors.estado }}
                                </div>
                            </div>
                            <TareaFormEdit :form="form" :tarea="tarea" :instalacions="instalacions" :residencias="residencias" :personas="personas"
                            :encargado_tareas="encargado_tareas" :encargados="encargados" :departamentoNombre="departamentoNombre"
                            :provinciaNombre="provinciaNombre" :distritoNombre="distritoNombre"
                            @submit="onSubmit" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
