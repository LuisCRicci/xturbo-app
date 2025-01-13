<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
});
</script>

<template>
    <Head title="Xturbo-Team"/>
    <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-image">
        <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-center dark:bg-dots-lighter  dark:bg-gray-900 selection:bg-red-500 selection:text-white">
            <div class="absolute top-1/3 left-1/2 transform -translate-x-1/3 -translate-y-1/1 max-w-4xl mx-auto ">
                <div class="mt-20">
                        <div class="flex items-center justify-center">
                            <svg
                            class="flex items-center  absolute top-1/4 left-1/2 transform -translate-x-1/2 -translate-y-1/2"
                            version="1.0" xmlns="http://www.w3.org/2000/svg"
                            width="180.000000pt" height="60.000000pt" viewBox="0 0 302.000000 90.000000"
                            preserveAspectRatio="xMidYMid meet">

                                <g transform="translate(0.000000,90.000000) scale(0.100000,-0.100000)"
                                fill="rgba(240,99,5,0.938)" stroke="none">
                                <path d="M360 867 c0 -2 33 -73 74 -158 l74 -154 -27 -30 c-15 -16 -112 -122
                                -216 -235 -104 -113 -202 -220 -219 -239 -29 -32 30 12 386 284 l137 104 55
                                -114 55 -115 121 0 c112 0 122 2 116 17 -4 10 -45 90 -92 178 l-86 160 34 28
                                c18 16 95 78 171 139 124 101 160 132 125 112 -17 -10 -142 -107 -148 -115 -4
                                -6 -69 -57 -197 -157 -94 -73 -34 -16 127 123 160 137 207 182 142 137 -15
                                -11 -63 -51 -107 -89 -78 -66 -220 -182 -260 -211 -11 -8 57 61 150 154 182
                                179 179 183 -10 14 -64 -58 -124 -109 -133 -114 -10 -4 44 53 118 129 157 160
                                156 169 -2 16 -141 -137 -165 -149 -59 -30 47 52 96 107 110 124 l26 30 -25
                                -20 c-14 -12 -46 -40 -72 -63 -26 -23 -51 -42 -56 -42 -4 0 -23 32 -42 70
                                l-34 70 -118 0 c-65 0 -118 -2 -118 -3z" stroke="black"/>

                                </g>
                            </svg>

                            <div margin-top="10px" margin-bottom="10px"  margin-left="10px" margin-right="10px">
                                <span class="absolute top-1/4 left-1/2 transform -translate-x-1/3 -translate-y-1/2 text-6xl font-extrabold text-blue-900">TURBO</span>
                            </div>
                        </div>
                </div>
            </div>
            <div class="absolute top-1/4 left-1/2 transform -translate-x-1/2 -translate-y-1/1" >
                <h1 class="  text-2xl font-extrabold text-blue-900" >    🚀</h1>
            </div>

            <div v-if="canLogin" class=" text-justify-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/5 ">
                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="block w-full text-center px-2 py-5 ms-1 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-1 focus:rounded-sm focus:outline-red-500">Panel Administrativo▶️</Link>
                <template v-else>
                    <Link :href="route('login')" class=" block w-full text-center  px-6 py-5 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-600 dark:hover:text-red-500 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Ingresar ▶️</Link>
                    <!--puede ser oculto para que los usuarios solo se creen por el admin
                    <Link v-if="canRegister" :href="route('register')" class="block w-full text-center px-2 py-5 ms-1 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-600 dark:hover:text-red-500 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Registrarse  ▶️</Link>
                    -->
                </template>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Import Google Font or any other custom font */
  /* Import Quicksand Font */
  @import url('https://fonts.googleapis.com/css2?family=Lilita+One&display=swap');

  .bg-image {
    background-image: url('/storage/images/cielo.png');
    background-size: cover;
    background-position: center;
    }
  .flex {
    align-items: center;
    justify-content: center;
    height: 100%; /* This assumes the parent container's height is set */
  }

.bg-dots-darker {
    background-image: url('/storage/images/cielo.png');
}
@media (prefers-color-scheme: dark) {
    .dark\:bg-dots-lighter {
        background-image: url('/storage/images/avion.jpeg');
    }

    .flex {
    flex-direction: column;
  }

  .text-4xl {
    font-size: 2rem;
  }

  .text-8xl {
    font-size: 4rem;
  }
}



span {
    font-family: 'Lilita One', sans-serif; /* Use the imported font */
    font-weight: 400; /* Ensure it's the bold variant */
    /* The absolute positioning and transform centers the text */
  }
</style>
