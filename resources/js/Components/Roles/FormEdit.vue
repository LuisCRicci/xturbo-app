<script>
export default {
    name: 'RoleFormEdit'
}
</script>

<script setup>
import { ref, watch } from 'vue';
import FormSection from '@/Components/FormSection.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link } from '@inertiajs/inertia-vue3';

const props = defineProps({
    role: { type: Object, required: true },
    form: { type: Object, required: true },
    updatting: { type: Boolean, required: false, default: false },
    permissions: { type: Array, required: true },
    rolepermissions: { type: Array, required: true }
});

const emit = defineEmits(['submit']);

const selectedPermissions = ref([]);
if (Array.isArray(props.rolepermissions)) {
    selectedPermissions.value = props.rolepermissions;
}
// Estar atento a cambios en rolepermissions para actualizar selectedPermission
watch(() => props.rolepermissions, (newRolepermissions) => {
    if (Array.isArray(newRolepermissions)) {
        selectedPermissions.value = newRolepermissions;
    }
});

// Actualiza los permisos del formulario cuando cambie selectedPermissions
watch(selectedPermissions, (newSelectedPermissions) => {
    props.form.permissions = newSelectedPermissions;
});

const goBackUsingHistory = () => {
  window.history.back();
};
</script>

<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            {{ updatting ? 'Actualizar' : 'Crear' }} Rol
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                {{ updatting ? 'Actualizar los datos del Usuario seleccionado' : 'Crea un nuevo Usuario' }}
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <div>
                    <h1>🦾👷👷| 👩‍🚀👨‍🚀 🤖</h1>
                    <InputLabel for="nodo" value="A TENER EN CUENTA: Gestiona en primera instancia los permisos que deseas asignar al rol antes de decidir el nombre" class="text-6xl font-extrabold text-indigo-600 text-center" />
                </div>
                <div>
                    <InputLabel for="name" value="Gestiona los permisos de los roles:" />
                    <div>
                        <div v-for="permission in permissions" :key="permission.id" class="flex items-center  mb-2 hover:bg-indigo-700">
                            <input type="checkbox" :id="'perm_' + permission.id" :value="permission.id" v-model="selectedPermissions" />
                            <label :for="'perm_' + permission.id" class="text-white bg-indigo-500 hover:bg-indigo-700 py-2 px-4 rounded ml-1 mt-1 mb-1 cursor-pointer">{{ permission.name }}</label>
                        </div>
                    </div>
                </div>
                <InputLabel for="name" value="Nombre del rol:" />
                <TextInput id="name" v-model="form.name" type="text" autocomplete="nombre" class="mt-1 block w-full" />

                <InputLabel for="guard_name" value="Tipo: " />
                <TextInput id="guard_name" v-model="form.guard_name" type="text" autocomplete="email" class="mt-1 block w-full" />
            </div>
        </template>
        <template #actions>
            <PrimaryButton @click="goBackUsingHistory" class="mr-6">
                <Link href="/roles">REGRESAR</Link>
            </PrimaryButton>
            <PrimaryButton>
               Actualizar
            </PrimaryButton>
        </template>
    </FormSection>
</template>
