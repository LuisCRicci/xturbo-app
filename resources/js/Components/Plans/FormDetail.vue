<script>
export default { name : 'PlanFormDetail'}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'

defineProps({ form :  Object })
defineEmits(['submit'])
// modificar la funcion para que vuelva a la pagina anterior
const goBackUsingHistory = () => {
  window.history.back();
};
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
           Ver Plan
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6" >
                <InputLabel for="nombre" value="Nombre"  />
                <TextInput id="nombre"  v-model="form.nombre" type="text" readonly autocomplete="nombre" class="mt-1 block w-full"/>
                <InputLabel for="costo" value="Costo" />
                <TextInput id="costo" v-model="form.costo" type="text" readonly autocomplete="costo" class="mt-1 block w-full"/>
                <InputLabel for="descuento" value="descuento" />
                <TextInput id="descuento" v-model="form.descuento" type="text" readonly autocomplete="descuento" class="mt-1 block w-full"/>
                <InputLabel for="estado" value="Estado" />
                <TextInput id="estado" v-model="form.estado" type="text" readonly autocomplete="estado" class="mt-1 block w-full"/>
                <InputLabel for="detalle" value="Detalle" />
                <TextInput id="detalle" v-model="form.detalle" type="text" readonly  autocomplete="detalle" class="mt-1 block w-full"/>
                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" readonly class="mt-1 block w-full" />
                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" readonly class="mt-1 block w-full" />
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory">
            Regresar a la lista de planes
        </PrimaryButton>

    </template>

    </FormSection>

</template>




