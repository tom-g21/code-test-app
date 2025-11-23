<script setup>
    import {onMounted, ref} from "vue";
    import axios from 'axios';

    import Card from 'primevue/card';
    import Divider from 'primevue/divider';
    import Button from 'primevue/button';



    onMounted(() => {
        fetchData();
    });

    const data = ref([]);
    const fileInput = ref(null);

    const fetchData = async () => {
        try {
            const response = await axios.get('/api/dashboard');
            data.value = response.data;
        } catch (error) {
            console.error('Error fetching system admin data:', error);
        }
    }


    const getRoleNames = (roles) => {
        if (!roles || !Array.isArray(roles)) return [];
        return roles.map(role => role.name);
    };


    const handleUploadClick = () => {
        fileInput.value.click();
    };


    const handleFileSelect = async (event) => {
        const file = event.target.files[0];
        if (!file) return;

        await uploadFile(file);

        // Reset input
        event.target.value = '';
    };

    const uploadFile = async (file) => {
        const formData = new FormData();
        formData.append('file', file);

        try {
            const response = await axios.post('/api/upload-parts', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            });
            console.log('Upload successful:', response.data);
        } catch (error) {
            console.error('Upload error:', error);
        }
    }

    const handleDownloadClick = async () => {
        try {
            const response = await axios.get('/api/download-parts');
            window.location = `/api/download/${response.data.filename}`;
        } catch (error) {
            console.error('Error fetching system admin data:', error);
        }
    }


</script>

<template>
    <input
        ref="fileInput"
        type="file"
        @change="handleFileSelect"
        class="hidden"
    />

    <div class="flex justify-end gap-3 mb-5">
        <Button @click="handleUploadClick" label="Upload" severity="info" raised />
        <Button @click="handleDownloadClick" label="Download" severity="Success" raised />
    </div>

    <div v-for="team in data.teams" :key="team.id" >
        <Card class="shadow-sm mb-5">
            <template #title>
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">{{ team.name }}</h3>
                    <span class="text-sm text-gray-500">
                            {{ team.members?.length || 0 }} members
                        </span>
                </div>
            </template>
            <template #content>
                <div v-if="team.members && team.members.length > 0" class="space-y-3">
                    <ul class="space-y-2">
                        <li
                            v-for="member in team.members"
                            :key="member.id"
                            class="flex items-center gap-3 p-2 rounded hover:bg-gray-50"
                        >
                            <div>
                                <p class="font-medium">{{ member.name }}</p>
                                <p class="text-sm text-gray-500">{{ member.email }}</p>
                                <p class="text-sm text-gray-500">{{ getRoleNames(member.roles) }}</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <p v-else class="text-gray-500">No members in this team yet.</p>
            </template>
        </Card>
    </div>

</template>

<style scoped>


</style>