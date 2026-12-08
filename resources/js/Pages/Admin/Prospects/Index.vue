<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { reactive, ref, watch } from 'vue';
import { Download, Phone, Plus, Upload, UserCheck } from '@lucide/vue';

const props = defineProps({
    prospects: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        required: true,
    },
    statuses: {
        type: Array,
        required: true,
    },
});

const showAddForm = ref(false);
const search = ref(props.filters.search ?? '');
const city = ref(props.filters.city ?? '');
const industry = ref(props.filters.industry ?? '');
const statusFilter = ref(props.filters.status ?? '');
const dueOnly = ref(props.filters.follow_up === 'due');

function applyFilters() {
    router.get(
        route('admin.prospects.index'),
        {
            search: search.value || undefined,
            city: city.value || undefined,
            industry: industry.value || undefined,
            status: statusFilter.value || undefined,
            follow_up: dueOnly.value ? 'due' : undefined,
        },
        { preserveState: true, replace: true },
    );
}

let filterTimer = null;
watch([search, city, industry], () => {
    clearTimeout(filterTimer);
    filterTimer = setTimeout(applyFilters, 300);
});
watch([statusFilter, dueOnly], applyFilters);

const createForm = useForm({
    company_name: '',
    industry: '',
    city: '',
    owner_name: '',
    phone: '',
    email: '',
    vdab_vacancy_url: '',
    next_follow_up_at: '',
    notes: '',
});

const csvForm = useForm({
    file: null,
});

// Track inline quick-edit drafts per prospect ID without mutating prop objects directly.
const drafts = reactive(
    Object.fromEntries(
        (props.prospects.data ?? []).map((p) => [
            p.id,
            {
                status: p.status,
                next_follow_up_at: p.next_follow_up_at ? String(p.next_follow_up_at).slice(0, 10) : '',
                notes: p.notes ?? '',
            },
        ]),
    ),
);

function submitCreate() {
    createForm.post(route('admin.prospects.store'), {
        onSuccess: () => {
            createForm.reset();
            showAddForm.value = false;
        },
    });
}

function submitImport(event) {
    const file = event.target.files?.[0];
    if (!file) {
        return;
    }

    csvForm.file = file;
    csvForm.post(route('admin.prospects.import'), {
        forceFormData: true,
        onFinish: () => {
            csvForm.reset();
            event.target.value = '';
        },
    });
}

function saveRow(prospectId) {
    const draft = drafts[prospectId];
    if (!draft) {
        return;
    }

    router.patch(route('admin.prospects.update', prospectId), draft, { preserveScroll: true });
}

