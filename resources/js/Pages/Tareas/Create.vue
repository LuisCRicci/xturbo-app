<script>
export default {name: 'TareaCreate' };
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import TareaForm from '@/Components/Tareas/Form.vue';

defineProps({ residencias:  Object, instalacions: Object,  personas: Object, encargados: Object, encargado_tareas: Object});
const form = useForm({ estado: '',  prioridad: '',  fecha_inicio: '',  hora_inicio: '',  fecha_fin: '',  hora_fin: '',  observaciones: '',
    respuesta_cliente: '', instalacion_id: '',  encargados: []  // Añadimos encargados al formulario
});
</script>
<template>
    <AppLayout >
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('create tareas')">
                Crear Tarea
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <TareaForm :form="form"  :instalacions="instalacions" :residencias="residencias" :personas="personas"
                                :encargados="encargados"
                                @submit="form.post(route('tareas.store'))"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
