<script>
export default {  name: 'InstalacionCreate' };
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InstalacionForm from '@/Components/Instalacions/Form.vue';
defineProps({ plans:Object, nodos:Object, residencias:Object, naps:Object, zonas:Object, personas:Object });
const form = useForm({  telefono_add:'', tipo_instalacion: '',  cid:'', costo_adicional: '', descuento:'', observacion: '', fecha_pactada: '', hora_pactada:'', distancia_nap: '', estado_cliente: '', residencia_id:'', plan_id: '', nap_id: '',  data: {}});
</script>
<template>
    <AppLayout >
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('create instalacions')">
                Crear Instalación
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <InstalacionForm :form="form" :plans="plans" :nodos="nodos" :residencias="residencias" :naps="naps" :zonas="zonas" :personas="personas" @submit="form.post(route('instalacions.store'))"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
