<script>
export default { name : 'Coleccion_fotoForm'}
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import Input from '@/Components/Common/Input.vue';
import { Link } from '@inertiajs/inertia-vue3'
import { watch } from 'vue';
import { ref} from 'vue';

const props = defineProps({ form: Object });
const emit = defineEmits(['submit']);
const imagenTestingNap = ref('');
const imagenTestingCli = ref('');
const imagenRouter = ref('');
const imagenPrueba = ref('');
const imagenAdicional = ref('');
const processing = ref(false);
const VALID_FILE_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml'];
const MAX_FILE_SIZE = 10240 * 1024; // 10 MB
const obtenerYcargarImagen = (e, imagenKey, formKey) => {
  let file = e.target.files[0];
  if (file && VALID_FILE_TYPES.includes(file.type) && file.size <= MAX_FILE_SIZE) {
    props.form[formKey] = file;
    cargarImagen(file, imagenKey);
  } else { alert('El archivo debe ser una imagen (jpg, jpeg, png, gif, svg) y no debe exceder los 10 MB'); }
};
const cargarImagen = (file, imagenKey) => {
    let reader = new FileReader();
    reader.onload = (e) => {
        imagenKey.value = e.target.result;
    };
    reader.readAsDataURL(file);
};
const ObtenerFotoTestingNap = (e) => obtenerYcargarImagen(e, imagenTestingNap, 'uri_testing_nap');
const ObtenerFotoTestingCli = (e) => obtenerYcargarImagen(e, imagenTestingCli, 'uri_testing_cli');
const ObtenerFotoRouter = (e) => obtenerYcargarImagen(e, imagenRouter, 'uri_router');
const ObtenerFotoPrueba = (e) => obtenerYcargarImagen(e, imagenPrueba, 'uri_prueba');
const ObtenerFotoAdicional = (e) => obtenerYcargarImagen(e, imagenAdicional, 'uri_adicional');
const goBackUsingHistory = () => {
  window.history.back();
};
const toUpperCase = (event) => { event.target.value = event.target.value.toUpperCase(); };
// Watch for changes in direccion and referencia and convert to uppercase
watch(() => props.form.detalle, (newValue) => { if (newValue) { props.form.detalle = newValue.toUpperCase(); } });
const handleSubmit = async () => {
  processing.value = true;
  try {
    emit('submit');
    await new Promise((resolve) => setTimeout(resolve, 10000));
  } catch (error) {
    console.error("Error al procesar el formulario:", error);
    alert('Error al actualizar la residencia: ' + (errors.data?.message ?? 'Error desconocido.'));
    emit('form-error', error);
  } finally { processing.value = false; }
};
</script>
<template>
    <FormSection @submitted="$emit('submit')" enctype="multipart/form-data">
        <template #title>
            Crear Evidencias
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                Crea un nuevas evidencias
            </div>
        </template>
        <template #form >
            <div class=" py-1 col-span-6 sm:col-span-6">
                <InputLabel for="tipo_atension" value="Tipo de atención" />
                <select id="status-select" v-model="form.tipo_atension" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                <option value="" disabled >Seleccione un Tipo de atención</option>
                <option value="INSTALACIÓN">INSTALACIÓN</option>
                <option value="AVERÍA">AVERÍA</option>
                <option value="SOPORTE">SOPORTE</option>
                <option value="MANTENIMIENTO">MANTENIMIENTO</option>
                </select>
                <InputError :message="$page.props.errors.tipo_atension" class="mt-2" />
                <InputLabel for="detalle" value="Detalle/cid" />
                <TextInput id="detalle" v-model="form.detalle" type="text" autocomplete="detalle" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.detalle" class="mt-2" />
                <!--EVIDENCIAS A CARGAR -->
                <div class="mt-4">
                    <InputLabel for="uri_testing_nap" value="Test de potencia en NAP / Evidencia 1" />
                    <Input id="uri_testing_nap" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoTestingNap"
                    v-model="form.uri_testing_nap"
                    :error="$page.props.errors.uri_testing_nap" />
                </div>
                <div class="mt-4" >
                    <InputLabel for="uri_testing_cli" value="Test de potencia en Cliente / Evidencia 2" />
                    <Input id="uri_testing_cli" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoTestingCli"
                    v-model="form.uri_testing_cli"
                    :error="$page.props.errors.uri_testing_cli" />
                </div>
                <div class="mt-4">
                    <InputLabel for="uri_router" value="instalacion del Router / Evidencia 3" />
                    <Input id="uri_router" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoRouter"
                    v-model="form.uri_router"
                    :error="$page.props.errors.uri_router"  />
                </div>
                <div class="mt-4">
                    <InputLabel for="uri_prueba" value="Test de velocidad de conexión / Evidencia 4" />
                    <Input id="uri_prueba" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoPrueba"
                    v-model="form.uri_prueba"
                    :error="$page.props.errors.uri_prueba"  />
                </div>
                <div class="mt-4">
                    <InputLabel for="uri_foto_adiconal" value="Adicional otros / Evidencia 5" />
                    <Input id="uri_foto_adiconal" inputClass="inline-flex items-center px-0 py-2 bg-indigo-400 border border-gray rounded-md font-semibold text-xs text-gray-800 tracking-widest hover:bg-indigo-600 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 transition ease-in-out duration-150"
                    @change="ObtenerFotoAdicional"
                    v-model="form.uri_adicional"
                    :error="$page.props.uri_adicional"  />
                </div>
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory" class="mr-6 mt-2">
            <Link href="/coleccion_fotos">REGRESAR</Link>
        </PrimaryButton>
        <PrimaryButton  @click="handleSubmit" class="mt-2" :class="{ 'opacity-25': form.processing }" :disabled="form.processing" >
            Crear
        </PrimaryButton>
    </template>
    </FormSection>
</template>

