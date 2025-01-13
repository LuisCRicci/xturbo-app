<script>
export default {  name: 'Coleccion_fotosIndex'};
</script>
<script setup>

import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Inertia } from '@inertiajs/inertia'
import { ref} from 'vue';

defineProps({ coleccion_fotos: Object })
const buscador = ref('');
const buscar = () => { if (buscador.value.trim() !== '') { Inertia.get('/coleccion_fotos', { buscador: buscador.value }); }};

const deleteColeccion_foto = (id) => {
    if (confirm('¿Estás seguro de que deseas eliminar la coleccion de evidencias seleccionadas ?')) {
        Inertia.delete(route('coleccion_fotos.destroy', id));
    }
}
const editColeccion_foto = (id) => {
    // Llamada a la ruta de edición utilizando Inertia
    Inertia.get(route('coleccion_fotos.edit', id));
}
const exportToExcel = () => {
    window.location.href = route('coleccion_fotos.export');
};
</script>
<template>
    <AppLayout>
        <template #header class="bg-gray-100 border-b h-12 py-2 px-6 flex justify-between items-center">
  <h1 class="text-2xl font-semibold text-gray-800">
    Evidencias / fotos
  </h1>
  <div>
    <form method="get" class="flex" :action="route('coleccion_fotos.index')">
      <input style="height: 2rem; padding: 0.5rem; font-size: 0.875rem;"
        v-model="buscador" placeholder="Buscar por cualquier campo"
        class="w-1/2 rounded-lg ml-auto mr-2" type="text" />
      <button style="height: 2rem; padding: 0.5rem;"
        @click="buscar" type="button"
        class="mr-2 bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-1 px-4 rounded focus:outline-none">
         Buscar</button>
      <button style="height: 2rem; padding: 0.5rem;"
        type="button"
        class="bg-white hover:bg-indigo-500 text-indigo-500 hover:text-white border-indigo-500 border-2 font-bold py-1 px-4 rounded focus:outline-none">
        <Link href="/coleccion_fotos">Reset</Link>
      </button>
    </form>
  </div>
