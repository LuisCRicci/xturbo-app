<script>
export default {
    name: 'EncargadoEdit',
};
</script>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import EncargadoForm from '@/Components/Encargados/Form.vue';

// Inicializar el formulario con los datos de Encargado existente
const props = defineProps({
  encargado: Object,
});

const form = useForm({
  id: props.encargado ? props.encargado.id : null,
  name: props.encargado ? props.encargado.name : '',
  codigo: props.encargado ? props.encargado.codigo : '',
  estado: props.encargado ? props.encargado.estado : '',
  contacto_cel: props.encargado ? props.encargado. contacto_cel : '',
});

// Función para enviar los datos actualizados al controlador
const onSubmit = () => {
  form.put(route('encargados.update', form.id));
};
</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update encargados')">
                Editar Encargado
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <EncargadoForm :updatting= "true" 
                            :form="form" 
                            @submit="onSubmit" />

                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="form.id" name="id" />

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

