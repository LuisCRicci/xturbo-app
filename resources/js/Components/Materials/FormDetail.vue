<script>
export default {
    name : 'MaterialFormDetail'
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
            {{ updatting ? 'Actualizar' : 'Ver' }} Material
        </template>

        <template #form v-if="!updatting">
            <div class="col-span-6 sm:col-span-6">

                <!-- Agregar campos adicionales del formulario -->

                <InputLabel for="name" value="Nombre"  />
                <TextInput id="name"  v-model="form.name" type="text" :readonly="!updatting" autocomplete="name" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.name" class="mt-2" />

                <InputLabel for="unidad_medida" value="Unidad de Medida" />
                <TextInput id="unidad_medida" v-model="form.unidad_medida" type="text" :readonly="!updatting" autocomplete="unidad_medida" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.unidad_medida" class="mt-2" />

                <InputLabel for="descripcion" value="Descripción" />
                <TextInput id="descripcion" v-model="form.descripcion" type="text" :readonly="!updatting" autocomplete="descripcion" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.descripcion" class="mt-2" />

                <InputLabel for="precio" value="precio" />
                <TextInput id="precio" v-model="form.precio" type="text" :readonly="!updatting"  autocomplete="precio" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.precio" class="mt-2" />

                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" :readonly="!updatting" class="mt-1 block w-full" />

                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" :readonly="!updatting"class="mt-1 block w-full" />
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory">
            {{ updatting ? 'Actualizar' : 'Regresar a la lista de materiales' }}

        </PrimaryButton>

    </template>

    </FormSection>

</template>




