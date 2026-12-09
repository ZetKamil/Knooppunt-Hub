<script setup>
defineProps({
    variant: {
        type: String,
        default: 'light',
        validator: (value) => ['light', 'dark'].includes(value),
    },
    brandName: {
        type: String,
        default: 'Knooppunt Hub',
    },
});
</script>

<template>
    <span class="inline-flex items-center gap-2.5 select-none">
        <span
            class="h-2 w-2 rounded-full bg-[#D9481E]"
            aria-hidden="true"
        />
        <span
            class="font-display text-base font-medium tracking-[-0.03em]"
            :class="variant === 'dark' ? 'text-[#F3F1EC]' : 'text-[#111214]'"
        >
            {{ brandName }}
        </span>
    </span>
</template>
