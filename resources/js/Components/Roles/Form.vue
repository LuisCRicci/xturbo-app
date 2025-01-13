<script>
export default {  name : 'RoleForm'}
</script>

<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'
import CollectionSelector from '@/Components/Common/CollectionSelector.vue';
import { ref } from 'vue'

const props = defineProps({
    form: { type: Object, required: true },
    permissions: { type: Array, required: true },
});
// Emisión de evento submit
const emit = defineEmits(['submit']);
const selectedPermissions = ref([]);
const handleSubmit = () => {
    props.form.permissions = selectedPermissions.value.map(item => item.id);
    emit('submit');
};
const goBackUsingHistory = () => {
  window.history.back();
};
</script>
<template>
    <FormSection @submitted="handleSubmit">
        <template #title>
            {{ updating ? 'Actualizar' : 'Crear' }} Rol
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                {{ updating ? 'Actualizar los datos del Usuario seleccionado' : 'Crea un nuevo Usuario' }}
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <div>
                    <h1>🦾👷👷| 👩‍🚀👨‍🚀 🤖</h1>
                    <InputLabel for="nodo"  value="A TENER EN CUENTA: Gestionar primero los permisos que deseas asignar al rol antes de asignar el nombre" class="text-6xl font-extrabold text-indigo-600 text-center" />
                </div>
                <div>
                    <InputLabel for="name" value="Gestiona los permisos de los roles: selecciona y clic en el boton AGREGAR" />
                    <CollectionSelector :collection="permissions" v-model:selectedItems="selectedPermissions" />
                </div>
                <InputLabel for="name" value="Nombre:" />
                <TextInput id="name" v-model="form.name" type="text" autocomplete="nombre" class="mt-1 block w-full" />
                <InputError :message="$page.props.errors.name" class="mt-2" />

                <InputLabel for="guard_name" value="Tipo de aplicación:  web / API(no implementada aun)"  />
                <TextInput id="guard_name" v-model="form.guard_name" type="text" autocomplete="name" class="mt-1 block w-full" />
                <InputError :message="$page.props.errors.guard_name" class="mt-2" />
            </div>
        </template>
        <template #actions>
            <PrimaryButton @click="goBackUsingHistory" class="mr-6">
                <Link href="/roles">REGRESAR</Link>
            </PrimaryButton>
            <PrimaryButton>
             Crear
            </PrimaryButton>
        </template>
    </FormSection>
</template>




