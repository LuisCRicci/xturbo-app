<script>
export default {
    name: 'CollectionSelector',
};
</script>
<script setup>
import { ref, defineEmits } from 'vue'

const props = defineProps({
  collection: {
    type: Array,
    required: true
  }
})

const emit = defineEmits(['update:selectedItems'])
const selectedItem = ref(null)
const selectedItems = ref([])

const addSelectedItem = () => {
  if (selectedItem.value) {
    const alreadyExists = selectedItems.value.some(item => item.id === selectedItem.value.id)
    if (!alreadyExists) {
      selectedItems.value.push(selectedItem.value)
      emit('update:selectedItems', selectedItems.value)
    }
    selectedItem.value = null
  }
}
const removeSelectedItem = (index) => {
  selectedItems.value.splice(index, 1)
  emit('update:selectedItems', selectedItems.value.map(item => item.id)); // Emitir solo los IDs
}
</script>

<template>
    <div class="w-full">
      <div class="flex">
        <select v-model="selectedItem" class="form-select text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-whirw dark:border-gray-600 dark:placeholder-gray-200 dark:text-black dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
          <option v-for="item in collection" :key="item.id" :value="item">{{ item?.id }} ♦️ {{ item?.name }} ♦️ {{ item?.estado }}</option>
        </select>
        <button @click.prevent="addSelectedItem" class="ml-2 text-white bg-indigo-500 hover:bg-indigo-700 py-2 px-4 rounded">AGREGAR</button>
      </div>
      <h1> Lista de elementos seleccinados actualmente : </h1>
      <div>
        <ul>
          <li v-for="(item, index) in selectedItems" :key="index" class="text-white bg-indigo-500 hover:bg-indigo-700 py-2 px-4 rounded ml-1 mt-1 mb-1 cursor-pointer" @click="removeSelectedItem(index)">
            {{ item?.id }} ♦️ {{ item?.name }} ♦️ {{ item?.estado }}
            <span class="float-right cursor-pointer">❌</span>
          </li>
        </ul>
      </div>
    </div>
</template>
