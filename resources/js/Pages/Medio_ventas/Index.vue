<script>
export default { name: 'Medio_ventasIndex' };
</script>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Inertia } from '@inertiajs/inertia'
import { ref} from 'vue';

defineProps({ medio_ventas: {type: Object, required: true }})

const buscador = ref('');

const buscar = () => { if (buscador.value.trim() !== '') { Inertia.get('/medio_ventas', { buscador: buscador.value }); }};
const editMedio_venta = (id) => {
    // Llamada a la ruta de edición utilizando Inertia
    Inertia.get(route('medio_ventas.edit', id));
}
const deleteMedio_venta = async (id) => {
  if (confirm('¿Estás seguro de que deseas eliminar el registro?')) {
    try {
      const response = Inertia.delete(route('medio_ventas.destroy', id));

      if ('success' in response) {
        alert(response.success);
      } else if ('error' in response) {
        alert(response.error);
      }
    } catch (error) {
      alert('El registro sera eliminado y no podras recuperar los datos.');
    }
  }
};
const exportToExcel = () => {
    Inertia.get(route('medio_ventas.export'));
};
</script>
<template>
    <AppLayout>
        <template #header  class="bg-gray-100 border-b py-4 px-6 flex justify-between items-center">
            <h1 class="text-2xl font-semibold text-gray-800">
                Medios de Ventas
            </h1>
            <div>
                <form method="get" class="flex" :action="route('nodos.index')">
                    <input style="height: 2rem; padding: 0.5rem; font-size: 0.875rem;"
                        v-model="buscador" placeholder="Buscar por cualquier campo"
                        class="w-1/2 rounded-lg ml-auto mr-2" type="text" />
                    <button style="height: 2rem; padding: 0.5rem;"
                        @click="buscar" type="button"
                        class="mr-2 bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-1 px-4 rounded focus:outline-none">
                        Buscar
                    </button>
                    <button style="height: 2rem; padding: 0.5rem;"
                        type="button"
                        class="bg-white hover:bg-indigo-500 text-indigo-500 hover:text-white border-indigo-500 border-2 font-bold py-1 px-4 rounded focus:outline-none">
                        <Link href="/medio_ventas">Reset</Link>
                    </button>
                </form>
            </div>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between" v-if ="$page.props.user.permissions.includes('create medio_ventas')">
                        <Link :href="route('medio_ventas.create')" class="flex items-center bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            <svg xmlns="http://www.w3.org/2000/svg" width="0.88em" height="1em" viewBox="0 0 448 512"><path fill="white" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32"/></svg>
                            <span class="ml-2">Crear Medio de venta</span>
                        </Link>
                    </div>
                    <div class="mt-12">
                        <div class="w-full overflow-x-auto">
                            <table class="w-full whitespace-no-wrap table-auto">
                                <thead class="bg-gray-50">
                                    <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <th class="px-4 py-3">Id</th>
                                        <th class="px-4 py-3">Nombre</th>
                                        <th class="px-4 py-3">CÓDIGO/DNI/RUC</th>
                                        <th class="px-4 py-3">ESTADO</th>
                                        <th class="px-4 py-3">NUMERO DE CONTACTO</th>
                                        <!-- Agregar columna de acciones con colspan 3 -->
                                        <th class="px-4 py-3 w-1/6 text-center" colspan="3">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" >
                                    <tr class="hover:bg-gray-100" v-for="medio_venta in medio_ventas.data">
                                        <td class="px-4 py-3">{{ medio_venta.id }}</td>
                                        <td class="px-4 py-3" >{{ medio_venta.nombre }}</td>
                                        <td class="px-4 py-3">{{ medio_venta.codigo }}</td>
                                        <td class="px-4 py-3" :class="{ 'bg-gray-900 text-gray-200': medio_venta.estado === 'ELIMINADO',
                                         'bg-red-400 text-red-900': medio_venta.estado === 'INACTIVO',
                                         'bg-yellow-300 text-yellow-900': medio_venta.estado === 'SUSPENDIDO'
                                         , 'bg-green-300 text-green-900': medio_venta.estado === 'ACTIVO'}">{{ medio_venta.estado }}</td>    <!--Sonbreado rojo cuando estado='caducado' sombreado verde cuando estado='vigente'-->
                                        <td class="px-4 py-3">{{ medio_venta.contacto_cel }}</td>
                                        <!-- Columna de acciones -->
                                        <td class="px-4 py-3 w-1/6 text-center">
                                            <Link v-if="$page.props.user.permissions.includes('read medio_ventas')"
                                                :href="route('medio_ventas.show', { id: medio_venta.id })"
                                                class="inline-flex items-center px-1 py-1 border border-transparent text-xs font-medium rounded text-blue-700 bg-sky-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path fill="#007bff" d="M12 9a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3m0 8a5 5 0 0 1-5-5a5 5 0 0 1 5-5a5 5 0 0 1 5 5a5 5 0 0 1-5 5m0-12.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5"/></svg>
                                            </Link>
                                            <Link v-if="$page.props.user.permissions.includes('update medio_ventas')" @click.prevent="editMedio_venta(medio_venta.id)"      :href="route('medio_ventas.edit', medio_venta.id)" class="inline-flex items-center ml-1.5 px-1.5 py-1.5 border border-transparent text-xs font-medium rounded text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1rem" height="0.8rem" viewBox="0 0 15 15"><path fill="#6e4bec" d="m.5 9.5l-.354-.354L0 9.293V9.5zm9-9l.354-.354a.5.5 0 0 0-.708 0zm5 5l.354.354a.5.5 0 0 0 0-.708zm-9 9v.5h.207l.147-.146zm-5 0H0a.5.5 0 0 0 .5.5zm.354-4.646l9-9l-.708-.708l-9 9zm8.292-9l5 5l.708-.708l-5-5zm5 4.292l-9 9l.708.708l9-9zM5.5 14h-5v1h5zm-4.5.5v-5H0v5zM6.146 3.854l5 5l.708-.708l-5-5zM8 15h7v-1H8z"/></svg>
                                            </Link>
                                            <Link  v-if="$page.props.user.permissions.includes('delete medio_ventas')" :href="route('medio_ventas.index')" @click ="deleteMedio_venta(medio_venta.id)" class="inline-flex items-center ml-1.5 px-1.5 py-1.5 border border-transparent text-xs font-medium rounded text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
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
                                    <li v-for="(link, index) in $page.props.medio_ventas.links" :key="index">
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


