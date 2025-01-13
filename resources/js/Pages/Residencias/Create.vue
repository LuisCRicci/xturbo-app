<script>
export default { name: 'ResidenciaCreate' };
</script>
<template>
    <AppLayout >
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('create residencias')">
                Crear Residencia
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <ResidenciaForm
                            :form="form"
                            :departamentos="departamentos"
                            :provincias="provincias"
                            :distritos="distritos"
                            :personas = "personas"
                            :medio_ventas = "medio_ventas"
                            :zonas="zonas"
                            :plans="plans"
                            @submit="handleSubmit"
                             />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ResidenciaForm from '@/Components/Residencias/Form.vue';

defineProps({
    departamentos: { type: Object, required: true },
    provincias: { type: Object, required: true },
    distritos: { type: Object, required: true },
    zonas: { type: Object, required: true },
    plans: { type: Object, required: true },
    personas: { type: Object, required: true },
    medio_ventas: { type: Object, required: true }
});

const form = useForm({ departamento: '',  provincia: '', distrito: '', distrito: '', zona: '', direccion:'', referencia: '', telefono: '',
    email: '', detalle_plan: '',  tipo: '', latitud: '', longitud: '', persona_id:'', medio_venta_id:'',
    uri_foto_doc_frente: null, uri_foto_doc_dorso: null, uri_foto_recibo: null, uri_foto_fachada: null,
});

const handleSubmit = () => {
    form.post(route('residencias.store'));
};
</script>







