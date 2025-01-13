<script setup>
  import InputError from '@/Components/InputError.vue';

</script>
<template>
    <div>
      <input :id="id"  :type="type" :class="inputClass" :accept="accept" @change="onFileChange" :multiple="multiple"/>
      <InputError :message="error" class="mt-2" />
      <!-- Mostrar vista previa de la imagen -->
    </div>
    <div>
        <figure class="mt-2" v-if="previewUrl && isImage">
            <img :src="previewUrl" class="w-full h-auto border border-gray object-cover object-center" :alt="altText">
        </figure>
    </div>
  </template>
  <script>
  export default {
    name : 'Input',
    emits: ['change','update:modelValue'],
    props: { modelValue: [File, String], id: String, type: { type: String, default: 'file',},
      accept: { type: String, default: 'image/*', }, multiple: { type: Boolean, default: false },
      error: String, inputClass: { type: String, default: ''},
      altText: { type: String, default: 'Imagen guardada anteriormente', },
    },
    data() { return {  previewUrl: this.modelValue ? URL.createObjectURL(this.modelValue) : null, };},
    computed: { isImage() { return this.accept.includes('image/'); }, },
    methods: {
      onFileChange(event) {
        const files = event.target.files;
        if (files && files.length > 0) {
          const file = files[0];
          this.previewUrl = URL.createObjectURL(file); // Genera una URL de vista previa
          this.$emit('update:modelValue', file); // Emite el archivo seleccionado al padre
        } else {
          this.previewUrl = null;
          this.$emit('update:modelValue', null);
        }
      },
      getPreviewUrl(value) {
        return value instanceof File
            ? URL.createObjectURL(value)
            : `/storage/${value}`;
        },
    },
    watch: {
      modelValue(newVal) {
        if (newVal && this.isImage) {
          this.previewUrl = URL.createObjectURL(newVal);
        } else {
          this.previewUrl = null;
        }
      },
    },
  };
  </script>
