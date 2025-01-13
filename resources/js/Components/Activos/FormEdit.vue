<script>
export default { name : 'ActivoFormEdit'};
</script>
<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'
import axios from 'axios';
import { ref, reactive, computed, watch,onMounted } from 'vue';

const props = defineProps({ form : Object ,activo:Object, naps:Object, zonas: Array });

defineEmits(['submit'])

// Reactive properties
const selectedZonaId = ref(props.form.zona_id || '');
const filteredNaps = ref([...props.naps]);
const availablePorts = ref([]);
const selectedNapId = ref(props.form.nap_id || '');
// Computed properties
const visiblePorts = computed(() => {
  const selectedNap = filteredNaps.value.find((nap) => nap.id === props.form.nap_id);
  if (selectedNap && selectedNap.numero_puertos) {
    return Array.from({ length: selectedNap.numero_puertos }, (_, i) => i + 1).map((port) => `${port}`);
  }
  return [];
});
// Methods
const fetchAvailablePorts = () => {
  if (props.form.nap_id) {
    axios.get(route('activos.available-ports', props.form.nap_id))
      .then((response) => {
        //console.log(response.data); // Agregar este log

        availablePorts.value = Object.values(response.data);

        // Verificar si el puerto seleccionado está dentro de los puertos disponibles
        if (props.form.puerto && !availablePorts.value.includes(Number(props.form.puerto))) {
        props.form.puerto = ''; // Limpiar puerto si no es válido
}
      });
  }
};
const filtrarNapsPorZona = () => {
  if (selectedZonaId.value) {
    axios.post(route('filtered-naps'), { zona_id: selectedZonaId.value })
      .then((response) => {
        filteredNaps.value = response.data;

        // Si hay una NAP seleccionada previamente, asegúrate de que esté en la lista
        if (props.form.nap_id && !filteredNaps.value.some(nap => nap.id === props.form.nap_id)) {
          props.form.nap_id = ''; // Limpiar nap_id si ya no es válido
        }
      });
  } else {
    filteredNaps.value = [...props.naps];
  }
};

// Watcher
watch(() => props.form.nap_id, fetchAvailablePorts);

// Mounted hook
onMounted(() => {
  // Preseleccionar zona basada en el nap_id
  if (props.form.nap_id) {
    const selectedNap = props.naps.find(nap => nap.id === props.form.nap_id);
    if (selectedNap) {
      selectedZonaId.value = selectedNap.zona_id;
      filtrarNapsPorZona(); // Filtrar las NAPs para la zona seleccionada
    }
  }
  // Llamar para obtener los puertos disponibles
  fetchAvailablePorts();
});
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            Actualizar puerto activo
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                Actualizar el cliente activo en la nap
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <!--CID -->
                <InputLabel for="cid" value="CID" />
                <TextInput id="cid"  v-model="props.form.cid" type="text" autocomplete="cid" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.cid" class="mt-2" />
                <!--FILTRAR POR ZONA -->
                <InputLabel for="zona" value="Zona" />
                <select id="zona-select"
                        class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                        v-model="selectedZonaId"
                        @change="filtrarNapsPorZona">
                    <option value="">Filtrar NAPS por Zona</option>
                    <option v-for="zona in zonas" :value="zona.id">{{ zona.nombre }}</option>
                </select>
                <InputLabel for="nap" value="NAP" />
                <!--SELECTOR DE NAP-->
                <select id="nap-select"  v-model="props.form.nap_id" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                <option value="">Seleccione una Nap</option>
                <option v-for="nap in filteredNaps":value="nap.id">{{ nap.codigo }}</option>
                </select>
                <InputError :message="$page.props.errors.nap_id" class="mt-2" />
                <InputLabel for="puerto" value="Puerto" />
                <select id="puerto-select" v-model="props.form.puerto" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500" >
                  <option value="">Seleccione un puerto</option>
                  <option v-for="port in availablePorts" :value="port" :key="port"> Puerto {{ port }}</option>
                </select>
                <InputError :message="$page.props.errors.puerto" class="mt-2" />
            </div>
        </template>
        <template #actions>
            <SecondaryButton class="mr-6 bg-gray-200 text-gray-800 hover:bg-gray-500">
                <Link href="/activos">REGRESAR</Link>
            </SecondaryButton>
            <PrimaryButton >
            Actualizar
            </PrimaryButton>
        </template>
    </FormSection>
</template>
