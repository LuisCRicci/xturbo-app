<script>
export default { name: 'ZonasCreate' };
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ZonaForm from '@/Components/Zonas/Form.vue';
defineProps({
    departamentos:{ type:Object,  required:true },
    provincias:{ type:Object, required:true },
    distritos:{ type:Object, required:true },
});
const form = useForm({ nombre: '',  sigla: '', distrito_id:'', data: {} });
</script>
<template>
    <AppLayout >
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('create zonas')">
                Crear Zona
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <ZonaForm
                            :form="form"
                            :departamentos="departamentos"
                            :provincias="provincias"
                            :distritos="distritos"
                            @submit="form.post(route('zonas.store'))"
                             />
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </AppLayout>

</template>









