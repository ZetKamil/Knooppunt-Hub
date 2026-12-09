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
    <section id="contact" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6">
            <div class="max-w-4xl">
                <div class="flex items-center gap-2.5 text-xs font-medium uppercase tracking-widest text-[#5A5955]">
                    <span class="font-mono text-xs tabular-nums text-[#D9481E]">{{ CONTACT_COPY.code }}</span>
                    <span>{{ CONTACT_COPY.eyebrow }}</span>
                </div>

                <h2 class="mt-5 font-display text-4xl font-medium leading-[1.02] tracking-[-0.03em] text-[#111214] sm:text-6xl">
                    {{ CONTACT_COPY.headingLine1 }}
                    <span class="block font-serif font-normal italic tracking-[-0.015em] text-[#5A5955]">
                        {{ CONTACT_COPY.headingLine2 }}
                    </span>
                </h2>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-[#5A5955] sm:text-lg">
                    {{ CONTACT_COPY.paragraph }}
                </p>

                <div class="mt-10 flex flex-wrap items-center gap-4">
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
        </div>
    </section>
</template>
