<script setup>
import { ShieldCheck } from '@lucide/vue';
import { PRICING_COPY } from '@/Data/landingCopy';
</script>

<template>
    <section id="prijzen" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="max-w-3xl">
                <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                    <span class="font-mono text-xs tabular-nums text-[#D9481E]">{{ PRICING_COPY.code }}</span>
                    <span>{{ PRICING_COPY.eyebrow }}</span>
                </div>

                <h2 class="mt-4 font-display text-3xl font-medium leading-[1.06] tracking-[-0.03em] text-[#111214] sm:text-5xl">
                    {{ PRICING_COPY.headingLine1 }}
                    <span class="mt-1 block font-serif font-medium italic tracking-[-0.015em] text-[#454440]">
                        {{ PRICING_COPY.headingLine2 }}
                    </span>
                </h2>

                <p class="mt-4 text-base leading-relaxed text-[#454440] sm:text-lg">
                    {{ PRICING_COPY.subtitle }}
                </p>
            </div>

            <div class="mt-12 grid divide-y divide-[var(--line-hairline)] border-t border-[var(--line-hairline)] lg:grid-cols-2 lg:divide-x lg:divide-y-0">
                <!-- Kolumna 1: Founding Pilot -->
                <div class="flex flex-col justify-between border-t-2 border-t-[#D9481E] bg-[#EAE7E0]/45 p-8 sm:p-10">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-widest text-[#D9481E]">
                            {{ PRICING_COPY.pilot.badge }}
                        </p>

                        <p class="mt-4 font-mono text-3xl font-medium tracking-tight tabular-nums text-[#111214] sm:text-4xl">
                            {{ PRICING_COPY.pilot.price }}
                        </p>
                        <p class="mt-2 text-sm text-[#454440]">
                            {{ PRICING_COPY.pilot.priceNote }}
                        </p>

                        <p class="mt-5 text-base leading-relaxed text-[#454440] lg:min-h-[112px]">
                            {{ PRICING_COPY.pilot.description }}
                        </p>

                        <ul class="mt-6 space-y-3 border-t border-[var(--line-hairline)] pt-6 text-base text-[#111214]">
                            <li
                                v-for="feature in PRICING_COPY.pilot.features"
                                :key="feature"
                                class="flex items-start gap-3"
                            >
                                <span class="font-mono text-sm text-[#D9481E]" aria-hidden="true">—</span>
                                <span>{{ feature }}</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-10">
                        <a
                            :href="PRICING_COPY.pilot.ctaHref"
                            class="inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#111214] px-7 py-3 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C]"
                        >
                            {{ PRICING_COPY.pilot.ctaLabel }}
                        </a>
                    </div>
                </div>

                <!-- Kolumna 2: Standaard Traject -->
                <div class="flex flex-col justify-between p-8 sm:p-10">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                            {{ PRICING_COPY.standard.badge }}
                        </p>

                        <p class="mt-4 font-mono text-3xl font-medium tracking-tight tabular-nums text-[#111214] sm:text-4xl">
                            {{ PRICING_COPY.standard.price }}
                        </p>
                        <p class="mt-2 text-sm text-[#454440]">
                            {{ PRICING_COPY.standard.priceNotePrefix }}<span class="font-mono tabular-nums text-[#111214]">{{ PRICING_COPY.standard.priceNoteAmount }}</span>{{ PRICING_COPY.standard.priceNoteSuffix }}
                        </p>

                        <p class="mt-5 text-base leading-relaxed text-[#454440] lg:min-h-[112px]">
                            {{ PRICING_COPY.standard.description }}
                        </p>

                        <ul class="mt-6 space-y-3 border-t border-[var(--line-hairline)] pt-6 text-base text-[#111214]">
                            <li
                                v-for="feature in PRICING_COPY.standard.features"
                                :key="feature"
                                class="flex items-start gap-3"
                            >
                                <span class="font-mono text-sm text-[#D9481E]" aria-hidden="true">—</span>
                                <span>{{ feature }}</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-10">
                        <a
                            :href="PRICING_COPY.standard.ctaHref"
                            class="inline-flex min-h-[48px] items-center justify-center rounded-full border border-[#111214] px-7 py-3 text-sm font-medium text-[#111214] transition-colors hover:bg-[#EAE7E0]"
                        >
                            {{ PRICING_COPY.standard.ctaLabel }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Dwustronna gwarancja SLA -->
            <div class="mt-8 rounded-2xl border border-[var(--line-hairline)] bg-[#EAE7E0]/70 p-6 sm:p-8">
                <div class="grid gap-4 lg:grid-cols-12 lg:items-center">
                    <div class="flex items-center gap-3 lg:col-span-4">
                        <ShieldCheck class="h-5 w-5 shrink-0 text-[#D9481E]" />
                        <h3 class="font-display text-lg font-medium text-[#111214]">
                            {{ PRICING_COPY.guarantee.title }}
                        </h3>
                    </div>
                    <div class="lg:col-span-8">
                        <p class="text-base leading-relaxed text-[#454440]">
                            {{ PRICING_COPY.guarantee.description }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 border-t border-[var(--line-hairline)] pt-6">
                <p class="text-sm text-[#454440]">
                    {{ PRICING_COPY.mediaBudgetNote }}
                </p>
            </div>
        </div>
    </section>
</template>
