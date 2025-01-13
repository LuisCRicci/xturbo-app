<script>
export default {
    name: 'PersonaEdit',
};
</script>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PersonaForm from '@/Components/Personas/Form.vue';

// Inicializar el formulario con los datos de Persona existente
const props = defineProps({
    persona: Object,
});

const form = useForm({
    id: props.persona ? props.persona.id : null,
    tipo_documento: props.persona ? props.persona.tipo_documento : '',
    numero_documento: props.persona ? props.persona.numero_documento : '',
    nombre_completo: props.persona ? props.persona.nombre_completo : '',
    representante: props.persona ? props.persona.representante : '',
    nacionalidad: props.persona ? props.persona.nacionalidad : '',
    telefonop: props.persona ? props.persona.telefonop : '',
    email: props.persona ? props.persona.email : '',
});

// Función para enviar los datos actualizados al controlador
const onSubmit = () => {
  form.put(route('personas.update', form.id));
};

</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('update personas')">
                Editar Persona
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <PersonaForm
                            :updatting= "true"
                            :form="form"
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

