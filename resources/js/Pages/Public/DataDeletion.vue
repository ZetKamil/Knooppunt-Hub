<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import BrandLogo from '@/Components/BrandLogo.vue';

defineProps({
    agency: {
        type: Object,
        default: () => ({
            brand_name: 'Knooppunt Hub',
            privacy_email: 'privacy@knooppunthub.be',
        }),
    },
});
</script>

<template>
    <div class="min-h-screen bg-[var(--bg-canvas)] text-[var(--ink-primary)] antialiased">
        <Head title="Gegevensverwijdering — Knooppunt Hub" />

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
            <article class="space-y-6 border-y border-[var(--line-hairline)] py-10">
                <header class="border-b border-[var(--line-hairline)] pb-6">
                    <div class="flex items-center gap-2 text-xs font-medium uppercase tracking-widest text-[#5A5955]">
                        <span class="h-2 w-2 rounded-full bg-[#D9481E]" aria-hidden="true" />
                        <span>Meta &amp; AVG · Gegevensverwijdering</span>
                    </div>
                    <h1 class="mt-3 font-display text-3xl font-medium tracking-[-0.03em] text-[#111214] sm:text-4xl">
                        Verzoek tot gegevensverwijdering
                    </h1>
                </header>

                <p class="text-base leading-relaxed text-[#5A5955]">
                    Wilt u uw persoonsgegevens (ingediend via een formulier op deze website of via Meta Lead Ads)
                    vroegtijdig laten verwijderen vóór het verstrijken van de standaard bewaartermijn van <span class="font-mono text-sm tabular-nums text-[#111214]">30</span> dagen?
                </p>

                <ol class="list-decimal space-y-3 pl-5 text-base leading-relaxed text-[#5A5955]">
                    <li>
                        Stuur een e-mail naar
                        <a
                            :href="`mailto:${agency.privacy_email}?subject=Verwijdering%20persoonsgegevens`"
                            class="font-medium text-[#111214] underline decoration-[#111214]/35 underline-offset-4 hover:decoration-[#111214]"
                        >
                            {{ agency.privacy_email }}
                        </a>
                        met als onderwerp <strong class="font-medium text-[#111214]">&quot;Verwijdering persoonsgegevens&quot;</strong>.
                    </li>
                    <li>
                        Vermeld uw volledige naam en het telefoonnummer of e-mailadres waarmee u zich heeft aangemeld.
                    </li>
                    <li>
                        Wij verwijderen uw profiel en bijbehorende activiteiten binnen maximaal
                        <strong class="font-medium text-[#111214]"><span class="font-mono text-sm tabular-nums">72</span> uur</strong> en sturen u een bevestiging.
                    </li>
                </ol>

                <div class="border-t border-[var(--line-hairline)] pt-6 text-base text-[#5A5955]">
                    Meer informatie over onze gegevensverwerking vindt u in onze
                    <Link :href="route('privacy')" class="font-medium text-[#111214] underline decoration-[#111214]/35 underline-offset-4 hover:decoration-[#111214]">
                        privacyverklaring
                    </Link>.
                </div>
            </article>
        </main>
    </div>
</template>
