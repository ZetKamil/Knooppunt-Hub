<script setup>
import { computed, onUnmounted, ref } from 'vue';
import { Check, ExternalLink, Pause, PhoneCall, Play } from '@lucide/vue';
import { SHOWCASE_COPY } from '@/Data/landingCopy';

const activeStep = ref(1);
const isPlaying = ref(false);
let playbackTimer = null;

const stepCounter = computed(() =>
    `${String(activeStep.value).padStart(2, '0')} / ${String(SHOWCASE_COPY.steps.length).padStart(2, '0')}`,
);

const stopPlayback = () => {
    if (playbackTimer !== null) {
        clearInterval(playbackTimer);
        playbackTimer = null;
    }
    isPlaying.value = false;
};

const selectStep = (stepId) => {
    stopPlayback();
    activeStep.value = stepId;
};

const togglePlayback = () => {
    if (isPlaying.value) {
        stopPlayback();
        return;
    }

    const prefersReducedMotion =
        typeof window !== 'undefined' &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion) {
        activeStep.value = (activeStep.value % SHOWCASE_COPY.steps.length) + 1;
        return;
    }

    isPlaying.value = true;
    playbackTimer = setInterval(() => {
        activeStep.value = (activeStep.value % SHOWCASE_COPY.steps.length) + 1;
    }, 4500);
};

onUnmounted(() => {
    stopPlayback();
});
</script>

