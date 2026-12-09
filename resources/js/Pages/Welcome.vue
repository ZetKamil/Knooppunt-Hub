<script setup>
import { Head } from '@inertiajs/vue3';
import SiteHeader from '@/Components/Landing/SiteHeader.vue';
import HeroSection from '@/Components/Landing/HeroSection.vue';
import BrandSection from '@/Components/Landing/BrandSection.vue';
import LivePipelineShowcase from '@/Components/Landing/LivePipelineShowcase.vue';
import ProcessSection from '@/Components/Landing/ProcessSection.vue';
import InterimCalculator from '@/Components/Landing/InterimCalculator.vue';
import PricingSection from '@/Components/Landing/PricingSection.vue';
import FaqAccordion from '@/Components/Landing/FaqAccordion.vue';
import ContactSection from '@/Components/Landing/ContactSection.vue';
import SiteFooter from '@/Components/Landing/SiteFooter.vue';

defineProps({
    canLogin: {
        type: Boolean,
        default: true,
    },
    agency: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div
        class="min-h-screen bg-[var(--bg-canvas)] text-[var(--ink-primary)] antialiased selection:bg-[#111214] selection:text-[#F3F1EC]"
    >
        <Head title="Knooppunt Hub — Vaste vakmensen zonder interimkosten">
            <meta
                name="description"
                content="Directe wervingsmarketing en Speed-to-Lead infrastructuur voor bouw-, techniek- en transportbedrijven in West-Vlaanderen."
            />
        </Head>

        <SiteHeader
            :can-login="canLogin"
            :brand-name="agency.brand_name"
        />

        <main>
            <HeroSection />
            <BrandSection />
            <div id="live-systeem">
                <LivePipelineShowcase />
            </div>
            <ProcessSection />
            <InterimCalculator />
            <PricingSection />
            <FaqAccordion />
            <ContactSection :agency="agency" />
        </main>

        <SiteFooter :agency="agency" />
    </div>
</template>
