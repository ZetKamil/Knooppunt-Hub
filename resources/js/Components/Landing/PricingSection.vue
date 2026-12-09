<script setup>
import { PRICING_COPY } from '@/Data/landingCopy';
</script>

<template>
    <section id="prijzen" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="max-w-3xl">
                <p class="text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                    {{ PRICING_COPY.eyebrow }}
                </p>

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

            <div class="mt-12 grid divide-y divide-[var(--line-hairline)] border-y border-[var(--line-hairline)] lg:grid-cols-2 lg:divide-x lg:divide-y-0">
                <!-- Kolumna 1: Campagnebeheer & Portaal + eenmalige opstart € 750 -->
                <div class="flex flex-col justify-between p-8 sm:p-10 lg:pl-0">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-widest text-[#D9481E]">
                            {{ PRICING_COPY.management.badge }}
                        </p>

                        <p class="mt-4 font-mono text-3xl font-medium tracking-tight tabular-nums text-[#111214] sm:text-4xl">
                            {{ PRICING_COPY.management.price }}
                        </p>
                        <p class="mt-2 text-sm text-[#454440]">
                            {{ PRICING_COPY.management.priceNote }}
                        </p>

                        <div class="mt-5 border-t border-[var(--line-hairline)] pt-4 lg:min-h-[104px]">
                            <p class="font-display text-base font-medium text-[#111214]">
                                {{ PRICING_COPY.management.setupTitle }}
                            </p>
                            <p class="mt-1 text-sm leading-relaxed text-[#454440]">
                                {{ PRICING_COPY.management.setupDetail }}
                            </p>
                        </div>

                        <ul class="mt-6 space-y-3 border-t border-[var(--line-hairline)] pt-6 text-base text-[#111214]">
                            <li
                                v-for="feature in PRICING_COPY.management.features"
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
                            :href="PRICING_COPY.management.ctaHref"
                            class="inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#111214] px-7 py-3 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C]"
                        >
                            {{ PRICING_COPY.management.ctaLabel }}
                        </a>
                    </div>
                </div>

                <!-- Kolumna 2: Mediabudget (Meta / Google) -->
                <div class="flex flex-col justify-between p-8 sm:p-10 lg:pr-0">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                            {{ PRICING_COPY.mediaBudget.badge }}
                        </p>

                        <p class="mt-4 font-mono text-3xl font-medium tracking-tight tabular-nums text-[#111214] sm:text-4xl">
                            {{ PRICING_COPY.mediaBudget.price }}
                        </p>
                        <p class="mt-2 text-sm text-[#454440]">
                            {{ PRICING_COPY.mediaBudget.priceNote }}
                        </p>

                        <div class="mt-5 border-t border-[var(--line-hairline)] pt-4 lg:min-h-[104px]">
                            <p class="text-base leading-relaxed text-[#454440]">
                                {{ PRICING_COPY.mediaBudget.description }}
                            </p>
                        </div>

                        <ul class="mt-6 space-y-3 border-t border-[var(--line-hairline)] pt-6 text-base text-[#111214]">
                            <li
                                v-for="feature in PRICING_COPY.mediaBudget.features"
                                :key="feature"
                                class="flex items-start gap-3"
                            >
                                <span class="font-mono text-sm text-[#4A4945]" aria-hidden="true">—</span>
                                <span>{{ feature }}</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-10">
                        <a
                            :href="PRICING_COPY.mediaBudget.ctaHref"
                            class="inline-flex min-h-[48px] items-center justify-center rounded-full border border-[#111214] px-7 py-3 text-sm font-medium text-[#111214] transition-colors hover:bg-[#EAE7E0]"
                        >
                            {{ PRICING_COPY.mediaBudget.ctaLabel }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Nuchtere afspraak onderaan -->
            <div class="mt-8 grid gap-4 lg:grid-cols-12 lg:items-baseline">
                <div class="lg:col-span-4">
                    <h3 class="font-display text-base font-medium text-[#111214]">
                        {{ PRICING_COPY.agreement.title }}
                    </h3>
                </div>
                <div class="lg:col-span-8">
                    <p class="text-sm leading-relaxed text-[#454440]">
                        {{ PRICING_COPY.agreement.description }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
