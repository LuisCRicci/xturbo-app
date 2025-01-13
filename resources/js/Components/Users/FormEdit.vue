<script>
export default { name : 'UserFormEdit'}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'

const props = defineProps({ userdata: Object, form : Object, roles: Object })
const emit = defineEmits(['submit']);
const goBackUsingHistory = () => { window.history.back();};
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            Actualizar Usuario
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                Actualizar los datos del Usuario seleccionado
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <InputLabel for="name" value="Nombre:" />
                <TextInput id="name"  v-model="form.name" type="text" autocomplete="nombre" class="mt-1 block w-full"/>
                <InputLabel for="email" value="Email:" />
                <TextInput id="email" v-model="form.email" type="email" autocomplete="email" class="mt-1 block w-full"/>
                <InputLabel for="password" value="Contraseña:" />
                <TextInput id="password" v-model="form.password" type="password" autocomplete="password" class="mt-1 block w-full"/>
                <InputLabel for="password_confirmation" value="Confirmar Contraseña:" />
                <TextInput id="password_confirmation" v-model="form.password_confirmation" type="password" autocomplete="new-password" class="mt-1 block w-full" />
                <InputError :message="form.errors.password_confirmation" class="mt-2" />
                <InputLabel for="roles" value="Rol" />
                <select id="roles" v-model="form.roles" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option value="">Seleccione un rol</option>
                    <option v-for="role in roles" :key="role" :value="role">{{ role }}</option>
                </select>
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory" class="mr-6">
            <Link href="/users">REGRESAR</Link>
        </PrimaryButton>

        <PrimaryButton >
            Actualizar
        </PrimaryButton>
    </template>
    </FormSection>
</template>




