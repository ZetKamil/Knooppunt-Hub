<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useDashboardChart } from '@/composables/useDashboardChart';
import { Deferred, Head, Link, router } from '@inertiajs/vue3';
import { Bar, Line } from 'vue-chartjs';
import { useAnalyticsChart } from '@/composables/useAnalyticsChart';
import { computed } from 'vue';
import {
    Banknote,
    CheckCircle2,
    Clock,
    Phone,
    TrendingUp,
    Users,
} from '@lucide/vue';

const props = defineProps({
    days: {
        type: Number,
        required: true,
    },
    selectedPlatform: {
        type: String,
        default: null,
    },
    selectedCampaignId: {
        type: Number,
        default: null,
    },
    platforms: {
        type: Array,
        default: () => [],
    },
    campaigns: {
        type: Array,
        default: () => [],
    },
    hasGa4: {
        type: Boolean,
        default: false,
    },
    kpis: {
        type: Object,
        required: true,
    },
    urgentLeads: {
        type: Array,
        required: true,
    },
    chartSeries: {
        type: Array,
        default: () => [],
    },
    agencyUpdates: {
        type: Array,
        default: () => [],
    },
        analyticsSeries: {
        type: Array,
        default: () => [],
    },
});

const periodOptions = [7, 14, 30];

// Keep chart reactive when Inertia resolves the deferred chartSeries prop or switches period.
const seriesRef = computed(() => props.chartSeries ?? []);
const { chartData, chartOptions } = useDashboardChart(seriesRef);

const analyticsRef = computed(() => props.analyticsSeries ?? []);
const { analyticsChartData, analyticsChartOptions } = useAnalyticsChart(analyticsRef);
const hasAnalyticsTraffic = computed(() =>
    analyticsRef.value.some((item) => item.users > 0 || item.sessions > 0),
);

