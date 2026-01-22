<script setup>
import { defineProps } from 'vue'

const props = defineProps({
    title: String
})
</script>



<template>
    <Head title="About" />
    <h1 class="text-2xl font-bold text-red-600">{{ props.title }}</h1>
</template>
