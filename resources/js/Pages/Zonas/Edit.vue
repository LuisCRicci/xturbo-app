<script>
export default { name: 'ZonaEdit' };
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ZonaForm from '@/Components/Zonas/Form.vue';

// Inicializar el formulario con los datos de Zona existente
const props = defineProps({
  zona: Object,
  departamentos:Object,
  provincias:Object,
  distritos:Object,
});

const form = useForm({
  id: props.zona ? props.zona.id : null,
  nombre: props.zona ? props.zona.nombre : '',
  sigla: props.zona ? props.zona.sigla : '',
  distrito_id: props.zona ? props.zona.distrito_id : '',
});

// Función para enviar los datos actualizados al controlador
const onSubmit = () => {
  form.put(route('zonas.update', form.id));
};
</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update zonas')">
                Editar Zona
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
                            :errors="form.errors"
                            @submit="onSubmit" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

