<script>
export default {
    name : 'ActivoFormDetail'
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
             Ver Activo
        </template>

        <template #form>
            <div class="col-span-6 sm:col-span-6">

                <!-- Agregar campos adicionales del formulario -->

                <InputLabel for="cid" value="CID"  />
                <TextInput id="cid"  v-model="form.cid" type="text" readonly autocomplete="cid" class="mt-1 block w-full"/>


                <InputLabel for="puerto" value="Puerto" />
                <TextInput id="puerto" v-model="form.puerto" type="text" readonly autocomplete="puerto" class="mt-1 block w-full"/>

                <InputLabel for="nap_id" value="Nap" />
                <TextInput id="nap" v-model="form.nap.codigo" type="text" readonly autocomplete="nap_id" class="mt-1 block w-full">
                </TextInput>

                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" readonly class="mt-1 block w-full" />

                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" readonly class="mt-1 block w-full" />
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory">
            Regresar a la lista de activos
        </PrimaryButton>
    </template>
    </FormSection>
</template>




