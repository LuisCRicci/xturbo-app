<script>
export default { name: 'RoleShow'};
</script>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import RoleFormDetail from '@/Components/Roles/FormDetail.vue';
// Definir las propiedades
const props = defineProps({
  role: { type: Object, required: true },
  permissions: { type: Array, required: true },
  rolepermissions: { type: Array, required: true }
});
</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalles del Rol
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <RoleFormDetail
                                :role="role"
                                :permissions="permissions"
                                :rolepermissions="rolepermissions"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>








