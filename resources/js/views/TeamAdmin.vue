<script setup>
    import axios from "axios";
    import {onMounted, ref} from "vue";
    import Column from 'primevue/column';
    import DataTable from 'primevue/datatable';
    import Dialog from 'primevue/dialog';
    import Select from 'primevue/select';
    import Button from 'primevue/button';
    import Toast from 'primevue/toast';

    import { useToast } from 'primevue/usetoast';

    const toast = useToast();


    onMounted(() => {
        fetchData();
    });

    const data = ref([]);
    const teamMember = ref([]);
    const selectedParts = ref();
    const metaKey = ref(true);
    const visible = ref(false);
    const selectedMember = ref();
    const fileInput = ref(null);
    const loading = ref(true);

    const fetchData = async () => {
        try {
            const response = await axios.get('/api/dashboard');
            data.value = response.data.systemWideParts;
            teamMember.value = response.data.team;
            loading.value = false;
        } catch (error) {
            console.error('Error fetching system admin data:', error);
        }
    }

    const assignParts = async (file) => {
        const formData = new FormData();
        formData.append('member', selectedMember.value.id);
        selectedParts.value.forEach((part) => {
            formData.append('parts[]', part.id);
        });

        try {
            const response = await axios.post('/api/assign-parts', formData);
            toast.add({
                severity: 'success',
                summary: 'Success',
                detail: 'Parts assigned successfully',
                life: 3000
            });
        } catch (error) {
            console.error('Upload error:', error);
        }

        visible.value = false;
        selectedParts.value = [];
        selectedMember.value = null;
    }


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
            const response = await axios.post('/api/upload-pricing', formData, {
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
            const response = await axios.get('/api/download-pricing');
            window.location = `/api/download/${response.data.filename}`;
        } catch (error) {
            console.error('Error fetching system admin data:', error);
        }
    }

</script>

<template>

    <Toast />

    <input
        ref="fileInput"
        type="file"
        @change="handleFileSelect"
        class="hidden"
    />

    <div class="flex justify-end gap-4 mb-10">
        <Button label="Assign" @click="visible = true" />
        <Button @click="handleUploadClick" label="Upload" severity="info" raised />
        <Button @click="handleDownloadClick" label="Download" severity="Success" raised />
    </div>

    <Dialog v-model:visible="visible" modal header="Assign Parts" :style="{ width: '25rem' }">
        <span class="text-surface-500 dark:text-surface-400 block mb-8">Select member to assign parts</span>

        <Select v-model="selectedMember" :options="teamMember" optionLabel="name" placeholder="Select Member" class="w-full mb-10" />


        <div class="flex justify-end gap-2">
            <Button type="button" label="Cancel" severity="secondary" @click="visible = false"></Button>
            <Button type="button" label="Save" @click="assignParts"></Button>

        </div>
    </Dialog>

    <div class="card">
        <DataTable
            v-model:selection="selectedParts"
            :value="data"
            dataKey="id"
            tableStyle="min-width: 50rem"
            paginator
            :rows="12"
            :loading="loading"
        >
            <Column selectionMode="multiple" headerStyle="width: 3rem"></Column>
            <Column field="part_type" header="Part Type"></Column>
            <Column field="manufacturer" header="Manufacturer"></Column>
            <Column field="model_number" header="Model Number"></Column>
            <Column field="list_price" header="List Price"></Column>
            <Column field="active" header="Active"></Column>
        </DataTable>
    </div>
</template>




