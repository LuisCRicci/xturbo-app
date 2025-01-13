<script>
export default { name: 'ResidenciaShow' };
</script>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import ResidenciaFormDetail from '@/Components/Residencias/FormDetail.vue';
// Inicializar el formulario con los datos del Zona existente
const props = defineProps( {residencia: Object} );
</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('read residencias')">
                Datalles Residencia
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <ResidenciaFormDetail :form="residencia"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>








