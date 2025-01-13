<script>
export default { name: 'InstalacionsIndex' };
</script>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Inertia } from '@inertiajs/inertia'
import { ref} from 'vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({ instalacions: Object, residencias_faltantes: Number })
const buscador = ref('');
const buscar = () => { if (buscador.value.trim() !== '') { Inertia.get('/instalacions', { buscador: buscador.value }); }};
const editInstalacion = (id) => {
    // Llamada a la ruta de edición utilizando Inertia
    Inertia.get(route('instalacions.edit', id));}
const deleteInstalacion = async (id) => {
  if (confirm('¿Estás seguro de que deseas eliminar el registro?')) {
    try {
      const response = Inertia.delete(route('instalacions.destroy', id));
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
    window.location.href = route('instalacions.export');
};
</script>
<template>
    <AppLayout>
        <template #header  class="bg-gray-100 border-b py-4 px-6 flex justify-between items-center">
            <h1 class="text-2xl font-semibold text-gray-800">
                Instalaciones
            </h1>
            <div>
                <form method="get" class="flex" :action="route('nodos.index')">
                    <input style="height: 2rem; padding: 0.5rem; font-size: 0.875rem;"
                        v-model="buscador" placeholder="Buscar"
                        class="w-1/2 rounded-lg ml-auto mr-2" type="text" />
                    <button style="height: 2rem; padding: 0.5rem;"
                        @click="buscar" type="button"
                        class="mr-2 bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-1 px-4 rounded focus:outline-none">
                    Buscar
                    </button>
                    <button style="height: 2rem; padding: 0.5rem;"
                        type="button"
                        class="bg-white hover:bg-indigo-500 text-indigo-500 hover:text-white border-indigo-500 border-2 font-bold py-1 px-4 rounded focus:outline-none">
                        <Link href="/instalacions">Reset</Link>
                    </button>
                </form>
            </div>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between" v-if ="$page.props.user.permissions.includes('create instalacions')">
                        <Link :href="route('instalacions.create')" class="flex items-center bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            <svg xmlns="http://www.w3.org/2000/svg" width="0.88em" height="1em" viewBox="0 0 448 512"><path fill="white" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32"/></svg>
                            <span class="ml-2">Crear Instalación</span>
                        </Link>
                        <div class="mt-1 block bg-yellow-200 text-2xl font-extrabold text-indigo-600 text-center">
                            Residencias en espera: {{ residencias_faltantes }}
                        </div>
                    </div>
                    <div class="mt-12">
                        <div class="w-full overflow-x-auto">
                            <table class="w-full whitespace-no-wrap table-auto">
                                <thead class="bg-gray-50">
                                    <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <th class="px-4 py-3">ID</th>
                                        <th class="px-4 py-3">CID</th>
                                        <th class="px-4 py-3">ESTADO RES.</th>
                                        <th class="px-4 py-3">TELEFONOS</th>
                                        <th class="px-4 py-3">FECHA</th>
                                        <th class="px-4 py-3">HORA</th>
                                        <th class="px-4 py-3">MT</th>
                                        <th class="px-4 py-3">PLAN</th>
                                        <th class="px-4 py-3">NAP</th>
                                        <th class="px-4 py-3">RES/INTE</th> <!-- residencia del interesado -->
                                        <th class="px-4 py-3">DOC/INTE</th> <!-- documento del interesado -->
                                        <th class="px-4 py-3">C/TAREA</th>  <!-- para verificar si la instalcaion fue atendida por el supervisor de campo y sigandose a la tarea los tecnicos-->
                                        <!-- Agregar columna de acciones con colspan 3 -->
                                        <th class="px-4 py-3 w-1/6 text-center" colspan="3">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" >
                                    <tr class="hover:bg-gray-100" v-for="instalacion in instalacions.data">
                                        <td class="px-4 py-3">{{ instalacion.id }}</td>
                                        <td class="px-4 py-3" >{{ instalacion.cid }}</td>
                                        <td class="px-4 py-3"
                                        :class="{
                                        'bg-pink-200 text-pink-800': instalacion.estado_cliente === 'NUEVO',
                                        'bg-yellow-400 text-yellow-900': instalacion.estado_cliente === 'SUSPENDIDO',
                                        'bg-indigo-300 text-indigo-900': instalacion.estado_cliente === 'ACTIVO',
                                        'bg-black text-white': instalacion.estado_cliente === 'DEUDOR',
                                        'bg-red-400 text-white': instalacion.estado_cliente === 'REACTIVACION'
                                         }">{{ instalacion.estado_cliente }}</td>
                                        <td class="px-2 py-1" >{{ instalacion.residencia.persona.telefonop }} / {{ instalacion.telefono_add }} </td>
                                        <td class="px-2 py-1" >{{ instalacion.fecha_pactada }}</td>
                                        <td class="px-2 py-1" >{{ instalacion.hora_pactada }}</td>
                                        <td class="px-2 py-1" >{{ instalacion.distancia_nap }}</td>
                                        <td class="px-2 py-1">{{ instalacion.plan ? instalacion.plan.nombre : '' }}</td>
                                        <td class="px-2 py-1">{{ instalacion.nap ? instalacion.nap.codigo : '' }}</td>
                                        <td class="px-2 py-1">{{ instalacion.residencia ? instalacion.residencia.direccion : '' }}</td>
                                        <td class="px-2 py-1">{{ instalacion.residencia ? instalacion.residencia.persona.numero_documento : '' }}</td>
                                        <td class="px-4 py-3" :class="{'bg-red-500': instalacion.tareas_count === 0 }" > {{ instalacion.tareas_count }}</td>
                                        <!-- Columna de acciones -->
                                        <td class="px-4 py-3 w-1/6 text-center">
                                            <!-- Iconos de ver , edición y eliminación -->
                                            <Link v-if="$page.props.user.permissions.includes('read instalacions')"
                                                :href="route('instalacions.show', { id: instalacion.id })"
                                                class="inline-flex items-center px-1 py-1 border border-transparent text-xs font-medium rounded text-blue-700 bg-sky-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path fill="#007bff" d="M12 9a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3m0 8a5 5 0 0 1-5-5a5 5 0 0 1 5-5a5 5 0 0 1 5 5a5 5 0 0 1-5 5m0-12.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5"/></svg>
                                            </Link>
                                            <Link v-if="$page.props.user.permissions.includes('update instalacions')" @click.prevent="editInstalacion(instalacion.id)"      :href="route('instalacions.edit', instalacion.id)" class="inline-flex items-center ml-1.5 px-1.5 py-1.5 border border-transparent text-xs font-medium rounded text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1rem" height="0.8rem" viewBox="0 0 15 15"><path fill="#6e4bec" d="m.5 9.5l-.354-.354L0 9.293V9.5zm9-9l.354-.354a.5.5 0 0 0-.708 0zm5 5l.354.354a.5.5 0 0 0 0-.708zm-9 9v.5h.207l.147-.146zm-5 0H0a.5.5 0 0 0 .5.5zm.354-4.646l9-9l-.708-.708l-9 9zm8.292-9l5 5l.708-.708l-5-5zm5 4.292l-9 9l.708.708l9-9zM5.5 14h-5v1h5zm-4.5.5v-5H0v5zM6.146 3.854l5 5l.708-.708l-5-5zM8 15h7v-1H8z"/></svg>
                                            </Link>
                                            <Link  v-if="$page.props.user.permissions.includes('delete instalacions')" :href="route('instalacions.destroy', instalacion.id)" @click ="deleteInstalacion(instalacion.id)" class="inline-flex items-center ml-1.5 px-1.5 py-1.5 border border-transparent text-xs font-medium rounded text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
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
                                    <li v-for="(link, index) in $page.props.instalacions.links" :key="index">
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


