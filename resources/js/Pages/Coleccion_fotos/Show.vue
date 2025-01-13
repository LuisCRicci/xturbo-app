<script>
export default {
    name: 'Coleccion_fotoShow',
};
</script>

<script setup>

import AppLayout from '@/Layouts/AppLayout.vue';
import Coleccion_fotoFormDetail from '@/Components/Coleccion_fotos/FormDetail.vue';

// Inicializar el formulario con los datos del Coleccion_foto existente
const props =defineProps({coleccion_foto: Object});

</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('read coleccion_fotos')">
                Datalles de la colección de fotos
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <Coleccion_fotoFormDetail :form="coleccion_foto" />
                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="coleccion_foto.id" name="id" />

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>








