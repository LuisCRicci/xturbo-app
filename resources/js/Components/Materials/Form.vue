<script>
export default {
    name : 'MaterialForm',
}
</script>

<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link } from '@inertiajs/inertia-vue3'


defineProps({

    initialSelectedStatus: {
            type: String,
        },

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
</script>

<template>
    <FormSection @submitted="$emit('submit')">
        <template #title>
            {{ updatting ? 'Actualizar' : 'Crear' }} Material
        </template>
        <template #description>
            <div class="mt-2 text-sm text-gray-600">
                {{ updatting ? 'Actualizar los datos del Material seleccionado' : 'Crea nuevo Material' }}
            </div>
        </template>
        <template #form>
            <div class="col-span-6 sm:col-span-6">

                <!-- Agregar campos adicionales del formulario -->

                <InputLabel for="name" value="Nombre" />
                <TextInput id="name"  v-model="form.name" type="text" autocomplete="name" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.name" class="mt-2" />

                <InputLabel for="unidad_medida" value="Unidad de Medida" />
                <TextInput id="unidad_medida" v-model="form.unidad_medida" type="text"  autocomplete="unidad_medida" class=" mt-1 block w-full"/>
                <InputError :message="$page.props.errors.unidad_medida" class="mt-2" />

                <InputLabel for="descripcion" value="Descripción " />
                <TextInput id="descripcion" v-model="form.descripcion" type="text"  autocomplete="descripcion" class=" mt-1 block w-full"/>
                <InputError :message="$page.props.errors.descripcion" class="mt-2" />

                <InputLabel for="precio" value="precio" />
                <TextInput id="precio" v-model="form.precio" type="text"  autocomplete="precio" class="mt-1 block w-full"/>
                <InputError :message="$page.props.errors.precio" class="mt-2" />


            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory" class="mr-6">
            <Link href="/materials">REGRESAR</Link>
        </PrimaryButton>

        <PrimaryButton  >
            {{ updatting ? 'Actualizar' : 'Crear' }}
        </PrimaryButton>
        <!--BOTON DE CANCELAR-->

    </template>

    </FormSection>

</template>




