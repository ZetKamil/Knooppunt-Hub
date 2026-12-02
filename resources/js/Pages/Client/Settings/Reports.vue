<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Mail, Plus, Trash2, CheckCircle2 } from '@lucide/vue';

const props = defineProps({
    schedule: {
        type: Object,
        required: true,
    },
    defaultEmail: {
        type: String,
        default: null,
    },
});

const dayOptions = [
    { key: 'mon', label: 'Ma' },
    { key: 'tue', label: 'Di' },
    { key: 'wed', label: 'Wo' },
    { key: 'thu', label: 'Do' },
    { key: 'fri', label: 'Vr' },
    { key: 'sat', label: 'Za' },
    { key: 'sun', label: 'Zo' },
];

const sectionOptions = [
    {
        key: 'kpis',
        title: 'Advertentiebudget, leads & CPL',
        description: 'Overzicht van de afgelopen 7 dagen qua uitgaven en kost per lead.',
    },
    {
        key: 'urgent_leads',
        title: 'Openstaande nieuwe leads',
        description: 'Aantal kandidaten met status "Nieuw" die nog opgevolgd moeten worden.',
    },
    {
        key: 'agency_updates',
        title: 'Wat wij deze week voor jou deden',
        description: 'De laatste 3 optimalisaties en updates van het Knooppunt-team.',
    },
];

const form = useForm({
    is_enabled: props.schedule.is_enabled,
    days_of_week: [...(props.schedule.days_of_week ?? ['mon'])],
    send_hour: props.schedule.send_hour ?? 8,
    recipients: [...(props.schedule.recipients ?? [])],
    sections: [...(props.schedule.sections ?? ['kpis', 'urgent_leads', 'agency_updates'])],
});

const newEmail = ref('');
const emailInputError = ref('');

function toggleDay(dayKey) {
    const idx = form.days_of_week.indexOf(dayKey);
    if (idx >= 0) {
        if (form.days_of_week.length > 1) {
            form.days_of_week.splice(idx, 1);
        }
    } else {
        form.days_of_week.push(dayKey);
    }
}

function toggleSection(sectionKey) {
    const idx = form.sections.indexOf(sectionKey);
    if (idx >= 0) {
        if (form.sections.length > 1) {
            form.sections.splice(idx, 1);
        }
    } else {
        form.sections.push(sectionKey);
    }
}

function addRecipient() {
    const trimmed = newEmail.value.trim().toLowerCase();
    emailInputError.value = '';

    if (!trimmed || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmed)) {
        emailInputError.value = 'Voer een geldig e-mailadres in.';
        return;
    }

    if (form.recipients.includes(trimmed)) {
        emailInputError.value = 'Dit e-mailadres staat al in de lijst.';
        return;
    }

    if (form.recipients.length >= 10) {
        emailInputError.value = 'Maximaal 10 ontvangers toegestaan.';
        return;
    }

    form.recipients.push(trimmed);
    newEmail.value = '';
}

function removeRecipient(index) {
    if (form.recipients.length > 1) {
        form.recipients.splice(index, 1);
    }
}

