<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { AlertTriangle, ExternalLink, KeyRound, RefreshCw, ShieldCheck } from '@lucide/vue';

const props = defineProps({
    tenant: {
        type: Object,
        required: true,
    },
    campaigns: {
        type: Array,
        required: true,
    },
    agencyUpdates: {
        type: Array,
        required: true,
    },
    werkenbijUrl: {
        type: String,
        required: true,
    },
    apiEndpoint: {
        type: String,
        required: true,
    },
});

const tenantForm = useForm({
    name: props.tenant.name,
    slug: props.tenant.slug,
    notification_email: props.tenant.notification_email ?? '',
    notification_phone: props.tenant.notification_phone ?? '',
    telegram_chat_id: props.tenant.telegram_chat_id ?? '',
    meta_ad_account_id: props.tenant.meta_ad_account_id ?? '',
    fb_page_id: props.tenant.fb_page_id ?? '',
    ga4_property_id: props.tenant.ga4_property_id ?? '',
    werkenbij_config: {
        job_title: props.tenant.werkenbij_config?.job_title ?? '',
        primary_color: props.tenant.werkenbij_config?.primary_color ?? '#1E40AF',
        questions: [
            props.tenant.werkenbij_config?.questions?.[0] ?? '',
            props.tenant.werkenbij_config?.questions?.[1] ?? '',
            props.tenant.werkenbij_config?.questions?.[2] ?? '',
        ],
    },
    is_active: props.tenant.is_active,
});

const campaignForm = useForm({
    name: '',
    meta_campaign_id: '',
    platform: 'meta',
    type: 'recruitment',
    status: 'active',
});

const statsForm = useForm({
    campaign_id: props.campaigns[0]?.id ?? '',
    date: new Date().toISOString().slice(0, 10),
    spend_eur: '',
    impressions: 0,
    clicks: 0,
    leads: 0,
});

const updateForm = useForm({
    title: '',
    description: '',
});

function saveTenant() {
    tenantForm
        .transform((data) => ({
            ...data,
            werkenbij_config: {
                job_title: data.werkenbij_config.job_title || null,
                primary_color: data.werkenbij_config.primary_color || '#1E40AF',
                questions: data.werkenbij_config.questions.map((q) => q.trim()).filter(Boolean),
            },
        }))
        .patch(route('admin.tenants.update', props.tenant.id), { preserveScroll: true });
}

function rotateApiKey() {
    if (confirm('Weet u zeker dat u een nieuwe API-sleutel wilt genereren? De oude sleutel stopt direct met werken.')) {
        router.post(route('admin.tenants.rotate-api-key', props.tenant.id), {}, { preserveScroll: true });
    }
}

function syncStats() {
    router.post(route('admin.tenants.sync-stats', props.tenant.id), {}, { preserveScroll: true });
}

function createCampaign() {
    campaignForm.post(route('admin.tenants.campaigns.store', props.tenant.id), {
        preserveScroll: true,
        onSuccess: () => campaignForm.reset('name', 'meta_campaign_id'),
    });
}

function saveDailyStats() {
    if (!statsForm.campaign_id) {
        return;
    }

    statsForm.post(
        route('admin.tenants.campaigns.stats.store', {
            tenant: props.tenant.id,
            campaign: statsForm.campaign_id,
        }),
        {
            preserveScroll: true,
            onSuccess: () => statsForm.reset('spend_eur', 'impressions', 'clicks', 'leads'),
        },
    );
}

