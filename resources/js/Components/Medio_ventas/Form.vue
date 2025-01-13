<script>
export default { name : 'Medio_ventaForm'}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'
import { watch} from 'vue';

const props = defineProps({
    form : {  type: Object, required: true},
    updatting : { type: Boolean, required: false, default: false }
})
defineEmits(['submit'])
const goBackUsingHistory = () => {
  window.history.back();
};

const toUpperCase = (event) => {
    event.target.value = event.target.value.toUpperCase();
};
watch(() => props.form.nombre, (newValue) => {
    if (newValue) {
        props.form.nombre = newValue.toUpperCase();
    }
});
watch(() => props.form.codigo, (newValue) => {
    if (newValue) {
        props.form.codigo = newValue.toUpperCase();
    }
});
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            {{ updatting ? 'Actualizar' : 'Crear' }} Medio de Venta
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                {{ updatting ? 'Actualizar los datos de la medio de venta seleccionado' : 'Crea nuevo medio de venta' }}
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <InputLabel for="nombre" value="Nombre"/>
                <TextInput @input="toUpperCase" id="nombre"  v-model="form.nombre" type="text" autocomplete="nombre" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.nombre" class="mt-2" />
                <InputLabel for="codigo" value="codigo/DNI/RUC" />
                <TextInput @input="toUpperCase" id="codigo" v-model="form.codigo" type="text"  autocomplete="codigo" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.codigo" class="mt-2" />
                <InputLabel for="estado" value="Estado" />
                <select placeholder="seleccione un esatado" id="status-select" v-model="form.estado"
                  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione un estado</option>
                  <option value="ACTIVO">ACTIVO</option>
                  <option value="INACTIVO">INACTIVO</option>
                  <option value="SUSPENDIDO">SUSPENDIDO</option>
                  <option value="ELIMINADO">ELIMINADO</option>
                </select>
                <InputError :message="$page.props.errors.estado" class="mt-2" />
                <InputLabel for="contacto_cel" value="Telefono de contacto/Celular" />
                <TextInput id="contacto_cel" v-model="form.contacto_cel" type="text"  autocomplete="contacto_cel" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.contacto_cel" class="mt-2" />
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory" class="mr-6">
            <Link href="/medio_ventas">REGRESAR</Link>
        </PrimaryButton>

        <PrimaryButton >
            {{ updatting ? 'Actualizar' : 'Crear' }}
        </PrimaryButton>
    </template>

    </FormSection>

</template>




