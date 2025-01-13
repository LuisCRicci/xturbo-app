<script>
export default {
  data() {
    return {
        BaseMenuOpen: false,
        CampoMenuOpen: false,
        ContactoMenuOpen: false,
        adminMenuOpen: false
    };
  },
};
</script>
<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import ApplicationMark from '@/Components/ApplicationMark.vue';
import Banner from '@/Components/Banner.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';

defineProps({
    title: String,
});

const showingNavigationDropdown = ref(false);

const switchToTeam = (team) => {
    router.put(route('current-team.update'), {
        team_id: team.id,
    }, {
        preserveState: false,
    });
};

const logout = () => {
    router.post(route('logout'));
};
</script>

<template>
    <div>
        <Head :title="title" />

        <Banner />
        <div class=" min-h-screen bg-indigo-200">
            <nav class= " bg-white border-b border-gray-100 " >
                <!-- Primary Navigation Menu -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="shrink-0 flex items-center">
                                <Link :href="route('dashboard')">
                                    <ApplicationMark class="block h-9 w-auto" />
                                </Link>
                            </div>

                            <!-- Navigation Links -->

                            <div class="relative flex items-center w-full">
                                <div class="relative flex" >
                                    <!-- Menú uno -->
                                    <div class=" hidden space-x-8 sm:-my-px sm:ms-5 sm:flex">
                                        <div>
                                            <button @click="ContactoMenuOpen = !ContactoMenuOpen" class="block w-full px-4 py-4 text-sm leading-5 text-gray-700 focus:outline-none focus:bg-gray-200 transition duration-150 ease-in-out">
                                                VENTAS
                                            </button>
                                        </div>

                                        <div v-show="ContactoMenuOpen" class="absolute z-10 mt-2 w-auto rounded-md shadow-lg origin-top-right bg-white border border-gray-200 divide-y divide-gray-100 outline-none">
                                            <div class="rounded-md shadow-xs">
                                                <div class="py-2">
                                                <!-- Aquí van tus divs condicionales del menú principal -->
                                                    <div class="pt-0 pb-0 space-y-1" v-if="$page.props.user.permissions.includes('read mapas')">
                                                        <ResponsiveNavLink :href="route('mapas.index')" :active="route().current('mapas.*')">
                                                            Mapa
                                                        </ResponsiveNavLink>
                                                    </div>
                                                    <div class="pt-0 pb-0 space-y-1" v-if="$page.props.user.permissions.includes('read personas')">
                                                        <ResponsiveNavLink :href="route('ventas.create')" :active="route().current('ventas.create')">
                                                            Formulario vendedor
                                                        </ResponsiveNavLink>
                                                    </div>
                                                    <div class="pt-0 pb-0 space-y-1" v-if="$page.props.user.permissions.includes('read personas')">
                                                        <ResponsiveNavLink :href="route('personas.index')" :active="route().current('personas.*')">
                                                        Personas
                                                        </ResponsiveNavLink>
                                                    </div>

                                                    <div class="pt-0 pb-0 space-y-1"  v-if="$page.props.user.permissions.includes('read residencias')">
                                                        <ResponsiveNavLink :href="route('residencias.index')" :active="route().current('residencias.*')">
                                                          Residencias
                                                        </ResponsiveNavLink>
                                                    </div>
                                                    <!--DESPUIES -->


                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Menú TRES -->
                                    <div class="hidden space-x-8 sm:-my-px sm:ms-5 sm:flex">
                                        <div>
                                            <button @click="BaseMenuOpen = !BaseMenuOpen" class="block w-full px-4 py-4 text-sm leading-5 text-gray-700 focus:outline-none focus:bg-gray-200 transition duration-150 ease-in-out">
                                                ACTIVOS FÍSICOS
                                            </button>
                                        </div>

                                        <div v-show="BaseMenuOpen" class="absolute z-10 mt-2 w-auto rounded-md shadow-lg origin-top-right bg-white border border-gray-200 divide-y divide-gray-100 outline-none">
                                            <div class="rounded-md shadow-xs">
                                                <div class="py-2">
                                                <!-- Aquí van tus divs condicionales del menú principal -->
                                                    <div class="pt-1 pb-0 space-y-1" v-if="$page.props.user.permissions.includes('read nodos')">
                                                        <ResponsiveNavLink :href="route('nodos.index')" :active="route().current('nodos.*')">
                                                        Nodos
                                                        </ResponsiveNavLink>
                                                    </div>

                                                    <div class="pt-0 pb-0 space-y-0" v-if="$page.props.user.permissions.includes('read zonas')">
                                                        <ResponsiveNavLink :href="route('zonas.index')" :active="route().current('zonas.*')">
                                                        Zonas
                                                        </ResponsiveNavLink>
                                                    </div>

                                                    <div class="pt-0 pb-0 space-y-1" v-if="$page.props.user.permissions.includes('read naps')">
                                                        <ResponsiveNavLink :href="route('naps.index')" :active="route().current('naps.*')">
                                                        NAPS
                                                        </ResponsiveNavLink>
                                                    </div>

                                                    <div class="pt-0 pb-0 space-y-1" v-if="$page.props.user.permissions.includes('read instalacions')">
                                                        <ResponsiveNavLink :href="route('instalacions.index')" :active="route().current('instalacions.*')">
                                                        Instalaciones
                                                        </ResponsiveNavLink>
                                                    </div>
                                                    <div class="pt-1 pb-0 space-y-1" v-if="$page.props.user.permissions.includes('read activos')">
                                                        <ResponsiveNavLink :href="route('activos.index')" :active="route().current('activos.*')">
                                                        Puertos Activos                                                        </ResponsiveNavLink>
                                                    </div>


                                                    <!-- AUN NO terminado falta la implementar tareas-materiales y las vistas
                                                    <div class="pt-1 pb-0 space-y-1" v-if="$page.props.user.permissions.includes('read materials')">
                                                        <ResponsiveNavLink :href="route('materials.index')" :active="route().current('materials.*')">
                                                        Materiales
                                                        </ResponsiveNavLink>
                                                    </div>
                                                    -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Menú DOS -->
                                    <div class="hidden space-x-8 sm:-my-px sm:ms-3 sm:flex">
                                        <div>
                                            <button @click="CampoMenuOpen = !CampoMenuOpen" class="block w-full px-4 py-4 text-sm leading-5 text-gray-700 focus:outline-none focus:bg-gray-200 transition duration-150 ease-in-out">
                                            GESTIÓN
                                            </button>
                                        </div>
                                        <div v-show="CampoMenuOpen" class="absolute z-10 mt-0 w-auto rounded-md shadow-lg origin-top-right bg-white border border-gray-200 divide-y divide-gray-100 outline-none">
                                            <div class="rounded-md shadow-xs">
                                                <div class="py-0 pb-0">
                                                    <div class="pt-0 pb-0 space-y-0" v-if="$page.props.user.permissions.includes('read tareas')">
                                                        <ResponsiveNavLink :href="route('tareas.index')" :active="route().current('tareas.*')">
                                                        Tareas
                                                        </ResponsiveNavLink>
                                                    </div>
                                                    <div class="pt-0 pb-0 space-y-0" v-if="$page.props.user.permissions.includes('read coleccion_fotos')">
                                                        <ResponsiveNavLink :href="route('coleccion_fotos.index')" :active="route().current('coleccion_fotos.*')">
                                                        Evidencias/Fotos
                                                        </ResponsiveNavLink>
                                                    </div>
                                                    <div class="pt-0 pb-0 space-y-0" v-if="$page.props.user.permissions.includes('read encargados')">
                                                        <ResponsiveNavLink :href="route('encargados.index')" :active="route().current('encargados.*')">
                                                        Técnicos de Campo
                                                        </ResponsiveNavLink>
                                                    </div>
                                                    <div class=" pt-0 pb-0 space-y-0" v-if="$page.props.user.permissions.includes('read plans')">
                                                        <ResponsiveNavLink :href="route('plans.index')" :active="route().current('plans.*')">
                                                        Planes
                                                        </ResponsiveNavLink>
                                                    </div>

                                                    <div class="pt-0 pb-0 space-y-0" v-if="$page.props.user.permissions.includes('read medio_ventas')">
                                                        <ResponsiveNavLink :href="route('medio_ventas.index')" :active="route().current('medio_ventas.*')">
                                                        Vendedores
                                                        </ResponsiveNavLink>
                                                    </div>


                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Menú CUATRO -->
                                    <div class="hidden space-x-8 sm:-my-px sm:ms-5 sm:flex">
                                        <div>
                                            <button @click="adminMenuOpen = !adminMenuOpen" class="block w-full px-4 py-4 text-sm leading-5 text-gray-700 focus:outline-none focus:bg-gray-200 transition duration-150 ease-in-out">
                                                CONTROL
                                            </button>
                                        </div>
                                        <div v-show="adminMenuOpen" class="absolute z-10 mt-2 w-auto rounded-md shadow-lg origin-top-right bg-white border border-gray-200 divide-y divide-gray-100 outline-none">
                                            <div class="rounded-md shadow-xs">
                                                <div class="py-2">
                                                <!-- Aquí van tus divs condicionales del menú principal -->
                                                    <div class="pt-1 pb-0 space-y-1" >
                                                        <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')">
                                                            Dashboard
                                                        </ResponsiveNavLink>
                                                    </div>
                                                    <div class="pt-0 pb-0 space-y-1" v-if="$page.props.user.permissions.includes('read users')">
                                                        <ResponsiveNavLink :href="route('users.index')" :active="route().current('users.*')">
                                                            Usuarios
                                                        </ResponsiveNavLink>
                                                    </div>
                                                    <!--DESPUIES  -->
                                                    <div class="pt-0 pb-0 space-y-1" v-if="$page.props.user.permissions.includes('read roles')">
                                                        <ResponsiveNavLink :href="route('roles.index')" :active="route().current('roles.*')">
                                                            Roles
                                                        </ResponsiveNavLink>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="hidden sm:flex sm:items-center sm:ms-6">
                            <div class="ms-3 relative">
                                <!-- Teams Dropdown -->
                                <Dropdown v-if="$page.props.jetstream.hasTeamFeatures" align="right" width="60">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                                {{ $page.props.auth.user.current_team.name }}

                                                <svg class="ms-2 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <div class="w-60">
                                            <!-- Team Management -->
                                            <div class="block px-4 py-2 text-xs text-gray-400">
                                                Manage Team
                                            </div>

                                            <!-- Team Settings -->
                                            <DropdownLink :href="route('teams.show', $page.props.auth.user.current_team)">
                                                Team Settings
                                            </DropdownLink>

                                            <DropdownLink v-if="$page.props.jetstream.canCreateTeams" :href="route('teams.create')">
                                                Create New Team
                                            </DropdownLink>

                                            <!-- Team Switcher -->
                                            <template v-if="$page.props.auth.user.all_teams.length > 1">
                                                <div class="border-t border-gray-200" />

                                                <div class="block px-4 py-2 text-xs text-gray-400">
                                                    Switch Teams
                                                </div>

                                                <template v-for="team in $page.props.auth.user.all_teams" :key="team.id">
                                                    <form @submit.prevent="switchToTeam(team)">
                                                        <DropdownLink as="button">
                                                            <div class="flex items-center">
                                                                <svg v-if="team.id == $page.props.auth.user.current_team_id" class="me-2 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>

                                                                <div>{{ team.name }}</div>
                                                            </div>
                                                        </DropdownLink>
                                                    </form>
                                                </template>
                                            </template>
                                        </div>
                                    </template>
                                </Dropdown>
                            </div>

                            <!-- Settings Dropdown -->
                            <div class="ms-3 relative ">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <button v-if="$page.props.jetstream.managesProfilePhotos" class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                            <img class="h-8 w-8 rounded-full object-cover" :src="$page.props.auth.user.profile_photo_url" :alt="$page.props.auth.user.name">
                                        </button>

                                        <span v-else class="inline-flex rounded-md">
                                            <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                                {{ $page.props.auth.user.name }}
                                                <svg class="ms-2 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>
                                    <template #content>
                                        <!-- Account Management -->
                                        <div class="block px-4 py-2 text-xs text-gray-400">
                                            Manage Account
                                        </div>
                                        <DropdownLink :href="route('profile.show')">
                                            Profile
                                        </DropdownLink>
                                        <DropdownLink v-if="$page.props.jetstream.hasApiFeatures" :href="route('api-tokens.index')">
                                            API Tokens
                                        </DropdownLink>
                                        <div class="border-t border-gray-200" />
                                        <!-- Authentication -->
                                        <form @submit.prevent="logout">
                                            <DropdownLink as="button">
                                                Log Out
                                            </DropdownLink>
                                        </form>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>
                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out" @click="showingNavigationDropdown = ! showingNavigationDropdown">
                                <svg
                                    class="h-6 w-6"
                                    stroke="currentColor"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        :class="{'hidden': showingNavigationDropdown, 'inline-flex': ! showingNavigationDropdown }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        :class="{'hidden': ! showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Responsive Navigation Menu -->
                <div :class="{'block': showingNavigationDropdown, 'hidden': ! showingNavigationDropdown}" class="sm:hidden">
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read personas')">
                        <ResponsiveNavLink :href="route('personas.index')" :active="route().current('personas.*')">
                            Personas
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read residencias')">
                        <ResponsiveNavLink :href="route('residencias.index')" :active="route().current('residencias.*')">
                            Residencias
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read personas')">
                        <ResponsiveNavLink :href="route('ventas.create')" :active="route().current('ventas.create')">
                            Formulario Vendedor
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1">
                        <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')">
                            Dashboard
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1" v-if="$page.props.user.permissions.includes('read users')">
                        <ResponsiveNavLink :href="route('users.index')" :active="route().current('users.*')">
                            Usuarios
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1" v-if="$page.props.user.permissions.includes('read roles')">
                        <ResponsiveNavLink :href="route('roles.index')" :active="route().current('roles.*')">
                            Roles
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1" v-if="$page.props.user.permissions.includes('read encargados')">
                        <ResponsiveNavLink :href="route('encargados.index')" :active="route().current('encargados.*')">
                            Técnicos Campo
                        </ResponsiveNavLink>
                    </div>
                    <!-- AUN NO terminado falta la implementar tareas-materiales
                    <div class="pt-2 pb-3 space-y-1" v-if="$page.props.user.permissions.includes('read materials')">
                        <ResponsiveNavLink :href="route('materials.index')" :active="route().current('materials.*')">
                            Materiales
                        </ResponsiveNavLink>
                    </div>   read tareas -->
                    <div class="pt-2 pb-3 space-y-1" v-if="$page.props.user.permissions.includes('read tareas')">
                        <ResponsiveNavLink :href="route('tareas.index')" :active="route().current('tareas.*')">
                            Tareas
                        </ResponsiveNavLink>
                    </div>

                    <div class="pt-2 pb-3 space-y-1" v-if="$page.props.user.permissions.includes('read nodos')">
                        <ResponsiveNavLink :href="route('nodos.index')" :active="route().current('nodos.*')">
                            Nodos
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read zonas')">
                        <ResponsiveNavLink :href="route('zonas.index')" :active="route().current('zonas.*')">
                            Zonas
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read naps')">
                        <ResponsiveNavLink :href="route('naps.index')" :active="route().current('naps.*')">
                            Naps
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read activos')">
                        <ResponsiveNavLink :href="route('activos.index')" :active="route().current('activos.*')">
                            Activos
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read instalacions')">
                        <ResponsiveNavLink :href="route('instalacions.index')" :active="route().current('instalacions.*')">
                            Instalaciones
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read coleccion_fotos')">
                        <ResponsiveNavLink :href="route('coleccion_fotos.index')" :active="route().current('coleccion_fotos.*')">
                            Evidencias/Fotos
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read plans')">
                        <ResponsiveNavLink :href="route('plans.index')" :active="route().current('plans.*')">
                            Planes
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read medio_ventas')">
                        <ResponsiveNavLink :href="route('medio_ventas.index')" :active="route().current('medio_ventas.*')">
                            Medios de Venta
                        </ResponsiveNavLink>
                    </div>
                    <div class="pt-2 pb-3 space-y-1"v-if="$page.props.user.permissions.includes('read mapas')">
                        <ResponsiveNavLink :href="route('mapas.index')" :active="route().current('mapas.*')">
                            Mapas
                        </ResponsiveNavLink>
                    </div>
                    <!-- Responsive Settings Options -->
                    <div class="pt-4 pb-1 border-t border-gray-200">
                        <div class="flex items-center px-4">
                            <div v-if="$page.props.jetstream.managesProfilePhotos" class="shrink-0 me-3">
                                <img class="h-10 w-10 rounded-full object-cover" :src="$page.props.auth.user.profile_photo_url" :alt="$page.props.auth.user.name">
                            </div>

                            <div>
                                <div class="font-medium text-base text-gray-800">
                                    {{ $page.props.auth.user.name }}
                                </div>
                                <div class="font-medium text-sm text-gray-500">
                                    {{ $page.props.auth.user.email }}
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.show')" :active="route().current('profile.show')">
                                Perfil de usuario
                            </ResponsiveNavLink>

                            <ResponsiveNavLink v-if="$page.props.jetstream.hasApiFeatures" :href="route('api-tokens.index')" :active="route().current('api-tokens.index')">
                                API Tokens
                            </ResponsiveNavLink>

                            <!-- Authentication -->
                            <form method="POST" @submit.prevent="logout">
                                <ResponsiveNavLink as="button">
                                    Cerrar sesión
                                </ResponsiveNavLink>
                            </form>

                            <!-- Team Management -->
                            <template v-if="$page.props.jetstream.hasTeamFeatures">
                                <div class="border-t border-gray-200" />

                                <div class="block px-4 py-2 text-xs text-gray-400">
                                    Manage Team
                                </div>

                                <!-- Team Settings -->
                                <ResponsiveNavLink :href="route('teams.show', $page.props.auth.user.current_team)" :active="route().current('teams.show')">
                                    Team Settings
                                </ResponsiveNavLink>

                                <ResponsiveNavLink v-if="$page.props.jetstream.canCreateTeams" :href="route('teams.create')" :active="route().current('teams.create')">
                                    Create New Team
                                </ResponsiveNavLink>

                                <!-- Team Switcher -->
                                <template v-if="$page.props.auth.user.all_teams.length > 1">
                                    <div class="border-t border-gray-200" />

                                    <div class="block px-4 py-2 text-xs text-gray-400">
                                        Switch Teams
                                    </div>

                                    <template v-for="team in $page.props.auth.user.all_teams" :key="team.id">
                                        <form @submit.prevent="switchToTeam(team)">
                                            <ResponsiveNavLink as="button">
                                                <div class="flex items-center">
                                                    <svg v-if="team.id == $page.props.auth.user.current_team_id" class="me-2 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <div>{{ team.name }}</div>
                                                </div>
                                            </ResponsiveNavLink>
                                        </form>
                                    </template>
                                </template>
                            </template>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            <header v-if="$slots.header" class=" bg-white shadow w-full">
                <div class="max-w-9xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header >

            <!-- Page Content -->
            <main >
                <slot />
            </main>
        </div>
    </div>
</template>


