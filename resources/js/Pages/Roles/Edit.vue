<script>
export default {
    name: 'RoleEdit',
};
</script>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import RoleFormEdit from '@/Components/Roles/FormEdit.vue';


// Definir las propiedades
const props = defineProps({  role:  Object,  permissions: Array,  rolepermissions:  Array});

const form = useForm({
    id: props.role ? props.role.id : null,
    name: props.role ? props.role.name : '',
    guard_name: props.role ? props.role.guard_name : '',
    permissions: props.rolepermissions || [],
});
</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Rol
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <RoleFormEdit
                            :form="form"
                            :role="role"
                            :permissions="permissions"
                            :rolepermissions="rolepermissions"
                            @submit="form.put(route('roles.update', role.id))" />
                            <!-- no Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="form.id" name="id" />

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

