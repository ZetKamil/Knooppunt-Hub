<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    lead: Object,
    statuses: Array,
    quickReplies: Array,
});

// Keep euro input user-friendly in the UI while converting to integer cents before submitting.
const estimatedValueEur = ref((props.lead.estimated_value_cents ?? 0) / 100);

const statusForm = useForm({
    status: props.lead.status,
    estimated_value_cents: props.lead.estimated_value_cents ?? 0,
});

const noteForm = useForm({
    content: '',
});

// Strip non-digit characters because wa.me URLs reject '+' signs and spaces.
const cleanPhoneDigits = computed(() => (props.lead.phone ?? '').replace(/\D/g, ''));

function saveStatusAndRoi() {
    statusForm.estimated_value_cents = Math.round((Number(estimatedValueEur.value) || 0) * 100);
    statusForm.patch(route('leads.update', props.lead.id), { preserveScroll: true });
}

function submitNote() {
    noteForm.post(route('leads.notes.store', props.lead.id), {
        preserveScroll: true,
        onSuccess: () => noteForm.reset(),
    });
}

function buildMessage(template) {
    return template.message.replace('{name}', props.lead.full_name.split(' ')[0]);
}

function triggerQuickReply(template, channel) {
    const text = buildMessage(template);

    // Log the outreach in lead_activities (and advance New -> Contacted) before launching the app.
    router.post(
        route('leads.quick-reply', props.lead.id),
        { channel, label: template.label },
        { preserveScroll: true },
    );

    if (channel === 'whatsapp') {
        window.open(`https://wa.me/${cleanPhoneDigits.value}?text=${encodeURIComponent(text)}`, '_blank');
    } else if (channel === 'sms') {
        window.location.href = `sms:${props.lead.phone}?body=${encodeURIComponent(text)}`;
    } else if (navigator.clipboard) {
        navigator.clipboard.writeText(text);
    }
}
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="`${lead.full_name} — Fiche`" />

        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">{{ lead.full_name }}</h2>
                <Link :href="route('leads.index')" class="text-sm font-medium text-blue-700 hover:underline">
                    ← Terug naar overzicht
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
                <!-- Left column: contact details, GDPR retention badge & status/ROI controls -->
                <div class="space-y-6">
                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-xs uppercase text-gray-500">{{ lead.campaign_name ?? lead.source }}</p>
                                <h3 class="text-lg font-bold text-gray-900">{{ lead.full_name }}</h3>
                                <p v-if="lead.email" class="text-sm text-gray-600">{{ lead.email }}</p>
                            </div>
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                {{ lead.status_label }}
                            </span>
                        </div>

                        <a
                            :href="`tel:${lead.phone}`"
                            class="mt-4 flex w-full items-center justify-center rounded-xl bg-emerald-600 px-4 py-3 text-base font-bold text-white shadow hover:bg-emerald-700"
                        >
                            📞 Bel nu ({{ lead.phone }})
                        </a>

                        <!-- Belgian GBA/AVG retention & opt-in transparency -->
                        <div class="mt-4 flex flex-wrap gap-2 text-xs">
                            <span class="rounded-md bg-slate-100 px-2.5 py-1 text-slate-700">
                                {{ lead.gdpr_talent_pool_consent ? 'Wervingsreserve (6–12 mnd)' : 'Standaard retentie (30d na afwijzing)' }}
                                <template v-if="lead.expires_at"> · Vervalt {{ lead.expires_at }}</template>
                            </span>
                            <span
                                class="rounded-md px-2.5 py-1"
                                :class="lead.whatsapp_opt_in ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                            >
                                {{ lead.whatsapp_opt_in ? 'WhatsApp opt-in: Ja' : 'WhatsApp opt-in: Nee' }}
                            </span>
                        </div>

                        <!-- Qualification answers -->
                        <div v-if="Object.keys(lead.extra_data).length" class="mt-5 space-y-2 rounded-lg bg-slate-50 p-4 text-sm">
                            <p class="font-semibold text-gray-700">Antwoorden uit formulier:</p>
                            <div v-for="(val, key) in lead.extra_data" :key="key" class="text-gray-700">
                                <span class="font-medium">{{ key }}:</span> {{ val }}
                            </div>
                        </div>
                    </div>

                    <!-- Status & ROI Tracker form -->
                    <form @submit.prevent="saveStatusAndRoi" class="space-y-4 rounded-xl bg-white p-6 shadow-sm">
                        <h4 class="font-semibold text-gray-900">Status &amp; ROI-waarde</h4>

                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Status</label>
                            <select v-model="statusForm.status" class="w-full rounded-lg border-gray-300 text-sm">
                                <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Geschatte waarde / besparing (EUR)</label>
                            <input v-model="estimatedValueEur" type="number" min="0" step="1" class="w-full rounded-lg border-gray-300 text-sm" />
                        </div>

                        <button
                            type="submit"
                            :disabled="statusForm.processing"
                            class="w-full rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800"
                        >
                            Opslaan
                        </button>
                    </form>
                </div>

                <!-- Right column: 1-Tap Quick Replies, manual notes & timeline -->
                <div class="space-y-6">
                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <h4 class="mb-3 font-semibold text-gray-900">1-Tap Quick Replies</h4>
                        <div class="space-y-2.5">
                            <div v-for="tpl in quickReplies" :key="tpl.key" class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-gray-200 p-3">
                                <span class="text-sm font-medium text-gray-800">{{ tpl.label }}</span>
                                <div class="flex gap-1.5">
                                    <button
                                        v-if="lead.whatsapp_opt_in"
                                        type="button"
                                        @click="triggerQuickReply(tpl, 'whatsapp')"
                                        class="rounded-md bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-700"
                                    >
                                        WhatsApp
                                    </button>
                                    <button
                                        type="button"
                                        @click="triggerQuickReply(tpl, 'sms')"
                                        class="rounded-md bg-blue-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-blue-700"
                                    >
                                        SMS
                                    </button>
                                    <button
                                        type="button"
                                        @click="triggerQuickReply(tpl, 'copy')"
                                        class="rounded-md border border-gray-300 px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                    >
                                        Kopieer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <h4 class="mb-3 font-semibold text-gray-900">Notitie &amp; Tijdlijn</h4>
                        <form @submit.prevent="submitNote" class="mb-5 space-y-2">
                            <textarea
                                v-model="noteForm.content"
                                rows="2"
                                required
                                placeholder="Schrijf een korte notitie..."
                                class="w-full rounded-lg border-gray-300 text-sm"
                            />
                            <button
                                type="submit"
                                :disabled="noteForm.processing"
                                class="rounded-lg bg-gray-900 px-4 py-2 text-xs font-semibold text-white hover:bg-gray-800"
                            >
                                Notitie toevoegen
                            </button>
                        </form>

                        <div class="space-y-3 border-t border-gray-100 pt-4 text-sm">
                            <div v-for="act in lead.activities" :key="act.id" class="border-l-2 border-blue-200 pl-3">
                                <p class="text-xs text-gray-500">{{ act.type_label }} · {{ act.author }} · {{ act.created_at }}</p>
                                <p class="text-gray-800">{{ act.content }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>