<script setup>
import { ref } from 'vue';
import { ChevronDown } from '@lucide/vue';

const openIndex = ref(0);

const faqs = [
    {
        question: 'Werkt Meta Ads echt voor dakwerkers, metselaars en chauffeurs C/CE?',
        answer: 'Ja. Werkende vakmensen en chauffeurs zitten overdag op de werf of in de camion. Ze scrollen ’s avonds door Facebook en Instagram, niet door VDAB of Indeed. Met lokale campagnes bereiken we precies die passieve kandidaten.',
    },
    {
        question: 'Krijg ik geen sollicitanten zonder de juiste attesten of rijbewijs?',
        answer: 'Elke kandidaat doorloopt eerst ons mobiele formulier met gerichte vragen (bijvoorbeeld rijbewijs C/CE, Code 95, VCA of woonplaats). Zo ziet u meteen wie voldoet voor u terugbelt.',
    },
    {
        question: 'Waarom werken jullie niet met een 6-maandencontract zoals andere bureaus?',
        answer: 'Een systeem dat werkt heeft geen langdurige lock-in nodig. Na de opstart kan u maandelijks flexibel opzeggen zonder wurgcontract.',
    },
    {
        question: 'Hoe werkt het advertentiebudget bij Meta?',
        answer: 'U koppelt uw eigen betaalkaart in uw Meta Business Manager. Het mediabudget gaat rechtstreeks naar Meta — wij nemen geen marge op uw advertentiebudget.',
    },
    {
        question: 'Is het systeem volledig in orde met de Belgische AVG/GDPR en Meta Lead Ads?',
        answer: 'Ja. Kandidaten geven expliciete toestemming bij het indienen, gegevens worden automatisch gewist na 30 dagen bij afwijzing (tenzij gekozen voor de wervingsreserve van 6–12 maanden), en Meta Lead Ads-synchronisatie verloopt via een beveiligde koppeling.',
    },
    {
        question: 'Hoe snel kunnen we live gaan?',
        answer: 'Na onze kennismaking van 15 minuten en een korte briefing staan uw wervingspagina, sms-meldingen en eerste advertenties binnen enkele werkdagen live.',
    },
];

const toggle = (index) => {
    openIndex.value = openIndex.value === index ? null : index;
};
</script>

<template>
    <section id="faq" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
                <div class="lg:sticky lg:top-28 lg:col-span-5">
                    <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#5A5955]">
                        <span class="font-mono text-xs tabular-nums text-[#D9481E]">06</span>
                        <span>Vragen</span>
                    </div>
                    <h2 class="mt-4 font-display text-3xl font-medium leading-[1.06] tracking-[-0.03em] text-[#111214] sm:text-5xl">
                        Veelgestelde
                        <span class="block font-serif font-normal italic text-[#5A5955]">vragen.</span>
                    </h2>
                    <p class="mt-4 max-w-sm text-base leading-relaxed text-[#5A5955]">
                        Duidelijke antwoorden over onze werkwijze, mediabudget en AVG-regels.
                    </p>
                </div>

                <div class="divide-y divide-[var(--line-hairline)] border-y border-[var(--line-hairline)] lg:col-span-7">
                    <div v-for="(item, index) in faqs" :key="item.question">
                        <button
                            type="button"
                            class="flex w-full items-center justify-between gap-6 py-6 text-left"
                            :aria-expanded="openIndex === index"
                            @click="toggle(index)"
                        >
                            <span class="font-display text-lg font-medium tracking-[-0.01em] text-[#111214]">
                                {{ item.question }}
                            </span>
                            <ChevronDown
                                class="h-5 w-5 shrink-0 text-[#5A5955] transition-transform duration-200"
                                :class="{ 'rotate-180 text-[#D9481E]': openIndex === index }"
                            />
                        </button>

                        <div
                            v-show="openIndex === index"
                            class="pb-6 pr-8 text-base leading-relaxed text-[#5A5955]"
                        >
                            {{ item.answer }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
