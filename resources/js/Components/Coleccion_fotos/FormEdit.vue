<script>
export default { name : 'Coleccion_fotoFormEdit'}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import TextInput from '@/Components/TextInput.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import Input from '@/Components/Common/Input.vue';
import { router } from '@inertiajs/vue3';
import { Link } from '@inertiajs/inertia-vue3'
import { ref} from 'vue';

const VALID_FILE_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml'];
const MAX_FILE_SIZE = 10240 * 1024; // 10 MB

const props = defineProps({ imagenes: Object, form: { type: Object, required: true },});
const emit = defineEmits(['submit']);
const imagenTestingNap = ref(props.imagenes?.uri_testing_nap ? `/storage/${props.imagenes.uri_testing_nap}` : '');
const imagenTestingCli = ref(props.imagenes?.uri_testing_cli ? `/storage/${props.imagenes.uri_testing_cli}` : '');
const imagenRouter = ref(props.imagenes?.uri_router ? `/storage/${props.imagenes.uri_router}` : '');
const imagenPrueba = ref(props.imagenes?.uri_prueba ? `/storage/${props.imagenes.uri_prueba}` : '');
const imagenAdicional = ref(props.imagenes?.uri_adicional ? `/storage/${props.imagenes.uri_adicional}` : '');
const ObtenerFotoTestingNap = (e) => obtenerYcargarImagen(e, imagenTestingNap, 'uri_testing_nap');
const ObtenerFotoTestingCli = (e) => obtenerYcargarImagen(e, imagenTestingCli, 'uri_testing_cli');
const ObtenerFotoRouter = (e) => obtenerYcargarImagen(e, imagenRouter, 'uri_router');
const ObtenerFotoPrueba = (e) => obtenerYcargarImagen(e, imagenPrueba, 'uri_prueba');
const ObtenerFotoAdicional = (e) => obtenerYcargarImagen(e, imagenAdicional, 'uri_adicional');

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
  router.post(route('coleccion_fotos.update', props.form.id), formData, {
    headers: {'Content-Type': 'multipart/form-data'},
    onSuccess: () => {
      alert('Registro de evidencias actualizado con éxito');
    },
    onError: (errors) => {
      if (errors.status === 422 && errors.data?.errors) {
        alert('Error al actualizar el registro de evidencias: ' + errors.data.message);
        console.error('Errores de validación:', errors.data.errors);
      } else {
        alert('Error al actualizar el registro de evidencias: ' + (errors.data?.message ?? 'Error desconocido.'));
        console.error('Error al enviar el formulario:', errors.data ?? errors.message);
      }
    },
  });
};
const obtenerYcargarImagen = (e, imagenKey, formKey) => {
  let file = e.target.files[0];
  if (file && VALID_FILE_TYPES.includes(file.type) && file.size <= MAX_FILE_SIZE) {
    props.form[formKey] = file;
    cargarImagen(file, imagenKey);
  } else {
    alert('El archivo debe ser una imagen (jpg, jpeg, png, gif, svg) y no debe exceder los 10 MB');
  }
};
const cargarImagen = (file, imagenKey) => {
    let reader = new FileReader();
    reader.onload = (e) => {
        imagenKey.value = e.target.result;
    };
    reader.readAsDataURL(file);
};
const goBackUsingHistory = () =>window.history.back();

</script>

