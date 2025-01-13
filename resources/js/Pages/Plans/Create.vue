<script>
export default {
        name: 'PlansCreate'
        };


</script>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PlanForm from '@/Components/Plans/Form.vue';

const form = useForm({

    nombre: '',
    
    costo:'',
    descuento:'',
    estado: '',
    detalle: '',
    data: {},

});


</script>

<template>
    <AppLayout >
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('create plans')">
                Crear Plan
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <PlanForm 
                            :form="form" 
                            @submit="form.post(route('plans.store'))"
                            />
                        </div>
                    </div>
                </div>
                
            </div>
        </div>

    </AppLayout>

</template>









