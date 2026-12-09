<script setup>
import { Check } from '@lucide/vue';

const pilotFeatures = [
    'Volledige lokale Meta-campagne rond uw vestiging',
    'Eigen werkenbij-pagina zonder pdf-cv',
    'Direct klantenportaal + wachtwoordloze sms-alerts',
];

const standardFeatures = [
    'Maandelijks opzegbaar (7 dagen opzegtermijn)',
    'Volledig Knooppunt Hub-portaal + wekelijks rapport',
    'Garantie: min. 5–8 lokale kandidaten in 30 dagen, of maand 2 aan € 0 bureaukost',
];
</script>

<template>
    <section id="prijzen" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6">
            <div class="max-w-3xl">
                <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#5A5955]">
                    <span class="font-mono text-xs tabular-nums text-[#D9481E]">05</span>
                    <span>Prijzen</span>
                </div>

                <h2 class="mt-4 font-display text-3xl font-medium leading-[1.06] tracking-[-0.03em] text-[#111214] sm:text-5xl">
                    Heldere prijzen.
                    <span class="font-serif font-normal italic text-[#5A5955]">Geen 6 maanden lock-in.</span>
                </h2>
            </div>

            <div class="mt-16 grid divide-y divide-[var(--line-hairline)] border-t border-[var(--line-hairline)] lg:grid-cols-2 lg:divide-x lg:divide-y-0">
                <!-- Kolumna 1: Founding Pilot -->
                <div class="flex flex-col justify-between py-10 lg:pr-12">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-widest text-[#D9481E]">
                            Founding Pilot · Beperkt aantal plaatsen
                        </p>

                        <p class="mt-5 font-mono text-3xl font-medium tracking-tight tabular-nums text-[#111214] sm:text-4xl">
                            € 495 – € 750
                        </p>
                        <p class="mt-2 text-sm text-[#5A5955]">
                            eenmalige opstartmaand, daarna <span class="font-mono tabular-nums text-[#111214]">€ 850</span>/mnd
                        </p>

                        <p class="mt-6 text-base leading-relaxed text-[#5A5955]">
                            Voor de eerste pilotbedrijven in ruil voor een korte review na behaalde resultaten. Alles ingericht om direct met een vaste instroom te starten.
                        </p>

                        <ul class="mt-8 space-y-3 border-t border-[var(--line-hairline)] pt-6 text-base text-[#111214]">
                            <li
                                v-for="feature in pilotFeatures"
                                :key="feature"
                                class="flex items-start gap-3"
                            >
                                <Check class="mt-1 h-4 w-4 shrink-0 text-[#D9481E]" />
                                <span>{{ feature }}</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-10">
                        <a
                            href="#contact"
                            class="inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#111214] px-7 py-3 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C]"
                        >
                            Vraag Founding Pilot aan →
                        </a>
                    </div>
                </div>

                <!-- Kolumna 2: Standaard Traject -->
                <div class="flex flex-col justify-between py-10 lg:pl-12">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-widest text-[#5A5955]">
                            Standaard Traject
                        </p>

                        <p class="mt-5 font-mono text-3xl font-medium tracking-tight tabular-nums text-[#111214] sm:text-4xl">
                            € 950 / maand
                        </p>
                        <p class="mt-2 text-sm text-[#5A5955]">
                            + <span class="font-mono tabular-nums text-[#111214]">€ 1.250</span> eenmalige setup
                        </p>

                        <p class="mt-6 text-base leading-relaxed text-[#5A5955]">
                            Volledige ontzorging en doorlopende campagne-optimalisatie op maat van uw openstaande vacatures in West-Vlaanderen.
                        </p>

                        <ul class="mt-8 space-y-3 border-t border-[var(--line-hairline)] pt-6 text-base text-[#111214]">
                            <li
                                v-for="feature in standardFeatures"
                                :key="feature"
                                class="flex items-start gap-3"
                            >
                                <Check class="mt-1 h-4 w-4 shrink-0 text-[#D9481E]" />
                                <span>{{ feature }}</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-10">
                        <a
                            href="#contact"
                            class="inline-flex min-h-[48px] items-center justify-center rounded-full border border-[#111214] px-7 py-3 text-sm font-medium text-[#111214] transition-colors hover:bg-[#EAE7E0]"
                        >
                            Plan kennismaking →
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-[var(--line-hairline)] pt-6">
                <p class="text-sm text-[#5A5955]">
                    Uw advertentiebudget (<span class="font-mono tabular-nums text-[#111214]">€ 400 – € 600</span>/mnd) betaalt u rechtstreeks met uw eigen kaart aan Meta. <span class="font-mono tabular-nums text-[#111214]">100%</span> transparant, zonder verborgen marge.
                </p>
            </div>
        </div>
    </section>
</template>
