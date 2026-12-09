<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { AlertTriangle, CheckSquare, ClipboardCopy, ExternalLink, KeyRound, Layers, RefreshCw, ShieldCheck } from '@lucide/vue';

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
    blueprints: {
        type: Array,
        default: () => [],
    },
    campaignPacks: {
        type: Array,
        default: () => [],
    },
    tasks: {
        type: Array,
        default: () => [],
    },
    assets: {
        type: Array,
        default: () => [],
    },
    contractors: {
        type: Array,
        default: () => [],
    },
    taskStatuses: {
        type: Array,
        default: () => [],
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

const blueprintForm = useForm({
    niche_blueprint_id: props.tenant.niche_blueprint_id ?? (props.blueprints[0]?.id ?? ''),
    city: props.tenant.custom_values?.city ?? 'Roeselare',
    radius_km: Number(props.tenant.custom_values?.radius_km ?? 20),
    job_title: props.tenant.werkenbij_config?.job_title ?? '',
});

const assetForm = useForm({
    type: 'photo_raw',
    label: '',
    external_url: '',
});

const dbrForm = useForm({
    file: null,
    gdpr_legal_basis_confirmed: false,
});

function submitDbrImport() {
    if (!dbrForm.file) {
        return;
    }

    dbrForm.post(route('admin.tenants.dbr-import', props.tenant.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => dbrForm.reset(),
    });
}

function applyBlueprint() {
    blueprintForm.post(route('admin.tenants.apply-blueprint', props.tenant.id), { preserveScroll: true });
}

function addAsset() {
    assetForm.post(route('admin.tenants.assets.store', props.tenant.id), {
        preserveScroll: true,
        onSuccess: () => assetForm.reset('label', 'external_url'),
    });
}

function updateTaskAssignment(taskId, assignedToUserId, status) {
    router.patch(
        route('admin.tenants.tasks.update', { tenant: props.tenant.id, task: taskId }),
        {
            assigned_to_user_id: assignedToUserId || null,
            status,
        },
        { preserveScroll: true },
    );
}

function copyText(text) {
    navigator.clipboard?.writeText(text);
}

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
                    <!-- 1-Click Blueprint Snapshot -->
                    <form @submit.prevent="applyBlueprint" class="space-y-4 rounded-xl border border-indigo-100 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="flex items-center gap-2 text-base font-semibold text-gray-900">
                                <Layers class="h-4 w-4 text-indigo-600" />
                                1-Klik Niche Blueprint ({{ tenant.market_code }})
                            </h3>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <select v-model="blueprintForm.niche_blueprint_id" required class="rounded-lg border-gray-300 text-sm sm:col-span-2">
                                <option value="" disabled>Selecteer branche-blueprint</option>
                                <option v-for="bp in blueprints" :key="bp.id" :value="bp.id">
                                    [{{ bp.market_code }}] {{ bp.name }}
                                </option>
                            </select>
                            <input v-model="blueprintForm.city" type="text" required placeholder="Stad / Regio" class="rounded-lg border-gray-300 text-sm" />
                            <input v-model.number="blueprintForm.radius_km" type="number" min="10" max="150" placeholder="Straal (km)" class="rounded-lg border-gray-300 text-sm" />
                        </div>
                        <button type="submit" :disabled="blueprintForm.processing" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                            Blueprint toepassen (&lt;5s setup)
                        </button>
                    </form>

                    <!-- Client Assets Vault -->
                    <form @submit.prevent="addAsset" class="space-y-4 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">Bestanden &amp; Media ({{ assets.length }})</h3>
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                            <select v-model="assetForm.type" class="rounded-lg border-gray-300 text-xs">
                                <option value="photo_raw">Werffoto’s</option>
                                <option value="video_raw">Video’s</option>
                                <option value="logo">Logo</option>
                                <option value="drive_link">Google Drive map</option>
                            </select>
                            <input v-model="assetForm.label" type="text" required placeholder="Label (bijv. Foto’s werf)" class="rounded-lg border-gray-300 text-xs" />
                            <input v-model="assetForm.external_url" type="url" required placeholder="https://drive.google.com/..." class="rounded-lg border-gray-300 text-xs" />
                        </div>
                        <button type="submit" class="rounded-lg bg-gray-900 px-3 py-1.5 text-xs font-semibold text-white">
                            Asset toevoegen
                        </button>
                        <ul v-if="assets.length > 0" class="space-y-1 text-xs">
                            <li v-for="a in assets" :key="a.id" class="flex items-center justify-between">
                                <a :href="a.external_url" target="_blank" class="text-indigo-600 underline">{{ a.label }} ({{ a.type }})</a>
                            </li>
                        </ul>
                    </form>
                </div>

                <!-- Fulfillment Tasks Queue -->
                <div v-if="tasks.length > 0" class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h3 class="mb-4 flex items-center gap-2 text-base font-semibold text-gray-900">
                        <CheckSquare class="h-4 w-4 text-emerald-600" />
                        Fulfillment Checklist ({{ tasks.length }} stappen)
                    </h3>
                    <div class="divide-y divide-gray-100">
                        <div v-for="task in tasks" :key="task.id" class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ task.sort_order }}. {{ task.title }}</p>
                                <p class="text-xs text-gray-500">{{ task.instructions }}</p>
                                <a v-if="task.deliverable_url" :href="task.deliverable_url" target="_blank" class="text-xs font-medium text-indigo-600 underline">
                                    Oplevering bekijken &rarr;
                                </a>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <select
                                    :value="task.assigned_to_user_id ?? ''"
                                    @change="updateTaskAssignment(task.id, $event.target.value ? Number($event.target.value) : null, task.status)"
                                    class="rounded-lg border-gray-300 text-xs"
                                >
                                    <option value="">Niet toegewezen</option>
                                    <option v-for="c in contractors" :key="c.id" :value="c.id">
                                        {{ c.name }} ({{ c.contractor_specialty ?? c.role }})
                                    </option>
                                </select>
                                <select
                                    :value="task.status"
                                    @change="updateTaskAssignment(task.id, task.assigned_to_user_id, $event.target.value)"
                                    class="rounded-lg border-gray-300 text-xs"
                                >
                                    <option v-for="s in taskStatuses" :key="s.value" :value="s.value">{{ s.label }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Generated Campaign Pack (1-Click Copy) -->
                <div v-if="campaignPacks.length > 0" class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h3 class="mb-3 text-base font-semibold text-gray-900">Gegenereerd Advertentiepakket (1-Klik Kopiëren)</h3>
                    <div v-if="campaignPacks[0].compliance_warnings?.length" class="mb-4 rounded-lg bg-amber-50 p-3 text-xs text-amber-900">
                        <strong>Compliance Waarschuwingen:</strong>
                        <ul class="mt-1 list-disc pl-4">
                            <li v-for="(w, i) in campaignPacks[0].compliance_warnings" :key="i">{{ w }}</li>
                        </ul>
                    </div>
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <div class="space-y-2 rounded-lg bg-gray-50 p-4 text-xs">
                            <p class="font-semibold text-gray-800">Meta Primary Texts (Employment):</p>
                            <div v-for="(txt, idx) in campaignPacks[0].meta_ad_copy?.primary_texts ?? []" :key="idx" class="flex items-start justify-between gap-2 rounded bg-white p-2 ring-1 ring-gray-200">
                                <p class="whitespace-pre-line text-gray-700">{{ txt }}</p>
                                <button type="button" @click="copyText(txt)" class="shrink-0 rounded bg-gray-100 p-1 hover:bg-gray-200">
                                    <ClipboardCopy class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </div>
                        <div class="space-y-2 rounded-lg bg-gray-50 p-4 text-xs">
                            <p class="font-semibold text-gray-800">Google RSA Headlines &amp; Creative Brief:</p>
                            <div class="flex flex-wrap gap-1.5">
                                <span v-for="(h, idx) in campaignPacks[0].google_ad_copy?.headlines ?? []" :key="idx" class="rounded bg-white px-2 py-1 ring-1 ring-gray-200">{{ h }}</span>
                            </div>
                            <p class="pt-2 text-gray-700">
                                <strong>Brief:</strong> {{ campaignPacks[0].creative_brief?.visual_direction }}
                            </p>
                        </div>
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

                <!-- Day-1 Quick Win: Database Reactivation (DBR) -->
                <form @submit.prevent="submitDbrImport" class="space-y-4 rounded-xl border border-emerald-100 bg-white p-6 shadow-sm">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Day-1 Quick Win: Oude kandidaten heractiveren (CSV)</h3>
                        <p class="text-xs text-gray-500">
                            CSV-formaat: <code>full_name,email</code> (max. 200 rijen). Stuur een directe uitnodiging naar /w/{{ tenant.slug }} zonder de CRM-statistieken te vervuilen.
                        </p>
                    </div>
                    <input
                        type="file"
                        accept=".csv,.txt"
                        @change="dbrForm.file = $event.target.files?.[0] ?? null"
                        class="block w-full text-xs text-gray-600"
                    />
                    <label class="flex items-start gap-2 text-xs text-gray-700">
                        <input v-model="dbrForm.gdpr_legal_basis_confirmed" type="checkbox" class="mt-0.5 rounded border-gray-300 text-emerald-600" />
                        <span>Ik bevestig dat deze kandidaten rechtsgeldige toestemming gaven voor hernieuwd contact (AVG/GDPR).</span>
                    </label>
                    <p v-if="dbrForm.errors.gdpr_legal_basis_confirmed" class="text-xs text-rose-600">
                        {{ dbrForm.errors.gdpr_legal_basis_confirmed }}
                    </p>
                    <button type="submit" :disabled="dbrForm.processing || !dbrForm.file" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 disabled:opacity-50">
                        {{ dbrForm.processing ? 'Bezig met inplannen...' : 'Heractivatie inplannen' }}
                    </button>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>