<script setup>
import { ref } from 'vue';
import { PhoneCall, ExternalLink, Check } from '@lucide/vue';

const steps = [
    {
        id: 1,
        code: '01',
        title: 'SMS-alert na 18 seconden',
        summary: 'Zodra een kandidaat verzendt, krijgt u direct een sms met antwoorden en belknop.',
    },
    {
        id: 2,
        code: '02',
        title: 'Wachtwoordloze Magic Link',
        summary: 'Open het volledige dossier met één tik op uw gsm zonder paswoord te zoeken.',
    },
    {
        id: 3,
        code: '03',
        title: 'Statusbord: Nieuw → Aangenomen',
        summary: 'Houd elke sollicitant overzichtelijk bij van eerste oproep tot contract.',
    },
    {
        id: 4,
        code: '04',
        title: 'Transparant Klantenportaal',
        summary: 'Live zicht op uw Meta-kaartuitgaven én een wekelijks logboek van onze acties.',
    },
];

const activeStep = ref(1);

const selectStep = (stepId) => {
    activeStep.value = stepId;
};
</script>

<template>
    <section id="live-demo" class="py-8">
        <div class="mx-4 rounded-3xl border border-white/10 bg-[#111214] px-6 py-20 text-[#F3F1EC] sm:mx-6 sm:px-10 lg:mx-8 lg:px-14 lg:py-28">
            <div class="mx-auto max-w-7xl">
                <div class="border-b border-white/10 pb-10">
                    <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#A1A19D]">
                        <span class="font-mono text-xs tabular-nums text-[#D9481E]">02</span>
                        <span>Zaakvoerder &amp; Portaal</span>
                    </div>
                    <h2 class="mt-4 max-w-3xl font-display text-3xl font-medium leading-[1.06] tracking-[-0.03em] text-[#F3F1EC] sm:text-5xl">
                        Wat u als zaakvoerder ziet
                        <span class="font-serif font-normal italic text-[#A1A19D]">zodra iemand solliciteert.</span>
                    </h2>
                </div>

                <div class="mt-12 grid gap-10 lg:grid-cols-12 lg:items-start">
                    <div class="divide-y divide-white/10 border-y border-white/10 lg:col-span-5">
                        <button
                            v-for="step in steps"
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
                                <!-- 01: SMS-alert na 18 seconden -->
                                <div v-if="activeStep === 1" key="step-1" class="space-y-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                        <span class="text-sm font-medium text-[#A1A19D]">
                                            SMS naar zaakvoerder · Bouwbedrijf De Vos
                                        </span>
                                        <span class="text-sm font-medium text-[#D9481E]">
                                            Afgeleverd in <span class="font-mono text-xs tabular-nums">00:18s</span>
                                        </span>
                                    </div>

                                    <div class="border border-white/10 bg-[#111214] p-6">
                                        <p class="text-xs font-medium uppercase tracking-widest text-[#D9481E]">
                                            Nieuwe gekwalificeerde kandidaat
                                        </p>
                                        <p class="mt-3 font-display text-xl font-medium text-[#F3F1EC]">
                                            Pieter V. — Dakwerker (Roeselare)
                                        </p>
                                        <p class="mt-2 text-base leading-relaxed text-[#A1A19D]">
                                            5+ jaar ervaring op hellende en platte daken · Rijbewijs B · Woont op <span class="font-mono text-sm tabular-nums text-[#F3F1EC]">8</span> km van het depot.
                                        </p>

                                        <div class="mt-6 flex flex-wrap items-center gap-4 border-t border-white/10 pt-5">
                                            <span class="inline-flex items-center gap-2 rounded-full bg-[#D9481E] px-6 py-2.5 text-sm font-medium text-[#F3F1EC]">
                                                <PhoneCall class="h-4 w-4" />
                                                Bel nu (+32 478 12 •• ••)
                                            </span>
                                            <span class="text-sm text-[#A1A19D]">
                                                Direct doorverbinden zonder app
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- 02: Wachtwoordloze Magic Link -->
                                <div v-else-if="activeStep === 2" key="step-2" class="space-y-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                        <span class="text-sm font-medium text-[#A1A19D]">
                                            Dossier via eenmalige Magic Link
                                        </span>
                                        <span class="text-sm font-medium text-[#F3F1EC]">
                                            Geen wachtwoord nodig
                                        </span>
                                    </div>

                                    <div class="border border-white/10 bg-[#111214] p-6">
                                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
                                            <div>
                                                <p class="text-base font-medium text-[#F3F1EC]">
                                                    Pieter V. · Sollicitatie #104
                                                </p>
                                                <p class="mt-0.5 text-sm text-[#A1A19D]">
                                                    Beveiligde link · Geldig voor zaakvoerder
                                                </p>
                                            </div>
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 px-3.5 py-1.5 text-xs font-medium text-[#F3F1EC]">
                                                <ExternalLink class="h-3.5 w-3.5 text-[#D9481E]" />
                                                Direct geopend
                                            </span>
                                        </div>

                                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                            <div class="border border-white/10 p-3.5">
                                                <span class="block text-xs text-[#A1A19D]">Ervaring</span>
                                                <span class="mt-1 block text-sm font-medium text-[#F3F1EC]">5+ jaar dakwerken</span>
                                            </div>
                                            <div class="border border-white/10 p-3.5">
                                                <span class="block text-xs text-[#A1A19D]">AVG-bewaring</span>
                                                <span class="mt-1 block text-sm font-medium text-[#F3F1EC]">Toestemming vastgelegd</span>
                                            </div>
                                        </div>

                                        <div class="mt-5 flex flex-wrap gap-3">
                                            <span class="rounded-full bg-[#F3F1EC] px-5 py-2 text-sm font-medium text-[#111214]">
                                                Markeer als gebeld
                                            </span>
                                            <span class="rounded-full border border-white/20 px-5 py-2 text-sm font-medium text-[#F3F1EC]">
                                                Notitie toevoegen
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- 03: Statusbord (Nieuw -> Gebeld -> Aangenomen) -->
                                <div v-else-if="activeStep === 3" key="step-3" class="space-y-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                        <span class="text-sm font-medium text-[#A1A19D]">
                                            Kandidatenpipeline · Knooppunt Hub
                                        </span>
                                        <span class="text-sm text-[#A1A19D]">
                                            Geen losse Excel-bestanden
                                        </span>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-3">
                                        <div class="border border-white/10 bg-[#111214] p-4">
                                            <p class="text-sm font-medium text-[#A1A19D]">
                                                Nieuw (<span class="font-mono text-xs tabular-nums text-[#F3F1EC]">2</span>)
                                            </p>
                                            <div class="mt-3 space-y-2">
                                                <div class="border border-white/10 bg-[#181A1D] p-3 text-sm text-[#F3F1EC]">
                                                    Jonas M. · Izegem
                                                </div>
                                                <div class="border border-white/10 bg-[#181A1D] p-3 text-sm text-[#F3F1EC]">
                                                    Kobe L. · Tielt
                                                </div>
                                            </div>
                                        </div>

                                        <div class="border border-white/10 bg-[#111214] p-4">
                                            <p class="text-sm font-medium text-[#A1A19D]">
                                                Gebeld (<span class="font-mono text-xs tabular-nums text-[#F3F1EC]">1</span>)
                                            </p>
                                            <div class="mt-3 border border-white/10 bg-[#181A1D] p-3 text-sm text-[#F3F1EC]">
                                                Bram D. · Gesprek do <span class="font-mono text-xs tabular-nums">16:30</span>
                                            </div>
                                        </div>

                                        <div class="border border-[#D9481E] bg-[#111214] p-4">
                                            <p class="text-sm font-medium text-[#D9481E]">
                                                Aangenomen (<span class="font-mono text-xs tabular-nums">1</span>)
                                            </p>
                                            <div class="mt-3 border border-white/15 bg-[#181A1D] p-3 text-sm font-medium text-[#F3F1EC]">
                                                Pieter V. · Vast contract
                                            </div>
                                        </div>
                                    </div>

                                    <p class="text-sm leading-relaxed text-[#A1A19D]">
                                        Afgewezen kandidaten worden automatisch verwijderd na <span class="font-mono text-xs tabular-nums text-[#F3F1EC]">30</span> dagen volgens de Belgische AVG-regels.
                                    </p>
                                </div>

                                <!-- 04: Transparant Klantenportaal (uitgaven + logboek bureau) -->
                                <div v-else key="step-4" class="space-y-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
                                        <span class="text-sm font-medium text-[#A1A19D]">
                                            Klantenportaal · Budget &amp; Werklog
                                        </span>
                                        <span class="inline-flex items-center gap-2 text-sm font-medium text-[#F3F1EC]">
                                            <span class="h-2 w-2 rounded-full bg-[#D9481E]" aria-hidden="true" />
                                            Rechtstreeks op uw kaart
                                        </span>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-3">
                                        <div class="border border-white/10 bg-[#111214] p-5">
                                            <p class="text-sm text-[#A1A19D]">Uitgegeven op Meta</p>
                                            <p class="mt-2 font-mono text-3xl font-medium tabular-nums text-[#F3F1EC]">€420</p>
                                        </div>
                                        <div class="border border-white/10 bg-[#111214] p-5">
                                            <p class="text-sm text-[#A1A19D]">Kandidaten</p>
                                            <p class="mt-2 font-mono text-3xl font-medium tabular-nums text-[#F3F1EC]">9</p>
                                        </div>
                                        <div class="border border-white/10 bg-[#111214] p-5">
                                            <p class="text-sm text-[#A1A19D]">Kost / kandidaat</p>
                                            <p class="mt-2 font-mono text-3xl font-medium tabular-nums text-[#D9481E]">€46,60</p>
                                        </div>
                                    </div>

                                    <div class="border border-white/10 bg-[#111214] p-5">
                                        <p class="text-sm font-medium text-[#F3F1EC]">
                                            Logboek van onze acties (deze week)
                                        </p>
                                        <ul class="mt-3 space-y-2 text-sm text-[#A1A19D]">
                                            <li class="flex items-center gap-2.5">
                                                <Check class="h-4 w-4 shrink-0 text-[#D9481E]" />
                                                <span>Nieuwe advertentietekst Dakwerker Roeselare live gezet</span>
                                            </li>
                                            <li class="flex items-center gap-2.5">
                                                <Check class="h-4 w-4 shrink-0 text-[#D9481E]" />
                                                <span>Doelgroep aangescherpt op straal <span class="font-mono text-xs tabular-nums text-[#F3F1EC]">20</span> km rond uw depot</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </Transition>
                        </div>

                        <p class="mt-4 text-sm text-[#A1A19D]">
                            Voorbeeldscenario — „Bouwbedrijf De Vos (Roeselare)” is een fictief voorbeeld.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
