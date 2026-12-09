<script setup>
import { computed, ref } from 'vue';
import { CALCULATOR_COPY } from '@/Data/landingCopy';

const selectedSectorId = ref('bouw');
const hourlyWage = ref(CALCULATOR_COPY.sliders.hourlyWage.defaultValue);
const workers = ref(CALCULATOR_COPY.sliders.workers.defaultValue);
const months = ref(CALCULATOR_COPY.sliders.months.defaultValue);

const activeSector = computed(
    () =>
        CALCULATOR_COPY.sectors.find((sector) => sector.id === selectedSectorId.value) ??
        CALCULATOR_COPY.sectors[0],
);

const monthlyGrossPerWorker = computed(
    () => hourlyWage.value * CALCULATOR_COPY.constants.monthlyHoursPerWorker,
);

const totalDirectWageCost = computed(() =>
    Math.round(
        workers.value *
            months.value *
            (monthlyGrossPerWorker.value * CALCULATOR_COPY.constants.directEmployerMultiplier),
    ),
);

const totalInterimCost = computed(() =>
    Math.round(
        workers.value *
            months.value *
            (monthlyGrossPerWorker.value * activeSector.value.interimMultiplier),
    ),
);

const knooppuntCampaignCost = computed(() =>
    Math.round(
        workers.value *
            CALCULATOR_COPY.constants.campaignMonthsPerWorker *
            (CALCULATOR_COPY.constants.monthlyAgencyFeeEur +
                CALCULATOR_COPY.constants.monthlyMetaBudgetEur),
    ),
);

const totalKnooppuntCost = computed(
    () => totalDirectWageCost.value + knooppuntCampaignCost.value,
);

const netSaving = computed(() =>
    Math.max(0, totalInterimCost.value - totalKnooppuntCost.value),
);

const directRatioPercent = computed(() => {
    if (totalInterimCost.value <= 0) {
        return 0;
    }

    return Math.min(100, Math.round((totalKnooppuntCost.value / totalInterimCost.value) * 100));
});

const formatEuro = (value) =>
    new Intl.NumberFormat('nl-BE', {
        style: 'currency',
        currency: 'EUR',
        maximumFractionDigits: 0,
    }).format(value);

