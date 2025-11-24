<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useToast } from 'primevue/usetoast';
import { useVuelidate } from '@vuelidate/core';
import { required, email, minLength } from '@vuelidate/validators';
import Button from 'primevue/button';
import Checkbox from 'primevue/checkbox';
import InputText from 'primevue/inputtext';
import Password from 'primevue/password';
import authService from '@/services/auth';

const router = useRouter();
const toast = useToast();

const form = ref({
    email: '',
    password: '',
    remember: false
});

const loading = ref(false);

const rules = computed(() => ({
    email: { required, email },
    password: { required, minLength: minLength(6) }
}));

const v$ = useVuelidate(rules, form);

const handleSubmit = async () => {
    const isValid = await v$.value.$validate();
    if (!isValid) return;

    loading.value = true;

    try {
        const response = await authService.login({
            email: form.value.email,
            password: form.value.password
        });

        toast.add({
            severity: 'success',
            summary: 'Success',
            detail: 'Logged in successfully',
            life: 3000
        });

        const role = response.user.roles.map(role => role.name);

        if (role.includes('system_admin')) {
            router.push('/system-admin');
            return;
        }

        if (role.includes('team_admin')) {
            router.push('/team-admin');
            return;
        }

        router.push('/team-member');
    } catch (error) {
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: error.message || 'Login failed',
            life: 5000
        });
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div class="bg-surface-50 dark:bg-surface-950 px-6 py-20 md:px-20 lg:px-80">
        <div class="bg-surface-0 dark:bg-surface-900 p-8 md:p-12 shadow-sm rounded-2xl w-full max-w-sm mx-auto flex flex-col gap-8">
            <div class="flex flex-col items-center gap-4">
                <div class="flex flex-col items-center gap-2 w-full">
                    <div class="text-surface-900 dark:text-surface-0 text-2xl font-semibold leading-tight text-center w-full">Welcome Back</div>
                </div>
            </div>
            <div class="flex flex-col gap-6 w-full">
                <div class="flex flex-col gap-2 w-full">
                    <label for="email1" class="text-surface-900 dark:text-surface-0 font-medium leading-normal">Email Address</label>
                    <InputText v-model="form.email" id="email1" type="text" placeholder="Email address" class="w-full px-3 py-2 shadow-sm rounded-lg" />
                </div>
                <div class="flex flex-col gap-2 w-full">
                    <label for="password1" class="text-surface-900 dark:text-surface-0 font-medium leading-normal">Password</label>

                    <Password id="password1" v-model="form.password" placeholder="Password" :toggleMask="true" :feedback="false" input-class="w-full!" />
                </div>
            </div>
            <Button @click="handleSubmit()" label="Sign In" icon="pi pi-user" class="w-full py-2 rounded-lg flex justify-center items-center gap-2">
                <template #icon>
                    <i class="pi pi-user text-base! leading-normal!" />
                </template>
            </Button>
        </div>
    </div>
</template>

