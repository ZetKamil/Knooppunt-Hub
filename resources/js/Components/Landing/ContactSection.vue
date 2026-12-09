<script setup>
import { computed } from 'vue';
import { CONTACT_COPY } from '@/Data/landingCopy';

const props = defineProps({
    agency: {
        type: Object,
        required: true,
    },
});

const cleanPhoneHref = computed(() =>
    `tel:${props.agency.contact_phone.replace(/\s+/g, '')}`,
);
</script>

<template>
    <section id="contact" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-6">
                    <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                        <span class="font-mono text-xs tabular-nums text-[#D9481E]">{{ CONTACT_COPY.code }}</span>
                        <span>{{ CONTACT_COPY.eyebrow }}</span>
                    </div>

                    <h2 class="mt-4 font-display text-3xl font-medium leading-[1.04] tracking-[-0.03em] text-[#111214] sm:text-5xl">
                        {{ CONTACT_COPY.headingLine1 }}
                        <span class="mt-1 block font-serif font-medium italic tracking-[-0.015em] text-[#454440]">
                            {{ CONTACT_COPY.headingLine2 }}
                        </span>
                    </h2>

                    <p class="mt-5 max-w-xl text-base leading-relaxed text-[#454440] sm:text-lg">
                        {{ CONTACT_COPY.paragraph }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a
                            :href="`mailto:${agency.contact_email}?subject=Kennismaking%20Knooppunt%20Hub`"
                            class="inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#111214] px-7 py-3.5 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C]"
                        >
                            {{ CONTACT_COPY.primaryCtaLabel }}
                        </a>

                        <a
                            :href="cleanPhoneHref"
                            class="inline-flex min-h-[48px] items-center justify-center rounded-full border border-[#111214] px-7 py-3.5 text-sm font-medium text-[#111214] transition-colors hover:bg-[#EAE7E0]"
                        >
                            <span>{{ CONTACT_COPY.secondaryCtaLabel }} ·&nbsp;</span>
                            <span class="font-mono text-xs tabular-nums">{{ agency.contact_phone }}</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="rounded-2xl border border-[var(--line-hairline)] bg-[#EAE7E0] p-6 sm:p-8">
                        <h3 class="text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                            {{ CONTACT_COPY.agendaTitle }}
                        </h3>

                        <ol class="mt-5 divide-y divide-[var(--line-hairline)] border-t border-[var(--line-hairline)]">
                            <li
                                v-for="item in CONTACT_COPY.agendaItems"
                                :key="item.code"
                                class="flex gap-4 py-4 first:pt-5 last:pb-0"
                            >
                                <span class="font-mono text-xs font-medium tabular-nums text-[#D9481E] pt-1">
                                    {{ item.code }}
                                </span>
                                <div>
                                    <p class="font-display text-base font-medium text-[#111214]">
                                        {{ item.title }}
                                    </p>
                                    <p class="mt-1 text-sm leading-relaxed text-[#454440]">
                                        {{ item.detail }}
                                    </p>
                                </div>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
