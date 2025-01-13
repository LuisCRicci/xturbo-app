<script>
export default { name : 'RoleFormDetail'}
</script>
<script setup>
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ref, watch } from 'vue';
import FormSection from '@/Components/FormSection.vue'

const props = defineProps({  role: Object, permissions: Array,  rolepermissions: Array });
const selectedPermissions = ref(props.rolepermissions);
const goBackUsingHistory = () => {
  window.history.back();
};
defineEmits(['submit'])
</script>
<template>
    <FormSection @submitted="$emit('submit')" >
        <template #title>
             Ver Plan
        </template>

        <template #form >
            <div class="col-span-6 sm:col-span-6">
                <InputLabel for="name" value="Nombre:" />
                <TextInput id="name" v-model="props.role.name" type="text" autocomplete="nombre" class="mt-1 block w-full" readonly />

                <InputLabel for="guard_name" value="Tipo" />
                <TextInput id="guard_name" v-model="props.role.guard_name" type="text" autocomplete="guard_name" class="mt-1 block w-full" readonly />

                <InputLabel for="permissions" value="Permisos:" />
                <div>
                    <div v-for="permission in permissions" :key="permission.id" class="flex items-center mb-2">
                        <input type="checkbox" :id="'perm_' + permission.id" :value="permission.id" v-model="selectedPermissions" disabled />
                        <label :for="'perm_' + permission.id" class="text-white bg-indigo-500 hover:bg-indigo-700 py-2 px-4 rounded ml-1 mt-1 mb-1 cursor-pointer">{{ permission.name }}</label>
                    </div>
                </div>

                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="props.role.created_at" type="text" readonly class="mt-1 block w-full" />

                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="props.role.updated_at" type="text" readonly class="mt-1 block w-full" />
            </div>
        </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory">
           Regresar a la lista de roles
        </PrimaryButton>

    </template>

    </FormSection>

</template>
