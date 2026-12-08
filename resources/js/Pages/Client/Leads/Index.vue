<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    leads: Object,
    filters: Object,
    statuses: Array,
    campaigns: Array,
});

const search = ref(props.filters.search ?? '');
const status = ref(props.filters.status ?? '');
const campaignId = ref(props.filters.campaign_id ?? '');

// Re-query the backend cleanly whenever filters change without polluting browser history.
function applyFilters() {
    router.get(
        route('leads.index'),
        {
            search: search.value || undefined,
            status: status.value || undefined,
            campaign_id: campaignId.value || undefined,
        },
        { preserveState: true, replace: true },
    );
}

let searchTimeout = null;
watch(search, () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(applyFilters, 300);
});

watch([status, campaignId], applyFilters);

function formatEuro(cents) {
    return new Intl.NumberFormat('nl-BE', { style: 'currency', currency: 'EUR' }).format((cents ?? 0) / 100);
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Kandidaten &amp; Leads" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Kandidaten &amp; Leads
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
                <!-- Filter bar -->
                <div class="grid grid-cols-1 gap-3 rounded-xl bg-white p-4 shadow-sm sm:grid-cols-3">
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Zoek op naam of telefoon..."
                        class="rounded-lg border-gray-300 text-sm"
                    />

                    <select v-model="status" class="rounded-lg border-gray-300 text-sm">
                        <option value="">Alle statussen</option>
                        <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
                    </select>

                    <select v-model="campaignId" class="rounded-lg border-gray-300 text-sm">
                        <option value="">Alle campagnes</option>
                        <option v-for="c in campaigns" :key="c.id" :value="c.id">{{ c.name }}</option>
                    </select>
                </div>

                <!-- Mobile cards -->
                <div class="space-y-3 md:hidden">
                    <div v-for="lead in leads.data" :key="lead.id" class="rounded-xl bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <Link :href="route('leads.show', lead.id)" class="text-base font-bold text-gray-900 hover:underline">
                                    {{ lead.full_name }}
                                </Link>
                                <p class="text-xs text-gray-500">{{ lead.campaign_name ?? lead.source }} · {{ lead.created_at }}</p>
                            </div>
                            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                {{ lead.status_label }}
                            </span>
                        </div>
                        <div class="mt-3 flex items-center gap-2">
                            <a :href="`tel:${lead.phone}`" class="flex-1 rounded-lg bg-emerald-600 px-3 py-2 text-center text-sm font-semibold text-white">
                                📞 Bel nu
                            </a>
                            <Link :href="route('leads.show', lead.id)" class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700">
                                Bekijk fiche
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Desktop table -->
                <div class="hidden overflow-hidden rounded-xl bg-white shadow-sm md:block">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Naam</th>
                                <th class="px-4 py-3">Telefoon</th>
                                <th class="px-4 py-3">Campagne</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Waarde</th>
                                <th class="px-4 py-3 text-right">Actie</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="lead in leads.data" :key="lead.id" class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    <Link :href="route('leads.show', lead.id)" class="hover:underline">
                                        {{ lead.full_name }}
                                    </Link>
                                </td>
                                <td class="px-4 py-3">
                                    <a :href="`tel:${lead.phone}`" class="font-medium text-emerald-700 hover:underline">{{ lead.phone }}</a>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ lead.campaign_name ?? lead.source }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ lead.status_label }}</span>
                                </td>
                                <td class="px-4 py-3 text-gray-700">{{ formatEuro(lead.estimated_value_cents) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <Link :href="route('leads.show', lead.id)" class="font-medium text-blue-700 hover:underline">
                                        Openen →
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav v-if="leads.links?.length > 3" aria-label="Paginatie" class="flex flex-wrap items-center gap-1.5">
                    <template v-for="link in leads.links" :key="link.label">
                        <span
                            v-if="!link.url"
                            class="cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-400"
                        >
                            {{ link.label.replace('&laquo; Previous', '« Vorige').replace('Next &raquo;', 'Volgende »') }}
                        </span>
                        <Link
                            v-else
                            :href="link.url"
                            preserve-scroll
                            :class="[
                                'rounded-lg border px-3 py-1.5 text-xs font-medium transition',
                                link.active
                                    ? 'border-blue-700 bg-blue-700 text-white shadow-sm'
                                    : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50',
                            ]"
                        >
                            {{ link.label.replace('&laquo; Previous', '« Vorige').replace('Next &raquo;', 'Volgende »') }}
                        </Link>
                    </template>
                </nav>
            </div>
        </div>
    </AuthenticatedLayout>
</template>