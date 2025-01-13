<script>
export default {name: 'Coleccion_fotosCreate'};
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Coleccion_fotoForm from '@/Components/Coleccion_fotos/Form.vue';

const form = useForm({ tipo_atension: '', asignar_cid: '', detalle: '', tarea_id: '',
    uri_testing_nap: null, uri_testing_cli: null, uri_router: null, uri_prueba: null, uri_adicional: null,
});
defineProps({ form:Object });
</script>
<template>
    <AppLayout >
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('create coleccion_fotos')">
                Crear colección de fotos
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <Coleccion_fotoForm
                            :form="form"
                            @submit="form.post(route('coleccion_fotos.store'))" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
