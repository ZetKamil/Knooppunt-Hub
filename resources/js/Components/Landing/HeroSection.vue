<script setup>
import { computed, ref } from 'vue';
import { Check } from '@lucide/vue';

const activeTrack = ref('bouw');

const tracks = {
    bouw: {
        id: 'bouw',
        tabLabel: 'Bouw · Dakwerker',
        adTitle: 'Gezocht: Dakwerker · Regio Roeselare',
        adCopy: 'Vast contract, eigen camionette en loon volgens PC 124. Solliciteer in 45 seconden zonder pdf-cv.',
        adTag: 'Vast contract · PC 124',
        imageUrl: 'https://images.unsplash.com/photo-1635424709870-cdc6e64f0e20?auto=format&fit=crop&w=900&q=75',
        imageAlt: 'Dakwerkers aan het werk op een dak',
        criteria: [
            { id: 'ervaring', label: 'Ervaring', value: '5+ jaar op daken' },
            { id: 'rijbewijs', label: 'Rijbewijs', value: 'Rijbewijs B geldig' },
            { id: 'regio', label: 'Regio', value: 'Binnen 15 km van Roeselare' },
        ],
    },
    transport: {
        id: 'transport',
        tabLabel: 'Transport · Chauffeur C/CE',
        adTitle: 'Gezocht: Chauffeur C/CE · Regio Roeselare',
        adCopy: 'Dagritten vanuit Roeselare met vaste trekker. Loon volgens PC 140.03 en snelle opstart zonder cv.',
        adTag: 'Vaste wagen · PC 140.03',
        imageUrl: 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=900&q=75',
        imageAlt: 'Vrachtwagen onderweg op de snelweg',
        criteria: [
            { id: 'ervaring', label: 'Ervaring', value: 'Code 95 & bestuurderskaart' },
            { id: 'rijbewijs', label: 'Rijbewijs', value: 'Rijbewijs CE geldig' },
            { id: 'regio', label: 'Regio', value: 'Binnen 25 km van depot' },
        ],
    },
};

const selectedByTrack = ref({
    bouw: ['ervaring', 'rijbewijs', 'regio'],
    transport: ['ervaring', 'rijbewijs', 'regio'],
});

const currentTrack = computed(() => tracks[activeTrack.value]);

const currentSelection = computed(() => selectedByTrack.value[activeTrack.value]);

const toggleCriterion = (id) => {
    const current = selectedByTrack.value[activeTrack.value];
    selectedByTrack.value[activeTrack.value] = current.includes(id)
        ? current.filter((item) => item !== id)
        : [...current, id];
};
</script>

