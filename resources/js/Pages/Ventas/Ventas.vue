<script>
export default { name: 'VentasForm' };
</script>
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm } from '@inertiajs/inertia-vue3';
import FormSection from '@/Components/FormSection.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import MapComponent from '@/Components/Ventas/Mapas_Components/MapComponent.vue';
import GeoFiltro from '@/Components/Ventas/GeoFiltro.vue';
import { ref, watch, onMounted } from 'vue';
import axios from 'axios';
const VALID_FILE_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml'];
const MAX_FILE_SIZE = 10 * 1024 * 1024; // 10 MB
const submitButton = ref(null);
const isProcessing = ref(false);
//propiedad para almacenar las coordenadas
const coordenadas = ref('');
// Función para convertir coordenadas de grados, minutos y segundos a decimales de cada residencia
const convertirCoordenadas = (residencia) => {
    const regex = /^(-?\d{1,3})°(\d{1,2})'(\d{1,2}\.\d+)"?([NS]) (-?\d{1,3})°(\d{1,2})'(\d{1,2}\.\d+)"?([EW])$/;
    const match = residencia.coordenadas.match(regex);
    if (match) {
        const latitud = (parseFloat(match[1]) + parseFloat(match[2]) / 60 + parseFloat(match[3]) / 3600) * (match[4] === 'S' ? -1 : 1);
        const longitud = (parseFloat(match[5]) + parseFloat(match[6]) / 60 + parseFloat(match[7]) / 3600) * (match[8] === 'W' ? -1 : 1);
        residencia.latitud = latitud.toFixed(12);
        residencia.longitud = longitud.toFixed(12);
    } else {
        const [latitud, longitud] = residencia.coordenadas.split(',').map(parseFloat);
        if (!isNaN(latitud) && !isNaN(longitud)) {
            residencia.latitud = latitud.toFixed(12);
            residencia.longitud = longitud.toFixed(12);
        }
    }
};
const reiniciarProceso = () => {
    coordenadas.value = '';
    form.residencias.forEach(residencia => {
        residencia.latitud = '';
        residencia.longitud = '';
    });
};
// Props
const props = defineProps({departamentos: Array,provincias: Array,distritos: Array,zonas: Array,plans: Array, personas: Array, medio_ventas: Array});
const form = useForm({tipo_documento: '', numero_documento: '', nombre_completo: '',  representante: '', nacionalidad: '', telefonop: '', email: '', persona_id: '',
    residencias: [{ departamento: '',  provincia: '',  distrito: '',  zona: '',  direccion: '',  referencia: '',  detalle_plan: '',  medio_venta_id: '',  tipo: '',
        latitud: '', longitud: '',  uri_foto_doc_frente: null, uri_foto_doc_dorso: null, uri_foto_recibo: null, uri_foto_fachada: null, }]});