function submit() {
    form.patch(route('settings.reports.update'), {
        preserveScroll: true,
    });
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Rapportage-instellingen" />

        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Automatische Rapporten
                </h2>
                <p class="text-sm text-gray-500">
                    Kies op welke dagen, hoe laat en naar wie uw prestatierapporten worden verstuurd.
                </p>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <!-- Success Feedback -->
                    <div
                        v-if="form.recentlySuccessful"
                        class="flex items-center gap-2 rounded-lg bg-emerald-50 p-3 text-sm font-medium text-emerald-800"
                    >
                        <CheckCircle2 class="h-4 w-4 shrink-0" />
                        Uw rapportage-instellingen zijn opgeslagen.
                    </div>

                    <!-- Enable / Disable Toggle -->
                    <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">Automatische verzending</h3>
                            <p class="text-xs text-gray-500">
                                Laatst verzonden: {{ schedule.last_sent_at_human ?? 'Nog niet verzonden' }}
                            </p>
                        </div>
                        <label class="inline-flex cursor-pointer items-center gap-2">
                            <input
                                v-model="form.is_enabled"
                                type="checkbox"
                                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                            />
                            <span class="text-sm font-medium text-gray-700">Actief</span>
                        </label>
                    </div>

                    <!-- Days of Week -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900">Dagen van de week</label>
                        <p class="mb-2 text-xs text-gray-500">Selecteer minstens één dag waarop het rapport verstuurd wordt.</p>
                        <div class="flex flex-wrap gap-2">
                            <button
                                v-for="day in dayOptions"
                                :key="day.key"
                                type="button"
                                @click="toggleDay(day.key)"
                                :class="[
                                    'rounded-lg px-3.5 py-2 text-sm font-medium transition',
                                    form.days_of_week.includes(day.key)
                                        ? 'bg-indigo-600 text-white shadow-sm'
                                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                ]"
                            >
                                {{ day.label }}
                            </button>
                        </div>
                        <p v-if="form.errors.days_of_week" class="mt-1 text-xs text-rose-600">
                            {{ form.errors.days_of_week }}
                        </p>
                    </div>

                    <!-- Hour -->
                    <div>
                        <label for="send_hour" class="block text-sm font-semibold text-gray-900">Verzendingstijd</label>
                        <select
                            id="send_hour"
                            v-model.number="form.send_hour"
                            class="mt-1.5 block w-full max-w-xs rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option v-for="h in 24" :key="h - 1" :value="h - 1">
                                {{ String(h - 1).padStart(2, '0') }}:00
                            </option>
                        </select>
                        <p v-if="form.errors.send_hour" class="mt-1 text-xs text-rose-600">
                            {{ form.errors.send_hour }}
                        </p>
                    </div>

                    <!-- Sections -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900">Inhoud van het rapport</label>
                        <div class="mt-2 space-y-2">
                            <label
                                v-for="sec in sectionOptions"
                                :key="sec.key"
                                class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-3 hover:bg-gray-50"
                            >
                                <input
                                    type="checkbox"
                                    :checked="form.sections.includes(sec.key)"
                                    @change="toggleSection(sec.key)"
                                    class="mt-0.5 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                />
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ sec.title }}</p>
                                    <p class="text-xs text-gray-500">{{ sec.description }}</p>
                                </div>
                            </label>
                        </div>
                        <p v-if="form.errors.sections" class="mt-1 text-xs text-rose-600">
                            {{ form.errors.sections }}
                        </p>
                    </div>

                    <!-- Recipients -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900">Ontvangers (e-mail)</label>
                        <p class="mb-2 text-xs text-gray-500">
                            Voeg extra e-mailadressen toe (bijv. HR of boekhouding).
                        </p>

                        <div class="flex gap-2">
                            <input
                                v-model="newEmail"
                                type="email"
                                placeholder="collega@bedrijf.be"
                                @keydown.enter.prevent="addRecipient"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <button
                                type="button"
                                @click="addRecipient"
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800"
                            >
                                <Plus class="h-4 w-4" />
                                Toevoegen
                            </button>
                        </div>
                        <p v-if="emailInputError" class="mt-1 text-xs text-rose-600">{{ emailInputError }}</p>
                        <p v-if="form.errors.recipients" class="mt-1 text-xs text-rose-600">{{ form.errors.recipients }}</p>

                        <ul class="mt-3 space-y-2">
                            <li
                                v-for="(email, idx) in form.recipients"
                                :key="email"
                                class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2 text-sm"
                            >
                                <span class="flex items-center gap-2 text-gray-800">
                                    <Mail class="h-4 w-4 text-gray-400" />
                                    {{ email }}
                                </span>
                                <button
                                    v-if="form.recipients.length > 1"
                                    type="button"
                                    @click="removeRecipient(idx)"
                                    class="text-gray-400 hover:text-rose-600"
                                    title="Verwijderen"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </li>
                        </ul>
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-end border-t border-gray-100 pt-4">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Opslaan...' : 'Instellingen opslaan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>