function publishAgencyUpdate() {
    updateForm.post(route('admin.tenants.agency-updates.store', props.tenant.id), {
        preserveScroll: true,
        onSuccess: () => updateForm.reset(),
    });
}
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="`Admin — ${tenant.name}`" />

        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <Link :href="route('admin.tenants.index')" class="text-xs font-medium text-indigo-600 hover:underline">
                        &larr; Terug naar klanten
                    </Link>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        {{ tenant.name }}
                    </h2>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a
                        :href="werkenbijUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        <ExternalLink class="h-3.5 w-3.5" />
                        Open /w/{{ tenant.slug }}
                    </a>
                    <button
                        type="button"
                        @click="rotateApiKey"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800 hover:bg-amber-100"
                    >
                        <KeyRound class="h-3.5 w-3.5" />
                        Roteer API-sleutel
                    </button>
                    <button
                        type="button"
                        @click="syncStats"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700"
                    >
                        <RefreshCw class="h-3.5 w-3.5" />
                        Sync statistieken
                    </button>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- Flash Success -->
                <div v-if="$page.props.flash?.success" class="rounded-lg bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                    {{ $page.props.flash.success }}
                </div>

                <!-- One-Time Generated Secrets -->
                <div
                    v-if="$page.props.flash?.generated_secrets"
                    class="rounded-xl border-2 border-amber-400 bg-amber-50 p-5 text-sm text-amber-950"
                >
                    <div class="flex items-center gap-2 font-bold">
                        <AlertTriangle class="h-5 w-5 text-amber-600" />
                        Eenmalige weergave — kopieer deze gegevens direct!
                    </div>
                    <div class="mt-3 space-y-2 font-mono text-xs">
                        <p v-if="$page.props.flash.generated_secrets.api_key">
                            <strong>X-API-Key:</strong> {{ $page.props.flash.generated_secrets.api_key }}
                        </p>
                        <p v-if="$page.props.flash.generated_secrets.temporary_password">
                            <strong>Tijdelijk wachtwoord eigenaar:</strong> {{ $page.props.flash.generated_secrets.temporary_password }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <!-- Tenant Settings -->
                    <form @submit.prevent="saveTenant" class="space-y-4 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">Klantconfiguratie</h3>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Bedrijfsnaam</label>
                                <input v-model="tenantForm.name" type="text" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Slug</label>
                                <input v-model="tenantForm.slug" type="text" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Notificatie e-mail</label>
                                <input v-model="tenantForm.notification_email" type="email" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Notificatie telefoon</label>
                                <input v-model="tenantForm.notification_phone" type="text" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Telegram Chat ID</label>
                                <input v-model="tenantForm.telegram_chat_id" type="text" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Meta Ad Account ID</label>
                                <input v-model="tenantForm.meta_ad_account_id" type="text" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">FB Page ID</label>
                                <input v-model="tenantForm.fb_page_id" type="text" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">GA4 Property ID</label>
                                <input v-model="tenantForm.ga4_property_id" type="text" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                        </div>

                        <div class="space-y-3 border-t border-gray-100 pt-4">
                            <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Werkenbij-pagina (/w/{{ tenant.slug }})
                            </h4>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Functietitel</label>
                                    <input v-model="tenantForm.werkenbij_config.job_title" type="text" placeholder="Ervaren Dakwerker" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Hoofdkleur (Hex)</label>
                                    <input v-model="tenantForm.werkenbij_config.primary_color" type="text" placeholder="#1E40AF" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" />
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-gray-700">3 Kwalificatievragen</label>
                                <input
                                    v-for="idx in 3"
                                    :key="idx"
                                    v-model="tenantForm.werkenbij_config.questions[idx - 1]"
                                    type="text"
                                    :placeholder="`Vraag ${idx}...`"
                                    class="block w-full rounded-lg border-gray-300 text-sm"
                                />
                            </div>
                        </div>

                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input v-model="tenantForm.is_active" type="checkbox" class="rounded border-gray-300 text-indigo-600" />
                            Account actief
                        </label>

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                :disabled="tenantForm.processing"
                                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                            >
                                Opslaan
                            </button>
                        </div>
                    </form>

                    <!-- API Integration Snippet + Meta Checklist -->
                    <div class="space-y-6">
                        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                            <h3 class="text-base font-semibold text-gray-900">Website API-integratie</h3>
                            <p class="mt-1 text-xs text-gray-500">
                                Huidige sleutelprefix: <code class="rounded bg-gray-100 px-1.5 py-0.5">{{ tenant.api_key_prefix }}...</code>
                            </p>
                            <pre class="mt-3 overflow-x-auto rounded-lg bg-gray-900 p-3 text-xs text-gray-100">POST {{ apiEndpoint }}
Headers:
  X-API-Key: &lt;klant-api-sleutel&gt;
  Content-Type: application/json
Body:
  {"full_name": "Jan", "phone": "+32...", "gdpr_consent": true}</pre>
                        </div>

                        <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-5 text-xs text-indigo-950">
                            <div class="flex items-center gap-2 text-sm font-semibold">
                                <ShieldCheck class="h-4 w-4 text-indigo-600" />
                                Checklist Meta Ads — Special Ad Category: Employment
                            </div>
                            <ul class="mt-2 list-disc space-y-1 pl-4">
                                <li>Verplicht categorie <strong>Employment</strong> instellen (anders blokkaderisico).</li>
                                <li>Leeftijd (18–65+), geslacht (Alle), postcodes en Lookalikes zijn uitgeschakeld.</li>
                                <li>Minimale straal: <strong>15+ km</strong>. Selectie gebeurt via advertentietekst + 3 vragen op <code>/w/{{ tenant.slug }}</code>.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Campaigns & Manual Daily Stats -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <!-- Add Campaign -->
                    <form @submit.prevent="createCampaign" class="space-y-4 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">Campagnes ({{ campaigns.length }})</h3>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <input v-model="campaignForm.name" type="text" required placeholder="Campagnenaam" class="rounded-lg border-gray-300 text-sm" />
                            <input v-model="campaignForm.meta_campaign_id" type="text" placeholder="Meta Campaign ID (optioneel)" class="rounded-lg border-gray-300 text-sm" />
                            <select v-model="campaignForm.platform" class="rounded-lg border-gray-300 text-sm">
                                <option value="meta">Meta Ads</option>
                                <option value="google_ads">Google Ads</option>
                                <option value="manual">Handmatig</option>
                            </select>
                            <select v-model="campaignForm.type" class="rounded-lg border-gray-300 text-sm">
                                <option value="recruitment">Rekrutering</option>
                                <option value="lead_generation">Klantenwerving</option>
                                <option value="product">Productpromotie</option>
                            </select>
                            <select v-model="campaignForm.status" class="rounded-lg border-gray-300 text-sm">
                                <option value="active">Actief</option>
                                <option value="draft">Concept</option>
                                <option value="paused">Gepauzeerd</option>
                                <option value="closed">Gesloten</option>
                            </select>
                        </div>
                        <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-xs font-semibold text-white hover:bg-gray-800">
                            Campagne toevoegen
                        </button>

                        <ul v-if="campaigns.length > 0" class="divide-y divide-gray-100 pt-2 text-sm">
                            <li v-for="c in campaigns" :key="c.id" class="flex items-center justify-between py-2">
                                <span class="font-medium text-gray-800">{{ c.name }}</span>
                                <span class="text-xs text-gray-500">{{ c.platform }} &middot; {{ c.type }} &middot; {{ c.status }}</span>
                            </li>
                        </ul>
                    </form>

                    <!-- Quick Manual Daily Stats -->
                    <form @submit.prevent="saveDailyStats" class="space-y-4 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">Snelle handmatige statistieken (ad_stats_daily)</h3>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <select v-model="statsForm.campaign_id" required class="rounded-lg border-gray-300 text-sm sm:col-span-2">
                                <option value="" disabled>Selecteer campagne</option>
                                <option v-for="c in campaigns" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                            <div>
                                <label class="block text-xs text-gray-600">Datum</label>
                                <input v-model="statsForm.date" type="date" required class="mt-1 w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600">Uitgaven (EUR)</label>
                                <input v-model="statsForm.spend_eur" type="number" step="0.01" min="0" required placeholder="35.50" class="mt-1 w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600">Weergaven</label>
                                <input v-model.number="statsForm.impressions" type="number" min="0" required class="mt-1 w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600">Klikken</label>
                                <input v-model.number="statsForm.clicks" type="number" min="0" required class="mt-1 w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs text-gray-600">Leads (Meta)</label>
                                <input v-model.number="statsForm.leads" type="number" min="0" required class="mt-1 w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                        </div>
                        <button type="submit" :disabled="campaigns.length === 0" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 disabled:opacity-50">
                            Dagstatistiek opslaan
                        </button>
                    </form>
                </div>

                <!-- Agency Updates ("Wat wij deze week voor jou deden") -->
                <form @submit.prevent="publishAgencyUpdate" class="space-y-4 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h3 class="text-base font-semibold text-gray-900">Nieuwe update in Dagboek (NL)</h3>
                    <input v-model="updateForm.title" type="text" required placeholder="Titel (bijv. Nieuwe advertentie voor dakwerkers gelanceerd)" class="w-full rounded-lg border-gray-300 text-sm" />
                    <textarea v-model="updateForm.description" rows="2" required placeholder="Korte toelichting voor de klant..." class="w-full rounded-lg border-gray-300 text-sm" />
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                        Update publiceren
                    </button>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>