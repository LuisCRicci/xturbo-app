<script>
export default
{ name: 'GeoFiltro'};
</script>
<template>
    <div>
      <div class="mt-4">
        <InputLabel for="departamento" value="Departamento" />
        <select id="departamento"  @change="fetchProvincias(residencia?.departamento)" v-model="residencia.departamento"
                class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
          <option value="" selected disabled>Selecciona un departamento</option>
          <option v-for="departamento in departamentos" :key="departamento.id" :value="departamento.id">{{ departamento.nombre }}</option>
        </select>
        <InputError :message="errors['departamento']" class="mt-2" />
      </div>
      <div class="mt-4">
        <InputLabel for="provincia" value="Provincia" />
        <select id="provincia" @change="fetchDistritos(residencia?.provincia)" v-model="residencia.provincia"
                class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
          <option value="" selected disabled>Selecciona una provincia</option>
          <option v-for="provincia in provincias" :key="provincia.id" :value="provincia.id">{{ provincia.nombre }}</option>
        </select>
        <InputError :message="errors['provincia']" class="mt-2" />
      </div>
      <div class="mt-4">
        <InputLabel for="distrito" value="Distrito" />
        <select id="distrito"  @change="fetchZonas(residencia?.distrito)" v-model="residencia.distrito"
                 class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
          <option value="" selected disabled>Selecciona un distrito</option>
          <option v-for="distrito in distritos" :key="distrito.id" :value="distrito.id">{{ distrito.nombre }}</option>
        </select>
        <InputError :message="errors['distrito']" class="mt-2" />
      </div>
      <div class="mt-4">
        <InputLabel for="zona" value="Zona" />
        <select id="zona" v-model="residencia.zona"
                class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
          <option value="" selected disabled>Selecciona una zona</option>
          <option v-for="zona in zonas" :key="zona.id" :value="zona.nombre">{{ zona.nombre }}</option>
        </select>
        <InputError :message="errors['zona']" class="mt-2" />
      </div>
    </div>
  </template>
  <script setup>
  import { ref, watch, onMounted, toRefs } from 'vue';
  import axios from 'axios';
  import InputLabel from '@/Components/InputLabel.vue';
  import InputError from '@/Components/InputError.vue';
  const props = defineProps({ departamentos: { type: Array, required: true },  residencia: { type: Object, required: true, default: () => ({ departamento: '', provincia: '',distrito: '',zona: ''})},
    errors: {type: Object, required: true, default: () => ({}) }
  });
  const { residencia } = toRefs(props);
  const departamentos = ref([]);
  const provincias = ref([]);
  const distritos = ref([]);
  const zonas = ref([]);
  const fetchDepartamentos = async () => {
        try {
            const response = await axios.get('/departamentos');
            departamentos.value = response.data;
        } catch (error) {
            console.error('Error al obtener departamentos:', error);
        }
    };

  const fetchProvincias = async (departamentoId) => {
    try {
      const response = await axios.get('/get-provincias', { params: { departamento_id: departamentoId } });
      provincias.value = response.data;
    } catch (error) {
      console.error('Error al obtener provincias:', error);
    }
  };
  const fetchDistritos = async (provinciaId) => {
    try {
      const response = await axios.get('/get-distritos', { params: { provincia_id: provinciaId } });
      distritos.value = response.data;
    } catch (error) {
      console.error('Error al obtener distritos:', error);
    }
  };
  const fetchZonas = async (distritoId) => {
    try {
      const response = await axios.get('/get-zonas', { params: { distrito_id: distritoId } });
      zonas.value = response.data;
    } catch (error) {
      console.error('Error al obtener zonas:', error);
    }
  };
  watch(() => residencia.value.departamento, (newVal) => {
    if (newVal) {
      residencia.value.provincia = '';
      residencia.value.distrito = '';
      residencia.value.zona = '';
      fetchProvincias(newVal);
    }
  });
  watch(() => residencia.value.provincia, (newVal) => {
    if (newVal) {
      residencia.value.distrito = '';
      residencia.value.zona = '';
      fetchDistritos(newVal);
    }
  });
  watch(() => residencia.value.distrito, (newVal) => {
    if (newVal) {
      residencia.value.zona = '';
      fetchZonas(newVal);
    }
  });
  onMounted(() => {
    fetchDepartamentos();
    if (residencia.value.departamento) {
      fetchProvincias(residencia.value.departamento);
    }
    if (residencia.value.provincia) {
      fetchDistritos(residencia.value.provincia);
    }
    if (residencia.value.distrito) {
      fetchZonas(residencia.value.distrito);
    }
  });
  </script>
