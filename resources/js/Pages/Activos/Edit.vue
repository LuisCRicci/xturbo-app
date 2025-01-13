<script>
export default {  name: 'ActivoEdit'};
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ActivoFormEdit from '@/Components/Activos/FormEdit.vue';

// Inicializar el formulario con los datos de Activo existente
const props = defineProps({form: Object, activo:Object,  naps:Object, zonas: Object});
const form = useForm({
  id: props.activo ? props.activo.id : null,
  cid: props.activo ? props.activo.cid : '',
  nap_id: props.activo ? props.activo.nap_id : '',
  puerto: props.activo ? props.activo.puerto : '',
});
const onSubmit = () => { form.put(route('activos.update', form.id)); };
</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update activos')">
                Editar Activo
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <ActivoFormEdit
                            :form="form"
                            :activo="activo"
                            :naps="naps"
                            :zonas="zonas"
                            @submit="onSubmit" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

