<script>
export default {
    name : 'NodoFormDetail'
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
            {{ updatting ? 'Actualizar' : 'Ver' }} Nodo
        </template>

        <template #form v-if="!updatting">
            <div class="col-span-6 sm:col-span-6">

                <!-- Agregar campos adicionales del formulario -->

                <InputLabel for="nombre" value="Nombre" />
                <TextInput id="nombre"  v-model="form.nombre" type="text" :readonly="!updatting" autocomplete="nombre" class="mt-1 block w-full"/>

                <InputLabel for="codigo_interno" value="Código Interno" />
                <TextInput id="codigo_interno" v-model="form.codigo_interno" type="text" :readonly="!updatting" autocomplete="codigo_interno" class="mt-1 block w-full"/>

                <InputLabel for="codigo_correlativo" value="Código Correlativo" />
                <TextInput id="codigo_correlativo" v-model="form.codigo_correlativo" type="text" :readonly="!updatting" autocomplete="codigo_correlativo" class="mt-1 block w-full"/>

                <InputLabel for="inicio_correlativo" value="Inicio del código Correlativo" />
                <TextInput id="inicio_correlativo" v-model="form.inicio_correlativo" type="text" :readonly="!updatting" autocomplete="inicio_correlativo" class="mt-1 block w-full"/>

                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" :readonly="!updatting" class="mt-1 block w-full" />

                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" :readonly="!updatting"class="mt-1 block w-full" />

            </div>
        </template>
        <template #actions>
            <PrimaryButton @click="goBackUsingHistory">
                {{ updatting ? 'Actualizar' : 'Regresar a la lista de nodos' }}
            </PrimaryButton>
        </template>
    </FormSection>
</template>