function convertProspect(prospect) {
    let ownerEmail = prospect.email;
    if (!ownerEmail) {
        ownerEmail = prompt(`Podaj adres e-mail właściciela dla ${prospect.company_name}:`);
        if (!ownerEmail) {
            return;
        }
    }

    router.post(
        route('admin.prospects.convert', prospect.id),
        { owner_email: ownerEmail },
        { preserveScroll: true },
    );
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Admin — Prospects (VDAB/KBO)" />

        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        Sales CRM — Prospects (VDAB &amp; KBO)
                    </h2>
                    <p class="text-sm text-gray-500">
                        Koude prospectie, opvolging en 1-klik conversie naar betalende klant
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a
                        :href="route('admin.prospects.export')"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        <Download class="h-3.5 w-3.5" />
                        Export CSV
                    </a>

                    <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                        <Upload class="h-3.5 w-3.5" />
                        Import CSV
                        <input type="file" accept=".csv,.txt" class="hidden" @change="submitImport" />
                    </label>

                    <button
                        type="button"
                        @click="showAddForm = !showAddForm"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700"
                    >
                        <Plus class="h-3.5 w-3.5" />
                        Bedrijf toevoegen
                    </button>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div v-if="$page.props.flash?.success" class="rounded-lg bg-emerald-50 p-3 text-sm font-medium text-emerald-800">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.errors?.convert" class="rounded-lg bg-rose-50 p-3 text-sm font-medium text-rose-800">
                    {{ $page.props.errors.convert }}
                </div>

                <!-- Add Prospect Form -->
                <form v-if="showAddForm" @submit.prevent="submitCreate" class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h3 class="mb-4 text-base font-semibold text-gray-900">Nieuw bedrijf toevoegen</h3>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <input v-model="createForm.company_name" type="text" required placeholder="Bedrijfsnaam *" class="rounded-lg border-gray-300 text-sm" />
                        <input v-model="createForm.industry" type="text" placeholder="Sector (bijv. Dakwerker)" class="rounded-lg border-gray-300 text-sm" />
                        <input v-model="createForm.city" type="text" placeholder="Stad (bijv. Roeselare)" class="rounded-lg border-gray-300 text-sm" />
                        <input v-model="createForm.owner_name" type="text" placeholder="Zaakvoerder (KBO)" class="rounded-lg border-gray-300 text-sm" />
                        <input v-model="createForm.phone" type="text" placeholder="Telefoon (+32...)" class="rounded-lg border-gray-300 text-sm" />
                        <input v-model="createForm.email" type="email" placeholder="E-mail" class="rounded-lg border-gray-300 text-sm" />
                        <input v-model="createForm.vdab_vacancy_url" type="url" placeholder="VDAB vacature URL" class="rounded-lg border-gray-300 text-sm" />
                        <input v-model="createForm.next_follow_up_at" type="date" class="rounded-lg border-gray-300 text-sm" />
                        <input v-model="createForm.notes" type="text" placeholder="Notities" class="rounded-lg border-gray-300 text-sm" />
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="submit" :disabled="createForm.processing" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white">
                            Opslaan
                        </button>
                    </div>
                </form>

                <!-- Filters -->
                <div class="grid grid-cols-1 gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-100 sm:grid-cols-5">
                    <input v-model="search" type="text" placeholder="Zoek bedrijf of naam..." class="rounded-lg border-gray-300 text-sm" />
                    <input v-model="city" type="text" placeholder="Stad..." class="rounded-lg border-gray-300 text-sm" />
                    <input v-model="industry" type="text" placeholder="Sector..." class="rounded-lg border-gray-300 text-sm" />
                    <select v-model="statusFilter" class="rounded-lg border-gray-300 text-sm">
                        <option value="">Alle statussen</option>
                        <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
                    </select>
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <input v-model="dueOnly" type="checkbox" class="rounded border-gray-300 text-indigo-600" />
                        Vandaag opbellen
                    </label>
                </div>

                <!-- Prospects List -->
                <div class="space-y-3">
                    <div
                        v-for="prospect in prospects.data"
                        :key="prospect.id"
                        class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-100"
                    >
                        <div class="flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="truncate text-sm font-bold text-gray-900">{{ prospect.company_name }}</span>
                                    <span v-if="prospect.city" class="shrink-0 rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-600">{{ prospect.city }}</span>
                                    <span v-if="prospect.industry" class="shrink-0 rounded bg-indigo-50 px-2 py-0.5 text-xs text-indigo-700">{{ prospect.industry }}</span>
                                </div>
                                <p class="mt-1 truncate text-xs text-gray-500">
                                    Zaakvoerder: {{ prospect.owner_name ?? '—' }} &middot; {{ prospect.email ?? 'geen e-mail' }}
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 xl:shrink-0 xl:flex-nowrap">
                                <a
                                    v-if="prospect.phone"
                                    :href="`tel:${prospect.phone}`"
                                    class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700"
                                >
                                    <Phone class="h-3.5 w-3.5" />
                                    {{ prospect.phone }}
                                </a>

                                <select v-model="drafts[prospect.id].status" class="rounded-lg border-gray-300 text-xs">
                                    <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
                                </select>

                                <input v-model="drafts[prospect.id].next_follow_up_at" type="date" class="rounded-lg border-gray-300 text-xs" />

                                <input v-model="drafts[prospect.id].notes" type="text" placeholder="Notitie..." class="w-32 rounded-lg border-gray-300 text-xs xl:w-36" />

                                <button
                                    type="button"
                                    @click="saveRow(prospect.id)"
                                    class="shrink-0 whitespace-nowrap rounded-lg bg-gray-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gray-800"
                                >
                                    Opslaan
                                </button>

                                <button
                                    v-if="prospect.status !== 'converted'"
                                    type="button"
                                    @click="convertProspect(prospect)"
                                    class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700"
                                >
                                    <UserCheck class="h-3.5 w-3.5" />
                                    Converteer naar Klant
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>