<template>
    <FormSection @submit.prevent="submitForm" enctype="multipart/form-data">
        <template #title>
        Actualizar evidencias / Fotos
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                Actualizar las evidencias del registro seleccionado
            </div>
        </template>
        <template #form >
            <div class=" py-1 col-span-6 sm:col-span-6">
                <InputLabel for="tipo_atension" value="Tipo de atensión" />
                <select id="status-select" v-model="props.form.tipo_atension" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option value="" disabled>Seleccione un estado</option>
                    <option value="INSTALACIÓN">INSTALACIÓN</option>
                    <option value="AVERÍA">AVERÍA</option>
                    <option value="SOPORTE">SOPORTE</option>
                    <option value="MANTENIMIENTO">MANTENIMIENTO</option>
                </select>
                <InputError :message="$page.props.errors.tipo_atension" class="mt-2" />

                <InputLabel for="detalle" value="Detalle/cid" />
                <TextInput id="detalle" v-model="props.form.detalle" type="text" autocomplete="detalle" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.detalle" class="mt-2" />
                <!--FOTOS A CARGAR-->
                <div class="mt-4">
                    <InputLabel for="uri_testing_nap" value="Imagen 1" />
                    <Input id="uri_testing_nap" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoTestingNap"
                    v-model="form.uri_testing_nap"
                    type="file"
                    accept="image/*" />
                    <figure class="mt-2">
                        <img v-if="imagenTestingNap" :src="imagenTestingNap" class="w-full h-auto border border-gray object-cover object-center" alt="foto documento frente">
                        <img v-else-if="form.uri_testing_nap" :src="'/storage/' + props.form.uri_testing_nap" class="w-30 h-auto border border-gray object-cover object-center" alt="foto documento frente">
                    </figure>
                </div>

                <div class="mt-4">
                    <InputLabel for="uri_foto_doc_dorso" value="Imagen2" />
                    <Input id="uri_foto_doc_dorso" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoTestingCli"
                    v-model="props.form.uri_testing_cli"
                    type="file"
                    accept="image/*" />
                    <figure class="mt-2">
                        <img v-if="imagenTestingCli":src="imagenTestingCli" class="w-auto h-auto border border-gray object-cover object-center" alt="foto documento frente">
                        <img v-else-if="form.uri_testing_cli" :src="'/storage/' + props.form.uri_testing_cli" class="w-30 h-auto border border-gray object-cover object-center" alt="foto">
                    </figure>
                </div>

                <div class="mt-4" >
                    <InputLabel for="uri_router" value="Imagen 3 " />
                    <Input id="uri_foto_recibo" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoRouter"
                    v-model="form.uri_router"
                    type="file"
                    accept="image/*"  />
                    <figure class="mt-2">
                        <img v-if="imagenRouter" :src="imagenRouter" class="w-full h-auto border border-gray object-cover object-center" alt="foto recibo">
                        <img v-else-if="form.uri_router" :src="'/storage/' + props.form.uri_router" class="w-30 h-auto border border-gray object-cover object-center" alt="foto">
                    </figure>
                </div>

                <div class="mt-4" >
                    <InputLabel for="uri_prueba" value="Imagen 4" />
                    <Input id="uri_foto_fachada" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoPrueba"
                    v-model="form.uri_prueba"
                    type="file"
                    accept="image/*"  />
                    <figure class="mt-2">
                        <img v-if="imagenPrueba" :src="imagenPrueba" class="w-full h-auto border border-gray object-cover object-center" alt="foto fachada">
                        <img v-else-if="form.uri_prueba" :src="'/storage/' + props.form.uri_prueba" class="w-30 h-auto border border-gray object-cover object-center" alt="foto">
                    </figure>
                </div>

                <div class="mt-4" >
                    <InputLabel for="uri_adicional" value="Imagen 5" />
                    <Input id="uri_foto_fachada" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoAdicional"
                    v-model="form.uri_adicional"
                    type="file"
                    accept="image/*" />
                    <figure class="mt-2">
                        <img v-if="imagenAdicional" :src="imagenAdicional" class="w-full h-auto border border-gray object-cover object-center" alt="foto fachada">
                        <img v-else-if="form.uri_adicional" :src="'/storage/' + props.form.uri_adicional" class="w-30 h-auto border border-gray object-cover object-center" alt="foto">
                    </figure>
                </div>
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory" class="mr-6">
            <Link href="/coleccion_fotos">REGRESAR</Link>
        </PrimaryButton>

        <PrimaryButton>
            Actualizar
        </PrimaryButton>
    </template>
    </FormSection>
</template>