const addResidencia = () => {
    form.residencias.push({
        medio_venta_id: '',departamento: '', provincia: '',distrito: '', zona: '', direccion: '', referencia: '', detalle_plan: '',
        tipo: '', latitud: '', longitud: '', uri_foto_doc_frente: null, uri_foto_doc_dorso: null, uri_foto_recibo: null, uri_foto_fachada: null,
        coordenadas: '', // Nueva propiedad para almacenar las coordenadas
    });
};
const removeResidencia = (index) => {
    form.residencias.splice(index, 1);
};
const handleSubmit = async () => {
    isProcessing.value = true; // Deshabilitar el botón
    const formData = new FormData();
    formData.append('persona_id', form.persona_id);
    form.residencias.forEach((residencia, index) => {
        Object.keys(residencia).forEach(residenciaKey => {
            if (residencia[residenciaKey] instanceof File) {
                if (!VALID_FILE_TYPES.includes(residencia[residenciaKey].type)) { alert(`El archivo ${residencia[residenciaKey].name} no es un tipo de imagen válido.`); return;}
                if (residencia[residenciaKey].size > MAX_FILE_SIZE) { // 10 MB
                     alert(`El archivo ${residencia[residenciaKey].name} supera el tamaño máximo permitido de 10MB.`); return;}
                formData.append(`residencias[${index}][${residenciaKey}]`, residencia[residenciaKey]);
            } else { formData.append(`residencias[${index}][${residenciaKey}]`, residencia[residenciaKey] || ''); }
        });
    });
    try {
        const response = await axios.post('/ventas', formData, { headers: { 'Content-Type': 'multipart/form-data'}});
        console.log(response.data);
        window.location.href = '/residencias';
    } catch (error) {
        if (error.response?.status === 422 && error.response?.data?.errors) { alert('Error al registrar la venta: ' + error.response.data.message);
        } else { alert('Error al registrar la venta: ' + (error.response?.data?.message ?? 'Error desconocido.')); }
        console.error('Error al enviar el formulario:', error.response?.data ?? error.message);
    }finally { isProcessing.value = false; // Rehabilitar el botón en caso de error
    }
};
const saveOrUpdatePersona = async () => {
    try {const response = await axios.post('/ventas/update-persona', {
            tipo_documento: form.tipo_documento, numero_documento: form.numero_documento, nombre_completo: form.nombre_completo, representante: form.representante, nacionalidad: form.nacionalidad, telefonop: form.telefonop, email: form.email
        });
        form.persona_id = response.data.persona_id;
        alert('Registro de persona guardada/actualizada con éxito.');
    } catch (error) {
        console.error('Error al guardar/actualizar la persona:', error.response?.data ?? error.message);
        alert('Error al guardar/actualizar la persona: ' + (error.response?.data?.message ?? 'Error desconocido.'));
    }
};
const showPreview = (residencia, field, event) => {
    const file = event.target.files[0];
    if (!VALID_FILE_TYPES.includes(file.type)) { alert(`El archivo ${file.name} no es un tipo de imagen válido.`);
        return;
    }
    if (file.size > MAX_FILE_SIZE) { alert(`El archivo ${file.name} supera el tamaño máximo permitido de 10MB.`);
        return;
    }
    residencia[field] = file;
    const reader = new FileReader();
    reader.onload = (e) => {  residencia[field + '_preview'] = e.target.result;};
    reader.readAsDataURL(file);
};
const nombreCompleto = ref('');
const residenciasPersona = ref(0);
const checkNumeroDocumento = async (numero_documento) => {
  try { const response = await axios.post('/ventas/check-numero-documento', { numero_documento});
    if (response.data.exists) {
      alert('El número de documento ya existe, puede actualizar los datos de la persona de ser necesario.');
      const personaData = response.data.data || {}; // Aquí nos aseguramos de que personaData sea un objeto
      form.tipo_documento = personaData.tipo_documento || ''; form.nombre_completo = personaData.nombre_completo || ''; form.representante = personaData.representante || ''; form.nacionalidad = personaData.nacionalidad || '';
      form.telefonop = personaData.telefonop || ''; form.email = personaData.email || ''; form.persona_id = personaData.id || '';
      // Actualizar la cantidad de residencias de la persona
      residenciasPersona.value = personaData.residencias_count || 0;
    }
  } catch (error) {
    console.error('Error al verificar número de documento', error);
  }
};
watch(() => form.numero_documento, (nuevoNumero) => {
  if (nuevoNumero) {
    checkNumeroDocumento(nuevoNumero);
  }
});
const obtenerDatosPorRUC = async (ruc) => {
    try { const response = await axios.get(`/ruc/${ruc}`);
         const data = response.data.data;
        nombreCompleto.value = data.nombre_o_razon_social;
    } catch (error) { console.error('Error al obtener datos por RUC', error); }};
