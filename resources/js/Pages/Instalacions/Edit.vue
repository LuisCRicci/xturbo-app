<script>
export default {
    name: 'InstalacionEdit',
};
</script>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InstalacionFormEdit from '@/Components/Instalacions/FormEdit.vue';

// Inicializar el formulario con los datos de Instalacion existente
const props = defineProps({
    instalacion: Object,
    plans: Object,
    residencias: Object,
    naps : Object,
    zonas : Object,
    personas : Object,
    nodos : Object,
});

const form = useForm({

    id: props.instalacion ? props.instalacion.id : null,
    telefono_add: props.instalacion ? props.instalacion.telefono_add : '',
    tipo_instalacion: props.instalacion ? props.instalacion.tipo_instalacion : '',
    nodo_id: props.instalacion ? props.instalacion.nodo_id : '',
    costo_adicional: props.instalacion ? props.instalacion.costo_adicional : '',
    descuento: props.instalacion ? props.instalacion.descuento : '',
    observacion: props.instalacion ? props.instalacion.observacion : '',
    fecha_pactada: props.instalacion ? props.instalacion.fecha_pactada : '',
    hora_pactada: props.instalacion ? props.instalacion.hora_pactada : '',
    distancia_nap: props.instalacion ? props.instalacion.distancia_nap : '',
    estado_cliente: props.instalacion ? props.instalacion.estado_cliente : '',
    residencia_id: props.instalacion ? props.instalacion.residencia_id : '',
    plan_id: props.instalacion ? props.instalacion.plan_id : '',
    nap_id: props.instalacion ? props.instalacion.nap_id : '',
    cid: props.instalacion ? props.instalacion.cid : '',


});

// Función para enviar los datos actualizados al controlador
const onSubmit = () => {
  form.put(route('instalacions.update', form.id));
};

</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update instalacions')">
                Editar Instalación
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <InstalacionFormEdit
                            :form="form"
                            :updatting= "true"
                            :instalacion="instalacion"
                            :plans="plans"
                            :nodos="nodos"
                            :residencias="residencias"
                            :naps="naps"
                            :zonas="zonas"
                            @submit="onSubmit" />
                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden"
                            v-model="form.id"
                            name="id" />

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

