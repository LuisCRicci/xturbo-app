<script>
export default {
    name: 'NodoEdit',
};
</script>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import NodoForm from '@/Components/Nodos/Form.vue';

// Inicializar el formulario con los datos del nodo existente
const props = defineProps({
  nodo: Object,
});

const form = useForm({
  id: props.nodo ? props.nodo.id : null,
  nombre: props.nodo ? props.nodo.nombre : '',
  codigo_interno: props.nodo ? props.nodo.codigo_interno : '',
  codigo_correlativo: props.nodo ? props.nodo.codigo_correlativo : '',
  inicio_correlativo: props.nodo ? props.nodo.inicio_correlativo : '',
});

// Función para enviar los datos actualizados al controlador
const onSubmit = () => {
  form.put(route('nodos.update', form.id));
};
</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('edit nodos')">
                Editar Nodo
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <NodoForm
                            :updatting= "true"
                            :form="form"
                            @submit="form.put(route('nodos.update', nodo.id))" />

                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="form.id" name="id" />

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

