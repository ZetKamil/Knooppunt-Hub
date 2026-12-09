<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import BrandLogo from '@/Components/BrandLogo.vue';

defineProps({
    agency: {
        type: Object,
        default: () => ({
            brand_name: 'Knooppunt Hub',
            legal_name: 'Knooppunt Hub',
            legal_form: 'Eenmanszaak / BV',
            street_address: 'Roeselare, West-Vlaanderen',
            kbo_number: 'KBO-nummer in aanvraag',
            vat_number: 'BTW-nummer in aanvraag',
            privacy_email: 'privacy@knooppunthub.be',
        }),
    },
});
</script>

<template>
    <div class="min-h-screen bg-[var(--bg-canvas)] text-[var(--ink-primary)] antialiased">
        <Head title="Privacyverklaring — Knooppunt Hub" />

        <header class="border-b border-[var(--line-hairline)] bg-[var(--bg-canvas)]">
            <div class="mx-auto flex max-w-4xl items-center justify-between px-6 py-4">
                <Link :href="route('home')">
                    <BrandLogo variant="light" :brand-name="agency.brand_name" />
                </Link>

                <Link
                    :href="route('home')"
                    class="inline-flex items-center gap-2 text-sm font-medium text-[#5A5955] transition-colors hover:text-[#111214]"
                >
                    <ArrowLeft class="h-4 w-4" />
                    <span>Terug naar startpagina</span>
                </Link>
            </div>
        </header>

        <main class="mx-auto max-w-4xl px-6 py-12 lg:py-16">
            <article class="space-y-8 border-y border-[var(--line-hairline)] py-10">
                <header class="border-b border-[var(--line-hairline)] pb-6">
                    <div class="flex items-center gap-2 text-xs font-medium uppercase tracking-widest text-[#5A5955]">
                        <span class="h-2 w-2 rounded-full bg-[#D9481E]" aria-hidden="true" />
                        <span>Compliance · AVG &amp; GDPR</span>
                    </div>
                    <h1 class="mt-3 font-display text-3xl font-medium tracking-[-0.03em] text-[#111214] sm:text-4xl">
                        Privacyverklaring (AVG / GDPR)
                    </h1>
                    <p class="mt-2 text-sm text-[#5A5955]">
                        Laatst bijgewerkt: december <span class="font-mono text-xs tabular-nums">2026</span>
                    </p>
                </header>

                <section class="space-y-2 text-base leading-relaxed text-[#5A5955]">
                    <h2 class="font-display text-lg font-medium text-[#111214]">
                        <span class="font-mono text-sm tabular-nums text-[#D9481E]">01</span> · Verwerkingsverantwoordelijke &amp; platform
                    </h2>
                    <p>
                        Deze privacyverklaring is van toepassing op de diensten van
                        <strong class="font-medium text-[#111214]">{{ agency.legal_name }}</strong>
                        ({{ agency.legal_form }}, {{ agency.street_address }}, KBO: <span class="font-mono text-xs tabular-nums text-[#111214]">{{ agency.kbo_number }}</span>, BTW: <span class="font-mono text-xs tabular-nums text-[#111214]">{{ agency.vat_number }}</span>).
                    </p>
                </section>

                <section class="space-y-2 text-base leading-relaxed text-[#5A5955]">
                    <h2 class="font-display text-lg font-medium text-[#111214]">
                        <span class="font-mono text-sm tabular-nums text-[#D9481E]">02</span> · Welke gegevens verwerken wij (inclusief Meta Lead Ads)?
                    </h2>
                    <p>
                        Via het Knooppunt Hub-platform verwerken wij sollicitatie- en contactgegevens (naam, telefoonnummer,
                        e-mailadres en antwoorden op pre-kwalificatievragen) die worden ingediend via een wervingsformulier
                        of gesynchroniseerd vanuit <strong class="font-medium text-[#111214]">Meta Lead Ads (<code class="font-mono text-xs">leads_retrieval</code>)</strong>
                        namens de werkgever waarbij u solliciteert.
                    </p>
                    <p>
                        De verwerking gebeurt uitsluitend op basis van uw uitdrukkelijke toestemming en om uw sollicitatie of
                        aanvraag te behandelen. Wij verkopen geen persoonsgegevens aan derden.
                    </p>
                </section>

                <section class="space-y-2 text-base leading-relaxed text-[#5A5955]">
                    <h2 class="font-display text-lg font-medium text-[#111214]">
                        <span class="font-mono text-sm tabular-nums text-[#D9481E]">03</span> · Bewaartermijn (Belgische AVG-normen)
                    </h2>
                    <p>
                        Gegevens van afgewezen kandidaten worden standaard <strong class="font-medium text-[#111214]"><span class="font-mono text-sm tabular-nums">30</span> dagen</strong>
                        na afwijzing bewaard en daarna automatisch en definitief verwijderd. Enkel indien u uitdrukkelijk
                        toestemming geeft voor de wervingsreserve, bewaren wij uw gegevens maximaal
                        <strong class="font-medium text-[#111214]"><span class="font-mono text-sm tabular-nums">6</span> tot <span class="font-mono text-sm tabular-nums">12</span> maanden</strong>.
                    </p>
                </section>

                <section class="space-y-2 text-base leading-relaxed text-[#5A5955]">
                    <h2 class="font-display text-lg font-medium text-[#111214]">
                        <span class="font-mono text-sm tabular-nums text-[#D9481E]">04</span> · Uw rechten &amp; gegevensverwijdering
                    </h2>
                    <p>
                        U heeft te allen tijde recht op inzage, correctie of verwijdering van uw persoonsgegevens. Raadpleeg
                        onze pagina voor
                        <Link :href="route('data-deletion')" class="font-medium text-[#111214] underline decoration-[#111214]/35 underline-offset-4 hover:decoration-[#111214]">
                            gegevensverwijdering
                        </Link>
                        of neem contact op via
                        <a :href="`mailto:${agency.privacy_email}`" class="font-medium text-[#111214] underline decoration-[#111214]/35 underline-offset-4 hover:decoration-[#111214]">
                            {{ agency.privacy_email }}
                        </a>.
                    </p>
                </section>
            </article>
        </main>
    </div>
</template>
