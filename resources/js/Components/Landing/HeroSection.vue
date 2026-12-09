<script setup>
import { computed, ref } from 'vue';
import { Check, RotateCcw } from '@lucide/vue';
import { HERO_COPY } from '@/Data/landingCopy';

const activeTrack = ref('bouw');
const isSubmitted = ref(false);

const selectedByTrack = ref({
    bouw: ['ervaring', 'rijbewijs', 'woonplaats'],
    transport: ['rijbewijs', 'ervaring', 'woonplaats'],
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
    isSubmitted.value = true;
};

const resetSimulation = () => {
    isSubmitted.value = false;
};
</script>

<template>
    <section class="bg-[var(--bg-canvas)] pb-24">
        <div class="mx-auto max-w-7xl px-6">
            <div class="pt-14 pb-12 lg:pt-20">
                <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[var(--ink-muted)]">
                    <span class="h-2 w-2 rounded-full bg-[#D9481E]" aria-hidden="true" />
                    <span>{{ HERO_COPY.eyebrow }}</span>
                </div>

                <h1 class="mt-6 font-display text-[clamp(2.6rem,5.8vw,5.25rem)] font-medium leading-[0.98] tracking-[-0.04em] text-[#111214]">
                    <span class="block overflow-hidden pb-1">
                        <span class="hero-reveal-line block">
                            {{ HERO_COPY.headlineLine1 }}
                        </span>
                    </span>
                    <span class="block overflow-hidden pb-2">
                        <span class="hero-reveal-line hero-reveal-line-delay block font-serif font-normal italic leading-[1.08] tracking-[-0.015em] text-[#5A5955]">
                            {{ HERO_COPY.headlineLine2 }}
                        </span>
                    </span>
                </h1>
            </div>

            <div class="grid gap-10 border-t border-[var(--line-hairline)] pt-10 lg:grid-cols-12 lg:gap-12">
                <div class="flex flex-col justify-between gap-8 lg:col-span-5">
                    <div>
                        <p class="text-base leading-relaxed text-[#5A5955]">
                            {{ HERO_COPY.subtitle }}
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-5">
                            <a
                                :href="HERO_COPY.primaryCta.href"
                                class="inline-flex items-center justify-center rounded-full bg-[#111214] px-6 py-3 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C]"
                            >
                                {{ HERO_COPY.primaryCta.label }}
                            </a>

                            <a
                                :href="HERO_COPY.secondaryCta.href"
                                class="text-sm font-medium text-[#111214] underline decoration-[#111214]/35 underline-offset-4 transition-colors hover:decoration-[#111214]"
                            >
                                {{ HERO_COPY.secondaryCta.label }}
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 pt-2 text-xs font-medium text-[#5A5955]">
                        <span>{{ HERO_COPY.facts[0] }}</span>
                        <span class="h-3.5 w-px bg-[var(--line-hairline)]" aria-hidden="true" />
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

                        <div class="mt-6">
                            <div class="relative overflow-hidden border border-white/10 bg-[#181A1D] p-5">
                                <img
                                    :src="currentTrack.imageUrl"
                                    :alt="currentTrack.imageAlt"
                                    class="absolute inset-0 h-full w-full object-cover opacity-20"
                                    loading="lazy"
                                />
                                <div class="absolute inset-0 bg-[#111214]/75" aria-hidden="true" />

                                <div class="relative z-10 flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h2 class="font-display text-lg font-medium leading-snug tracking-[-0.02em] text-[#F3F1EC]">
                                            {{ currentTrack.adTitle }}
                                        </h2>
                                        <p class="mt-1.5 text-sm text-[#A1A19D]">
                                            {{ currentTrack.adSubtitle }}
                                        </p>
                                    </div>
                                    <span class="rounded-full border border-white/20 bg-[#111214]/80 px-3 py-1 text-xs font-medium text-[#F3F1EC]">
                                        {{ currentTrack.adTag }}
                                    </span>
                                </div>
                            </div>

                            <div v-if="!isSubmitted" class="mt-5 space-y-2.5">
                                <button
                                    v-for="item in currentTrack.criteria"
                                    :key="item.id"
                                    type="button"
                                    class="flex w-full items-center justify-between border px-4 py-3 text-left transition-colors"
                                    :class="
                                        currentSelection.includes(item.id)
                                            ? 'border-white/30 bg-white/[0.04] text-[#F3F1EC]'
                                            : 'border-white/10 bg-transparent text-[#A1A19D] hover:border-white/25'
                                    "
                                    :aria-pressed="currentSelection.includes(item.id)"
                                    @click="toggleCriterion(item.id)"
                                >
                                    <div>
                                        <span class="block text-xs text-[#A1A19D]">{{ item.label }}:</span>
                                        <span class="block text-sm font-medium text-[#F3F1EC]">{{ item.value }}</span>
                                    </div>
                                    <Check
                                        class="h-4 w-4 shrink-0"
                                        :class="currentSelection.includes(item.id) ? 'text-[#D9481E]' : 'text-white/25'"
                                    />
                                </button>

                                <div class="pt-3">
                                    <button
                                        type="button"
                                        class="inline-flex w-full min-h-[46px] items-center justify-center rounded-full bg-[#D9481E] px-6 py-3 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#C13E18]"
                                        @click="submitSimulation"
                                    >
                                        {{ HERO_COPY.submitButton }}
                                    </button>
                                </div>
                            </div>

                            <div
                                v-else
                                class="mt-5 border border-[#D9481E]/50 bg-[#181A1D] p-6"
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
