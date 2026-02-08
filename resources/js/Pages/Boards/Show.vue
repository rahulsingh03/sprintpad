<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    board: Object
});

</script>

<template>
    <AppLayout>
        <h1>{{ board?.title }}</h1>
    </AppLayout>
</template>
