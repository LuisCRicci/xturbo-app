<script>
export default { name : 'ResidenciaFormEdit',}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import InputLabel from '@/Components/InputLabel.vue'
import TextInput from '@/Components/TextInput.vue'
import GeoFiltro from '@/Components/Ventas/GeoFiltro.vue';
import { Link } from '@inertiajs/inertia-vue3'
import { router } from '@inertiajs/vue3';
import Input from '@/Components/Common/Input.vue';
import MapResidencia from '@/Components/Residencias/MapResidencia.vue';
import { ref, watch, computed} from 'vue';

const props = defineProps({
   form: Object,
   imagenes: Object,
  departamentos: { type: Object, required: true },
  provincias: { type: Object, required: true },
  distritos: { type: Object, required: true },
  zonas: { type: Object, required: true },
  plans: { type: Object, required: true },
  personas: { type: Object, required: false },
  medio_ventas: { type: Object, required: false },
});


const emit = defineEmits(['submit']);



const submitForm = (event) => {
  event.preventDefault();
  const formData = new FormData();
  formData.append('_method', 'put');
  Object.keys(props.form.data()).forEach(key => {
    const value = props.form[key];
    if (value instanceof File) {
      formData.append(key, value, value.name);
    } else {
      formData.append(key, value);
    }
  });
  //console.log(...formData);
  router.post(route('residencias.update', props.form.id), formData, {
    headers: {'Content-Type': 'multipart/form-data'},
    onSuccess: () => {
      alert('Residencia actualizada');
    },
    onError: (errors) => {
      if (errors.status === 422 && errors.data?.errors) {
        let errorMessages = Object.values(errors.data.errors).flat().join('\n')
        alert('Error al actualizar la residencia:\n' + errorMessages)
      } else {
        alert('Error al actualizar la residencia: ' + (errors.data?.message ?? 'Error desconocido.'));
        //console.error('Error al enviar el formulario:', errors.data ?? errors.message);
      }
    },
  });
};
const VALID_FILE_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml'];
const MAX_FILE_SIZE = 10240 * 1024; // 10 MB
const cargarImagen = (file, imagenKey) => {
    let reader = new FileReader();
    reader.onload = (e) => {
        imagenKey.value = e.target.result;
    };
    reader.readAsDataURL(file);
};
const obtenerYcargarImagen = (e, imagenKey, formKey) => {
  let file = e.target.files[0];
  if (file && VALID_FILE_TYPES.includes(file.type) && file.size <= MAX_FILE_SIZE) {
    props.form[formKey] = file;
    cargarImagen(file, imagenKey);
  }else {
    alert('El archivo debe ser una imagen (jpg, jpeg, png, gif, svg) y no debe exceder los 10 MB');
  }
};
const imagenDocFrente = ref(props.imagenes.uri_foto_doc_frente ? `/storage/${props.imagenes.uri_foto_doc_frente}` : '');
const imagenDocDorso = ref(props.imagenes.uri_foto_doc_dorso ? `/storage/${props.imagenes.uri_foto_doc_dorso}` : '');
const imagenRecibo = ref(props.imagenes.uri_foto_recibo ? `/storage/${props.imagenes.uri_foto_recibo}` : '');
const imagenFachada = ref(props.imagenes.uri_foto_fachada ? `/storage/${props.imagenes.uri_foto_fachada}` : '');
const ObtenerFotoDocFrente = (e) => obtenerYcargarImagen(e, imagenDocFrente, 'uri_foto_doc_frente');
const ObtenerFotoDocDorso = (e) => obtenerYcargarImagen(e, imagenDocDorso, 'uri_foto_doc_dorso');
const ObtenerFotoRecibo = (e) => obtenerYcargarImagen(e, imagenRecibo, 'uri_foto_recibo');
const ObtenerFotoFachada = (e) => obtenerYcargarImagen(e, imagenFachada, 'uri_foto_fachada');

const nombreCompleto = computed(() => {
    const selectedPersona = props.personas.find(persona => persona.id === props.form.persona_id);
    return selectedPersona ? selectedPersona.nombre_completo : '';
});
const telefonoPersonal = computed(() => {
    const selectedPersona = props.personas.find(persona => persona.id === props.form.persona_id);
    return selectedPersona ? selectedPersona.telefonop : '';
});
const numeroIdentificacion = computed(() => {
    const selectedPersona = props.personas.find(persona => persona.id === props.form.persona_id);
    return selectedPersona ? selectedPersona.numero_documento : '';
});
const goBackAndSubmit = () => {
  // Llama a la función submitForm y luego redirige al usuario a la página de residencias
  submitForm();
  window.history.back();
};
const toUpperCase = (event) => {
  event.target.value = event.target.value.toUpperCase();
};

