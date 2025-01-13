<script>
export default { name : 'EncargadoFormDetail'}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({ form :Object })
defineEmits(['submit'])
// modificar la funcion para que vuelva a la pagina anterior
const goBackUsingHistory = () => {
  window.history.back();
};
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
           Ver Encargado
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <InputLabel for="name" value="Nombre" />
                <TextInput id="name"  v-model="form.name" type="text" readonly autocomplete="name" class="mt-1 block w-full"/>
                <InputLabel for="codigo" value="codigo" />
                <TextInput id="codigo" v-model="form.codigo" type="text" readonly autocomplete="codigo" class="mt-1 block w-full"/>
                <InputLabel for="estado" value="estado" />
                <TextInput id="estado" v-model="form.estado" type="text" readonly autocomplete="codigo" class="mt-1 block w-full"/>
                <InputLabel for="contacto_cel" value="Número de contacto" />
                <TextInput id="contacto_cel" v-model="form.contacto_cel" type="text" readonly autocomplete="contacto_cel" class="mt-1 block w-full"/>
                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" readonly class="mt-1 block w-full" />
                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" readonly class="mt-1 block w-full" />
            </div>
        </template>
        <template #actions>
            <PrimaryButton @click="goBackUsingHistory">
                Regresar a la lista de medios de venta
            </PrimaryButton>
        </template>
    </FormSection>
</template>




