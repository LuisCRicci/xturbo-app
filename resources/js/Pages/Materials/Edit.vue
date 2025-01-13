<script>
export default {
    name: 'MaterialEdit',

};
</script>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import MaterialForm from '@/Components/Materials/Form.vue';

// Inicializar el formulario con los datos de Material existente
const props = defineProps({
    material: Object,
});

const form = useForm({
  id: props.material ? props.material.id : null,
  name: props.material ? props.material.name : '',
  unidad_medida: props.material ? props.material.unidad_medida : '',
  descripcion: props.material ? props.material.descripcion : '',
  precio: props.material ? props.material.precio : '',

});

const onSubmit = () => {
  form.put(route('materials.update', form.id));
};

</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update materials')">
                Editar Material
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <MaterialForm :updatting= "true"
                            :form="form"
                            @submit="onSubmit" />

                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="form.id" name="id" />

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