</template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between" v-if ="$page.props.user.permissions.includes('create coleccion_fotos')">
                        <Link :href="route('coleccion_fotos.create')" class="flex items-center bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            <svg xmlns="http://www.w3.org/2000/svg" width="0.88em" height="1em" viewBox="0 0 448 512"><path fill="white" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32"/></svg>
                            <span class="ml-2">Crear Evidencias/fotos</span>
                        </Link>
                    </div>
                    <div class="mt-12">
                        <div class="w-full overflow-x-auto">
                            <table class="w-full whitespace-no-wrap table-auto" >
                                <thead class="bg-gray-50">
                                    <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <th class="px-4 py-3">Id</th>
                                        <th class="px-4 py-3">Tipo</th>
                                        <th class="px-4 py-3">Detalle</th>
                                        <th class="px-4 py-3">IMAGEN 1</th>
                                        <th class="px-4 py-3">IMAGEN 2</th>
                                        <th class="px-4 py-3">IMAGEN 3</th>
                                        <th class="px-4 py-3">IMAGEN 4</th>
                                        <th class="px-4 py-3">IMAGEN 5</th>
                                        <!-- Agregar columna de acciones con colspan 3 -->
                                        <th class="px-4 py-3 w-1/6 text-center" colspan="3">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200 table-fit" >
                                    <tr class="hover:bg-gray-100" v-for="coleccion_foto in coleccion_fotos.data">
                                        <td class="px-4 py-3whitespace-nowrap text-sm font-medium ">{{ coleccion_foto.id }}</td>
                                        <td class="px-4 py-3 double-line whitespace-nowrap text-sm font-medium ">{{ coleccion_foto.tipo_atension }}</td>
                                        <td class="px-4 py-3 double-line whitespace-nowrap text-sm font-medium " >{{ coleccion_foto.detalle }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm  ">
                                            <img v-if="coleccion_foto.uri_testing_nap" :src="`/storage/${coleccion_foto.uri_testing_nap}`" alt="Primera imagen" class="w-auto h-10 object-cover rounded" />
                                            <span v-else>No disponible</span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm  ">
                                            <img v-if="coleccion_foto.uri_testing_cli" :src="`/storage/${coleccion_foto.uri_testing_cli}`" alt="Segunda imagen" class="w-auto h-10 object-cover rounded" />
                                            <span v-else>No disponible</span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm  ">
                                            <img v-if="coleccion_foto.uri_router" :src="`/storage/${coleccion_foto.uri_router}`" alt="Tercera imagen" class="w-auto h-10 object-cover rounded" />
                                            <span v-else>No disponible</span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm  ">
                                            <img v-if="coleccion_foto.uri_prueba" :src="`/storage/${coleccion_foto.uri_prueba}`" alt="Cuarta imagen" class="w-auto h-10 object-cover rounded" />
                                            <span v-else>No disponible</span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm  ">
                                            <img v-if="coleccion_foto.uri_adicional" :src="`/storage/${coleccion_foto.uri_adicional}`" alt="Quinta imagen" class="w-auto h-10 object-cover rounded" />
                                            <span v-else>No disponible</span>
                                        </td>
                                        <!-- Columna de acciones -->
                                        <td class="px-4 py-3 w-1/6 text-center">
                                            <!-- Iconos de ver , edición y eliminación -->
                                            <Link v-if="$page.props.user.permissions.includes('read coleccion_fotos')"
                                                :href="route('coleccion_fotos.show', { id: coleccion_foto.id })"
                                                class="inline-flex items-center px-1 py-1 border border-transparent text-xs font-medium rounded text-blue-700 bg-sky-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path fill="#007bff" d="M12 9a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3m0 8a5 5 0 0 1-5-5a5 5 0 0 1 5-5a5 5 0 0 1 5 5a5 5 0 0 1-5 5m0-12.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5"/></svg>
                                            </Link>
                                            <Link v-if="$page.props.user.permissions.includes('update coleccion_fotos')" @click.prevent="editColeccion_foto(coleccion_foto.id)"      :href="route('coleccion_fotos.edit', coleccion_foto.id)" class="inline-flex items-center ml-1.5 px-1.5 py-1.5 border border-transparent text-xs font-medium rounded text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1rem" height="0.8rem" viewBox="0 0 15 15"><path fill="#6e4bec" d="m.5 9.5l-.354-.354L0 9.293V9.5zm9-9l.354-.354a.5.5 0 0 0-.708 0zm5 5l.354.354a.5.5 0 0 0 0-.708zm-9 9v.5h.207l.147-.146zm-5 0H0a.5.5 0 0 0 .5.5zm.354-4.646l9-9l-.708-.708l-9 9zm8.292-9l5 5l.708-.708l-5-5zm5 4.292l-9 9l.708.708l9-9zM5.5 14h-5v1h5zm-4.5.5v-5H0v5zM6.146 3.854l5 5l.708-.708l-5-5zM8 15h7v-1H8z"/></svg>
                                            </Link>
                                            <Link  v-if="$page.props.user.permissions.includes('delete coleccion_fotos')" :href="route('coleccion_fotos.index')" @click ="deleteColeccion_foto(coleccion_foto.id)" class="inline-flex items-center ml-1.5 px-1.5 py-1.5 border border-transparent text-xs font-medium rounded text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 15 15"><path fill="none" stroke="#cb2a2a" d="M11 1.5h2.5v12a1 1 0 0 1-1 1h-10a1 1 0 0 1-1-1v-12H4m1.5 5l4 4m-4 0l4-4m-5-6h6v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1z"/></svg>
                                             </Link>
                                        </td>
                                    </tr>
                                    <!-- Repite las filas para más elementos -->
                                </tbody>
                            </table>
                             <!-- Pagination component -->
                            <div class="flex justify-between" >
                                <nav class="flex justify-between my-2">
                                    <ul class="inline-flex">
                                    <li v-for="(link, index) in $page.props.coleccion_fotos.links" :key="index">
                                        <a
                                        :href="link.url"
                                        class="px-4 py-2 rounded-md focus:text-indigo-500 hover:bg-indigo-50 hover:text-indigo-700"
                                        v-bind:class="{ 'bg-indigo-500 text-white': link.active }"
                                        >
                                        {{ link.label }}
                                        </a>
                                    </li>
                                    </ul>
                                </nav>
                                <button @click="exportToExcel"
                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-0.5 px-1 rounded focus:outline-none ml-auto">
                                    Exportar en Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
