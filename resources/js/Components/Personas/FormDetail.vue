<script>
export default {
    name : 'PersonaFormDetail'
}
</script>

<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'



defineProps({

    form : {
        type: Object,
        required: true
    },

    updatting: {
    type: Boolean,
    required: false,
    default: false,
    readonly: true,
  },
})
defineEmits(['submit'])
// modificar la funcion para que vuelva a la pagina anterior
const goBackUsingHistory = () => {
  window.history.back();
};
</script>

<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            {{ updatting ? 'Actualizar' : 'Ver' }} Persona
        </template>

        <template #form v-if="!updatting">
            <div class="col-span-6 sm:col-span-6">

                <!-- Agregar campos adicionales del formulario -->
                <InputLabel for="tipo_documento" value="Tipo de documento"  />
                <TextInput id="tipo_documento"  v-model="form.tipo_documento" type="text" :readonly="!updatting" autocomplete="tipo_documento" class="mt-1 block w-full"/>

                <InputLabel for="numero_documento" value="Número de documento" />
                <TextInput id="numero_documento" v-model="form.numero_documento" type="text" :readonly="!updatting" autocomplete="numero_documento" class="mt-1 block w-full"/>

                <InputLabel for="nombre_completo" value="Nombre Completo" />
                <TextInput id="nombre_completo" v-model="form.nombre_completo" type="text" :readonly="!updatting" autocomplete="nombre_completo" class="mt-1 block w-full"/>

                <InputLabel for="representante" value="Representante Legal" />
                <TextInput id="representante" v-model="form.representante" type="text" :readonly="!updatting" autocomplete="representante" class="mt-1 block w-full"/>

                <InputLabel for="nacionalidad" value="Nacionalidad" />
                <TextInput id="nacionalidad" v-model="form.nacionalidad" type="text" :readonly="!updatting" autocomplete="nacionalidad" class="mt-1 block w-full"/>

                <InputLabel for="telefonop" value="Telefono de contacto" />
                <TextInput id="telefonop" v-model="form.telefonop" type="text" :readonly="!updatting" autocomplete="telefonop" class="mt-1 block w-full"/>

                <InputLabel for="email" value="Correo Electrónico" />
                <TextInput id="email" v-model="form.email" type="text" :readonly="!updatting" autocomplete="email" class="mt-1 block w-full"/>

                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" :readonly="!updatting" class="mt-1 block w-full" />

                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" :readonly="!updatting"class="mt-1 block w-full" />
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory">
            {{ updatting ? 'Actualizar' : 'Regresar a la lista de Personas' }}

        </PrimaryButton>

    </template>

    </FormSection>

</template>




