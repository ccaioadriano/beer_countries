<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import AppLayout from '@/layouts/AppLayout.vue';
import { Country } from '@/types/country';

interface Props {
    countries: Country[];
}

defineProps<Props>();
</script>

<template>
    <AppLayout>
        <Head title="Paises" />

        <ul>
            <li v-for="country in countries" :key="country.name.official">
                {{ country.name?.official }}
            </li>
        </ul>
    </AppLayout>
</template>
