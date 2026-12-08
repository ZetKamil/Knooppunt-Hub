<script setup>
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-gray-50 px-4 py-12 text-gray-800 sm:px-6 lg:px-8">
        <Head title="Gegevensverwijdering — Knooppunt Hub" />

        <div class="mx-auto max-w-3xl space-y-6 rounded-xl bg-white p-8 shadow-sm ring-1 ring-gray-100">
            <h1 class="text-2xl font-bold text-gray-900">Verzoek tot gegevensverwijdering</h1>

            <p class="text-sm leading-relaxed text-gray-700">
                Wilt u uw persoonsgegevens (ingediend via een formulier op deze website of via Meta Lead Ads) vroegtijdig
                laten verwijderen vóór het verstrijken van de wettelijke bewaartermijn van 30 dagen?
            </p>

            <ol class="list-decimal space-y-2 pl-5 text-sm text-gray-700">
                <li>
                    Stuur een e-mail naar
                    <a href="mailto:privacy@knooppunthub.be" class="text-indigo-600 underline">privacy@knooppunthub.be</a>
                    met als onderwerp <strong>"Verwijdering persoonsgegevens"</strong>.
                </li>
                <li>Vermeld uw volledige naam en het telefoonnummer of e-mailadres waarmee u zich heeft aangemeld.</li>
                <li>Wij verwijderen uw profiel en bijbehorende activiteiten binnen maximaal <strong>72 uur</strong> en sturen een bevestiging.</li>
            </ol>
        </div>
    </div>
</template>