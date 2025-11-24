<script setup>
    import { ref, onMounted } from 'vue';
    import { FilterMatchMode, FilterOperator } from '@primevue/core/api';
    import Button from 'primevue/button';
    import Column from 'primevue/column';
    import DataTable from 'primevue/datatable';
    import IconField from 'primevue/iconfield';
    import InputIcon from 'primevue/inputicon';
    import InputNumber from 'primevue/inputnumber';
    import InputText from 'primevue/inputtext';

    import axios from "axios";

    const filters = ref();

    const loading = ref(true);

    const initFilters = () => {
        filters.value = {
            global: { value: null, matchMode: FilterMatchMode.CONTAINS },
            part_type: { operator: FilterOperator.AND, constraints: [{ value: null, matchMode: FilterMatchMode.STARTS_WITH }] },
            manufacturer: { operator: FilterOperator.AND, constraints: [{ value: null, matchMode: FilterMatchMode.STARTS_WITH }] },
            model_number: { operator: FilterOperator.AND, constraints: [{ value: null, matchMode: FilterMatchMode.STARTS_WITH }] },
            list_price: { operator: FilterOperator.AND, constraints: [{ value: null, matchMode: FilterMatchMode.EQUALS }] },
            multiplier: { operator: FilterOperator.AND, constraints: [{ value: null, matchMode: FilterMatchMode.EQUALS }] },
            team_price: { operator: FilterOperator.AND, constraints: [{ value: null, matchMode: FilterMatchMode.EQUALS }] }
        };
    };

    initFilters();

    const formatDate = (value) => {
        return value.toLocaleDateString('en-US', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
    };
    const formatCurrency = (value) => {
        return value.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
    };
    const clearFilter = () => {
        initFilters();
    };

    const data = ref([]);

    onMounted(() => {
        fetchData();
    });
    const fetchData = async () => {
        try {
            const response = await axios.get('/api/dashboard');
            data.value = response.data.memberParts;
            loading.value = false;
        } catch (error) {
            console.error('Error fetching system admin data:', error);
        }
    }
</script>

<template>
    <div class="card">
        <DataTable
            v-model:filters="filters"
            :value="data"
            paginator
            showGridlines
            :rows="10"
            dataKey="id"
            filterDisplay="menu"
            :loading="loading"
            :globalFilterFields="['part_type', 'manufacturer', 'model_number', 'list_price', 'team_price', 'multiplier']"
        >
            <template #header>
                <div class="flex justify-between">
                    <Button type="button" icon="pi pi-filter-slash" label="Clear" variant="outlined" @click="clearFilter()" />
                    <IconField>
                        <InputIcon>
                            <i class="pi pi-search" />
                        </InputIcon>
                        <InputText v-model="filters['global'].value" placeholder="Keyword Search" />
                    </IconField>
                </div>
            </template>
            <template #empty> No customers found. </template>

            <Column field="part_type" header="Part Type" style="min-width: 12rem">
                <template #body="{ data }">
                    {{ data.part_type }}
                </template>
                <template #filter="{ filterModel }">
                    <InputText v-model="filterModel.value" type="text" placeholder="Search by part type" />
                </template>
            </Column>

            <Column field="manufacturer" header="Manufacturer" style="min-width: 12rem">
                <template #body="{ data }">
                    {{ data.manufacturer }}
                </template>
                <template #filter="{ filterModel }">
                    <InputText v-model="filterModel.value" type="text" placeholder="Search by manufacturer" />
                </template>
            </Column>

            <Column field="model_number" header="Model Number" style="min-width: 12rem">
                <template #body="{ data }">
                    {{ data.model_number }}
                </template>
                <template #filter="{ filterModel }">
                    <InputText v-model="filterModel.value" type="text" placeholder="Search by model" />
                </template>
            </Column>

            <Column field="list_price" header="List Price" style="min-width: 10rem">
                <template #body="{ data }">
                    {{ formatCurrency(data.list_price) }}
                </template>
                <template #filter="{ filterModel }">
                    <InputNumber v-model="filterModel.value" mode="currency" currency="USD" locale="en-US" />
                </template>
            </Column>

            <Column field="multiplier" header="Multiplier" style="min-width: 8rem">
                <template #body="{ data }">
                    {{ data.static_price ? '' : data.multiplier ?? '' }}
                </template>
            </Column>

            <Column field="team_price" header="Team Price" style="min-width: 10rem">
                <template #body="{ data }">
                    {{ data.team_price ? formatCurrency(data.team_price) : '' }}
                </template>
            </Column>
        </DataTable>
    </div>
</template>
