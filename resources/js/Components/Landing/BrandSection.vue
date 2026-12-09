<script setup>
const pillars = [
    {
        code: '01',
        title: 'Lokale focus',
        description: 'West-Vlaanderen: bouw, techniek & transport',
    },
    {
        code: '02',
        title: 'Eigen technologie',
        description: 'Zero-CV funnel + direct portaal, geen spreadsheets',
    },
    {
        code: '03',
        title: 'Volledige transparantie',
        description: 'Geen 6 maanden lock-in, ad-budget op eigen kaart',
    },
];
</script>

<template>
    <section class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-6">
                    <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#5A5955]">
                        <span class="font-mono text-xs tabular-nums text-[#D9481E]">01</span>
                        <span>Knooppunt Hub</span>
                    </div>

                    <h2 class="mt-4 font-display text-3xl font-medium leading-[1.05] tracking-[-0.03em] text-[#111214] sm:text-5xl">
                        Gebouwd voor de werf en de weg.
                        <span class="block font-serif font-normal italic text-[#5A5955]">
                            Niet voor HR-bureaus.
                        </span>
                    </h2>
                </div>

                <div class="space-y-5 lg:col-span-6 lg:pt-8">
                    <p class="text-base leading-relaxed text-[#111214] sm:text-lg">
                        Knooppunt Hub is opgezet voor Vlaamse KMO’s in de bouw, techniek en het transport die vaste mensen zoeken zonder uitzendkantoren te blijven betalen.
                    </p>
                    <p class="text-base leading-relaxed text-[#5A5955]">
                        We combineren gerichte lokale Meta-campagnes met onze eigen technologie: een mobiele pre-kwalificatie zonder pdf-cv en een directe sms-koppeling naar uw gsm en portaal.
                    </p>
                </div>
            </div>

            <div class="mt-16 grid divide-y divide-[var(--line-hairline)] border-y border-[var(--line-hairline)] lg:grid-cols-3 lg:divide-x lg:divide-y-0">
                <div
                    v-for="pillar in pillars"
                    :key="pillar.code"
                    class="py-7 lg:px-8 lg:first:pl-0 lg:last:pr-0"
                >
                    <span class="font-mono text-xs font-medium tabular-nums text-[#D9481E]">
                        {{ pillar.code }}
                    </span>
                    <h3 class="mt-3 font-display text-xl font-medium tracking-[-0.02em] text-[#111214]">
                        {{ pillar.title }}
                    </h3>
                    <p class="mt-2 text-base leading-relaxed text-[#5A5955]">
                        {{ pillar.description }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
