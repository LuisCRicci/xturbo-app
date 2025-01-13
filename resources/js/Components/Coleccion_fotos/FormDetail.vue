<script>
export default {
    name : 'Coleccion_fotoFormDetail'
}
</script>

<script setup>
import FormSection from '@/Components/FormSection.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import ImageComponent from '@/Components/Common/ImageComponent.vue';
import VideoComponent from '@/Components/Common/VideoComponent.vue';

defineProps({
    form : {  type: Object, required: true },
});

defineEmits(['submit'])
//funcion para que vuelva a la pagina anterior
const goBackUsingHistory = () => {
  window.history.back();
};

const getComponentType = (src) => {
  if (src) {
    const extension = src.split('.').pop().toLowerCase();
    if (['jpg', 'jpeg', 'png', 'gif'].includes(extension)) {
      return ImageComponent;
    } else if (['mp4', 'webm', 'ogg'].includes(extension)) {
      return VideoComponent;
    }
  }
  return 'div';
};
</script>

<template>
    <FormSection @submitted="$emit('submit')" enctype="multipart/form-data" >
        <template #title>
            Ver evidencias
        </template>

        <template #form v-if="!updatting">
            <div class="col-span-6 sm:col-span-6">

                <!-- Agregar campos adicionales del formulario -->

                <InputLabel for="tipo_atension" value="Tipo de atension" />
                <TextInput id="tipo_atension"  v-model="form.tipo_atension" type="text" :readonly="!updatting" autocomplete="tipo_atension" class="mt-1 block w-full"/>

                <InputLabel for="detalle" value="Detalle/CID" />
                <TextInput id="detalle" v-model="form.detalle" type="text" :readonly="!updatting" autocomplete="detalle" class="mt-1 block w-full"/>

                <!--EVIDENCIAS A CARGAR -->

                <!-- EVIDENCIA 1 -->
                <div class="mt-4">
                    <InputLabel for="uri_testing_nap" value="Imagen evidencia 1" />
                    <component :is="getComponentType(form.uri_testing_nap)" :src="'/storage/' + form.uri_testing_nap"/>
                </div>

                <!-- EVIDENCIA 2 -->
                <div class="mt-4">
                    <InputLabel for="uri_testing_cli" value="Imagen evidencia 2" />
                    <component :is="getComponentType(form.uri_testing_cli)" :src="'/storage/' + form.uri_testing_cli"/>
                </div>

                <!-- EVIDENCIA 3 -->
                <div class="mt-4">
                    <InputLabel for="uri_foto_router" value="Imagen evidencia 3" />
                    <component :is="getComponentType(form.uri_router)" :src="'/storage/' + form.uri_router"/>
                </div>

                <!-- EVIDENCIA 4 -->
                <div class="mt-4">
                    <InputLabel for="uri_prueba" value="Imagen evidencia 4" />
                    <component :is="getComponentType(form.uri_prueba)" :src="'/storage/' + form.uri_prueba"/>
                </div>

                <!-- EVIDENCIA 5 -->
                <div class="mt-4">
                    <InputLabel for="uri_foto_adiconal" value="Imagen evidencia 5" />
                    <component :is="getComponentType(form.uri_adicional)" :src="'/storage/' + form.uri_adicional"/>
                </div>

                <InputLabel for="created_at" value="Fecha de creación" />
                <TextInput id="created_at" v-model="form.created_at" type="text" :readonly="!updatting" class="mt-1 block w-full" />

                <InputLabel for="updated_at" value="Fecha de última modificación" />
                <TextInput id="updated_at" v-model="form.updated_at" type="text" :readonly="!updatting"class="mt-1 block w-full" />
            </div>
    </template>
    <template #actions>
        <PrimaryButton @click="goBackUsingHistory">
            Regresar a la lista de evidencias

        </PrimaryButton>

    </template>

    </FormSection>

</template>
