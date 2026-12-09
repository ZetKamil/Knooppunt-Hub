<script setup>
import { computed, ref } from 'vue';
import { ArrowLeft, ArrowRight, Check, ExternalLink, PhoneCall } from '@lucide/vue';
import { SHOWCASE_COPY } from '@/Data/landingCopy';

const activeStep = ref(1);

const currentStep = computed(
    () => SHOWCASE_COPY.steps.find((step) => step.id === activeStep.value) ?? SHOWCASE_COPY.steps[0],
);

const selectStep = (stepId) => {
    activeStep.value = stepId;
};

const prevStep = () => {
    activeStep.value = activeStep.value <= 1 ? SHOWCASE_COPY.steps.length : activeStep.value - 1;
};

const nextStep = () => {
    activeStep.value = (activeStep.value % SHOWCASE_COPY.steps.length) + 1;
};
</script>

<template>
    <section id="live-systeem" class="py-4 lg:py-6">
        <div class="mx-4 rounded-3xl border border-white/10 bg-[#111214] px-6 py-14 text-[#F3F1EC] sm:mx-6 sm:px-10 lg:mx-8 lg:px-14 lg:py-20">
            <div class="mx-auto max-w-7xl">
                <div class="grid gap-6 border-b border-white/10 pb-8 lg:grid-cols-12 lg:items-end lg:gap-10">
                    <div class="lg:col-span-7">
                        <p class="text-xs font-medium uppercase tracking-widest text-[#A1A19D]">
                            {{ SHOWCASE_COPY.eyebrow }}
                        </p>
                        <h2 class="mt-4 font-display text-3xl font-medium leading-[1.06] tracking-[-0.03em] text-[#F3F1EC] sm:text-5xl">
                            {{ SHOWCASE_COPY.headingLine1 }}
                            <span class="mt-1 block font-serif font-medium italic tracking-[-0.015em] text-[#A1A19D]">
                                {{ SHOWCASE_COPY.headingLine2 }}
                            </span>
                        </h2>
                    </div>

                    <div class="lg:col-span-5">
                        <p class="text-base leading-relaxed text-[#A1A19D]">
                            {{ SHOWCASE_COPY.subtitle }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 grid gap-6 lg:mt-10 lg:grid-cols-12 lg:items-stretch lg:gap-10">
                    <!-- Desktop: 4 klikalne kroki po lewej -->
                    <div class="hidden divide-y divide-white/10 border-y border-white/10 lg:col-span-5 lg:block">
                        <button
                            v-for="step in SHOWCASE_COPY.steps"
                            :key="step.id"
                            type="button"
                            class="group w-full border-l-2 py-5 pl-5 pr-4 text-left transition-colors"
                            :class="
                                activeStep === step.id
                                    ? 'border-l-[#D9481E] bg-white/[0.03]'
                                    : 'border-l-transparent hover:bg-white/[0.02]'
                            "
                            :aria-current="activeStep === step.id ? 'step' : undefined"
                            @click="selectStep(step.id)"
                        >
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-baseline gap-3">
                                    <span
                                        class="font-mono text-xs font-medium tabular-nums"
                                        :class="activeStep === step.id ? 'text-[#D9481E]' : 'text-[#A1A19D]'"
                                    >
                                        {{ step.code }}
                                    </span>
                                    <span
                                        class="font-display text-base font-medium sm:text-lg"
                                        :class="activeStep === step.id ? 'text-[#F3F1EC]' : 'text-[#A1A19D] group-hover:text-[#F3F1EC]'"
                                    >
                                        {{ step.title }}
                                    </span>
                                </div>

                                <ArrowRight
                                    class="h-4 w-4 shrink-0 transition-transform duration-150"
                                    :class="
                                        activeStep === step.id
                                            ? 'translate-x-0 text-[#D9481E]'
                                            : 'text-white/25 group-hover:translate-x-0.5 group-hover:text-[#A1A19D]'
                                    "
                                />
                            </div>
                            <p
                                class="mt-1.5 pl-7 text-sm leading-relaxed"
                                :class="activeStep === step.id ? 'text-[#D6D4CE]' : 'text-[#A1A19D]'"
                            >
                                {{ step.summary }}
                            </p>
                        </button>
                    </div>

                    <!-- Mobile: poziomy pasek 4 kroków + opis aktywnego kroku (zero scrollowania) -->
                    <div class="space-y-4 lg:hidden">
                        <div class="grid grid-cols-4 gap-2" role="tablist" aria-label="Stappen in het systeem">
                            <button
                                v-for="step in SHOWCASE_COPY.steps"
                                :key="step.id"
                                type="button"
                                class="rounded-xl border px-2 py-2.5 text-center transition-colors"
                                :class="
                                    activeStep === step.id
                                        ? 'border-[#D9481E] bg-[#D9481E]/15 text-[#F3F1EC]'
                                        : 'border-white/15 bg-white/[0.02] text-[#A1A19D] hover:border-white/30'
                                "
                                :aria-selected="activeStep === step.id"
                                @click="selectStep(step.id)"
                            >
                                <span
                                    class="block font-mono text-xs font-medium tabular-nums"
                                    :class="activeStep === step.id ? 'text-[#D9481E]' : 'text-[#A1A19D]'"
                                >
                                    {{ step.code }}
                                </span>
                                <span class="mt-0.5 block truncate text-xs font-medium">
                                    {{ step.shortLabel }}
                                </span>
                            </button>
                        </div>

                        <div class="border-l-2 border-l-[#D9481E] pl-4">
                            <p class="font-display text-base font-medium text-[#F3F1EC]">
                                {{ currentStep.title }}
                            </p>
                            <p class="mt-1 text-sm leading-relaxed text-[#D6D4CE]">
                                {{ currentStep.summary }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between lg:col-span-7">
                        <div class="flex min-h-[340px] flex-1 flex-col justify-between rounded-2xl border border-white/10 bg-[#181A1D] p-6 sm:p-8">
                            <Transition
                                mode="out-in"
                                enter-active-class="transition duration-200 ease-out"
                                enter-from-class="opacity-0 translate-y-1"
                                enter-to-class="opacity-100 translate-y-0"
                                leave-active-class="transition duration-150 ease-in"
                                leave-from-class="opacity-100 translate-y-0"
                                leave-to-class="opacity-0 -translate-y-1"
                            >
                                <!-- 01: Formularz -->
                                <div v-if="activeStep === 1" key="step-1" class="flex flex-1 flex-col justify-between space-y-5">
                                    <div class="space-y-5">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                            <span class="text-sm font-medium text-[#A1A19D]">
                                                {{ SHOWCASE_COPY.previews.step1.headerLeft }}
                                            </span>
                                            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-[#111214] px-3 py-1 font-sans text-xs font-medium text-[#F3F1EC]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#D9481E]" aria-hidden="true" />
                                                <span>{{ SHOWCASE_COPY.previews.step1.status }}</span>
                                            </span>
                                        </div>

                                        <div class="rounded-xl border border-white/10 bg-[#111214] p-5">
                                            <p class="font-display text-xl font-medium text-[#F3F1EC]">
                                                {{ SHOWCASE_COPY.previews.step1.candidate }}
                                            </p>

                                            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                                <div
                                                    v-for="detail in SHOWCASE_COPY.previews.step1.details"
                                                    :key="detail.label"
                                                    class="rounded-xl border border-white/10 p-3.5"
                                                >
                                                    <span class="block text-xs text-[#A1A19D]">{{ detail.label }}</span>
                                                    <span class="mt-1 block text-sm font-medium text-[#F3F1EC]">
                                                        {{ detail.value }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-white/10 pt-4 text-xs text-[#A1A19D]">
                                        <span>{{ SHOWCASE_COPY.previews.step1.bottomStatusLeft }}</span>
                                        <span class="inline-flex items-center gap-2 font-medium text-[#F3F1EC]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#D9481E]" aria-hidden="true" />
                                            {{ SHOWCASE_COPY.previews.step1.bottomStatusRight }}
                                        </span>
                                    </div>
                                </div>

                                <!-- 02: SMS Alert -->
                                <div v-else-if="activeStep === 2" key="step-2" class="flex flex-1 flex-col justify-between space-y-5">
                                    <div class="space-y-5">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                            <span class="text-sm font-medium text-[#A1A19D]">
                                                {{ SHOWCASE_COPY.previews.step2.headerLeft }}
                                            </span>
                                            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-[#111214] px-3 py-1 font-sans text-xs font-medium text-[#F3F1EC]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#D9481E]" aria-hidden="true" />
                                                <span>{{ SHOWCASE_COPY.previews.step2.status }}</span>
                                            </span>
                                        </div>

                                        <div class="rounded-xl border border-white/10 bg-[#111214] p-6">
                                            <p class="text-base leading-relaxed text-[#F3F1EC]">
                                                {{ SHOWCASE_COPY.previews.step2.message }}
                                            </p>

                                            <div class="pointer-events-none mt-6 flex flex-wrap items-center gap-3 border-t border-white/10 pt-5 select-none">
                                                <span class="inline-flex items-center gap-2 rounded-full bg-[#D9481E] px-5 py-2.5 text-sm font-medium text-[#F3F1EC]">
                                                    <PhoneCall class="h-4 w-4" />
                                                    {{ SHOWCASE_COPY.previews.step2.callButton }}
                                                </span>
                                                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 px-4 py-2.5 text-sm font-medium text-[#F3F1EC]">
                                                    <ExternalLink class="h-3.5 w-3.5 text-[#D9481E]" />
                                                    {{ SHOWCASE_COPY.previews.step2.secondaryButton }}
                                                </span>
                                            </div>

                                            <p class="mt-3 text-xs text-[#A1A19D]">
                                                {{ SHOWCASE_COPY.previews.step2.previewNote }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-white/10 pt-4 text-xs text-[#A1A19D]">
                                        <span>{{ SHOWCASE_COPY.previews.step2.bottomStatusLeft }}</span>
                                        <span class="font-medium text-[#F3F1EC]">
                                            {{ SHOWCASE_COPY.previews.step2.bottomStatusRight }}
                                        </span>
                                    </div>
                                </div>

                                <!-- 03: Persoonlijke link & 4-kolumnowy pipeline -->
                                <div v-else-if="activeStep === 3" key="step-3" class="flex flex-1 flex-col justify-between space-y-5">
                                    <div class="space-y-5">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                            <span class="text-sm font-medium text-[#A1A19D]">
                                                {{ SHOWCASE_COPY.previews.step3.headerLeft }}
                                            </span>
                                            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-[#111214] px-3 py-1 font-sans text-xs font-medium text-[#F3F1EC]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#D9481E]" aria-hidden="true" />
                                                <span>{{ SHOWCASE_COPY.previews.step3.status }}</span>
                                            </span>
                                        </div>

                                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                            <div
                                                v-for="column in SHOWCASE_COPY.previews.step3.columns"
                                                :key="column.label"
                                                class="rounded-xl border bg-[#111214] p-4"
                                                :class="column.highlight ? 'border-[#D9481E]' : 'border-white/10'"
                                            >
                                                <p
                                                    class="text-sm font-medium"
                                                    :class="column.highlight ? 'text-[#D9481E]' : 'text-[#A1A19D]'"
                                                >
                                                    {{ column.label }}
                                                </p>
                                                <p class="mt-2 font-mono text-2xl font-medium tabular-nums text-[#F3F1EC]">
                                                    {{ column.count }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="rounded-xl border border-white/15 bg-[#111214] p-4">
                                            <p class="text-sm font-medium text-[#F3F1EC]">
                                                {{ SHOWCASE_COPY.previews.step3.activeCard }}
                                            </p>
                                        </div>
                                    </div>

                                    <p class="border-t border-white/10 pt-4 text-xs leading-relaxed text-[#A1A19D]">
                                        {{ SHOWCASE_COPY.previews.step3.retentionNote }}
                                    </p>
                                </div>

                                <!-- 04: Statystyki i weeklog -->
                                <div v-else key="step-4" class="flex flex-1 flex-col justify-between space-y-5">
                                    <div class="space-y-5">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                            <span class="text-sm font-medium text-[#A1A19D]">
                                                {{ SHOWCASE_COPY.previews.step4.headerLeft }}
                                            </span>
                                            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-[#111214] px-3 py-1 font-sans text-xs font-medium text-[#F3F1EC]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#D9481E]" aria-hidden="true" />
                                                <span>{{ SHOWCASE_COPY.previews.step4.status }}</span>
                                            </span>
                                        </div>

                                        <div class="grid gap-4 sm:grid-cols-3">
                                            <div
                                                v-for="metric in SHOWCASE_COPY.previews.step4.metrics"
                                                :key="metric.label"
                                                class="rounded-xl border border-white/10 bg-[#111214] p-5"
                                            >
                                                <p class="text-sm text-[#A1A19D]">{{ metric.label }}</p>
                                                <p
                                                    class="mt-2 font-mono text-3xl font-medium tabular-nums"
                                                    :class="metric.highlight ? 'text-[#D9481E]' : 'text-[#F3F1EC]'"
                                                >
                                                    {{ metric.value }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="rounded-xl border border-white/10 bg-[#111214] p-5">
                                        <p class="text-sm font-medium text-[#F3F1EC]">
                                            {{ SHOWCASE_COPY.previews.step4.logTitle }}
                                        </p>
                                        <div class="mt-2.5 flex items-start gap-2.5 text-sm text-[#A1A19D]">
                                            <Check class="mt-0.5 h-4 w-4 shrink-0 text-[#D9481E]" />
                                            <span>{{ SHOWCASE_COPY.previews.step4.logEntry }}</span>
                                        </div>
                                    </div>
                                </div>
                            </Transition>
                        </div>

                        <div class="mt-4 flex items-center justify-between gap-3 lg:hidden">
                            <button
                                type="button"
                                class="inline-flex min-h-[42px] items-center gap-2 rounded-full border border-white/15 px-4 py-2 text-xs font-medium text-[#F3F1EC] transition-colors hover:border-white/35"
                                @click="prevStep"
                            >
                                <ArrowLeft class="h-3.5 w-3.5 text-[#D9481E]" />
                                <span>Vorige stap</span>
                            </button>

                            <button
                                type="button"
                                class="inline-flex min-h-[42px] items-center gap-2 rounded-full bg-[#D9481E] px-5 py-2 text-xs font-medium text-[#F3F1EC] transition-colors hover:bg-[#C13E18]"
                                @click="nextStep"
                            >
                                <span>Volgende stap</span>
                                <ArrowRight class="h-3.5 w-3.5" />
                            </button>
                        </div>

                        <p class="mt-4 text-sm text-[#A1A19D]">
                            {{ SHOWCASE_COPY.footnote }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
