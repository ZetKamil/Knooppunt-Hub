<script setup>
import { computed, ref } from 'vue';
import { Check, RotateCcw } from '@lucide/vue';
import { HERO_COPY } from '@/Data/landingCopy';

const activeTrack = ref('bouw');
const isSubmitted = ref(false);

const selectedByTrack = ref({
    bouw: ['ervaring', 'rijbewijs'],
    transport: ['rijbewijs', 'ervaring'],
});

const currentTrack = computed(() => HERO_COPY.tracks[activeTrack.value]);

const currentSelection = computed(() => selectedByTrack.value[activeTrack.value]);

const selectTrack = (trackId) => {
    activeTrack.value = trackId;
    isSubmitted.value = false;
};

const toggleCriterion = (id) => {
    const current = selectedByTrack.value[activeTrack.value];
    selectedByTrack.value[activeTrack.value] = current.includes(id)
        ? current.filter((item) => item !== id)
        : [...current, id];
};

const submitSimulation = () => {
    if (currentSelection.value.length === 0) {
        return;
    }

    isSubmitted.value = true;
};

const resetSimulation = () => {
    isSubmitted.value = false;
};
</script>

<template>
    <section class="bg-[var(--bg-canvas)] pb-14 lg:pb-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="pt-10 pb-8 lg:pt-14 lg:pb-10">
                <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                    <span class="h-2 w-2 rounded-full bg-[#D9481E]" aria-hidden="true" />
                    <span>{{ HERO_COPY.eyebrow }}</span>
                </div>

                <h1 class="mt-5 font-display text-[clamp(2.3rem,4.7vw,4.5rem)] font-medium leading-[1.02] tracking-[-0.035em] text-[#111214]">
                    <span class="block overflow-hidden pb-1">
                        <span class="hero-reveal-line block">
                            {{ HERO_COPY.headlineLine1 }}
                        </span>
                    </span>
                    <span class="block overflow-hidden pb-2">
                        <span class="hero-reveal-line hero-reveal-line-delay mt-1 block font-serif font-medium italic leading-[1.1] tracking-[-0.015em] text-[#454440]">
                            {{ HERO_COPY.headlineLine2 }}
                        </span>
                    </span>
                </h1>
            </div>

            <div class="grid gap-10 border-t border-[var(--line-hairline)] pt-8 lg:grid-cols-12 lg:items-start lg:gap-12">
                <div class="flex flex-col justify-start lg:col-span-5">
                    <p class="text-base leading-relaxed text-[#454440] sm:text-[17px]">
                        {{ HERO_COPY.subtitle }}
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-5">
                        <a
                            :href="HERO_COPY.primaryCta.href"
                            class="inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#111214] px-6 py-3 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C]"
                        >
                            {{ HERO_COPY.primaryCta.label }}
                        </a>

                        <a
                            :href="HERO_COPY.secondaryCta.href"
                            class="text-sm font-medium text-[#111214] underline decoration-[#111214]/40 underline-offset-4 transition-colors hover:decoration-[#111214]"
                        >
                            {{ HERO_COPY.secondaryCta.label }}
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-[var(--line-hairline)] pt-5 text-xs font-medium text-[#454440]">
                        <span>{{ HERO_COPY.facts[0] }}</span>
                        <span class="hidden h-3.5 w-px bg-[var(--line-hairline)] sm:inline-block" aria-hidden="true" />
                        <span>{{ HERO_COPY.facts[1] }}</span>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-[#111214] p-6 text-[#F3F1EC] sm:p-8">
                        <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-5 sm:flex-row sm:items-center">
                            <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#A1A19D]">
                                <span class="h-2 w-2 rounded-full bg-[#D9481E]" aria-hidden="true" />
                                <span>{{ HERO_COPY.cardHeader }}</span>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="track in Object.values(HERO_COPY.tracks)"
                                    :key="track.id"
                                    type="button"
                                    class="rounded-full px-3.5 py-1.5 text-xs font-medium transition-colors"
                                    :class="
                                        activeTrack === track.id
                                            ? 'bg-[#D9481E] text-[#F3F1EC]'
                                            : 'border border-white/15 bg-transparent text-[#A1A19D] hover:border-white/30 hover:text-[#F3F1EC]'
                                    "
                                    @click="selectTrack(track.id)"
                                >
                                    {{ track.tabLabel }}
                                </button>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="relative overflow-hidden rounded-xl border border-white/10 bg-[#181A1D] p-5">
                                <img
                                    :src="currentTrack.imageUrl"
                                    :alt="currentTrack.imageAlt"
                                    class="absolute inset-0 h-full w-full object-cover opacity-45"
                                    loading="lazy"
                                />
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#111214]/95 via-[#111214]/75 to-[#111214]/40"
                                    aria-hidden="true"
                                />

                                <div class="relative z-10 flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h2 class="font-display text-lg font-medium leading-snug tracking-[-0.02em] text-[#F3F1EC]">
                                            {{ currentTrack.adTitle }}
                                        </h2>
                                        <p class="mt-1.5 text-sm text-[#D6D4CE]">
                                            {{ currentTrack.adSubtitle }}
                                        </p>
                                    </div>
                                    <span class="rounded-full border border-white/25 bg-[#111214]/85 px-3 py-1 text-xs font-medium text-[#F3F1EC]">
                                        {{ currentTrack.adTag }}
                                    </span>
                                </div>
                            </div>

                            <div v-if="!isSubmitted" class="mt-4 space-y-2.5">
                                <div class="flex items-center justify-between pb-1 text-xs text-[#A1A19D]">
                                    <span>Tik de antwoorden aan om te testen:</span>
                                    <span class="font-mono font-medium tabular-nums text-[#F3F1EC]">
                                        {{ currentSelection.length }}/3 geselecteerd
                                    </span>
                                </div>

                                <button
                                    v-for="item in currentTrack.criteria"
                                    :key="item.id"
                                    type="button"
                                    class="flex w-full cursor-pointer items-center justify-between gap-4 rounded-xl border px-4 py-3 text-left transition-all duration-150"
                                    :class="
                                        currentSelection.includes(item.id)
                                            ? 'border-[#D9481E]/75 bg-[#D9481E]/[0.1] text-[#F3F1EC]'
                                            : 'border-white/10 bg-[#181A1D]/60 text-[#A1A19D] hover:border-white/25 hover:bg-white/[0.03]'
                                    "
                                    :aria-pressed="currentSelection.includes(item.id)"
                                    @click="toggleCriterion(item.id)"
                                >
                                    <div>
                                        <span class="block text-xs text-[#A1A19D]">{{ item.label }}:</span>
                                        <span
                                            class="block text-sm font-medium transition-colors"
                                            :class="currentSelection.includes(item.id) ? 'text-[#F3F1EC]' : 'text-[#A1A19D]'"
                                        >
                                            {{ item.value }}
                                        </span>
                                    </div>
                                    <span
                                        class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md border transition-colors"
                                        :class="
                                            currentSelection.includes(item.id)
                                                ? 'border-[#D9481E] bg-[#D9481E] text-[#F3F1EC]'
                                                : 'border-white/25 bg-transparent'
                                        "
                                        aria-hidden="true"
                                    >
                                        <Check v-if="currentSelection.includes(item.id)" class="h-3.5 w-3.5" :stroke-width="2.75" />
                                    </span>
                                </button>

                                <div class="pt-2">
                                    <button
                                        type="button"
                                        :disabled="currentSelection.length === 0"
                                        class="inline-flex min-h-[46px] w-full items-center justify-center rounded-full px-6 py-3 text-sm font-medium transition-colors"
                                        :class="
                                            currentSelection.length > 0
                                                ? 'bg-[#D9481E] text-[#F3F1EC] hover:bg-[#C13E18]'
                                                : 'cursor-not-allowed border border-white/15 bg-white/[0.04] text-[#A1A19D]'
                                        "
                                        @click="submitSimulation"
                                    >
                                        {{
                                            currentSelection.length > 0
                                                ? HERO_COPY.submitButton
                                                : 'Selecteer minstens 1 antwoord om te testen'
                                        }}
                                    </button>
                                </div>
                            </div>

                            <div
                                v-else
                                class="mt-4 rounded-xl border border-[#D9481E]/50 bg-[#181A1D] p-6"
                            >
                                <div class="flex items-start gap-3">
                                    <Check class="mt-0.5 h-5 w-5 shrink-0 text-[#D9481E]" />
                                    <div>
                                        <p class="text-base font-medium text-[#F3F1EC]">
                                            {{ HERO_COPY.confirmationTitle }}
                                        </p>
                                        <div class="mt-4 flex flex-wrap items-center gap-4">
                                            <a
                                                href="#live-systeem"
                                                class="inline-flex items-center justify-center rounded-full bg-[#F3F1EC] px-5 py-2 text-sm font-medium text-[#111214] transition-colors hover:bg-[#EAE7E0]"
                                            >
                                                {{ HERO_COPY.confirmationLinkLabel }}
                                            </a>
                                            <button
                                                type="button"
                                                class="inline-flex items-center gap-1.5 text-sm font-medium text-[#A1A19D] transition-colors hover:text-[#F3F1EC]"
                                                @click="resetSimulation"
                                            >
                                                <RotateCcw class="h-3.5 w-3.5" />
                                                <span>{{ HERO_COPY.confirmationResetLabel }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="mt-5 border-t border-white/10 pt-4 text-sm text-[#A1A19D]">
                            {{ HERO_COPY.cardFootnote }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.hero-reveal-line {
    animation: heroRevealUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) both;
}

.hero-reveal-line-delay {
    animation-delay: 0.12s;
}

@keyframes heroRevealUp {
    from {
        opacity: 0;
        transform: translateY(105%);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (prefers-reduced-motion: reduce) {
    .hero-reveal-line,
    .hero-reveal-line-delay {
        animation: none;
    }
}
</style>
