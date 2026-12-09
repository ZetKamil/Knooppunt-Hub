<script setup>
import { computed, ref } from 'vue';

const sectors = [
    {
        id: 'bouw',
        label: 'Bouw & Techniek (PC 124)',
        interimMultiplier: 2.05,
        directMultiplier: 1.70,
    },
    {
        id: 'transport',
        label: 'Transport C/CE (PC 140.03)',
        interimMultiplier: 2.10,
        directMultiplier: 1.70,
    },
];

const selectedSectorId = ref('bouw');
const hiresCount = ref(2);
const hourlyWage = ref(16);

const activeSector = computed(
    () => sectors.find((sector) => sector.id === selectedSectorId.value) ?? sectors[0],
);

const monthlyHoursPerHire = 160;
const estimatedAdBudget = 500;

const monthlyInterimCost = computed(() =>
    Math.round(hiresCount.value * hourlyWage.value * monthlyHoursPerHire * activeSector.value.interimMultiplier),
);

const monthlyDirectWageCost = computed(() =>
    Math.round(hiresCount.value * hourlyWage.value * monthlyHoursPerHire * activeSector.value.directMultiplier),
);

const monthlyDirectTotalCost = computed(() =>
    monthlyDirectWageCost.value + estimatedAdBudget,
);

const sixMonthSavings = computed(() =>
    Math.max(0, (monthlyInterimCost.value - monthlyDirectTotalCost.value) * 6),
);

const directRatioPercent = computed(() => {
    if (monthlyInterimCost.value <= 0) {
        return 0;
    }

    return Math.min(100, Math.round((monthlyDirectTotalCost.value / monthlyInterimCost.value) * 100));
});

const formatEuro = (value) =>
    new Intl.NumberFormat('nl-BE', {
        style: 'currency',
        currency: 'EUR',
        maximumFractionDigits: 0,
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
                            <span class="font-mono text-xs tabular-nums text-[#D9481E]">04</span>
                            <span>Rekenvoorbeeld</span>
                        </div>

                        <h2 class="mt-4 font-display text-3xl font-medium leading-[1.08] tracking-[-0.03em] text-[#111214] sm:text-4xl">
                            Wat kost een uitzendkantoor u over <span class="font-mono tabular-nums">6</span> maanden?
                        </h2>

                        <p class="mt-4 text-base leading-relaxed text-[#5A5955]">
                            Vergelijk de maandelijkse loonkost via een klassiek interimkantoor met rechtstreekse aanwerving.
                        </p>

                        <div class="mt-8">
                            <span class="block text-sm font-medium text-[#111214]">
                                Sector kiezen
                            </span>
                            <div class="mt-3 flex flex-wrap gap-2.5">
                                <button
                                    v-for="sector in sectors"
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
                                    <label for="calc-hires" class="font-medium text-[#111214]">
                                        Aantal gezochte medewerkers
                                    </label>
                                    <span class="font-mono text-sm font-medium tabular-nums text-[#D9481E]">
                                        {{ hiresCount }}
                                    </span>
                                </div>
                                <input
                                    id="calc-hires"
                                    v-model.number="hiresCount"
                                    type="range"
                                    min="1"
                                    max="5"
                                    step="1"
                                    class="editorial-slider mt-3 w-full cursor-pointer"
                                />
                                <div class="mt-1.5 flex justify-between font-mono text-xs tabular-nums text-[#5A5955]">
                                    <span>1</span>
                                    <span>5</span>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <label for="calc-wage" class="font-medium text-[#111214]">
                                        Brutouurloon
                                    </label>
                                    <span class="font-mono text-sm font-medium tabular-nums text-[#D9481E]">
                                        €{{ hourlyWage }}
                                    </span>
                                </div>
                                <input
                                    id="calc-wage"
                                    v-model.number="hourlyWage"
                                    type="range"
                                    min="15"
                                    max="24"
                                    step="1"
                                    class="editorial-slider mt-3 w-full cursor-pointer"
                                />
                                <div class="mt-1.5 flex justify-between font-mono text-xs tabular-nums text-[#5A5955]">
                                    <span>€15</span>
                                    <span>€24</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Prawa kolumna: monumentalne liczby i pasek porównawczy -->
                    <div class="flex flex-col justify-between gap-8 border-t border-[var(--line-hairline)] pt-8 lg:col-span-7 lg:border-l lg:border-t-0 lg:pl-12 lg:pt-0">
                        <div>
                            <p class="text-sm font-medium text-[#5A5955]">
                                Geschatte besparing na <span class="font-mono text-xs tabular-nums text-[#111214]">6</span> maanden
                            </p>
                            <p class="mt-2 font-mono text-5xl font-medium tracking-tight tabular-nums text-[#111214] lg:text-6xl">
                                {{ formatEuro(sixMonthSavings) }}
                            </p>
                            <p class="mt-2 text-sm text-[#5A5955]">
                                Uw nieuwe vakmensen blijven rechtstreeks op uw eigen loonlijst.
                            </p>
                        </div>

                        <div class="grid divide-y divide-[var(--line-hairline)] border-y border-[var(--line-hairline)] sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                            <div class="py-6 sm:pr-6">
                                <p class="text-sm font-medium text-[#5A5955]">
                                    Via klassiek interim
                                </p>
                                <p class="mt-1.5 font-mono text-2xl font-medium tabular-nums text-[#111214] sm:text-3xl">
                                    {{ formatEuro(monthlyInterimCost) }}
                                </p>
                                <p class="mt-1 text-sm text-[#5A5955]">
                                    per maand · coëfficiënt <span class="font-mono text-xs tabular-nums">{{ activeSector.interimMultiplier.toFixed(2) }}</span>×
                                </p>
                            </div>

                            <div class="py-6 sm:pl-6">
                                <p class="text-sm font-medium text-[#D9481E]">
                                    Eigen aanwerving (directe loonkost)
                                </p>
                                <p class="mt-1.5 font-mono text-2xl font-medium tabular-nums text-[#111214] sm:text-3xl">
                                    {{ formatEuro(monthlyDirectTotalCost) }}
                                </p>
                                <p class="mt-1 text-sm text-[#5A5955]">
                                    directe loonkost + <span class="font-mono text-xs tabular-nums">{{ formatEuro(estimatedAdBudget) }}</span> Meta-budget
                                </p>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-sm text-[#5A5955]">
                                <span>Interim vs. Knooppunt Hub</span>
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

                            <p class="mt-5 text-sm text-[#5A5955]">
                                Indicatief rekenmodel op basis van gangbare interimcoëfficiënten in Vlaanderen (excl. vaste samenwerking).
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
