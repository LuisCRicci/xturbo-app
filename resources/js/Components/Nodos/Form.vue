<script>
export default {
    name : 'NodoForm'
}
</script>

<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'
import { ref, onMounted , watch } from 'vue';

const props = defineProps({

    form : {
        type: Object,
        required: true
    },

    updatting : {
        type: Boolean,
        required: false,
        default: false
    }
})
defineEmits(['submit'])

const goBackUsingHistory = () => {
  window.history.back();
};



const toUpperCase = (event) => {
  event.target.value = event.target.value.toUpperCase();
};

//cargar referencias del teclado
watch(() => props.form.nombre, (newValue) => {
  if (newValue) {
    props.form.nombre = newValue.toUpperCase();
  }
});

watch(() => props.form.codigo_interno, (newValue) => {
  if (newValue) {
    props.form.codigo_interno = newValue.toUpperCase();
  }
});

</script>

<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            {{ updatting ? 'Actualizar' : 'Crear' }} Nodo
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                {{ updatting ? 'Actualizar los datos del nodo seleccionado' : 'Crea un nuevo nodo' }}
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">

                <InputLabel for="nombre" value="Nombre" />
                <TextInput id="nombre"  v-model="form.nombre" type="text" autocomplete="nombre" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.nombre" class="mt-2" />

                <InputLabel for="codigo_interno" value="Código Interno" />
                <TextInput id="codigo_interno" v-model="form.codigo_interno" type="text" autocomplete="codigo_interno" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.codigo_interno" class="mt-2" />

                <InputLabel for="codigo_correlativo" value="Código Correlativo" />
                <TextInput id="codigo_correlativo" v-model="form.codigo_correlativo" type="text"  autocomplete="codigo_correlativo" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.codigo_correlativo" class="mt-2" />

                <InputLabel for="inicio_correlativo" value="Inicio del Correlativo" />
                <TextInput id="inicio_correlativo" v-model="form.inicio_correlativo" type="text"  autocomplete="inicio_correlativo" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.inicio_correlativo" class="mt-2" />
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory" class="mr-6">
            <Link href="/nodos">REGRESAR</Link>
        </PrimaryButton>

        <PrimaryButton >
            {{ updatting ? 'Actualizar' : 'Crear' }}
        </PrimaryButton>
    </template>
    </FormSection>
</template>




