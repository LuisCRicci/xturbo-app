<script>
export default { name: 'PlanShow'};
</script>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import PlanFormDetail from '@/Components/Plans/FormDetail.vue';

// Inicializar el formulario con los datos del Plan existente
const props =
defineProps( {plan: Object});
</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('read plans')">
                Datalles del Plan
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <PlanFormDetail :form="plan"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>








