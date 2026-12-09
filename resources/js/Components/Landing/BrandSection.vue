<script setup>
import { BRAND_COPY } from '@/Data/landingCopy';
</script>

<template>
    <section class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-12">
                <div class="lg:col-span-6">
                    <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                        <span class="font-mono text-xs tabular-nums text-[#D9481E]">{{ BRAND_COPY.code }}</span>
                        <span>{{ BRAND_COPY.eyebrow }}</span>
                    </div>

                    <h2 class="mt-4 font-display text-3xl font-medium leading-[1.06] tracking-[-0.03em] text-[#111214] sm:text-5xl">
                        {{ BRAND_COPY.headingLine1 }}
                        <span class="mt-1 block font-serif font-medium italic tracking-[-0.015em] text-[#454440]">
                            {{ BRAND_COPY.headingLine2 }}
                        </span>
                    </h2>
                </div>

                <div class="space-y-5 lg:col-span-6 lg:pt-8">
                    <p class="text-base leading-relaxed text-[#111214] sm:text-lg">
                        {{ BRAND_COPY.paragraphs[0] }}
                    </p>
                    <p class="text-base leading-relaxed text-[#454440]">
                        {{ BRAND_COPY.paragraphs[1] }}
                    </p>
                </div>
            </div>

            <div class="mt-12 grid divide-y divide-[var(--line-hairline)] border-y border-[var(--line-hairline)] lg:grid-cols-3 lg:divide-x lg:divide-y-0">
                <div
                    v-for="pillar in BRAND_COPY.pillars"
                    :key="pillar.code"
                    class="py-7 lg:px-8 lg:first:pl-0 lg:last:pr-0"
                >
                    <span class="font-mono text-xs font-medium tabular-nums text-[#D9481E]">
                        {{ pillar.code }}
                    </span>
                    <h3 class="mt-3 font-display text-xl font-medium tracking-[-0.02em] text-[#111214]">
                        {{ pillar.title }}
                    </h3>
                    <p class="mt-2 text-base leading-relaxed text-[#454440]">
                        {{ pillar.description }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
