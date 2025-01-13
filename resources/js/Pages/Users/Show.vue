<script>
export default {
    name: 'UserShow',
};
</script>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import UserFormDetail from '@/Components/Users/FormDetail.vue';

// Inicializar el formulario con los datos del Persona existente
const props =
defineProps(
    {userdata: Object, roles: Array}

);

</script>

<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight" v-if="$page.props.user.permissions.includes('read users')">
                Datalles de Usuario
            </h1>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <UserFormDetail
                            :roles="roles"
                            :form="userdata"/>

                            <!-- Mostrar ID oculto en el formulario para actualizar -->
                            <input type="hidden" v-model="userdata.id" name="id" />

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>








