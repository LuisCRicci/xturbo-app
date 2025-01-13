<script>
export default {
    name: 'PlanEdit',
    
};
</script>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PlanForm from '@/Components/Plans/Form.vue';

// Inicializar el formulario con los datos de Plan existente
const props = defineProps({
    plan: Object,
});

const form = useForm({
  id: props.plan ? props.plan.id : null,
  nombre: props.plan ? props.plan.nombre : '',
  costo: props.plan ? props.plan.costo : '',
  descuento: props.plan ? props.plan.descuento : '',
  estado: props.plan ? props.plan.estado : '',
  detalle: props.plan ? props.plan.detalle : '',
  
});

const onSubmit = () => {
  form.put(route('plans.update', form.id));
};

</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update plans')">
                Editar Plan
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <PlanForm :updatting= "true" 
                            :form="form" 
                            @submit="onSubmit" />

                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="form.id" name="id" />
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

