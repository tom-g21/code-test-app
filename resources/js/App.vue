<template>
    <div>
        <nav class="p-4 bg-gray-100 px-20">
            <div class="flex justify-end items-center">
                <logout/>
            </div>
        </nav>


        <div class="2xl:container mx-auto p-4">
            <router-view />
        </div>


    </div>
</template>

<script setup>
// Your app-level logic
import Logout from "./components/logout.vue";
</script>


<style scoped>
    .container {
        max-width: 1480px;
        margin: 0 auto;
    }
</style>
