<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Building2, Plus, Power } from '@lucide/vue';

defineProps({
    tenants: {
        type: Object,
        required: true,
    },
});

const showCreateForm = ref(false);

const form = useForm({
    name: '',
    slug: '',
    owner_name: '',
    owner_email: '',
    notification_phone: '',
    meta_ad_account_id: '',
});

function suggestSlug() {
    if (!form.name) {
        return;
    }

    form.slug = form.name
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

function submitCreate() {
    form.post(route('admin.tenants.store'), {
        onSuccess: () => {
            form.reset();
            showCreateForm.value = false;
        },
    });
}

function toggleActive(tenantId) {
    router.patch(route('admin.tenants.toggle-active', tenantId), {}, { preserveScroll: true });
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Admin — Klanten" />

        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        Klantenbeheer (Super Admin)
                    </h2>
                    <p class="text-sm text-gray-500">
                        Overzicht van alle actieve en gepauzeerde KMO-klanten
                    </p>
                </div>

                <button
                    type="button"
                    @click="showCreateForm = !showCreateForm"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
                >
                    <Plus class="h-4 w-4" />
                    {{ showCreateForm ? 'Sluiten' : 'Nieuwe klant toevoegen' }}
                </button>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- Create Tenant + Owner Form -->
                <form
                    v-if="showCreateForm"
                    @submit.prevent="submitCreate"
                    class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100"
                >
                    <h3 class="mb-4 text-base font-semibold text-gray-900">
                        Nieuwe klant &amp; eigenaarsaccount aanmaken
                    </h3>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-medium text-gray-700">Bedrijfsnaam *</label>
                            <input
                                v-model="form.name"
                                @blur="if (!form.slug) suggestSlug();"
                                type="text"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <p v-if="form.errors.name" class="mt-1 text-xs text-rose-600">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700">Slug (/w/slug) *</label>
                            <input
                                v-model="form.slug"
                                type="text"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <p v-if="form.errors.slug" class="mt-1 text-xs text-rose-600">{{ form.errors.slug }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700">Naam eigenaar *</label>
                            <input
                                v-model="form.owner_name"
                                type="text"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <p v-if="form.errors.owner_name" class="mt-1 text-xs text-rose-600">{{ form.errors.owner_name }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700">E-mail eigenaar (login) *</label>
                            <input
                                v-model="form.owner_email"
                                type="email"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <p v-if="form.errors.owner_email" class="mt-1 text-xs text-rose-600">{{ form.errors.owner_email }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700">Telefoon notificaties</label>
                            <input
                                v-model="form.notification_phone"
                                type="text"
                                placeholder="+32..."
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700">Meta Ad Account ID</label>
                            <input
                                v-model="form.meta_ad_account_id"
                                type="text"
                                placeholder="act_123456789"
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Aanmaken...' : 'Klant &amp; API-sleutel aanmaken' }}
                        </button>
                    </div>
                </form>

                <!-- Tenants Table -->
                <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-100">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Klant</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Actieve campagnes</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Leads (deze maand)</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Acties</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="tenant in tenants.data" :key="tenant.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <Building2 class="h-5 w-5 text-indigo-500" />
                                        <div>
                                            <Link
                                                :href="route('admin.tenants.show', tenant.id)"
                                                class="text-sm font-semibold text-gray-900 hover:text-indigo-600"
                                            >
                                                {{ tenant.name }}
                                            </Link>
                                            <p class="text-xs text-gray-500">/w/{{ tenant.slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        :class="[
                                            'inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                            tenant.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600',
                                        ]"
                                    >
                                        {{ tenant.is_active ? 'Actief' : 'Gepauzeerd' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ tenant.active_campaigns_count }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ tenant.monthly_leads_count }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <div class="inline-flex items-center gap-3">
                                        <button
                                            type="button"
                                            @click="toggleActive(tenant.id)"
                                            class="inline-flex items-center gap-1 text-xs font-medium text-gray-600 hover:text-gray-900"
                                        >
                                            <Power class="h-3.5 w-3.5" />
                                            {{ tenant.is_active ? 'Pauzeren' : 'Activeren' }}
                                        </button>
                                        <Link
                                            :href="route('admin.tenants.show', tenant.id)"
                                            class="font-semibold text-indigo-600 hover:text-indigo-800"
                                        >
                                            Beheren
                                        </Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>