const obtenerDatosPorDNI = async (dni) => {
    try {const response = await axios.get(`/dni/${dni}`);
        const data = response.data;
        nombreCompleto.value = `${data.nombres} ${data.apellidoPaterno} ${data.apellidoMaterno}`;
    } catch (error) { console.error('Error al obtener datos por DNI', error); }
};
watch(() => form.numero_documento, async (nuevoNumero) => {
  if (form.tipo_documento === 'DNI' && nuevoNumero) {
    await obtenerDatosPorDNI(nuevoNumero);
  } else if (form.tipo_documento === 'RUC' && nuevoNumero) {
    await obtenerDatosPorRUC(nuevoNumero);
  } else {
    nombreCompleto.value = '';
  }
});
onMounted(() => {
    if (form.tipo_documento && props.form.numero_documento) {
        (form.tipo_documento === 'DNI') ? obtenerDatosPorDNI(form.numero_documento): obtenerDatosPorRUC(form.numero_documento); }});
watch(nombreCompleto, (newVal) => { form.nombre_completo = newVal;});
const toUpperCase = (event) => { event.target.value = event.target.value.toUpperCase();};
watch(() => form.representante, (newValue) => { if (newValue) { form.representante = newValue.toUpperCase();}});
watch(() => form.nacionalidad, (newValue) => {if (newValue) { form.nacionalidad = newValue.toUpperCase(); }});
watch(() => form.email, (newValue) => {if (newValue) { form.email = newValue.toUpperCase();}});
watch(() => form.residencias.map(residencia => residencia.direccion), (newValue, oldValue) => {
  newValue.forEach((direccion, index) => { if (direccion !== oldValue[index]) {form.residencias[index].direccion = direccion.toUpperCase();}});}, { deep: true });
watch(() => form.residencias.map(residencia => residencia.referencia), (newValue, oldValue) => {  newValue.forEach((referencia, index) => {
    if (referencia !== oldValue[index]) {form.residencias[index].referencia = referencia.toUpperCase();}});}, { deep: true });
// Detectar cambios en latitud y longitud
watch(
  () => form.residencias,
  (newResidencias) => { newResidencias.forEach((residencia, index) => {
      if (residencia.latitud && residencia.longitud) { const mapComponentRef = document.getElementById(`mapComponent-${index}`);
        if (mapComponentRef && residencia.latitud && residencia.longitud) { mapComponentRef.centerMapToMarker(residencia.latitud, residencia.longitud);} }});},
  { deep: true }
);
//watch para observar los cambios en el input de coordenadas
watch(coordenadas, (nuevoValor) => {
    if (nuevoValor) {
        convertirCoordenadas(nuevoValor);
    }
});
watch(() => form.residencias, (nuevoValor) => {
    nuevoValor.forEach((residencia) => {
        if (residencia.coordenadas) {
            convertirCoordenadas(residencia);
        }
    });
}, { deep: true });
watch(
    () => form.residencias.map((residencia) => ({ latitud: residencia.latitud, longitud: residencia.longitud })),
    (nuevasCoordenadas) => {
        nuevasCoordenadas.forEach((coordenada, index) => {
            const mapComponentRef = document.getElementById(`mapComponent-${index}`);
            if (mapComponentRef && isValidLatLng(coordenada.latitud, coordenada.longitud)) {
                mapComponentRef.createMarker(parseFloat(coordenada.latitud), parseFloat(coordenada.longitud),16);
            }
        });
    },
    { deep: true }
);
watch(() => form.tipo_documento, (nuevoValor) => {
    if (nuevoValor === 'DNI') {
        form.nacionalidad = 'PERUANA';
    } else {
        form.nacionalidad = ''; // Limpiar el campo nacionalidad
    }
});

