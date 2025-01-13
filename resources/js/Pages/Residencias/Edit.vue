<script>
export default { name: 'ResidenciaEdit'};
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ResidenciaFormEdit from '@/Components/Residencias/FormEdit.vue';
// Inicializar el formulario con los datos de Residencia existente
const props = defineProps({
     residencia: Object,zonas: Object,departamentos:Object, provincias:Object, distritos:Object, plans: Object,personas: Object, medio_ventas: Object,
});

const form = useForm({
    id: props.residencia ? props.residencia.id : '',
    departamento: props.residencia ? props.residencia.departamento : '',
    provincia: props.residencia ? props.residencia.provincia : '',
    distrito: props.residencia ? props.residencia.distrito : '',
    zona: props.residencia ? props.residencia.zona : '',
    direccion: props.residencia ? props.residencia.direccion : '',
    referencia: props.residencia ? props.residencia.referencia : '',
    detalle_plan: props.residencia ? props.residencia.detalle_plan : '',
    tipo: props.residencia ? props.residencia.tipo : '',
    persona_id: props.residencia ? props.residencia.persona_id : '',
    medio_venta_id: props.residencia ? props.residencia.medio_venta_id : '',
    latitud: props.residencia ? props.residencia.latitud : '',
    longitud: props.residencia ? props.residencia.longitud : '',
    uri_foto_doc_frente: null,
    uri_foto_doc_dorso: null,
    uri_foto_recibo: null,
    uri_foto_fachada: null,
});
const imagenes={
    uri_foto_doc_frente:props.residencia?.uri_foto_doc_frente || '',
    uri_foto_doc_dorso:props.residencia?.uri_foto_doc_dorso || '',
    uri_foto_recibo:props.residencia?.uri_foto_recibo || '',
    uri_foto_fachada:props.residencia?.uri_foto_fachada || '',
}
const onSubmit = () => {
    console.log('form',form);
    form.put(route('residencias.update', props.residencia.id), {
        onSuccess: () => {
            alert('Residencia actualizada');
        },
        onError: () => {
            alert('Error al enviar el formulario:', error.response?.data ?? error.message);
        },
    });
};

</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update residencias')">
                Editar Residencia
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <ResidenciaFormEdit
                            :form="form"
                            :departamentos="departamentos"
                            :provincias="provincias"
                            :distritos="distritos"
                            :zonas="zonas"
                            :personas="personas"
                            :medio_ventas="medio_ventas"
                            :plans="plans"
                            :imagenes="imagenes"
                            @submit="onSubmit" />
                            <!-- ID oculto en el formulario para actualizar -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
