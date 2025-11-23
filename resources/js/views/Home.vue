<template>
    <div class="p-4">
        <h1>Home Page</h1>
        <Button label="Click me" icon="pi pi-check" />
        <router-link to="/about">Go to About</router-link>
    </div>
</template>

<script setup>
import Button from 'primevue/button';
</script>
