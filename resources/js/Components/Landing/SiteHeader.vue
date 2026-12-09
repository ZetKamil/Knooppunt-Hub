<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Menu, X } from '@lucide/vue';
import BrandLogo from '@/Components/BrandLogo.vue';
import { NAV_COPY } from '@/Data/landingCopy';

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

const handleScroll = () => {
    isScrolled.value = window.scrollY > 12;
};

const closeMobileMenu = () => {
    mobileMenuOpen.value = false;
};

const handleKeydown = (event) => {
    if (event.key === 'Escape' && mobileMenuOpen.value) {
        closeMobileMenu();
    }
};

onMounted(() => {
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
    window.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <header
        class="sticky top-0 z-40 border-b border-[var(--line-hairline)] transition-colors duration-200"
        :class="isScrolled ? 'bg-[#F3F1EC]/90 backdrop-blur-md' : 'bg-[var(--bg-canvas)]'"
    >
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <Link
                :href="route('home')"
                class="rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D9481E] focus-visible:ring-offset-4 focus-visible:ring-offset-[#F3F1EC]"
            >
                <BrandLogo variant="light" :brand-name="brandName" />
            </Link>

            <nav class="hidden items-center md:flex md:gap-5 lg:gap-8" aria-label="Hoofdnavigatie">
                <a
                    v-for="item in NAV_COPY.links"
                    :key="item.href"
                    :href="item.href"
                    class="text-sm font-medium text-[#4A4945] transition-colors hover:text-[#111214]"
                >
                    {{ item.label }}
                </a>
            </nav>

            <div class="hidden items-center md:flex md:gap-4 lg:gap-6">
                <Link
                    v-if="canLogin"
                    :href="route('login')"
                    class="text-sm font-medium text-[#4A4945] transition-colors hover:text-[#111214]"
                >
                    {{ NAV_COPY.loginLabel }}
                </Link>

                <a
                    :href="NAV_COPY.ctaHref"
                    class="inline-flex items-center justify-center rounded-full bg-[#111214] px-5 py-2.5 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C]"
                >
                    {{ NAV_COPY.ctaLabel }}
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
                    v-for="item in NAV_COPY.links"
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
                        @click="closeMobileMenu"
                    >
                        {{ NAV_COPY.loginLabel }}
                    </Link>

                    <a
                        :href="NAV_COPY.ctaHref"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-full bg-[#111214] px-5 py-2.5 text-sm font-medium text-[#F3F1EC]"
                        @click="closeMobileMenu"
                    >
                        {{ NAV_COPY.ctaLabel }}
                    </a>
                </div>
            </nav>
        </div>
    </header>
</template>
