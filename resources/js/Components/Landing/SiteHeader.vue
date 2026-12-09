<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Menu, X } from '@lucide/vue';
import BrandLogo from '@/Components/BrandLogo.vue';

defineProps({
    canLogin: {
        type: Boolean,
        default: true,
    },
    brandName: {
        type: String,
        default: 'Knooppunt Hub',
    },
});

const mobileMenuOpen = ref(false);
const isScrolled = ref(false);

const navLinks = [
    { label: 'Aanpak', href: '#aanpak' },
    { label: 'Rekenvoorbeeld', href: '#calculator' },
    { label: 'Prijzen', href: '#prijzen' },
    { label: 'FAQ', href: '#faq' },
];

const handleScroll = () => {
    isScrolled.value = window.scrollY > 12;
};

const closeMobileMenu = () => {
    mobileMenuOpen.value = false;
};

onMounted(() => {
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <header
        class="sticky top-0 z-40 border-b border-[var(--line-hairline)] transition-colors duration-200"
        :class="isScrolled ? 'bg-[#F3F1EC]/85 backdrop-blur-md' : 'bg-transparent'"
    >
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <Link :href="route('home')" class="focus:outline-none">
                <BrandLogo variant="light" :brand-name="brandName" />
            </Link>

            <nav class="hidden items-center gap-8 md:flex" aria-label="Hoofdnavigatie">
                <a
                    v-for="item in navLinks"
                    :key="item.href"
                    :href="item.href"
                    class="text-sm font-medium text-[var(--ink-muted)] transition-colors hover:text-[var(--ink-primary)]"
                >
                    {{ item.label }}
                </a>
            </nav>

            <div class="hidden items-center gap-6 md:flex">
                <Link
                    v-if="canLogin"
                    :href="route('login')"
                    class="text-sm font-medium text-[var(--ink-muted)] transition-colors hover:text-[var(--ink-primary)]"
                >
                    Inloggen
                </Link>

                <a
                    href="#contact"
                    class="inline-flex items-center justify-center rounded-full bg-[#111214] px-5 py-2.5 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C]"
                >
                    Plan kennismaking
                </a>
            </div>

            <button
                type="button"
                class="inline-flex min-h-[40px] min-w-[40px] items-center justify-center rounded-full border border-[var(--line-hairline)] text-[#111214] md:hidden"
                :aria-expanded="mobileMenuOpen"
                aria-label="Menu openen of sluiten"
                @click="mobileMenuOpen = !mobileMenuOpen"
            >
                <X v-if="mobileMenuOpen" class="h-4 w-4" />
                <Menu v-else class="h-4 w-4" />
            </button>
        </div>

        <div
            v-if="mobileMenuOpen"
            class="border-t border-[var(--line-hairline)] bg-[#F3F1EC] px-6 py-5 md:hidden"
        >
            <nav class="flex flex-col gap-4" aria-label="Mobiele navigatie">
                <a
                    v-for="item in navLinks"
                    :key="item.href"
                    :href="item.href"
                    class="text-base font-medium text-[#111214]"
                    @click="closeMobileMenu"
                >
                    {{ item.label }}
                </a>

                <div class="mt-2 flex flex-col gap-3 border-t border-[var(--line-hairline)] pt-4">
                    <Link
                        v-if="canLogin"
                        :href="route('login')"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-full border border-[var(--line-hairline)] px-5 py-2.5 text-sm font-medium text-[#111214]"
                    >
                        Inloggen
                    </Link>

                    <a
                        href="#contact"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-full bg-[#111214] px-5 py-2.5 text-sm font-medium text-[#F3F1EC]"
                        @click="closeMobileMenu"
                    >
                        Plan kennismaking
                    </a>
                </div>
            </nav>
        </div>
    </header>
</template>
