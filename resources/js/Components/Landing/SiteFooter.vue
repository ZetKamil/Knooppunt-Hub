<script setup>
import { Link } from '@inertiajs/vue3';
import BrandLogo from '@/Components/BrandLogo.vue';

defineProps({
    agency: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <footer class="border-t border-white/10 bg-[#111214] text-[#F3F1EC]">
        <div class="mx-auto max-w-7xl px-6 py-16">
            <div class="grid gap-12 md:grid-cols-12">
                <div class="md:col-span-5">
                    <BrandLogo variant="dark" :brand-name="agency.brand_name" />
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-[#A1A19D]">
                        Directe wervingsmarketing en Speed-to-Lead infrastructuur voor bouw-, techniek- en transportbedrijven in West-Vlaanderen en Vlaanderen.
                    </p>
                    <p class="mt-4 text-sm font-medium text-[#F3F1EC]">
                        {{ agency.city }}
                    </p>
                </div>

                <div class="md:col-span-4">
                    <h2 class="text-xs font-medium uppercase tracking-widest text-[#A1A19D]">
                        Bedrijfsgegevens
                    </h2>
                    <dl class="mt-4 space-y-2 text-sm text-[#A1A19D]">
                        <div>
                            <dt class="sr-only">Onderneming</dt>
                            <dd class="font-medium text-[#F3F1EC]">
                                {{ agency.legal_name }} · {{ agency.legal_form }}
                            </dd>
                        </div>
                        <div>
                            <dt class="sr-only">Adres</dt>
                            <dd>{{ agency.street_address }}</dd>
                        </div>
                        <div>
                            <dt class="sr-only">KBO en BTW</dt>
                            <dd>
                                KBO: <span class="font-mono text-xs tabular-nums text-[#F3F1EC]">{{ agency.kbo_number }}</span>
                                · BTW: <span class="font-mono text-xs tabular-nums text-[#F3F1EC]">{{ agency.vat_number }}</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="sr-only">RPR</dt>
                            <dd>RPR: {{ agency.rpr_city }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="md:col-span-3">
                    <h2 class="text-xs font-medium uppercase tracking-widest text-[#A1A19D]">
                        Contact &amp; Compliance
                    </h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li>
                            <a
                                :href="`mailto:${agency.contact_email}`"
                                class="text-[#F3F1EC] transition-colors hover:text-[#A1A19D]"
                            >
                                {{ agency.contact_email }}
                            </a>
                        </li>
                        <li>
                            <a
                                :href="`tel:${agency.contact_phone.replace(/\s+/g, '')}`"
                                class="font-mono text-xs tabular-nums text-[#F3F1EC] transition-colors hover:text-[#A1A19D]"
                            >
                                {{ agency.contact_phone }}
                            </a>
                        </li>
                        <li class="pt-2">
                            <Link
                                :href="route('privacy')"
                                class="text-[#A1A19D] underline decoration-white/20 underline-offset-4 transition-colors hover:text-[#F3F1EC]"
                            >
                                Privacyverklaring
                            </Link>
                        </li>
                        <li>
                            <Link
                                :href="route('data-deletion')"
                                class="text-[#A1A19D] underline decoration-white/20 underline-offset-4 transition-colors hover:text-[#F3F1EC]"
                            >
                                Gegevensverwijdering
                            </Link>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 border-t border-white/10 pt-8">
                <p class="text-sm text-[#A1A19D]">
                    &copy; <span class="font-mono text-xs tabular-nums">{{ new Date().getFullYear() }}</span> {{ agency.legal_name }}. Alle rechten voorbehouden.
                </p>
            </div>
        </div>
    </footer>
</template>
