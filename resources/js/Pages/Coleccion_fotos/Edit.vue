<script>
export default {name: 'Coleccion_fotoEdit'};
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Coleccion_fotoFormEdit from '@/Components/Coleccion_fotos/FormEdit.vue';
// Inicializar el formulario con los datos del Coleccion_foto existente
const props = defineProps({
  coleccion_foto: Object,
});

const form = useForm({
    id: props.coleccion_foto ? props.coleccion_foto.id : '',
    tipo_atension: props.coleccion_foto ? props.coleccion_foto.tipo_atension : '',
    detalle: props.coleccion_foto ? props.coleccion_foto.detalle : '',
    uri_testing_nap: null,
    uri_testing_cli:  null,
    uri_router: null,
    uri_prueba: null,
    uri_adicional: null
});

const imagenes = {
  uri_testing_nap: props.coleccion_foto?.uri_testing_nap || '',
  uri_testing_cli: props.coleccion_foto?.uri_testing_cli || '',
  uri_router: props.coleccion_foto?.uri_router || '',
  uri_prueba: props.coleccion_foto?.uri_prueba || '',
  uri_adicional: props.coleccion_foto?.uri_adicional || ''
}


const onSubmit = () => {
    console.log('form',form);
    form.put(route('coleccion_fotos.update', props.coleccion_foto.id), {
        onSuccess: () => {
            alert('Evidencias actualizadas');
        },
        onError: () => {
            alert('Error al enviar el formulario:', error.response?.data ?? error.message);
        },
    });
};
</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update coleccion_fotos')">
                Editar Evidencias/Fotos
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <Coleccion_fotoFormEdit
                            :imagenes="imagenes"
                            :form="form"
                            @submit="onSubmit" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

