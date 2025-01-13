<script>
export default { name : 'ZonaForm'}
</script>

<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'
import { ref, onMounted, watch } from 'vue';
import { usePage } from '@inertiajs/inertia-vue3';
import axios from 'axios';

const { emit } = usePage();
// Data
const selectedDepartamentoId = ref('');
const selectedProvinciaId = ref('');
const departamentos = ref([]);
const provincias = ref([]);
const distritos = ref([]);

// Methods
async function fetchDepartamentos() {
  try {
    const response = await axios.get('/departamentos-zonas');
    departamentos.value = response.data;
  } catch (error) {
    console.error('Error al obtener departamentos:', error);
  }
}

async function fetchProvincias() {
  try {
    const response = await axios.get('/get-provinciasZonas', {
      params: {
        departamento_id: selectedDepartamentoId.value
      }
    });
    provincias.value = response.data;
  } catch (error) {
    console.error('Error al obtener provincias:', error);
  }
}

async function fetchDistritos() {
  try {
    const response = await axios.get('/get-distritosZonas', {
      params: {
        provincia_id: selectedProvinciaId.value
      }
    });
    distritos.value = response.data;
  } catch (error) {
    console.error('Error al obtener distritos:', error);
  }
}

// On mounted
onMounted(() => {
  if (props.departamentos) {
    departamentos.value = props.departamentos;
  } else {
    fetchDepartamentos();
  }

  if (props.provincias) {
    provincias.value = props.provincias;
  } else {
    fetchProvincias();
  }

  if (props.distritos) {
    distritos.value = props.distritos;
  } else {
    fetchDistritos();
  }

  if (props.form.distrito_id) {
    const distrito = props.distritos.find(dist => dist.id === props.form.distrito_id);
    if (distrito) {
      const provincia = props.provincias.find(p => p.id === distrito.provincia_id);
      if (provincia) {
        selectedDepartamentoId.value = provincia.departamento_id;
        selectedProvinciaId.value = provincia.id;
      }
    }
  }
});

const props = defineProps({
  form : {type: Object,required: true},
  updatting : {type: Boolean,required: false,default: false},
  departamentos: { type: Array, required: false },
  provincias: { type: Array, required: false },
  distritos: { type: Array, required: false }
})

defineEmits(['submit'])

const goBackUsingHistory = () => {
  window.history.back();
};

const toUpperCase = (event) => {
    event.target.value = event.target.value.toUpperCase();
};

watch(() => props.form.nombre, (newValue) => {
    if (newValue) {
        props.form.nombre = newValue.toUpperCase();
    }
});

watch(() => props.form.sigla, (newValue) => {
    if (newValue) {
        props.form.sigla = newValue.toUpperCase();
    }
});


</script>

<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            {{ updatting ? 'Actualizar' : 'Crear' }} Zona
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                {{ updatting ? 'Actualizar los datos de la Zona seleccionada' : 'Crea nueva Zona' }}
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">
                <!-- Departamento Select  -->
                <InputLabel for="departamento" value="Departamento" />
                <select id="departamento" @change="fetchProvincias" v-model="selectedDepartamentoId"
                class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                <option value="">Selecciona un departamento</option>
                <option v-for="departamento in departamentos" :key="departamento.id" :value="departamento.id">{{ departamento.nombre }}</option>
                </select>

                <!-- Provincia Select -->
                <InputLabel for="provincia" value="Provincia" />
                <select id="provincia" @change="fetchDistritos" v-model="selectedProvinciaId"
                class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                >
                <option value="">Selecciona una provincia</option>
                <option v-for="provincia in provincias" :key="provincia.id" :value="provincia.id">{{ provincia.nombre }}</option>
                </select>

                <!-- Distrito Select -->
                <InputLabel for="distrito" value="Distrito" />
                <select id="distrito" v-model="form.distrito_id"
                class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                >
                <option value="">Selecciona un distrito</option>
                <option v-for="distrito in distritos" :key="distrito.id" :value="distrito.id">{{ distrito.nombre }}</option>
                </select>

                <InputLabel for="nombre" value="Nombre de la Zona" />
                <TextInput  @input="toUpperCase" id="nombre"  v-model="form.nombre" type="text" autocomplete="nombre" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.nombre" class="mt-2" />

                <InputLabel for="sigla" value="Sigla de la Zona" />
                <TextInput  @input="toUpperCase" id="sigla" v-model="form.sigla" type="text"  autocomplete="sigla" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.sigla" class="mt-2" />
            </div>
        </template>
        <template #actions>
            <PrimaryButton @click="goBackUsingHistory" class="mr-6">
                <Link href="/zonas">REGRESAR</Link>
            </PrimaryButton>

            <PrimaryButton >
                {{ updatting ? 'Actualizar' : 'Crear' }}
            </PrimaryButton>
        </template>
    </FormSection>
</template>




