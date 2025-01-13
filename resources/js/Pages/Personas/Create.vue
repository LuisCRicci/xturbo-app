<script>
export default {  name: 'PersonaCreate' };
</script>
<template>
    <AppLayout >
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('create personas')">
                Crear Persona
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <PersonaForm
                            :form="form"
                            @submit="form.post(route('personas.store'))"
                            />
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </AppLayout>
</template>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PersonaForm from '@/Components/Personas/Form.vue';

const form = useForm({
    tipo_documento: '',
    numero_documento: '',
    nombre_completo:'',
    representante:'',
    nacionalidad:'',
    telefonop:'',
    email :''
});

</script>




