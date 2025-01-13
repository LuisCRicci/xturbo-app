<script>
export default { name: 'NapEdit'};
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import NapFormEdit from '@/Components/Naps/FormEdit.vue';

// Inicializar el formulario con los datos del nap existente
const props = defineProps({ nap: Object, zonas: Object, nodos: Object });
const form = useForm({
  id: props.nap ? props.nap.id : null,
  codigo: props.nap ? props.nap.codigo : '',
  latitud: props.nap ? props.nap.latitud : '',
  longitud: props.nap ? props.nap.longitud : '',
  numero_puertos: props.nap ? props.nap.numero_puertos : '',
  zona_id: props.nap ? props.nap.zona_id : '',
  nodo_id: props.nap ? props.nap.nodo_id : '',
  estado: props.nap ? props.nap.estado : '',
  potencia : props.nap ? props.nap.potencia : '',

});
// Función para enviar los datos actualizados al controlador
const onSubmit = () => { form.put(route('naps.update', form.id)); };
</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update naps')">
                Editar datos en NAP
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <NapFormEdit :form="form" :nodos="nodos" :zonas="zonas" @submit="onSubmit"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