const formatRate = (value) =>
    new Intl.NumberFormat('nl-BE', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(value);
</script>

<template>
    <section id="calculator" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6">
            <div class="rounded-3xl border border-[var(--line-hairline)] bg-[#EAE7E0] p-8 lg:p-12">
                <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
                    <!-- Lewa kolumna: przełączniki i suwaki -->
                    <div class="lg:col-span-5">
                        <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#5A5955]">
                            <span class="font-mono text-xs tabular-nums text-[#D9481E]">{{ CALCULATOR_COPY.code }}</span>
                            <span>{{ CALCULATOR_COPY.eyebrow }}</span>
                        </div>

                        <h2 class="mt-4 font-display text-3xl font-medium leading-[1.08] tracking-[-0.03em] text-[#111214] sm:text-4xl">
                            {{ CALCULATOR_COPY.headingLine1 }}
                            <span class="font-serif font-normal italic tracking-[-0.015em] text-[#5A5955]">
                                {{ CALCULATOR_COPY.headingLine2 }}
                            </span>
                        </h2>

                        <p class="mt-4 text-base leading-relaxed text-[#5A5955]">
                            {{ CALCULATOR_COPY.description }}
                        </p>

                        <div class="mt-8">
                            <span class="block text-sm font-medium text-[#111214]">
                                {{ CALCULATOR_COPY.sectorLabel }}
                            </span>
                            <div class="mt-3 flex flex-wrap gap-2.5">
                                <button
                                    v-for="sector in CALCULATOR_COPY.sectors"
                                    :key="sector.id"
                                    type="button"
                                    class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-sm font-medium transition-colors"
                                    :class="
                                        selectedSectorId === sector.id
                                            ? 'bg-[#111214] text-[#F3F1EC]'
                                            : 'border border-[var(--line-hairline)] bg-transparent text-[#5A5955] hover:border-[#111214]/40 hover:text-[#111214]'
                                    "
                                    @click="selectedSectorId = sector.id"
                                >
                                    <span>{{ sector.label }}</span>
                                    <span class="font-mono text-xs tabular-nums opacity-75">
                                        {{ sector.interimMultiplier.toFixed(2) }}x
                                    </span>
                                </button>
                            </div>
                        </div>

                        <div class="mt-8 space-y-6 border-t border-[var(--line-hairline)] pt-6">
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <label for="calc-wage" class="font-medium text-[#111214]">
                                        {{ CALCULATOR_COPY.sliders.hourlyWage.label }}
                                    </label>
                                    <span class="font-mono text-sm font-medium tabular-nums text-[#D9481E]">
                                        {{ formatRate(hourlyWage) }}
                                    </span>
                                </div>
                                <input
                                    id="calc-wage"
                                    v-model.number="hourlyWage"
                                    type="range"
                                    :min="CALCULATOR_COPY.sliders.hourlyWage.min"
                                    :max="CALCULATOR_COPY.sliders.hourlyWage.max"
                                    :step="CALCULATOR_COPY.sliders.hourlyWage.step"
                                    class="editorial-slider mt-3 w-full cursor-pointer"
                                />
                                <div class="mt-1.5 flex justify-between font-mono text-xs tabular-nums text-[#5A5955]">
                                    <span>€ 18,00</span>
                                    <span>€ 25,00</span>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <label for="calc-workers" class="font-medium text-[#111214]">
                                        {{ CALCULATOR_COPY.sliders.workers.label }}
                                    </label>
                                    <span class="font-mono text-sm font-medium tabular-nums text-[#D9481E]">
                                        {{ workers }}
                                    </span>
                                </div>
                                <input
                                    id="calc-workers"
                                    v-model.number="workers"
                                    type="range"
                                    :min="CALCULATOR_COPY.sliders.workers.min"
                                    :max="CALCULATOR_COPY.sliders.workers.max"
                                    :step="CALCULATOR_COPY.sliders.workers.step"
                                    class="editorial-slider mt-3 w-full cursor-pointer"
                                />
                                <div class="mt-1.5 flex justify-between font-mono text-xs tabular-nums text-[#5A5955]">
                                    <span>1</span>
                                    <span>5</span>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <label for="calc-months" class="font-medium text-[#111214]">
                                        {{ CALCULATOR_COPY.sliders.months.label }}
                                    </label>
                                    <span class="font-mono text-sm font-medium tabular-nums text-[#D9481E]">
                                        {{ months }} maanden
                                    </span>
                                </div>
                                <input
                                    id="calc-months"
                                    v-model.number="months"
                                    type="range"
                                    :min="CALCULATOR_COPY.sliders.months.min"
                                    :max="CALCULATOR_COPY.sliders.months.max"
                                    :step="CALCULATOR_COPY.sliders.months.step"
                                    class="editorial-slider mt-3 w-full cursor-pointer"
                                />
                                <div class="mt-1.5 flex justify-between font-mono text-xs tabular-nums text-[#5A5955]">
                                    <span>6 maanden</span>
                                    <span>12 maanden</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Prawa kolumna: monumentalne liczby i pasek porównawczy na liniach 1px -->
                    <div class="flex flex-col justify-between gap-8 border-t border-[var(--line-hairline)] pt-8 lg:col-span-7 lg:border-l lg:border-t-0 lg:pl-12 lg:pt-0">
                        <div>
                            <p class="text-sm font-medium text-[#5A5955]">
                                {{ CALCULATOR_COPY.results.netSavingLabel }}
                                (<span class="font-mono text-xs tabular-nums text-[#111214]">{{ months }}</span> maanden ·
                                <span class="font-mono text-xs tabular-nums text-[#111214]">{{ workers }}</span> functies)
                            </p>
                            <p class="mt-2 font-mono text-5xl font-medium tracking-tight tabular-nums text-[#111214] lg:text-6xl">
                                {{ formatEuro(netSaving) }}
                            </p>
                        </div>

                        <div class="grid divide-y divide-[var(--line-hairline)] border-y border-[var(--line-hairline)] sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                            <div class="py-6 sm:pr-6">
                                <p class="text-sm font-medium text-[#5A5955]">
                                    {{ CALCULATOR_COPY.results.interimColumnTitle }}
                                </p>
                                <p class="mt-1.5 font-mono text-2xl font-medium tabular-nums text-[#111214] sm:text-3xl">
                                    {{ formatEuro(totalInterimCost) }}
                                </p>
                                <p class="mt-1 text-sm text-[#5A5955]">
                                    coëff. <span class="font-mono text-xs tabular-nums">{{ activeSector.interimMultiplier.toFixed(2) }}x</span>
                                </p>
                            </div>

                            <div class="py-6 sm:pl-6">
                                <p class="text-sm font-medium text-[#D9481E]">
                                    {{ CALCULATOR_COPY.results.knooppuntColumnTitle }}
                                </p>
                                <p class="mt-1.5 font-mono text-2xl font-medium tabular-nums text-[#111214] sm:text-3xl">
                                    {{ formatEuro(totalKnooppuntCost) }}
                                </p>
                                <p class="mt-1 text-sm text-[#5A5955]">
                                    {{ CALCULATOR_COPY.results.knooppuntColumnMeta }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-sm text-[#5A5955]">
                                <span>{{ CALCULATOR_COPY.results.barTitle }}</span>
                                <span class="font-mono text-xs font-medium tabular-nums text-[#111214]">
                                    {{ directRatioPercent }}%
                                </span>
                            </div>

                            <div class="mt-3 space-y-2.5">
                                <div class="h-2.5 w-full overflow-hidden rounded-full bg-[#111214]/10">
                                    <div class="h-full rounded-full bg-[#5A5955]" style="width: 100%" />
                                </div>
                                <div class="h-2.5 w-full overflow-hidden rounded-full bg-[#111214]/10">
                                    <div
                                        class="h-full rounded-full bg-[#D9481E] transition-all duration-200"
                                        :style="{ width: `${directRatioPercent}%` }"
                                    />
                                </div>
                            </div>

                            <p class="mt-5 text-sm leading-relaxed text-[#5A5955]">
                                {{ CALCULATOR_COPY.footnote }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.editorial-slider {
    -webkit-appearance: none;
    appearance: none;
    height: 4px;
    background: #111214;
    border-radius: 9999px;
    outline: none;
}

.editorial-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 9999px;
    background: #D9481E;
    border: 2px solid #111214;
    cursor: pointer;
}

.editorial-slider::-moz-range-thumb {
    width: 18px;
    height: 18px;
    border-radius: 9999px;
    background: #D9481E;
    border: 2px solid #111214;
    cursor: pointer;
}
</style>
