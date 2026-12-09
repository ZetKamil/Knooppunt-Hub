<script setup>
const steps = [
    {
        code: '01',
        title: 'Passieve vakmensen bereiken',
        description:
            'Lokale Meta-campagnes binnen een straal van 15 tot 25 km spreken werkende chauffeurs en stielmannen aan met een concreet aanbod.',
    },
    {
        code: '02',
        title: 'Drempel wegnemen (Zero-CV)',
        description:
            'Een kandidaat op de werf of in de cabine heeft geen pdf-cv bij de hand. Via drie vragen op de smartphone solliciteert hij in 45 seconden.',
    },
    {
        code: '03',
        title: 'Bellen binnen 5 minuten',
        description:
            'Zodra iemand verzendt, ontvangt u direct een sms en een wachtwoordloze Magic Link. Wie eerst belt, neemt de vakman aan.',
    },
    {
        code: '04',
        title: 'Volledige controle & AVG/GDPR',
        description:
            'Uw eigen kandidatenlijst, wekelijks werklog en automatische AVG-verwijdering na 30 dagen bij afwijzing (of 6–12 maanden met aparte toestemming).',
    },
];
</script>

<template>
    <section id="aanpak" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6">
            <div class="max-w-3xl">
                <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#5A5955]">
                    <span class="font-mono text-xs tabular-nums text-[#D9481E]">03</span>
                    <span>Werkwijze</span>
                </div>
                <h2 class="mt-4 font-display text-3xl font-medium leading-[1.06] tracking-[-0.03em] text-[#111214] sm:text-5xl">
                    Vier stappen van advertentie
                    <span class="font-serif font-normal italic text-[#5A5955]">naar eigen aanwerving.</span>
                </h2>
            </div>

            <div class="mt-16 divide-y divide-[var(--line-hairline)] border-y border-[var(--line-hairline)]">
                <div
                    v-for="step in steps"
                    :key="step.code"
                    class="grid gap-4 py-9 lg:grid-cols-12 lg:items-baseline lg:gap-8"
                >
                    <div class="lg:col-span-2">
                        <span class="font-mono text-2xl font-medium tabular-nums text-[#D9481E] sm:text-3xl">
                            {{ step.code }}
                        </span>
                    </div>

                    <div class="lg:col-span-4">
                        <h3 class="font-display text-xl font-medium tracking-[-0.02em] text-[#111214]">
                            {{ step.title }}
                        </h3>
                    </div>

                    <div class="lg:col-span-6">
                        <p class="text-base leading-relaxed text-[#5A5955]">
                            {{ step.description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