</script>
<template>
    <AppLayout>
        <template #header>
            <h1 class="font-semibold text-xl text-gray-800 leading-tight">
                Formulario para ventas.
            </h1>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <FormSection @submitted="handleSubmit" enctype="multipart/form-data">
                                <template #title>
                                    Crear solicitud de servicio de instalación de fibra óptica Xturbo
                                </template>
                                <template #description>
                                    Por favor llene los campos para registrar la solicitud de servicio.
                                </template>
                                <!--FORMULARIO DE PERSONA-->
                                <template #form>
                                    <!-- Datos de la persona -->
                                    <div class="col-span-6 sm:col-span-6">
                                        <InputLabel for="tipo_documento" value="Tipo de Documento" />
                                        <select v-model="form.tipo_documento" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                                            <option value="">Seleccione un Tipo de documento</option>
                                            <option value="DNI">DNI</option>
                                            <option value="RUC">RUC</option>
                                            <option value="PASAPORTE">PASAPORTE</option>
                                            <option value="CARNÉ DE EXTRANJERÍA">CARNÉ DE EXTRANJERÍA</option>
                                        </select>
                                        <InputError :message="form.errors.tipo_documento" class="mt-2" />
                                    </div>
                                    <div class="col-span-6 sm:col-span-6">
                                        <InputLabel for="numero_documento" value="Número de Documento" />
                                        <TextInput id="numero_documento" v-model="form.numero_documento" type="text" class="mt-1 block w-full" />
                                        <InputError :message="form.errors.numero_documento" class="mt-2" />
                                    </div>
                                    <div class="col-span-6 sm:col-span-6">
                                        <InputLabel for="nombre_completo" value="Nombre Completo" />
                                        <TextInput id="nombre_completo" v-model="form.nombre_completo" type="text" class="mt-1 block w-full" :readonly="true" />
                                        <InputError :message="form.errors.nombre_completo" class="mt-2" />
                                    </div>
                                    <div class="col-span-6 sm:col-span-6">
                                        <InputLabel for="representante" value="Representante" />
                                        <TextInput id="representante" v-model="form.representante" @input="toUpperCase" type="text" class="mt-1 block w-full" />
                                        <InputError :message="form.errors.representante" class="mt-2" />
                                    </div>
                                    <div class="col-span-6 sm:col-span-6">
                                        <InputLabel for="nacionalidad" value="Nacionalidad" />
                                        <TextInput id="nacionalidad" v-model="form.nacionalidad" @input="toUpperCase" type="text" class="mt-1 block w-full" />
                                        <InputError :message="form.errors.nacionalidad" class="mt-2" />
                                    </div>
                                    <div class="col-span-6 sm:col-span-6">
                                        <InputLabel for="telefonop" value="Teléfono" />
                                        <TextInput id="telefonop" v-model="form.telefonop" type="text" class="mt-1 block w-full" />
                                        <InputError :message="form.errors.telefonop" class="mt-2" />
                                    </div>

                                    <div class="col-span-6 sm:col-span-6">
                                        <InputLabel for="email" value="Correo Electrónico" />
                                        <TextInput id="email" v-model="form.email" @input="toUpperCase" type="text" class="mt-1 block w-full" />
                                        <InputError :message="form.errors.email" class="mt-2" />
                                    </div>
                                    <div id="informacion-preexistente-persona-residencia" class="col-span-6 sm:col-span-6 text-1xl font-extrabold bg-indigo-200 text-indigo-600 text-center">
                                        Residencias prexistenes = {{ residenciasPersona }}
                                    </div>
                                    <div class="col-span-6 sm:col-span-6">
                                        <PrimaryButton @click.prevent="saveOrUpdatePersona">Cargar/Actualizar Persona</PrimaryButton>
                                    </div>
                                <!--FORMULARIO DE RESIDENCIAS-->
                                    <div class="col-span-6">
                                        <div v-for="(residencia, index) in form.residencias" :key="index" class="mb-6 border-b pb-6">
                                            <hr :style="{ width: '100%' , border: '3px solid #ccc' }"/>
                                            <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                                               Agreagar residencia {{ index + 1 }}
                                            </div>
                                            <div class="grid grid-cols-6 gap-6">
                                                <!-- aqui implementar el ingreso de coordenadas en grupo , tambien se ´puede recibir coordenadas mercator en grados minutos y segundos y se conviertan en coordenadas decimales y lo ingrese automaticamente de forma individual en los input respectivos -->
                                                <div class="col-span-6 sm:col-span-6">
                                                    <InputLabel for="grupo-coordenadas" @input="convertirCoordenadas(residencia)" value="Par de coordenadas(latitud , longitud) GSM o decimales: " />
                                                    <TextInput id="grupo-coordenadas"  v-model="residencia.coordenadas" type="text" class="mt-1 block w-full" />
                                                </div>
                                                <!---->
                                                <div class="col-span-6 sm:col-span-6">
                                                    <InputLabel for="latitud" value="Latitud (decimales): " />
                                                    <TextInput id="latitud" v-model="residencia.latitud" @input="reiniciarProceso" type="text" placeholder="Ingrese la latitud" class="mt-1 block w-full" />
                                                    <InputError :message="form.errors.residencias?.[index]?.latitud" class="mt-2" />
                                                    <InputLabel for="longitud" value="Longitud (decimales):" />
                                                    <TextInput id="longitud" v-model="residencia.longitud" @input="reiniciarProceso" type="text" placeholder="Ingrese la longitud" class="mt-1 block w-full" />
                                                    <InputError :message="form.errors.residencias?.[index]?.longitud" class="mt-2" />
                                                    <MapComponent
                                                    :mapId="'map' + index"
                                                    :initialLat="residencia.latitud || -6.484464"
                                                    :initialLng="residencia.longitud || -76.366309"
                                                    v-model:latModel="residencia.latitud"
                                                    v-model:lngModel="residencia.longitud"
                                                    @update-coordinates="(lat, lng) => {
                                                        residencia.latitud = lat;
                                                        residencia.longitud = lng;
                                                        // Actualiza el valor del input grupo-coordenadas
                                                        residencia.coordenadas = `${lat}, ${lng}`;
                                                    }"/>
                                                </div>
                                                <div class="col-span-6 sm:col-span-6">
                                                    <GeoFiltro :departamentos="departamentos" :residencia="residencia" :errors="form.errors['residencias.' + index]"/>
                                                </div>
                                                <div class="col-span-6 sm:col-span-6">
                                                    <InputLabel for="detalle_plan" value="Detalle del Plan" />
                                                    <select id="plans-select" v-model="residencia.detalle_plan"
                                                    class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                                                        <option value="">Seleccione un plan</option>
                                                        <option v-for="plan in plans"
                                                        :value="plan.nombre">{{ plan.nombre }}/{{ plan.estado }} </option>
                                                    </select>
                                                    <InputError :message="form.errors.residencias?.[index]?.detalle_plan" class="mt-2" />
                                                </div>
                                                <div class="col-span-6 sm:col-span-6">
                                                    <InputLabel for="medio_venta_id" value="Medio de Venta" />
                                                    <select id="vendedor-select" v-model="residencia.medio_venta_id"
                                                    class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                                                        <option value="">Seleccione al vendedor </option>
                                                        <option v-for="medio_venta in medio_ventas"
                                                        :value="medio_venta.id">🗣️ {{ medio_venta.nombre}} </option>
                                                    </select>
                                                    <InputError :message="form.errors.residencias?.[index]?.medio_venta_id" class="mt-2" />
                                                </div>
                                                <div class="col-span-6 sm:col-span-6">
                                                    <InputLabel for="tipo" value="Tipo" />
                                                    <select v-model="residencia.tipo"
                                                    class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                                                        <option value="">Seleccione un Tipo de vivienda</option>
                                                        <option value="PROPIA">PROPIA</option>
                                                        <option value="ALQUILADA">ALQUILADA</option>
                                                        <option value="PRESTADA">PRESTADA</option>
                                                    </select>
                                                    <InputError :message="form.errors.residencias?.[index]?.tipo" class="mt-2" />
                                                </div>
                                                <div class="col-span-6 sm:col-span-6">
                                                    <InputLabel for="direccion" value="Dirección" />
                                                    <TextInput id="direccion" v-model="residencia.direccion" @input="toUpperCase" type="text" class="mt-1 block w-full" />
                                                    <InputError :message="form.errors.residencias?.[index]?.direccion" class="mt-2" />
                                                </div>
                                                <div class="col-span-6 sm:col-span-6">
                                                    <InputLabel for="referencia" value="Referencia" />
                                                    <TextInput id="referencia" v-model="residencia.referencia" @input="toUpperCase" type="text" class="mt-1 block w-full" />
                                                    <InputError :message="form.errors.residencias?.[index]?.referencia" class="mt-2" />
                                                </div>

                                                <div class="col-span-6 sm:col-span-6">
                                                    <InputLabel :for="'residencias.' + index + '.uri_foto_doc_frente'" value="Foto Documento Frente" />
                                                    <input type="file" :id="'residencias.' + index + '.uri_foto_doc_frente'" class="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                                                     @change="event => showPreview(residencia, 'uri_foto_doc_frente', event)"  accept="image/*" />
                                                    <img v-if="residencia.uri_foto_doc_frente_preview" :src="residencia.uri_foto_doc_frente_preview" alt="Vista previa de la foto frente" class="w-full h-auto border border-gray object-cover object-center" />
                                                    <InputError :message="form.errors['residencias.' + index + '.uri_foto_doc_frente']" class="mt-2" />
                                                    <InputLabel :for="'residencias.' + index + '.uri_foto_doc_dorso'" value="Foto Documento Dorso" />
                                                    <input type="file" :id="'residencias.' + index + '.uri_foto_doc_dorso'" class="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                                                    @change="event => showPreview(residencia, 'uri_foto_doc_dorso', event)"  accept="image/*"/>
                                                    <img v-if="residencia.uri_foto_doc_dorso_preview":src="residencia.uri_foto_doc_dorso_preview" alt="Vista previa del documento Dorso" class="w-full h-auto border border-gray object-cover object-center"/>
                                                    <InputError :message="form.errors['residencias.' + index + '.uri_foto_doc_frente']" class="mt-2" />
                                                    <InputLabel :for="'residencias.' + index + '.uri_foto_recibo'" value="Foto recibo de servicios" />
                                                    <input type="file" :id="'residencias.' + index + '.uri_foto_doc_frente'" class="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                                                    @change="event => showPreview(residencia, 'uri_foto_recibo', event)"  accept="image/*"/>
                                                    <img v-if="residencia.uri_foto_recibo_preview" :src="residencia.uri_foto_recibo_preview" alt="Vista previa de la foto frente" class="w-full h-auto border border-gray object-cover object-center" />
                                                    <InputError :message="form.errors['residencias.' + index + '.uri_foto_recibo']" class="mt-2" />
                                                    <InputLabel :for="'residencias.' + index + '.uri_foto_fachada'" value="Foto de Fachada" />
                                                    <input type="file" :id="'residencias.' + index + '.uri_foto_fachada'" class="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                                                    @change="event => showPreview(residencia, 'uri_foto_fachada', event)"  accept="image/*"/>
                                                    <img v-if="residencia.uri_foto_fachada_preview" :src="residencia.uri_foto_fachada_preview" alt="Vista previa de la foto frente" class="w-full h-auto border border-gray object-cover object-center" />
                                                    <InputError :message="form.errors['residencias.' + index + '.uri_foto_fachada']" class="mt-2" />
                                                </div>
                                                <div class="col-span-6 sm:col-span-6">
                                                    <SecondaryButton @click.prevent="removeResidencia(index)" class="mt-4">Eliminar Residencia</SecondaryButton>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </FormSection>
                            <div class="mt-6 flex items-center justify-end">
                                <SecondaryButton @click.prevent="addResidencia" class="mr-4">Agregar Residencia</SecondaryButton>
                                <PrimaryButton ref="submitButton" @click.prevent="handleSubmit" :disabled="isProcessing" :class="{ 'opacity-25': isProcessing }" >Guardar Residencias</PrimaryButton>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
