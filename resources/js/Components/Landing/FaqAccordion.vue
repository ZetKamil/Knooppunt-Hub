<script setup>
import { ref } from 'vue';
import { ChevronDown } from '@lucide/vue';
import { FAQ_COPY } from '@/Data/landingCopy';

const openIndex = ref(0);

const toggle = (index) => {
    openIndex.value = openIndex.value === index ? null : index;
};

const formatIndex = (index) => String(index + 1).padStart(2, '0');
</script>

<template>
    <section id="faq" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
                <div class="lg:sticky lg:top-28 lg:col-span-5">
                    <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                        <span class="font-mono text-xs tabular-nums text-[#D9481E]">{{ FAQ_COPY.code }}</span>
                        <span>{{ FAQ_COPY.eyebrow }}</span>
                    </div>
                    <h2 class="mt-4 font-display text-3xl font-medium leading-[1.06] tracking-[-0.03em] text-[#111214] sm:text-5xl">
                        {{ FAQ_COPY.heading }}
                    </h2>
                    <p class="mt-4 max-w-sm text-base leading-relaxed text-[#454440]">
                        {{ FAQ_COPY.subtitle }}
                    </p>
                </div>

                <div class="divide-y divide-[var(--line-hairline)] border-y border-[var(--line-hairline)] lg:col-span-7">
                    <div v-for="(item, index) in FAQ_COPY.items" :key="item.question">
                        <button
                            type="button"
                            class="flex w-full items-center justify-between gap-4 px-2 py-5 text-left transition-colors hover:bg-black/[0.02] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#111214]"
                            :aria-expanded="openIndex === index"
                            :aria-controls="`faq-panel-${index}`"
                            @click="toggle(index)"
                        >
                            <span class="flex items-baseline gap-3.5">
                                <span class="font-mono text-xs font-medium tabular-nums text-[#D9481E]">
                                    {{ formatIndex(index) }}
                                </span>
                                <span class="font-display text-lg font-medium tracking-[-0.01em] text-[#111214]">
                                    {{ item.question }}
                                </span>
                            </span>
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[var(--line-hairline)] text-[#111214]">
                                <ChevronDown
                                    class="h-4 w-4 transition-transform duration-200"
                                    :class="{ 'rotate-180 text-[#D9481E]': openIndex === index }"
                                />
                            </span>
                        </button>

                        <div
                            v-show="openIndex === index"
                            :id="`faq-panel-${index}`"
                            class="pb-6 pl-10 pr-8 text-base leading-relaxed text-[#454440]"
                        >
                            {{ item.answer }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