function applyDashboardFilters(overrides = {}) {
    const params = {
        days: overrides.days ?? props.days,
        platform: overrides.platform !== undefined ? overrides.platform : props.selectedPlatform,
        campaign_id: overrides.campaign_id !== undefined ? overrides.campaign_id : props.selectedCampaignId,
    };

    router.get(
        route('dashboard'),
        {
            days: params.days,
            platform: params.platform || undefined,
            campaign_id: params.campaign_id || undefined,
        },
        { preserveState: true, preserveScroll: true },
    );
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Dashboard" />

        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        Overzicht &amp; Resultaten
                    </h2>
                    <p class="text-sm text-gray-500">
                        Live rekruteringscijfers van de afgelopen {{ days }} dagen
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <!-- Platform switcher (visible when tenant uses 2+ platforms) -->
                    <div v-if="platforms.length > 1 || selectedPlatform" class="inline-flex rounded-lg bg-gray-100 p-1">
                        <button
                            type="button"
                            @click="applyDashboardFilters({ platform: null, campaign_id: null })"
                            :class="[
                                'rounded-md px-3 py-1.5 text-xs font-medium transition',
                                !selectedPlatform ? 'bg-white text-indigo-600 shadow-sm' : 'text-gray-600 hover:text-gray-900',
                            ]"
                        >
                            Alle kanalen
                        </button>
                        <button
                            v-for="p in platforms"
                            :key="p.value"
                            type="button"
                            @click="applyDashboardFilters({ platform: p.value, campaign_id: null })"
                            :class="[
                                'rounded-md px-3 py-1.5 text-xs font-medium transition',
                                selectedPlatform === p.value ? 'bg-white text-indigo-600 shadow-sm' : 'text-gray-600 hover:text-gray-900',
                            ]"
                        >
                            {{ p.label }}
                        </button>
                    </div>

                    <!-- Campaign selector -->
                    <select
                        v-if="campaigns.length > 0"
                        :value="selectedCampaignId ?? ''"
                        @change="applyDashboardFilters({ campaign_id: $event.target.value ? Number($event.target.value) : null })"
                        class="rounded-lg border-gray-300 bg-white py-1.5 text-xs font-medium text-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Alle campagnes</option>
                        <option v-for="c in campaigns" :key="c.id" :value="c.id">
                            {{ c.name }} ({{ c.platform_label }})
                        </option>
                    </select>

                    <!-- Period switcher (7 / 14 / 30 days) -->
                    <div class="inline-flex rounded-lg bg-gray-100 p-1">
                        <button
                            v-for="option in periodOptions"
                            :key="option"
                            type="button"
                            @click="applyDashboardFilters({ days: option })"
                            :class="[
                                'rounded-md px-3 py-1.5 text-sm font-medium transition',
                                days === option
                                    ? 'bg-white text-indigo-600 shadow-sm'
                                    : 'text-gray-600 hover:text-gray-900',
                            ]"
                        >
                            {{ option }} dagen
                        </button>
                    </div>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- 4 KPI Cards -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- KPI 1: Ad Spend -->
                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Advertentiebudget</span>
                            <Banknote class="h-5 w-5 text-indigo-500" />
                        </div>
                        <p class="mt-2 text-2xl font-bold text-gray-900">
                            {{ kpis.total_spend_formatted }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Meta Ads uitgaven ({{ days }}d)
                        </p>
                    </div>

                    <!-- KPI 2: Leads & CPL -->
                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Kandidaten</span>
                            <Users class="h-5 w-5 text-emerald-500" />
                        </div>
                        <p class="mt-2 text-2xl font-bold text-gray-900">
                            {{ kpis.leads_count }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Gem. kost per lead (CPL): <span class="font-semibold text-gray-700">{{ kpis.cpl_formatted }}</span>
                        </p>
                    </div>

                    <!-- KPI 3: Pipeline Speed / Follow-up -->
                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Opvolging</span>
                            <CheckCircle2 class="h-5 w-5 text-amber-500" />
                        </div>
                        <p class="mt-2 text-2xl font-bold text-gray-900">
                            {{ kpis.contacted_count }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Gecontacteerd &middot; <span class="font-semibold text-emerald-700">{{ kpis.won_count }} gewonnen</span>
                        </p>
                    </div>

                    <!-- KPI 4: ROI, CAC, LTV & Net Return -->
                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">Netto Rendement</span>
                            <TrendingUp class="h-5 w-5 text-indigo-500" />
                        </div>
                        <p
                            :class="[
                                'mt-2 text-2xl font-bold',
                                kpis.net_return_cents >= 0 ? 'text-emerald-600' : 'text-rose-600',
                            ]"
                        >
                            {{ kpis.net_return_formatted }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Waarde: {{ kpis.ltv_formatted }} &middot; CAC: {{ kpis.cac_formatted }}
                        </p>
                    </div>
                </div>

                <!-- Chart + Urgent Leads -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <!-- Deferred Chart.js -->
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100 lg:col-span-2">
                        <h3 class="text-base font-semibold text-gray-900">
                            Dagelijkse uitgaven vs. kandidaten
                        </h3>
                        <p class="mb-4 text-xs text-gray-500">
                            Vergelijking tussen advertentiebudget (EUR) en binnengekomen leads
                        </p>

                        <Deferred data="chartSeries">
                            <template #fallback>
                                <div class="h-72 w-full animate-pulse rounded-lg bg-gray-100" />
                            </template>

                            <div class="h-72 w-full">
                                <Bar :data="chartData" :options="chartOptions" />
                            </div>
                        </Deferred>
                    </div>

                    <!-- Urgent Leads ("Nieuw") -->
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                        <div class="mb-4 flex items-center justify-between">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900">
                                    Dringend op te volgen
                                </h3>
                                <p class="text-xs text-gray-500">
                                    Nieuwe kandidaten zonder contact
                                </p>
                            </div>
                            <Link
                                :href="route('leads.index', { status: 'new' })"
                                class="text-xs font-medium text-indigo-600 hover:text-indigo-800"
                            >
                                Alles bekijken
                            </Link>
                        </div>

                        <div v-if="urgentLeads.length === 0" class="rounded-lg bg-emerald-50 p-4 text-sm text-emerald-800">
                            Alle nieuwe kandidaten zijn opgevolgd!
                        </div>

                        <ul v-else class="divide-y divide-gray-100">
                            <li
                                v-for="lead in urgentLeads"
                                :key="lead.id"
                                class="flex items-center justify-between gap-3 py-3"
                            >
                                <div class="min-w-0">
                                    <Link
                                        :href="route('leads.show', lead.id)"
                                        class="block truncate text-sm font-medium text-gray-900 hover:text-indigo-600"
                                    >
                                        {{ lead.full_name }}
                                    </Link>
                                    <p class="flex items-center gap-1 text-xs text-gray-500">
                                        <Clock class="h-3 w-3" />
                                        {{ lead.created_at_human }}
                                    </p>
                                </div>

                                <a
                                    v-if="lead.phone"
                                    :href="`tel:${lead.phone}`"
                                    class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700"
                                >
                                    <Phone class="h-3.5 w-3.5" />
                                    Bel nu
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

             <!-- Deferred GA4 Website Traffic -->
             <div v-if="hasGa4" class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                 <h3 class="text-base font-semibold text-gray-900">
                     Websiteverkeer (Google Analytics 4)
                 </h3>
                 <p class="mb-4 text-xs text-gray-500">
                     Dagelijkse bezoekers en sessies op uw website en werkenbij-pagina
                 </p>

                 <Deferred data="analyticsSeries">
                     <template #fallback>
                         <div class="h-64 w-full animate-pulse rounded-lg bg-gray-100" />
                     </template>

                     <div v-if="!hasAnalyticsTraffic" class="text-sm text-gray-500">
                         Nog geen GA4-verkeersgegevens beschikbaar voor deze periode.
                     </div>
                     <div v-else class="h-64 w-full">
                         <Line :data="analyticsChartData" :options="analyticsChartOptions" />
                     </div>
                 </Deferred>
             </div>

                <!-- Deferred Agency Updates ("Wat wij deze week voor jou deden") -->
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h3 class="text-base font-semibold text-gray-900">
                        Wat wij deze week voor jou deden
                    </h3>
                    <p class="mb-4 text-xs text-gray-500">
                        Updates en optimalisaties vanuit het Knooppunt-team
                    </p>

                    <Deferred data="agencyUpdates">
                        <template #fallback>
                            <div class="space-y-3">
                                <div class="h-14 w-full animate-pulse rounded-lg bg-gray-100" />
                                <div class="h-14 w-full animate-pulse rounded-lg bg-gray-100" />
                            </div>
                        </template>

                        <div v-if="agencyUpdates.length === 0" class="text-sm text-gray-500">
                            Nog geen updates gepubliceerd voor deze periode.
                        </div>

                        <ul v-else class="divide-y divide-gray-100">
                            <li
                                v-for="update in agencyUpdates"
                                :key="update.id"
                                class="py-3 first:pt-0 last:pb-0"
                            >
                                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ update.title }}
                                    </p>
                                    <span class="text-xs text-gray-400">
                                        {{ update.published_at_human }}
                                    </span>
                                </div>
                                <p class="mt-1 text-sm text-gray-600">
                                    {{ update.description }}
                                </p>
                            </li>
                        </ul>
                    </Deferred>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>