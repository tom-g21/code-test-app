<template>
    <Button
        label="Logout"
        icon="pi pi-sign-out"
        @click="handleLogout"
        :loading="loading"
    />
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useToast } from 'primevue/usetoast';
import Button from 'primevue/button';
import authService from '@/services/auth';

const router = useRouter();
const toast = useToast();
const loading = ref(false);

const handleLogout = async () => {
    loading.value = true;

    try {
        await authService.logout();

        toast.add({
            severity: 'success',
            summary: 'Success',
            detail: 'Logged out successfully',
            life: 3000
        });

        router.push('/');
    } catch (error) {
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: 'Logout failed',
            life: 3000
        });
    } finally {
        loading.value = false;
    }
};
</script>