<script>
export default {  name : 'PlanForm'}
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
    initialSelectedStatus: { type: String, },
    form : { type: Object, required: true},
    updatting : { type: Boolean,  required: false,  default: false }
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
watch(() => props.form.detalle, (newValue) => {
    if (newValue) {
        props.form.detalle = newValue.toUpperCase();
    }
});
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            {{ updatting ? 'Actualizar' : 'Crear' }} Plan
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                {{ updatting ? 'Actualizar los datos del Plan seleccionado' : 'Crea nuevo Plan' }}
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <InputLabel for="nombre" value="Nombre" />
                <TextInput  @input="toUpperCase" id="nombre"  v-model="form.nombre" type="text" autocomplete="nombre" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.nombre" class="mt-2" />
                <InputLabel for="costo" value="Costo en Soles" />
                <TextInput id="costo" v-model="form.costo" type="text"  autocomplete="costo"
                class=" mt-1 block w-full"/>
                <InputError :message="$page.props.errors.costo" class="mt-2" />
                <InputLabel for="descuento" value="Descuento en Soles" />
                <TextInput id="descuento" v-model="form.descuento" type="text"  autocomplete="descuento"
                class=" mt-1 block w-full"/>
                <InputError :message="$page.props.errors.descuento" class="mt-2" />
                <InputLabel for="estado" value="Estado" />
                <select
                  id="status-select" v-model="form.estado" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                  <option value="">Seleccione un estado</option>
                  <option value="VIGENTE">VIGENTE</option>
                  <option value="CADUCADO">CADUCADO</option>
                  <option value="BLOQUEADO">BLOQUEADO</option>
                </select>
                <InputError :message="$page.props.errors.estado" class="mt-2" />
                <InputLabel for="detalle" value="Detalle" />
                <TextInput  @input="toUpperCase" id="detalle" v-model="form.detalle" type="text"  autocomplete="detalle" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.detalle" class="mt-2" />
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory" class="mr-6">
            <Link href="/plans">REGRESAR</Link>
        </PrimaryButton>
        <PrimaryButton  >
            {{ updatting ? 'Actualizar' : 'Crear' }}
        </PrimaryButton>
    </template>
    </FormSection>
</template>




