<script>
export default {
    name : 'ZonaFormDetail'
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
            {{ updatting ? 'Actualizar' : 'Ver' }} Zona
        </template>

        <template #form v-if="!updatting">
            <div class="col-span-6 sm:col-span-6">

                <!-- Agregar campos adicionales del formulario -->

                <InputLabel for="nombre" value="Nombre" />
                <TextInput id="nombre"  v-model="form.nombre" type="text" :readonly="!updatting" autocomplete="nombre" class="mt-1 block w-full"/>

                <InputLabel for="sigla" value="Sigla" />
                <TextInput id="sigla" v-model="form.sigla" type="text" :readonly="!updatting" autocomplete="sigla" class="mt-1 block w-full"/>

                <InputLabel for="distrito" value="distrito" />
                <TextInput id="nodo" v-model="form.distrito.nombre" type="text" :readonly="!updatting" autocomplete="sigla" class="mt-1 block w-full"/>

                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" :readonly="!updatting" class="mt-1 block w-full" />

                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" :readonly="!updatting"class="mt-1 block w-full" />
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory">
            {{ updatting ? 'Actualizar' : 'Regresar a la lista de zonas' }}

        </PrimaryButton>

    </template>

    </FormSection>

</template>




