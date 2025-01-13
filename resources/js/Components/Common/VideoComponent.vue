<template>
    <figure class="mt-2">
        <video controls class="w-full h-auto border border-gray object-cover object-center">
            <source :src="src" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </figure>
</template>

<script setup>
const props = defineProps({
    src: String
})
</script>
