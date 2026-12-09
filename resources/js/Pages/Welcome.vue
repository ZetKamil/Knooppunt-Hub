<script setup>
import { Head } from '@inertiajs/vue3';
import { META_COPY } from '@/Data/landingCopy';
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
        <Head :title="META_COPY.title">
            <meta
                name="description"
                :content="META_COPY.description"
            />
            <meta property="og:title" :content="META_COPY.title" />
            <meta property="og:description" :content="META_COPY.description" />
            <meta property="og:type" content="website" />
            <meta property="og:locale" content="nl_BE" />
        </Head>

        <SiteHeader
            :can-login="canLogin"
            :brand-name="agency.brand_name"
        />

        <main>
            <HeroSection />
            <BrandSection />
            <LivePipelineShowcase />
            <ProcessSection />
            <InterimCalculator />
            <PricingSection />
            <FaqAccordion />
            <ContactSection :agency="agency" />
        </main>

        <SiteFooter :agency="agency" />
    </div>
</template>
