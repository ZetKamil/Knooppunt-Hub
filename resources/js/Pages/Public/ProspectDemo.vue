<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { BellRing, Calculator, CheckCircle2, Phone, Smartphone } from '@lucide/vue';

const props = defineProps({
    pitchToken: {
        type: String,
        required: true,
    },
    demo: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const activeTab = ref('funnel'); // 'funnel' | 'calculator'

const werkenbij = computed(() => props.demo.werkenbij ?? {});
const primaryColor = computed(() => werkenbij.value.primary_color ?? '#1E40AF');
const questions = computed(() => werkenbij.value.questions ?? []);
const chips = computed(() => werkenbij.value.chips ?? []);
const benefits = computed(() => werkenbij.value.benefits ?? []);

const answers = ref(questions.value.map(() => ''));

const form = useForm({
    full_name: '',
    phone: '',
});

const simulated = computed(() => page.props.flash?.demo_simulated ?? null);

function selectChip(idx, label) {
    answers.value[idx] = label;
}

function submitSimulation() {
    form.post(route('demo.simulate', props.pitchToken), {
        preserveScroll: true,
    });
}

// Interim Savings Calculator (Belgia PC 124 / PC 140.03)
const openPositions = ref(2);
const hourlyWageEur = ref(Number(((props.demo.hourly_wage_cents ?? 1950) / 100).toFixed(2)));
const interimMultiplier = ref(Number(((props.demo.interim_coeff_bps ?? 210) / 100).toFixed(2)));
const monthsOpen = ref(6);

const DIRECT_EMPLOYER_MULTIPLIER = 1.70;
const HOURS_PER_MONTH = 160;
const KNOOPPUNT_SETUP_FEE = 750;
const KNOOPPUNT_MONTHLY_FEE = 950;
const MONTHLY_MEDIA_BUDGET = 500;
const CAMPAIGN_MONTHS_PER_POSITION = 2;

const monthlyExtraInterimCost = computed(() => {
    const diffPerHour = Math.max(0, interimMultiplier.value - DIRECT_EMPLOYER_MULTIPLIER) * hourlyWageEur.value;

    return Math.round(diffPerHour * HOURS_PER_MONTH * openPositions.value);
});

const knooppuntCampaignCost = computed(
    () =>
        KNOOPPUNT_SETUP_FEE +
        openPositions.value * CAMPAIGN_MONTHS_PER_POSITION * (KNOOPPUNT_MONTHLY_FEE + MONTHLY_MEDIA_BUDGET),
);

const totalPeriodSaving = computed(() =>
    Math.max(0, monthlyExtraInterimCost.value * monthsOpen.value - knooppuntCampaignCost.value),
);

const paybackWeeks = computed(() => {
    if (monthlyExtraInterimCost.value <= 0) {
        return '—';
    }

    const totalMonthlyAndSetup = KNOOPPUNT_SETUP_FEE + KNOOPPUNT_MONTHLY_FEE + MONTHLY_MEDIA_BUDGET;
    const weeks = (totalMonthlyAndSetup / monthlyExtraInterimCost.value) * 4.3;

    return weeks < 1 ? '< 1 week' : `${weeks.toFixed(1)} weken`;
});

function formatEuro(amount) {
    return new Intl.NumberFormat('nl-BE', {
        style: 'currency',
        currency: 'EUR',
        maximumFractionDigits: 0,
    }).format(amount);
}
</script>

<template>
    <div class="min-h-screen bg-slate-900 px-4 py-8 text-slate-100">
        <Head :title="`Live Demo — ${demo.company_name}`" />

        <div class="mx-auto max-w-4xl space-y-6">
            <!-- Header -->
            <div class="flex flex-col gap-4 rounded-2xl bg-slate-800/80 p-6 ring-1 ring-white/10 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-full bg-indigo-500/20 px-2.5 py-0.5 text-xs font-semibold text-indigo-300">
                        Gepersonaliseerde Knooppunt Demo (Sandbox)
                    </span>
                    <h1 class="mt-2 text-2xl font-bold text-white">{{ demo.company_name }}</h1>
                    <p class="text-sm text-slate-400">
                        {{ demo.blueprint_name }} &middot; Regio {{ demo.city }}
                    </p>
                </div>

                <div class="inline-flex rounded-xl bg-slate-900 p-1">
                    <button
                        type="button"
                        @click="activeTab = 'funnel'"
                        :class="[
                            'inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-xs font-semibold transition',
                            activeTab === 'funnel' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-white',
                        ]"
                    >
                        <Smartphone class="h-4 w-4" />
                        Mobiele Funnel &amp; Alarm
                    </button>
                    <button
                        type="button"
                        @click="activeTab = 'calculator'"
                        :class="[
                            'inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-xs font-semibold transition',
                            activeTab === 'calculator' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white',
                        ]"
                    >
                        <Calculator class="h-4 w-4" />
                        Interim Besparingscalculator
                    </button>
                </div>
            </div>

            <!-- TAB 1: Live Mobile Funnel + 3-seconden sms-simulator -->
            <div v-if="activeTab === 'funnel'" class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Phone Frame -->
                <div class="mx-auto w-full max-w-md rounded-3xl bg-white p-6 text-slate-900 shadow-2xl ring-8 ring-slate-800">
                    <div class="border-b border-slate-100 pb-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            Solliciteren zonder CV (45 sec)
                        </p>
                        <h2 class="mt-1 text-xl font-bold text-slate-900">
                            {{ werkenbij.headline ?? werkenbij.job_title }}
                        </h2>
                        <p class="mt-1 text-xs text-slate-600">
                            {{ werkenbij.subheadline }}
                        </p>
                    </div>

                    <ul v-if="benefits.length > 0" class="my-4 space-y-1.5 rounded-xl bg-slate-50 p-3 text-xs text-slate-700">
                        <li v-for="(b, idx) in benefits" :key="idx" class="flex items-start gap-2">
                            <CheckCircle2 class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" />
                            <span>{{ b }}</span>
                        </li>
                    </ul>

                    <form @submit.prevent="submitSimulation" class="space-y-4">
                        <div v-for="(q, idx) in questions" :key="idx" class="space-y-1.5">
                            <label class="block text-xs font-semibold text-slate-800">{{ q }}</label>
                            <div v-if="chips[idx]?.length" class="flex flex-wrap gap-1.5">
                                <button
                                    v-for="chip in chips[idx]"
                                    :key="chip"
                                    type="button"
                                    @click="selectChip(idx, chip)"
                                    :class="[
                                        'rounded-lg border px-2.5 py-1 text-xs font-medium transition',
                                        answers[idx] === chip
                                            ? 'border-indigo-600 bg-indigo-50 text-indigo-700'
                                            : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50',
                                    ]"
                                >
                                    {{ chip }}
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-2.5 pt-2">
                            <input
                                v-model="form.full_name"
                                type="text"
                                required
                                placeholder="Testnaam (bijv. uw eigen naam)"
                                class="w-full rounded-lg border-slate-300 text-sm"
                            />
                            <input
                                v-model="form.phone"
                                type="tel"
                                required
                                placeholder="Test GSM (+32...)"
                                class="w-full rounded-lg border-slate-300 text-sm"
                            />
                        </div>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            :style="{ backgroundColor: primaryColor }"
                            class="w-full rounded-xl px-4 py-3 text-sm font-semibold text-white shadow hover:opacity-95"
                        >
                            Test 3-seconden alarm (Sandbox)
                        </button>
                    </form>
                </div>

                <!-- Right column: Simulated Phone Alert -->
                <div class="flex flex-col justify-center space-y-4">
                    <div class="rounded-2xl bg-slate-800 p-6 ring-1 ring-white/10">
                        <div class="flex items-center gap-2 text-sm font-semibold text-emerald-400">
                            <BellRing class="h-5 w-5" />
                            Wat er binnen 3 seconden op uw GSM gebeurt:
                        </div>
                        <p class="mt-2 text-xs text-slate-400">
                            Vul links een testnaam en nummer in en klik op de knop. In productie ontvangt de zaakvoerder direct dit Telegram/SMS-bericht met 1-klik <strong>Bel nu</strong>:
                        </p>

                        <div
                            v-if="simulated"
                            class="mt-4 rounded-xl border border-emerald-500/40 bg-emerald-950/60 p-4 text-sm text-emerald-100"
                        >
                            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-400">
                                Nieuwe directe sms-melding ({{ simulated.triggered_at }})
                            </p>
                            <p class="mt-2 font-bold text-white">{{ simulated.full_name }}</p>
                            <p class="text-xs text-emerald-200">
                                Functie: {{ werkenbij.job_title }} &middot; {{ demo.company_name }}
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <a
                                    :href="`tel:${simulated.phone}`"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-500 px-3 py-1.5 text-xs font-bold text-slate-950"
                                >
                                    <Phone class="h-3.5 w-3.5" />
                                    Bel nu ({{ simulated.phone }})
                                </a>
                                <span class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs text-slate-300">
                                    Open persoonlijke link (zonder wachtwoord)
                                </span>
                            </div>
                        </div>

                        <div v-else class="mt-4 rounded-xl border border-dashed border-slate-700 p-4 text-xs text-slate-400">
                            Nog geen simulatie verstuurd. Klik links op <strong>Test 3-seconden alarm</strong> om de live melding te bekijken.
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: Interim Cost Calculator -->
            <div v-else class="grid grid-cols-1 gap-6 rounded-2xl bg-slate-800 p-6 ring-1 ring-white/10 lg:grid-cols-2">
                <div class="space-y-5">
                    <h2 class="text-lg font-bold text-white">Wat kost wachten via Interim u vandaag?</h2>

                    <div>
                        <div class="flex justify-between text-xs font-medium">
                            <span>Aantal openstaande vacatures</span>
                            <span class="text-emerald-400">{{ openPositions }} personen</span>
                        </div>
                        <input v-model.number="openPositions" type="range" min="1" max="5" class="mt-2 w-full accent-emerald-500" />
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-medium">
                            <span>Bruto uurloon (€/uur)</span>
                            <span class="text-emerald-400">€ {{ hourlyWageEur.toFixed(2) }}/u</span>
                        </div>
                        <input v-model.number="hourlyWageEur" type="range" min="15" max="26" step="0.5" class="mt-2 w-full accent-emerald-500" />
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-medium">
                            <span>Interim-coëfficiënt (vs. 1.70× eigen loonkost)</span>
                            <span class="text-rose-400">{{ interimMultiplier.toFixed(2) }}×</span>
                        </div>
                        <input v-model.number="interimMultiplier" type="range" min="1.75" max="2.35" step="0.05" class="mt-2 w-full accent-emerald-500" />
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-medium">
                            <span>Duur van de bezetting</span>
                            <span class="text-emerald-400">{{ monthsOpen }} maanden</span>
                        </div>
                        <input v-model.number="monthsOpen" type="range" min="1" max="12" class="mt-2 w-full accent-emerald-500" />
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-xl bg-slate-900 p-6 ring-1 ring-white/10">
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Maandelijkse meerkost Interim</p>
                            <p class="mt-1 text-3xl font-extrabold text-rose-400">
                                {{ formatEuro(monthlyExtraInterimCost) }} / maand
                            </p>
                        </div>

                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">
                                Totale besparing over {{ monthsOpen }} maanden (eigen aanwerving)
                            </p>
                            <p class="mt-1 text-3xl font-extrabold text-emerald-400">
                                {{ formatEuro(totalPeriodSaving) }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 rounded-xl bg-emerald-500/10 p-4 text-xs text-emerald-200 ring-1 ring-emerald-500/30">
                        Uw opstart (€ 750) en campagne (€ 950/maand + € 500/maand mediabudget) zijn terugverdiend in <strong>{{ paybackWeeks }}</strong> zodra u rechtstreeks aanwerft zonder interimkantoor.
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
