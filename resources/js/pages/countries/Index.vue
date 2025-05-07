<script setup lang="ts">
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import TableFooter from '@/components/ui/table/TableFooter.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';

interface Country {
    name: { official: string };
    region: string;
    population: number;
    area: number;
}

interface Pagination {
    data: Country[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    next_page_url: string | null;
    prev_page_url: string | null;
}

interface Props {
    countries: Pagination;
    filters?: {
        currency: string;
    };
}

const props = defineProps<Props>();

// Função para trocar de página
const changePage = (url: string | null) => {
    if (url) {
        router.get(url);
    }
};

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Países',
        href: '/countries',
    },
];

const filters = reactive({
    currency: props.filters?.currency || '',
});

const applyFilters = () => {
    const params = new URLSearchParams();
    if (filters.currency) {
        params.append('currency', filters.currency);
    }
    router.get('/countries', Object.fromEntries(params.entries()));
};

const exportCountries = () => {
    const params = new URLSearchParams();
    if (filters.currency) {
        params.append('currency', filters.currency);
    }
    router.get('/countries/export', Object.fromEntries(params.entries()));
};

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Paises" />

        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <div class="flex items-center gap-4">
                <form @submit.prevent="applyFilters" class="flex items-center gap-4">
                    <input v-model="filters.currency" type="text" placeholder="Buscar por país" class="rounded border px-4 py-2 text-black" />
                    <button @click="applyFilters" class="rounded bg-blue-500 px-4 py-2 text-white">Aplicar Filtros</button>
                </form>
                <button @click="exportCountries" class="ml-auto rounded bg-green-500 px-4 py-2 text-white">Exportar</button>
            </div>
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead class="w-[500px]"> País </TableHead>
                        <TableHead>Região</TableHead>
                        <TableHead>População</TableHead>
                        <TableHead class="text-right"> Area m2 </TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="country in countries.data">
                        <TableCell class="font-medium"> {{ country?.name?.official }} </TableCell>
                        <TableCell>{{ country?.region }}</TableCell>
                        <TableCell>{{ country?.population }}</TableCell>
                        <TableCell class="text-right"> {{ country?.area }} </TableCell>
                    </TableRow>
                </TableBody>
                <TableFooter class="font-semibold">
                    <TableRow>
                        <TableCell colspan="4" class="p-3 text-right">Total de Registros: {{ countries.total }}</TableCell>
                    </TableRow>
                </TableFooter>
            </Table>
            <div class="mt-4 flex w-full items-center justify-center">
                <button
                    @click="changePage(countries.prev_page_url)"
                    :disabled="!countries.prev_page_url"
                    class="rounded bg-gray-300 px-4 py-2 disabled:opacity-50"
                >
                    Anterior
                </button>

                <span class="mx-4 font-medium">Página {{ countries.current_page }} de {{ countries.last_page }}</span>

                <button
                    @click="changePage(countries.next_page_url)"
                    :disabled="!countries.next_page_url"
                    class="rounded bg-gray-300 px-4 py-2 disabled:opacity-50"
                >
                    Próximo
                </button>
            </div>
        </div>
    </AppLayout>
</template>

<style></style>