<template>
    <section id="live-systeem" class="py-8">
        <div class="mx-4 rounded-3xl border border-white/10 bg-[#111214] px-6 py-20 text-[#F3F1EC] sm:mx-6 sm:px-10 lg:mx-8 lg:px-14 lg:py-28">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-col justify-between gap-6 border-b border-white/10 pb-10 lg:flex-row lg:items-end">
                    <div class="max-w-3xl">
                        <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#A1A19D]">
                            <span class="font-mono text-xs tabular-nums text-[#D9481E]">{{ SHOWCASE_COPY.code }}</span>
                            <span>{{ SHOWCASE_COPY.eyebrow }}</span>
                        </div>
                        <h2 class="mt-4 font-display text-3xl font-medium leading-[1.06] tracking-[-0.03em] text-[#F3F1EC] sm:text-5xl">
                            {{ SHOWCASE_COPY.headingLine1 }}
                            <span class="font-serif font-normal italic tracking-[-0.015em] text-[#A1A19D]">
                                {{ SHOWCASE_COPY.headingLine2 }}
                            </span>
                        </h2>
                        <p class="mt-4 text-base leading-relaxed text-[#A1A19D]">
                            {{ SHOWCASE_COPY.subtitle }}
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-4">
                        <span class="font-mono text-xs tabular-nums text-[#A1A19D]">
                            {{ stepCounter }}
                        </span>
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-transparent px-4 py-2 text-xs font-medium text-[#F3F1EC] transition-colors hover:border-white/35"
                            :aria-pressed="isPlaying"
                            @click="togglePlayback"
                        >
                            <Pause v-if="isPlaying" class="h-3.5 w-3.5 text-[#D9481E]" />
                            <Play v-else class="h-3.5 w-3.5 text-[#D9481E]" />
                            <span>{{ isPlaying ? SHOWCASE_COPY.pauseLabel : SHOWCASE_COPY.playLabel }}</span>
                        </button>
                    </div>
                </div>

                <div class="mt-12 grid gap-10 lg:grid-cols-12 lg:items-start">
                    <div class="divide-y divide-white/10 border-y border-white/10 lg:col-span-5">
                        <button
                            v-for="step in SHOWCASE_COPY.steps"
                            :key="step.id"
                            type="button"
                            class="w-full border-l-2 py-5 pl-5 pr-4 text-left transition-colors"
                            :class="
                                activeStep === step.id
                                    ? 'border-l-[#D9481E] bg-white/[0.03]'
                                    : 'border-l-transparent hover:bg-white/[0.02]'
                            "
                            @click="selectStep(step.id)"
                        >
                            <div class="flex items-baseline gap-3">
                                <span
                                    class="font-mono text-xs font-medium tabular-nums"
                                    :class="activeStep === step.id ? 'text-[#D9481E]' : 'text-[#A1A19D]'"
                                >
                                    {{ step.code }}
                                </span>
                                <span
                                    class="font-display text-base font-medium sm:text-lg"
                                    :class="activeStep === step.id ? 'text-[#F3F1EC]' : 'text-[#A1A19D]'"
                                >
                                    {{ step.title }}
                                </span>
                            </div>
                            <p
                                class="mt-1.5 pl-7 text-sm leading-relaxed"
                                :class="activeStep === step.id ? 'text-[#F3F1EC]' : 'text-[#A1A19D]'"
                            >
                                {{ step.summary }}
                            </p>
                        </button>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="min-h-[430px] rounded-2xl border border-white/10 bg-[#181A1D] p-6 sm:p-10">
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
                                <div v-if="activeStep === 1" key="step-1" class="space-y-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                        <span class="text-sm font-medium text-[#A1A19D]">
                                            {{ SHOWCASE_COPY.previews.step1.headerLeft }}
                                        </span>
                                        <span class="font-mono text-xs font-medium tabular-nums text-[#D9481E]">
                                            {{ SHOWCASE_COPY.previews.step1.status }}
                                        </span>
                                    </div>

                                    <div class="border border-white/10 bg-[#111214] p-6">
                                        <p class="font-display text-xl font-medium text-[#F3F1EC]">
                                            {{ SHOWCASE_COPY.previews.step1.candidate }}
                                        </p>

                                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                            <div
                                                v-for="detail in SHOWCASE_COPY.previews.step1.details"
                                                :key="detail.label"
                                                class="border border-white/10 p-3.5"
                                            >
                                                <span class="block text-xs text-[#A1A19D]">{{ detail.label }}</span>
                                                <span class="mt-1 block text-sm font-medium text-[#F3F1EC]">
                                                    {{ detail.value }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 02: SMS Alert -->
                                <div v-else-if="activeStep === 2" key="step-2" class="space-y-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                        <span class="text-sm font-medium text-[#A1A19D]">
                                            {{ SHOWCASE_COPY.previews.step2.headerLeft }}
                                        </span>
                                        <span class="text-xs font-medium uppercase tracking-widest text-[#D9481E]">
                                            {{ SHOWCASE_COPY.previews.step2.status }}
                                        </span>
                                    </div>

                                    <div class="border border-white/10 bg-[#111214] p-6">
                                        <p class="text-base leading-relaxed text-[#F3F1EC]">
                                            {{ SHOWCASE_COPY.previews.step2.message }}
                                        </p>

                                        <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-white/10 pt-5">
                                            <span class="inline-flex items-center gap-2 rounded-full bg-[#D9481E] px-5 py-2.5 text-sm font-medium text-[#F3F1EC]">
                                                <PhoneCall class="h-4 w-4" />
                                                {{ SHOWCASE_COPY.previews.step2.callButton }}
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 px-4 py-2.5 text-sm font-medium text-[#F3F1EC]">
                                                <ExternalLink class="h-3.5 w-3.5 text-[#D9481E]" />
                                                {{ SHOWCASE_COPY.previews.step2.secondaryButton }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- 03: Magic Link & 4-kolumnowy pipeline -->
                                <div v-else-if="activeStep === 3" key="step-3" class="space-y-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                        <span class="text-sm font-medium text-[#A1A19D]">
                                            {{ SHOWCASE_COPY.previews.step3.headerLeft }}
                                        </span>
                                        <span class="text-xs font-medium uppercase tracking-widest text-[#F3F1EC]">
                                            {{ SHOWCASE_COPY.previews.step3.status }}
                                        </span>
                                    </div>

                                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                        <div
                                            v-for="column in SHOWCASE_COPY.previews.step3.columns"
                                            :key="column.label"
                                            class="border bg-[#111214] p-4"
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

                                    <div class="border border-white/15 bg-[#111214] p-5">
                                        <p class="text-sm font-medium text-[#F3F1EC]">
                                            {{ SHOWCASE_COPY.previews.step3.activeCard }}
                                        </p>
                                    </div>

                                    <p class="text-sm leading-relaxed text-[#A1A19D]">
                                        {{ SHOWCASE_COPY.previews.step3.retentionNote }}
                                    </p>
                                </div>

                                <!-- 04: Statystyki i weeklog -->
                                <div v-else key="step-4" class="space-y-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                        <span class="text-sm font-medium text-[#A1A19D]">
                                            {{ SHOWCASE_COPY.previews.step4.headerLeft }}
                                        </span>
                                        <span class="inline-flex items-center gap-2 text-sm font-medium text-[#F3F1EC]">
                                            <span class="h-2 w-2 rounded-full bg-[#D9481E]" aria-hidden="true" />
                                            {{ SHOWCASE_COPY.previews.step4.status }}
                                        </span>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-3">
                                        <div
                                            v-for="metric in SHOWCASE_COPY.previews.step4.metrics"
                                            :key="metric.label"
                                            class="border border-white/10 bg-[#111214] p-5"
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

                                    <div class="border border-white/10 bg-[#111214] p-5">
                                        <p class="text-sm font-medium text-[#F3F1EC]">
                                            {{ SHOWCASE_COPY.previews.step4.logTitle }}
                                        </p>
                                        <div class="mt-3 flex items-start gap-2.5 text-sm text-[#A1A19D]">
                                            <Check class="mt-0.5 h-4 w-4 shrink-0 text-[#D9481E]" />
                                            <span>{{ SHOWCASE_COPY.previews.step4.logEntry }}</span>
                                        </div>
                                    </div>
                                </div>
                            </Transition>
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
