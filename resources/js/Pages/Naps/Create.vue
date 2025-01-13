<script>
export default { name: 'NapsCreate' };
</script>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import NapFormCreate from '@/Components/Naps/FormCreate.vue';

defineProps({ zonas:{type:Object,required:true}, nodos:{type:Object,required:true} });

const form = useForm({  codigo: '',  latitud: '',  longitud: '', numero_puertos: '8', zona_id: '',  nodo_id: '',estado: '',  detalle: '',  potencia: ''});
</script>

<template>
    <AppLayout >
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('create naps')">
                Crear Nap
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <NapFormCreate
                            :form="form"
                            :zonas="zonas"
                            :nodos="nodos"
                            @submit="form.post(route('naps.store'))" />
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </AppLayout>

</template>









