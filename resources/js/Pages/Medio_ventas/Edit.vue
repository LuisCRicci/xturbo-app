<script>
export default {
    name: 'Medio_ventaEdit',
};
</script>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Medio_ventaForm from '@/Components/Medio_ventas/Form.vue';

// Inicializar el formulario con los datos de Medio_venta existente
const props = defineProps({
  medio_venta: Object,
});

const form = useForm({
  id: props.medio_venta ? props.medio_venta.id : null,
  nombre: props.medio_venta ? props.medio_venta.nombre : '',
  codigo: props.medio_venta ? props.medio_venta.codigo : '',
  estado: props.medio_venta ? props.medio_venta.estado : '',
  contacto_cel: props.medio_venta ? props.medio_venta. contacto_cel : '',
});

// Función para enviar los datos actualizados al controlador
const onSubmit = () => {
  form.put(route('medio_ventas.update', form.id));
};
</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update medio_ventas')">
                Editar Medio de Venta
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <Medio_ventaForm :updatting= "true" :form="form" @submit="onSubmit" />

                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="form.id" name="id" />
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

