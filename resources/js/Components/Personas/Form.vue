<script>
export default { name : 'PersonaForm',}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'
import { ref, watch, onMounted } from 'vue';
import axios from 'axios';

const props= defineProps({
    form : {type: Object,required: true },
    updatting : {type: Boolean,required: false,default: false},
    persona : { type: Object,required: false}
});

const emit = defineEmits(['submit']);
const nombreCompleto = ref('');
const obtenerDatosPorDNI = async (dni) => {
    try {
        const response = await axios.get(`/dni/${dni}`);
        const data = response.data;
        nombreCompleto.value = `${data.nombres} ${data.apellidoPaterno} ${data.apellidoMaterno}`;
    } catch (error) {
        console.error('Error al obtener datos por DNI', error);
    }
};
const obtenerDatosPorRUC = async (ruc) => {
    try {
        const response = await axios.get(`/ruc/${ruc}`);
        const data = response.data.data;
        nombreCompleto.value = data.nombre_o_razon_social;
    } catch (error) {
        console.error('Error al obtener datos por RUC', error);
    }
};
watch(() => props.form.numero_documento, async (nuevoNumero) => {
    if (props.form.tipo_documento === 'DNI' && nuevoNumero) {
        await obtenerDatosPorDNI(nuevoNumero);
    } else if (props.form.tipo_documento === 'RUC' && nuevoNumero) {
        await obtenerDatosPorRUC(nuevoNumero);
    } else {
        nombreCompleto.value = '';
    }
});
onMounted(() => {
    if (props.form.tipo_documento && props.form.numero_documento) {
        (props.form.tipo_documento === 'DNI')
            ? obtenerDatosPorDNI(props.form.numero_documento)
            : obtenerDatosPorRUC(props.form.numero_documento);
    }
});
watch(nombreCompleto, (newVal) => {
    props.form.nombre_completo = newVal;
});
const handleSubmit = () => {
    emit('submit', {
        ...props.form,
        nombre_completo: nombreCompleto.value
    });
};
const goBackUsingHistory = () => {
  window.history.back();
};
const toUpperCase = (event) => {
    event.target.value = event.target.value.toUpperCase();
};
watch(() => props.form.representante, (newValue) => {
    if (newValue) {
        props.form.representante = newValue.toUpperCase();
    }
});
watch(() => props.form.nacionalidad, (newValue) => {
    if (newValue) {
        props.form.nacionalidad = newValue.toUpperCase();
    }
});
watch(() => props.form.email, (newValue) => {
    if (newValue) {
        props.form.email = newValue.toUpperCase();
    }
});
</script>

<template>
    <FormSection @submitted="handleSubmit">
        <template #title>
            {{ updatting ? 'Actualizar' : 'Crear' }} Persona
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                {{ updatting ? 'Actualizar Datos de la persona ' : 'Crea nueva persona' }}
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">

                <!-- Agregar campos adicionales del formulario -->

                <InputLabel for="tipo_documento" value="Tipo de documento" />

                <select id="tipo_documento-select"
                  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                  v-model="form.tipo_documento">
                  <option value="">Seleccione un Tipo de documento</option>

                  <option value="DNI">DNI</option>
                  <option value="RUC">RUC</option>
                  <option value="PASAPORTE">PASAPORTE</option>
                  <option value="CARNÉ DE EXTRANJERÍA">CARNÉ DE EXTRANJERÍA</option>
                </select>
                <InputError :message="$page.props.errors.tipo_documento" class="mt-2" />

                <InputLabel for="numero_documento" value="Numero de documento" />
                <TextInput id="numero_documento"  class="mt-1 block w-full"
                v-model="form.numero_documento"
                type="text"
                autocomplete="numero_documento"/>
                <InputError :message="$page.props.errors.numero_documento" class="mt-2" />

                <InputLabel for="nombre_completo" value="Nombre completo" />
                <InputLabel for="aviso" value="DNI, RUC: Si cuenta con conexión, esperar 10 segundos Apx. para verificar el nombre de lo contrario ingresar datos por teclado"
                class=" mt-1 block bg-yellow-200 text-6xl font-extrabold text-indigo-600 text-center"  readonly />
                <TextInput id="nombre_completo" v-model="nombreCompleto" type="text"  autocomplete="nombre_completo" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.nombre_completo" class="mt-2" />

                <InputLabel for="representante" value="Representante Legal" />
                <TextInput id="representante"  class="mt-1 block w-full"
                v-model="form.representante"
                type="text"
                @input="toUpperCase"
                autocomplete="representante"/>
                <InputError :message="$page.props.errors.representante" class="mt-2" />

                <InputLabel for="nacionalidad" value="Nacionalidad" />
                <TextInput id="nacionalidad"  class="mt-1 block w-full"
                v-model="form.nacionalidad"
                type="text"
                @input="toUpperCase"
                autocomplete="nacionalidad"/>
                <InputError :message="$page.props.errors.nacionalidad" class="mt-2" />

                <InputLabel for="telefonop" value="Telefono de contacto" />
                <TextInput id="telefonop"  class="mt-1 block w-full"
                v-model="form.telefonop"
                type="text"
                autocomplete="telefonop"/>
                <InputError :message="$page.props.errors.telefonop" class="mt-2" />

                <InputLabel for="email" value="Correo Electrónico" />
                <TextInput id="email"  class="mt-1 block w-full"
                v-model="form.email"
                type="text"
                @input="toUpperCase"
                autocomplete="telefonop"/>
                <InputError :message="$page.props.errors.email" class="mt-2" />

            </div>
    </template>

    <template #actions>
        <SecondaryButton @click="goBackUsingHistory" class="mr-6 bg-gray-200 text-gray-800 hover:bg-gray-500" >
            <Link href="/personas">REGRESAR</Link>
        </SecondaryButton>

        <PrimaryButton >
            {{ updatting ? 'Actualizar' : 'Crear' }}
        </PrimaryButton>


    </template>

    </FormSection>

</template>