const coordenadasInput = ref('');

const handleCoordenadasInputChange = () => {
  const input = coordenadasInput.value.trim();

  // Verificar si el formato es decimal (lat, lng)
  const decimalPattern = /^-?\d+(\.\d+)?\s*,\s*-?\d+(\.\d+)?$/;
  if (decimalPattern.test(input)) {
    const [lat, lng] = input.split(',').map(coord => parseFloat(coord));
    props.form.latitud = lat;
    props.form.longitud = lng;
    return;
  }

  // Verificar si el formato es GMS
  const gmsPattern = /(\d+°\d+'[\d.]+")([NS])\s+(\d+°\d+'[\d.]+")([EW])/;
  const match = input.match(gmsPattern);

  if (match) {
    const latDecimal = gmsToDecimal(match[1], match[2]);
    const lngDecimal = gmsToDecimal(match[3], match[4]);

    if (latDecimal !== null && lngDecimal !== null) {
      props.form.latitud = latDecimal;
      props.form.longitud = lngDecimal;
      coordenadasInput.value = `${latDecimal}, ${lngDecimal}`;
    } else {
      alert("Error en el formato de coordenadas GMS");
    }
  } else {
    alert("Formato de coordenadas no válido");
  }
};

const gmsToDecimal = (coordinate, direction) => {
  const regex = /(\d+)°(\d+)'([\d.]+)"/;
  const match = coordinate.match(regex);

  if (match) {
    const degrees = parseFloat(match[1]);
    const minutes = parseFloat(match[2]);
    const seconds = parseFloat(match[3]);

    let decimal = degrees + minutes / 60 + seconds / 3600;
    if (direction === 'S' || direction === 'W') decimal *= -1;

    return decimal;
  }
  return null;
};

// Watch for changes in direccion and referencia and convert to uppercase
watch(() => props.form.direccion, (newValue) => {
  if (newValue) {
    props.form.direccion = newValue.toUpperCase();
  }
});
watch(() => props.form.referencia, (newValue) => {
  if (newValue) {
    props.form.referencia = newValue.toUpperCase();
  }
});

// watch para manejar cambios en coordenadas

// Watch para manejar cambios en coordenadas
watch(() => props.form.latitud, (newValue) => {
  if (newValue) {
    coordenadasInput.value = `${newValue}, ${props.form.longitud}`;
  }
});
watch(() => props.form.longitud, (newValue) => {
  if (newValue) {
    coordenadasInput.value = `${props.form.latitud}, ${newValue}`;
  }
});

</script>
<template>
    <FormSection @submit.prevent="submitForm" enctype="multipart/form-data">
        <template #title>
            Actualizar Residencia
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                Actualizar los datos de Residencia seleccionada
            </div>
        </template>
        <template #form >
            <div class="col-span-6 sm:col-span-6">
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Nombre Completo: {{ nombreCompleto }}
                </div>
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Teléfono Personal: {{ telefonoPersonal }}
                </div>
                <div class=" w-full bg-yellow-200 text-1xl font-extrabold text-indigo-600 text-center">
                    Número de Identificación: {{ numeroIdentificacion }}
                </div>
                <!--SELECTOR DE PERSONA INTERESADA-->
                <InputLabel for="persona_id" value="Persona Interesada" />
                <select id="persona-select"
                  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                  v-model="form.persona_id"
                  disabled>
                  <option value="">ID / N° Doscumento / Nombre</option>
                  <option v-for="persona in personas"
                  :value="persona.id">🪪{{ persona.numero_documento}}/🧖{{ persona.nombre_completo}} </option>
                </select>
                <InputError :message="$page.props.errors.persona_id" class="mt-2" />

                <!--SELECTOR DE ESTADO-->
                <InputLabel for="tipo" value="Tipo de residencia" />
                <select
                  id="status-select"
                  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                  v-model="form.tipo">
                  <option value="">Seleccione un estado</option>
                  <option value="PROPIA">PROPIA</option>
                  <option value="ALQUILADA">ALQUILADA</option>
                  <option value="PRESTADA">PRESTADA</option>
                </select>
                <InputError :message="$page.props.errors.tipo" class="mt-2" />

                <!--SELECTOR DE VENDEDORES-->
                <InputLabel for="medio_venta_id" value="Vendedor" />
                <select id="vendedor-select"
                  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                  v-model="form.medio_venta_id">
                  <option value="">Seleccione al vendedor </option>
                  <option v-for="medio_venta in medio_ventas"
                  :value="medio_venta.id"> {{ medio_venta.nombre}} </option>
                </select>
                <InputError :message="$page.props.errors.medio_venta_id" class="mt-2" />

                <GeoFiltro :departamentos="departamentos" :residencia="form" :errors="$page.props.errors"/>

                <InputLabel for="direccion" value="Direccion" />
                <TextInput @input="toUpperCase" id="direccion" v-model="form.direccion" type="text"  autocomplete="direccion" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.direccion" class="mt-2" />
                <InputLabel for="referencia" value="Referencia" />
                <TextInput @input="toUpperCase" id="referencia" v-model="form.referencia" type="text"  autocomplete="referencia" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.referencia" class="mt-2" />

                <!--SELECTOR DE NAP-->
                <InputLabel for="plans" value="Plan solicitado" />
                <select id="plans-select"
                  class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                  v-model="form.detalle_plan">
                  <option value="">Seleccione un plan</option>
                  <option v-for="plan in plans"
                  :value="plan.nombre">{{ plan.nombre }}/ {{ plan.estado }} </option>
                </select>
                <InputError :message="$page.props.errors.detalle_plan" class="mt-2" />

                <!--FOTOS A CARGAR-->
                <div class="mt-4">
                    <InputLabel for="uri_foto_doc_frente" value="Imagen/Documento A" />
                    <Input id="uri_foto_doc_frente" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    v-model="form.uri_foto_doc_frente"
                    :altText="'Imagen/Documento lado A guardada anteriormente'"
                    :error="$page.props.errors.uri_foto_doc_frente"/>
                    <figure class="mt-2">
                        <img v-if="imagenDocFrente" :src="imagenDocFrente" class="w-full h-auto border border-gray object-cover object-center" alt="foto documento frente">
                    </figure>
                </div>
                <div class="mt-4">
                    <InputLabel for="uri_foto_doc_dorso" value="Imagen/Documento B" />
                    <Input id="uri_foto_doc_dorso" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    v-model="form.uri_foto_doc_dorso"
                    :altText="'Imagen/Documento lado B guardada anteriormente'"
                    :error="$page.props.errors.uri_foto_doc_dorso"/>
                    <figure class="mt-2">
                        <img v-if="imagenDocDorso":src="imagenDocDorso" class="w-full h-auto border border-gray object-cover object-center" alt="foto documento frente">
                    </figure>
                </div>
                <div class="mt-4" >
                    <InputLabel for="uri_foto_recibo" value="Imagen/Recibo " />
                    <Input id="uri_foto_recibo" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    v-model="form.uri_foto_recibo"
                    :altText="'Imagen de Recibo guardada anteriormente'"
                    :error="$page.props.errors.uri_foto_recibo"/>
                    <figure class="mt-2">
                        <img v-if="imagenRecibo" :src="imagenRecibo" class="w-full h-auto border border-gray object-cover object-center" alt="foto recibo">
                    </figure>
                </div>
                <div class="mt-4" >
                    <InputLabel for="uri_foto_fachada" value="Imagen/Fachada" />
                    <Input id="uri_foto_fachada" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    v-model="form.uri_foto_fachada"
                    :altText="'Imagen de fachada guardada anteriormente'"
                    :error="$page.props.errors.uri_foto_fachadao" />
                    <figure class="mt-2">
                        <img v-if="imagenFachada" :src="imagenFachada" class="w-full h-auto border border-gray object-cover object-center" alt="foto fachada">
                    </figure>
                </div>

                <!-- aqui implementar el ingreso de coordenadas en grupo , tambien se ´puede recibir coordenadas mercator en grados minutos y segundos y se conviertan en coordenadas decimales y lo ingrese automaticamente de forma individual en los input respectivos -->
                <div class="col-span-6 sm:col-span-6">
                    <InputLabel for="grupo-coordenadas" value="Par de coordenadas(latitud , longitud) GMS o decimal" />
                    <TextInput id="grupo-coordenadas-edit"  v-model="coordenadasInput" @input="handleCoordenadasInputChange" type="text" class="mt-1 block w-full" />
                </div>
                <!---->
                <InputLabel for="latitud" value="Latitud" />
                <TextInput id="latitud"  v-model="form.latitud"  autocomplete="latitud" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.latitud" class="mt-2" />
                <InputLabel for="longitud" value="Longitud" />
                <TextInput id="longitud" v-model="form.longitud"  autocomplete="longitud" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.longitud" class="mt-2" />
                <div>
                    <MapResidencia
                    :lat-model="parseFloat(form.latitud)"
                    :lng-model="parseFloat(form.longitud)"
                    @update:latModel="(value) => form.latitud = value"
                    @update:lngModel="(value) => form.longitud = value" />
                </div>
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackAndSubmit" class="mr-6"> <Link href="/residencias">REGRESAR</Link> </PrimaryButton>
        <PrimaryButton  > Actualizar </PrimaryButton>
    </template>
    </FormSection>
</template>
