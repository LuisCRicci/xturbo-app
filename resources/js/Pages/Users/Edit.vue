<script>
export default { name: 'UserEdit'};
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import UserFormEdit from '@/Components/Users/FormEdit.vue';

// Definir las propiedades
const props = defineProps({
  userdata: { type: Object, required: true },
  roles: { type: Object, required: true },
  //permissions: { type: Array, required: true }
});
/*
const form = useForm({
    id: props.userdata.id,
    roles: props.userdata.roles.length > 0 ? props.userdata.roles[0].name : ''
});
*/

const form = useForm({
    id: props.userdata ? props.userdata.id : null,
    name: props.userdata ? props.userdata.name : '',
    email: props.userdata ? props.userdata.email:'',
    password: '',
    password_confirmation: '',
    //roles: props.userdata.roles[0].name,
    roles: props.userdata.roles.length > 0 ? props.userdata.roles[0].name : '',
});
</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Usuario
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <UserFormEdit :form="form" :roles="roles"
                            @submit="form.put(route('users.update', userdata.id))" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

