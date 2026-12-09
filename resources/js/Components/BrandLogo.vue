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
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 64 64"
            fill="none"
            class="h-7 w-7 shrink-0"
            aria-hidden="true"
        >
            <rect
                x="1"
                y="1"
                width="62"
                height="62"
                rx="14"
                :fill="variant === 'dark' ? '#181A1D' : '#111214'"
                :stroke="variant === 'dark' ? 'rgba(255,255,255,0.16)' : '#111214'"
                stroke-width="2"
            />
            <circle cx="22" cy="22" r="7" fill="#D9481E" />
            <path
                d="M22 33v16M29 29l15 20M44 19L29 33"
                stroke="#F3F1EC"
                stroke-width="5"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </svg>
        <span
            class="font-display text-base font-medium tracking-[-0.03em]"
            :class="variant === 'dark' ? 'text-[#F3F1EC]' : 'text-[#111214]'"
        >
            {{ brandName }}
        </span>
    </span>
</template>
