<script setup>
import { PROCESS_COPY } from '@/Data/landingCopy';
</script>

<template>
    <section id="aanpak" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="max-w-3xl">
                <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                    <span class="font-mono text-xs tabular-nums text-[#D9481E]">{{ PROCESS_COPY.code }}</span>
                    <span>{{ PROCESS_COPY.eyebrow }}</span>
                </div>
                <h2 class="mt-4 font-display text-3xl font-medium leading-[1.06] tracking-[-0.03em] text-[#111214] sm:text-5xl">
                    {{ PROCESS_COPY.headingLine1 }}
                    <span class="mt-1 block font-serif font-medium italic tracking-[-0.015em] text-[#454440]">
                        {{ PROCESS_COPY.headingLine2 }}
                    </span>
                </h2>
            </div>

            <div class="mt-12 divide-y divide-[var(--line-hairline)] border-y border-[var(--line-hairline)]">
                <div
                    v-for="step in PROCESS_COPY.steps"
                    :key="step.code"
                    class="grid gap-4 py-7 lg:grid-cols-12 lg:items-baseline lg:gap-8"
                >
                    <div class="lg:col-span-1">
                        <span class="font-mono text-2xl font-medium tabular-nums text-[#D9481E] sm:text-3xl">
                            {{ step.code }}
                        </span>
                    </div>

                    <div class="lg:col-span-4">
                        <h3 class="font-display text-xl font-medium tracking-[-0.02em] text-[#111214]">
                            {{ step.title }}
                        </h3>
                    </div>

                    <div class="lg:col-span-7">
                        <p class="text-base leading-relaxed text-[#454440]">
                            {{ step.description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
