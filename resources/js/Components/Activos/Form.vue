<script>
export default {
    name : 'ActivoForm',
    data() {
  return {
    // ...
    selectedZonaId: '',
    filteredNaps: [],
    selectedNapId: '',
    availablePorts: [],
    };
  },
  watch: {
    'form.nap_id'(newNapId) {
      this.loadAvailablePorts(newNapId);
    },
  },
  computed: {
      // Computed property para determinar los puertos visibles basados en el número de puertos de la NAP seleccionada
      visiblePorts() {
        const selectedNap = this.filteredNaps.find(nap => nap.id === this.form.nap_id);
        if (selectedNap && selectedNap.numero_puertos) {
          // Generar un array de números de puertos basados en el número de puertos de la NAP
          return Array.from({ length: selectedNap.numero_puertos }, (_, i) => i + 1).map(port => `${port}`);
        }
        // Si no hay NAP seleccionada o no hay información sobre el número de puertos, devolver un array vacío
        return [];
      },
    },
  methods: {
    loadAvailablePorts(napId) {
      axios.get(route('activos.available-ports', napId))
        .then((response) => {
          this.availablePorts = response.data;
        });
    },
    filtrarNapsPorZona() {
      if (this.selectedZonaId) {
        axios.post(route('filtered-naps'), { zona_id: this.selectedZonaId })
          .then((response) => {
            this.filteredNaps = response.data;
          });
      } else {
        this.filteredNaps = this.naps;
      }
    },
    handleNapChange() {
      const selectedNapId = this.selectedNapId;
      if (selectedNapId) {
        this.$inertia.get(`/activos/create?nap_id=${selectedNapId}`);
      }
    },
  },
  mounted() {
     // Asegurarse de que el puerto esté en el formato adecuado
     if (this.form.puerto.startsWith('Puerto ')) {
       this.form.puerto = parseInt(this.form.puerto.replace('Puerto ', ''), 10);
     }
   },
};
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
import { computed } from 'vue';


defineProps({
    form :Object,
    naps : Object,
    zonas: Object,
});

defineEmits(['submit'])
const goBackUsingHistory = () => {
  window.history.back();
};
</script>
<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
          Crea Activo
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
             Crea nuevo cliente activo en la nap
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <InputLabel for="cid" value="CID" />
                <TextInput id="cid"  v-model="form.cid" type="text" autocomplete="cid" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.cid" class="mt-2" />

                <InputLabel for="zona" value="Zona" />
                <select id="zona-select"  v-model="selectedZonaId" @change="filtrarNapsPorZona"
                        class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500" >
                    <option value="">Filtrar NAPS por Zona</option>
                    <option v-for="zona in zonas" :value="zona.id">{{ zona.nombre }}</option>
                </select>

                <InputLabel for="nap" value="NAP" />
                <select id="nap-select" v-model="form.nap_id" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                <option value="">Seleccione una Nap</option>
                <option v-for="nap in filteredNaps":value="nap.id">{{ nap.codigo }}</option>
                </select>
                <InputError :message="$page.props.errors.nap_id" class="mt-2" />

                <InputLabel for="puerto" value="Puerto" />
                <select id="puerto-select" v-model="form.puerto" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500" >
                  <option value="">Seleccione un puerto</option>
                  <option v-for="port in availablePorts" :value="port" :key="port"> Puerto {{ port }}</option>
                </select>
                <InputError :message="$page.props.errors.puerto" class="mt-2" />
            </div>
    </template>
    <template #actions>
        <SecondaryButton @click="goBackUsingHistory" class="mr-6 bg-gray-200 text-gray-800 hover:bg-gray-500">
            <Link href="/activos">REGRESAR</Link>
        </SecondaryButton>

        <PrimaryButton >
          Crear
        </PrimaryButton>


    </template>

    </FormSection>

</template>




