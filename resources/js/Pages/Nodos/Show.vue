<script>
export default {
    name: 'NodoShow',
};
</script>

<script setup>

import AppLayout from '@/Layouts/AppLayout.vue';

import NodoFormDetail from '@/Components/Nodos/FormDetail.vue';

// Inicializar el formulario con los datos del nodo existente
const props =
defineProps(
    {nodo: Object,}

);

</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('read nodos')">
                Datalles del Nodo
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <NodoFormDetail :form="nodo"/>

                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="nodo.id" name="id" />

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>