<template>
    <section class="bg-[var(--bg-canvas)] pb-24">
        <div class="mx-auto max-w-7xl px-6">
            <!-- PAS GÓRNY: Monumentalny nagłówek -->
            <div class="pt-14 pb-12 lg:pt-20">
                <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[var(--ink-muted)]">
                    <span class="h-2 w-2 rounded-full bg-[#D9481E]" aria-hidden="true" />
                    <span>West-Vlaanderen · Bouw, Techniek &amp; Transport</span>
                </div>

                <h1 class="mt-6 font-display text-[clamp(2.8rem,6.4vw,5.75rem)] font-medium leading-[0.96] tracking-[-0.04em] text-[#111214]">
                    <span class="block overflow-hidden pb-1">
                        <span class="hero-reveal-line block">
                            Vaste vakmensen en chauffeurs C/CE.
                        </span>
                    </span>
                    <span class="block overflow-hidden pb-2">
                        <span class="hero-reveal-line hero-reveal-line-delay block font-serif font-normal italic text-[#5A5955]">
                            Zonder interimkosten.
                        </span>
                    </span>
                </h1>
            </div>

            <!-- PAS DOLNY: Kontrastowy układ 4 / 8 -->
            <div class="grid gap-10 border-t border-[var(--line-hairline)] pt-10 lg:grid-cols-12 lg:gap-12">
                <div class="flex flex-col justify-between gap-8 lg:col-span-4">
                    <div>
                        <p class="text-base leading-relaxed text-[#5A5955]">
                            We bereiken werkende vakmensen binnen <span class="font-mono tabular-nums text-[#111214]">25</span> km rond uw zaak via Meta, filteren in <span class="font-mono tabular-nums text-[#111214]">45</span> seconden zonder cv en sturen gekwalificeerde kandidaten direct naar uw gsm.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-5">
                            <a
                                href="#contact"
                                class="inline-flex items-center justify-center rounded-full bg-[#111214] px-6 py-3 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C]"
                            >
                                Plan 15 min kennismaking →
                            </a>

                            <a
                                href="#live-systeem"
                                class="text-sm font-medium text-[#111214] underline decoration-[#111214]/35 underline-offset-4 transition-colors hover:decoration-[#111214]"
                            >
                                Bekijk live voorbeeld ↓
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-2 text-xs font-medium text-[#5A5955]">
                        <span>Geen 6 maanden lock-in</span>
                        <span class="h-3.5 w-px bg-[var(--line-hairline)]" aria-hidden="true" />
                        <span>Ad-budget op eigen kaart</span>
                    </div>
                </div>

                <!-- Prawa kolumna: Perspektywa kandydata (Meta Ads + Zero-CV) -->
                <div class="lg:col-span-8">
                    <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-[#111214] p-6 text-[#F3F1EC] sm:p-8">
                        <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-5 sm:flex-row sm:items-center">
                            <div class="flex items-center gap-2.5 text-sm font-medium text-[#F3F1EC]">
                                <span class="h-2 w-2 rounded-full bg-[#D9481E]" aria-hidden="true" />
                                <span>Kandidaatweergave · Meta Ads + Zero-CV</span>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="track in Object.values(tracks)"
                                    :key="track.id"
                                    type="button"
                                    class="rounded-full px-3.5 py-1.5 text-xs font-medium transition-colors"
                                    :class="
                                        activeTrack === track.id
                                            ? 'bg-[#D9481E] text-[#F3F1EC]'
                                            : 'border border-white/15 bg-transparent text-[#A1A19D] hover:border-white/30 hover:text-[#F3F1EC]'
                                    "
                                    @click="activeTrack = track.id"
                                >
                                    {{ track.tabLabel }}
                                </button>
                            </div>
                        </div>

                        <div class="mt-6 grid gap-6 md:grid-cols-2">
                            <!-- Lewa: Podgląd lokalnej reklamy Meta ze zdjęciem z Unsplash -->
                            <div class="relative flex min-h-[280px] flex-col justify-between overflow-hidden border border-white/15 bg-[#181A1D]">
                                <img
                                    :src="currentTrack.imageUrl"
                                    :alt="currentTrack.imageAlt"
                                    class="absolute inset-0 h-full w-full object-cover opacity-35"
                                    loading="lazy"
                                />
                                <div class="absolute inset-0 bg-[#111214]/65" aria-hidden="true" />

                                <div class="relative z-10 flex h-full flex-col justify-between p-5">
                                    <div class="flex items-center justify-between border-b border-white/15 pb-3">
                                        <span class="text-sm font-medium text-[#F3F1EC]">
                                            <span class="font-mono text-xs tabular-nums text-[#D9481E]">01</span>
                                            Meta-advertentie
                                        </span>
                                        <span class="rounded-full border border-white/20 bg-[#111214]/80 px-3 py-0.5 text-xs font-medium text-[#F3F1EC]">
                                            {{ currentTrack.adTag }}
                                        </span>
                                    </div>

                                    <div class="mt-8">
                                        <h2 class="font-display text-lg font-medium leading-snug tracking-[-0.02em] text-[#F3F1EC]">
                                            {{ currentTrack.adTitle }}
                                        </h2>
                                        <p class="mt-2 text-sm leading-relaxed text-[#F3F1EC]/90">
                                            {{ currentTrack.adCopy }}
                                        </p>
                                    </div>

                                    <div class="mt-6 flex items-center justify-between border-t border-white/15 pt-4">
                                        <span class="text-sm text-[#A1A19D]">
                                            Geen pdf-cv vereist
                                        </span>
                                        <span class="rounded-full bg-[#F3F1EC] px-4 py-1.5 text-xs font-medium text-[#111214]">
                                            Start <span class="font-mono tabular-nums">45s</span> test
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Prawa: 3 klikalne kafelki kwalifikacji Zero-CV -->
                            <div class="flex flex-col justify-between border border-white/10 p-5">
                                <div>
                                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                                        <span class="text-sm font-medium text-[#F3F1EC]">
                                            <span class="font-mono text-xs tabular-nums text-[#D9481E]">02</span>
                                            Zero-CV kwalificatie
                                        </span>
                                        <span class="font-mono text-xs tabular-nums text-[#D9481E]">
                                            {{ currentSelection.length }}/3
                                        </span>
                                    </div>

                                    <p class="mt-4 text-sm text-[#A1A19D]">
                                        De kandidaat tikt drie criteria aan op zijn smartphone:
                                    </p>

                                    <div class="mt-4 space-y-2.5">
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
                                                <span class="block text-xs text-[#A1A19D]">{{ item.label }}</span>
                                                <span class="block text-sm font-medium text-[#F3F1EC]">{{ item.value }}</span>
                                            </div>
                                            <Check
                                                class="h-4 w-4 shrink-0"
                                                :class="currentSelection.includes(item.id) ? 'text-[#D9481E]' : 'text-white/25'"
                                            />
                                        </button>
                                    </div>
                                </div>

                                <div class="mt-5 flex items-center justify-between border-t border-white/10 pt-4 text-sm">
                                    <span class="text-[#A1A19D]">Verzonden zonder account</span>
                                    <span class="font-medium text-[#F3F1EC]">
                                        <span class="font-mono text-xs tabular-nums text-[#D9481E]">00:45s</span> doorlooptijd
                                    </span>
                                </div>
                            </div>
                        </div>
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
</style>
