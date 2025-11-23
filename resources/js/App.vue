<template>
    <div>
        <nav class="p-4 bg-gray-100">
            <router-link to="/" class="mr-4">Home</router-link>
            <router-link to="/about">About</router-link>
        </nav>


        <div class="2xl:container mx-auto p-4">
            <router-view />
        </div>


    </div>
</template>

<script setup>
// Your app-level logic
</script>


<style scoped>
    .container {
        max-width: 1480px;
        margin: 0 auto;
    }
</style>
