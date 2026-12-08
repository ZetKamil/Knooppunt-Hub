<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    tenant: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const step = ref(1);
const step1Error = ref('');
const questions = computed(() => props.tenant.config?.questions ?? []);
const chips = computed(() => props.tenant.config?.chips ?? []);
const benefits = computed(() => props.tenant.config?.benefits ?? []);
const primaryColor = computed(() => props.tenant.config?.primary_color ?? '#1E40AF');

const initialAnswers = {};
questions.value.forEach((q, idx) => {
    initialAnswers[`vraag_${idx + 1}`] = '';
});

const form = useForm({
    full_name: '',
    phone: '',
    email: '',
    extra_data: initialAnswers,
    gdpr_consent: false,
    gdpr_talent_pool_consent: false,
    whatsapp_opt_in: false,
});

const isSubmitted = computed(() => Boolean(page.props.flash?.submitted || form.wasSuccessful));

function nextStep() {
    step1Error.value = '';

    for (let idx = 0; idx < questions.value.length; idx++) {
        const answer = String(form.extra_data[`vraag_${idx + 1}`] ?? '').trim();
        if (answer === '') {
            step1Error.value = 'Gelieve eerst alle korte vragen te beantwoorden.';
            return;
        }
    }

    if (step.value < 2) {
        step.value += 1;
    }
}

function submit() {
    form.post(route('werkenbij.store', props.tenant.slug), {
        preserveScroll: true,
    });
}
</script>

<template>
    <div class="min-h-screen bg-slate-50 px-4 py-8 text-slate-900">
        <Head :title="`Werken bij ${tenant.name}`" />

        <div class="mx-auto max-w-lg rounded-2xl bg-white p-6 shadow-md sm:p-8">
            <div class="mb-6 border-b border-slate-100 pb-4">
                <img
                    v-if="tenant.logo_path"
                    :src="tenant.logo_path"
                    :alt="tenant.name"
                    class="mb-3 h-10 w-auto object-contain"
                />
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Solliciteren zonder CV (60 sec)
                </p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">
                    {{ tenant.config?.headline ?? tenant.config?.job_title ?? 'Nieuwe vacature' }}
                </h1>
                <p class="text-sm text-slate-600">{{ tenant.config?.subheadline ?? tenant.name }}</p>

                <ul v-if="benefits.length > 0" class="mt-3 space-y-1 rounded-xl bg-slate-50 p-3 text-xs text-slate-700">
                    <li v-for="(benefit, idx) in benefits" :key="idx" class="flex items-start gap-2">
                        <span class="font-bold text-emerald-600">✓</span>
                        <span>{{ benefit }}</span>
                    </li>
                </ul>
            </div>

            <div v-if="isSubmitted" class="rounded-xl bg-emerald-50 p-6 text-center text-emerald-900">
                <h2 class="text-xl font-bold">Bedankt voor je sollicitatie!</h2>
                <p class="mt-2 text-sm">
                    We hebben je gegevens goed ontvangen. De zaakvoerder belt je zo snel mogelijk terug.
                </p>
            </div>

            <form v-else @submit.prevent="submit" class="space-y-5">
                <div v-if="step === 1" class="space-y-4">
                    <p class="text-sm font-medium text-slate-700">Stap 1 van 2 — Korte vragen</p>

                    <div v-for="(question, idx) in questions" :key="idx">
                        <label class="mb-1.5 block text-sm font-medium text-slate-800">
                            {{ question }}
                        </label>
                        <div v-if="chips[idx]?.length" class="mb-2 flex flex-wrap gap-1.5">
                            <button
                                v-for="chip in chips[idx]"
                                :key="chip"
                                type="button"
                                @click="form.extra_data[`vraag_${idx + 1}`] = chip"
                                :class="[
                                    'rounded-lg border px-3 py-1.5 text-xs font-medium transition',
                                    form.extra_data[`vraag_${idx + 1}`] === chip
                                        ? 'border-indigo-600 bg-indigo-50 text-indigo-700'
                                        : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50',
                                ]"
                            >
                                {{ chip }}
                            </button>
                        </div>
                        <input
                            v-model="form.extra_data[`vraag_${idx + 1}`]"
                            type="text"
                            required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600"
                            placeholder="Jouw antwoord..."
                        />
                    </div>

                    <p v-if="step1Error" class="text-xs font-medium text-red-600">{{ step1Error }}</p>

                    <button
                        type="button"
                        @click="nextStep"
                        :style="{ backgroundColor: primaryColor }"
                        class="w-full rounded-xl px-4 py-3 text-base font-semibold text-white shadow hover:opacity-95"
                    >
                        Volgende stap →
                    </button>
                </div>

                <div v-else class="space-y-4">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-700">Stap 2 van 2 — Contactgegevens</p>
                        <button type="button" @click="step = 1" class="text-xs font-medium text-blue-700 underline">
                            ← Terug
                        </button>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-800">Voor- en achternaam *</label>
                        <input v-model="form.full_name" type="text" required class="w-full rounded-lg border-slate-300 text-sm" />
                        <p v-if="form.errors.full_name" class="mt-1 text-xs text-red-600">{{ form.errors.full_name }}</p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-800">GSM-nummer *</label>
                        <input v-model="form.phone" type="tel" required placeholder="+32 4..." class="w-full rounded-lg border-slate-300 text-sm" />
                        <p v-if="form.errors.phone" class="mt-1 text-xs text-red-600">{{ form.errors.phone }}</p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-800">E-mailadres (optioneel)</label>
                        <input v-model="form.email" type="email" class="w-full rounded-lg border-slate-300 text-sm" />
                        <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
                    </div>

                    <div class="space-y-2.5 rounded-xl bg-slate-50 p-3.5 text-xs text-slate-700">
                        <label class="flex items-start gap-2">
                            <input v-model="form.gdpr_consent" type="checkbox" class="mt-0.5 rounded border-slate-300" />
                            <span>Ik ga akkoord dat {{ tenant.name }} mijn gegevens verwerkt voor deze sollicitatie (GDPR/AVG). *</span>
                        </label>
                        <p v-if="form.errors.gdpr_consent" class="text-xs text-red-600">{{ form.errors.gdpr_consent }}</p>

                        <label class="flex items-start gap-2">
                            <input v-model="form.gdpr_talent_pool_consent" type="checkbox" class="mt-0.5 rounded border-slate-300" />
                            <span>Bewaar mijn gegevens maximaal 6 maanden in de wervingsreserve (optioneel).</span>
                        </label>

                        <label class="flex items-start gap-2">
                            <input v-model="form.whatsapp_opt_in" type="checkbox" class="mt-0.5 rounded border-slate-300" />
                            <span>Stuur mij gerust een bericht via WhatsApp (optioneel).</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        :style="{ backgroundColor: primaryColor }"
                        class="w-full rounded-xl px-4 py-3 text-base font-semibold text-white shadow hover:opacity-95 disabled:opacity-60"
                    >
                        {{ form.processing ? 'Bezig met verzenden...' : 'Sollicitatie verzenden' }}
                    </button>

                                        <p class="pt-1 text-center text-[11px] text-slate-400">
                        <a :href="route('privacy')" target="_blank" class="underline hover:text-slate-600">Privacybeleid</a>
                        &middot;
                        <a :href="route('data-deletion')" target="_blank" class="underline hover:text-slate-600">Gegevensverwijdering</a>
                    </p>
                    
                </div>
            </form>
        </div>
    </div>
</template>