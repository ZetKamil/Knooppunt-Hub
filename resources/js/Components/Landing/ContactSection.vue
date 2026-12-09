<script setup>
import { computed } from 'vue';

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
                    <span class="font-mono text-xs tabular-nums text-[#D9481E]">07</span>
                    <span>Kennismaking</span>
                </div>

                <h2 class="mt-5 font-display text-4xl font-medium leading-[1.02] tracking-[-0.03em] text-[#111214] sm:text-6xl">
                    <span class="font-mono tabular-nums">15</span> minuten.
                    <span class="font-serif font-normal italic text-[#5A5955]">Geen verkooppraatje.</span>
                </h2>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-[#5A5955] sm:text-lg">
                    We tonen u live hoe de telefoontest en het kandidatenportaal werken voor uw bedrijf in {{ agency.city }} of omstreken.
                </p>

                <div class="mt-10 flex flex-wrap items-center gap-4">
                    <a
                        :href="`mailto:${agency.contact_email}?subject=Kennismaking%20Knooppunt%20Hub`"
                        class="inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#111214] px-7 py-3.5 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C]"
                    >
                        Plan kennismaking →
                    </a>

                    <a
                        :href="cleanPhoneHref"
                        class="inline-flex min-h-[48px] items-center justify-center rounded-full border border-[#111214] px-7 py-3.5 text-sm font-medium text-[#111214] transition-colors hover:bg-[#EAE7E0]"
                    >
                        <span>Bel direct ·&nbsp;</span>
                        <span class="font-mono text-xs tabular-nums">{{ agency.contact_phone }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>
