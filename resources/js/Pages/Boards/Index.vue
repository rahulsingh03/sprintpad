<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    boards: Object,
});

</script>

<template>
    <AppLayout>
        <div v-for="board in boards" :key="board.id">
            <h1>Boards</h1>
            <h2 class="text-transform: capitalize text-style: italic">{{ board.title }}</h2>
            <br>
            <br>
            <h2>Lists</h2>
            <div v-for="list in board.lists" :key="list.id"> 
                <h3>{{ list.title }}</h3>
                <br>
                <h2>Cards</h2>
                <div v-for="cards in list.cards" :key="cards.id"> 
                    <h3>{{ cards.title }}</h3>
                    <h4>{{ cards.description }}</h4>
                </div>
                <br>
            </div>
            <br>
            <br>
        </div>
    </AppLayout>
</template>
