<script>
export default {
    name: 'Medio_ventaShow',
};
</script>

<script setup>

import AppLayout from '@/Layouts/AppLayout.vue';

import Medio_ventaFormDetail from '@/Components/Medio_ventas/FormDetail.vue';

// Inicializar el formulario con los datos del Medio_venta existente
const props = 
defineProps(
    {medio_venta: Object,}

);

</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('read medio_ventas')">
                Datalles del Medio de Venta
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <Medio_ventaFormDetail :form="medio_venta"/>

                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="medio_venta.id" name="id" />
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>








