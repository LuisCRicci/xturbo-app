<script>
export default {
    name: 'MaterialShow',
};
</script>

<script setup>

import AppLayout from '@/Layouts/AppLayout.vue';

import MaterialFormDetail from '@/Components/Materials/FormDetail.vue';

// Inicializar el formulario con los datos del Material existente
const props =
defineProps(
    {material: Object,}

);

</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('read materials')">
                Datalles del Material
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <MaterialFormDetail :form="material"/>

                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="material.id" name="id" />

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>








