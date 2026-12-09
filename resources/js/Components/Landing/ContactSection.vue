<script setup>
import { computed, ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { Check, Copy } from '@lucide/vue';
import { CONTACT_COPY } from '@/Data/landingCopy';

const props = defineProps({
    agency: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const emailCopied = ref(false);
const localSubmitted = ref(false);

const form = useForm({
    owner_name: '',
    company_name: '',
    phone: '',
    email: '',
    city: '',
    notes: '',
    website_hp: '',
});

const cleanPhoneHref = computed(() =>
    `tel:${props.agency.contact_phone.replace(/\s+/g, '')}`,
);

const successMessage = computed(() => page.props.flash?.success ?? null);

const copyEmail = async () => {
    if (typeof navigator !== 'undefined' && navigator.clipboard) {
        await navigator.clipboard.writeText(props.agency.contact_email);
        emailCopied.value = true;
        setTimeout(() => {
            emailCopied.value = false;
        }, 2500);
    }
};

const submitContact = () => {
    form.post(route('contact.store'), {
        preserveScroll: true,
        onSuccess: () => {
            localSubmitted.value = true;
            form.reset();
        },
    });
};

const resetForm = () => {
    localSubmitted.value = false;
    form.clearErrors();
};
</script>

<template>
    <section id="contact" class="border-t border-[var(--line-hairline)] bg-[var(--bg-canvas)] py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
                <!-- Lewa kolumna: tekst + telefon/email + co omawiamy w 15 minut -->
                <div class="lg:col-span-5">
                    <p class="text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                        {{ CONTACT_COPY.eyebrow }}
                    </p>

                    <h2 class="mt-4 font-display text-3xl font-medium leading-[1.04] tracking-[-0.03em] text-[#111214] sm:text-5xl">
                        {{ CONTACT_COPY.headingLine1 }}
                        <span class="mt-1 block font-serif font-medium italic tracking-[-0.015em] text-[#454440]">
                            {{ CONTACT_COPY.headingLine2 }}
                        </span>
                    </h2>

                    <p class="mt-5 text-base leading-relaxed text-[#454440]">
                        {{ CONTACT_COPY.paragraph }}
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a
                            :href="cleanPhoneHref"
                            class="inline-flex min-h-[46px] items-center justify-center rounded-full border border-[#111214] px-6 py-3 text-sm font-medium text-[#111214] transition-colors hover:bg-[#EAE7E0]"
                        >
                            <span>{{ CONTACT_COPY.secondaryCtaLabel }} ·&nbsp;</span>
                            <span class="font-mono text-xs tabular-nums">{{ agency.contact_phone }}</span>
                        </a>

                        <button
                            type="button"
                            class="inline-flex min-h-[46px] items-center gap-2 rounded-full border border-[var(--line-hairline)] px-5 py-3 text-sm font-medium text-[#454440] transition-colors hover:border-[#111214]/40 hover:text-[#111214]"
                            @click="copyEmail"
                        >
                            <Check v-if="emailCopied" class="h-4 w-4 text-[#D9481E]" />
                            <Copy v-else class="h-4 w-4" />
                            <span>{{ emailCopied ? CONTACT_COPY.emailCopiedLabel : agency.contact_email }}</span>
                        </button>
                    </div>

                    <div class="mt-10 border-t border-[var(--line-hairline)] pt-7">
                        <h3 class="text-xs font-medium uppercase tracking-widest text-[#4A4945]">
                            {{ CONTACT_COPY.agendaTitle }}
                        </h3>

                        <ol class="mt-4 space-y-4">
                            <li
                                v-for="item in CONTACT_COPY.agendaItems"
                                :key="item.code"
                                class="flex gap-3.5"
                            >
                                <span class="pt-0.5 font-mono text-xs font-medium tabular-nums text-[#D9481E]">
                                    {{ item.code }}
                                </span>
                                <div>
                                    <p class="font-display text-sm font-medium text-[#111214]">
                                        {{ item.title }}
                                    </p>
                                    <p class="mt-0.5 text-sm leading-relaxed text-[#454440]">
                                        {{ item.detail }}
                                    </p>
                                </div>
                            </li>
                        </ol>
                    </div>
                </div>

                <!-- Prawa kolumna: formularz kontaktowy z ochroną CSRF (Inertia useForm) -->
                <div class="lg:col-span-7">
                    <div class="rounded-2xl border border-[var(--line-hairline)] bg-[#EAE7E0] p-6 sm:p-8 lg:p-10">
                        <div class="border-b border-[var(--line-hairline)] pb-5">
                            <h3 class="font-display text-2xl font-medium tracking-[-0.02em] text-[#111214]">
                                {{ CONTACT_COPY.formTitle }}
                            </h3>
                            <p class="mt-1.5 text-sm text-[#454440]">
                                {{ CONTACT_COPY.formSubtitle }}
                            </p>
                        </div>

                        <div
                            v-if="localSubmitted && successMessage"
                            class="mt-6 rounded-xl border border-[#D9481E]/40 bg-[#F3F1EC] p-6"
                        >
                            <div class="flex items-start gap-3">
                                <Check class="mt-0.5 h-5 w-5 shrink-0 text-[#D9481E]" />
                                <div>
                                    <p class="text-base font-medium text-[#111214]">
                                        {{ successMessage }}
                                    </p>
                                    <button
                                        type="button"
                                        class="mt-4 text-sm font-medium text-[#454440] underline decoration-[#111214]/35 underline-offset-4 transition-colors hover:text-[#111214]"
                                        @click="resetForm"
                                    >
                                        {{ CONTACT_COPY.resetLabel }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <form v-else class="mt-6 space-y-5" @submit.prevent="submitContact">
                            <!-- Honeypot tegen geautomatiseerde spam -->
                            <div class="sr-only" aria-hidden="true">
                                <label for="contact-website-hp">Laat dit veld leeg</label>
                                <input
                                    id="contact-website-hp"
                                    v-model="form.website_hp"
                                    type="text"
                                    name="website_hp"
                                    tabindex="-1"
                                    autocomplete="off"
                                />
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-owner-name" class="block text-sm font-medium text-[#111214]">
                                        {{ CONTACT_COPY.fields.ownerNameLabel }} <span class="text-[#D9481E]">*</span>
                                    </label>
                                    <input
                                        id="contact-owner-name"
                                        v-model="form.owner_name"
                                        type="text"
                                        required
                                        :placeholder="CONTACT_COPY.fields.ownerNamePlaceholder"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--line-hairline)] bg-[#F3F1EC] px-4 py-3 text-sm text-[#111214] placeholder-[#5A5955] focus:border-[#111214] focus:ring-0"
                                    />
                                    <p v-if="form.errors.owner_name" class="mt-1.5 text-xs text-[#D9481E]">
                                        {{ form.errors.owner_name }}
                                    </p>
                                </div>

                                <div>
                                    <label for="contact-company-name" class="block text-sm font-medium text-[#111214]">
                                        {{ CONTACT_COPY.fields.companyNameLabel }} <span class="text-[#D9481E]">*</span>
                                    </label>
                                    <input
                                        id="contact-company-name"
                                        v-model="form.company_name"
                                        type="text"
                                        required
                                        :placeholder="CONTACT_COPY.fields.companyNamePlaceholder"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--line-hairline)] bg-[#F3F1EC] px-4 py-3 text-sm text-[#111214] placeholder-[#5A5955] focus:border-[#111214] focus:ring-0"
                                    />
                                    <p v-if="form.errors.company_name" class="mt-1.5 text-xs text-[#D9481E]">
                                        {{ form.errors.company_name }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-phone" class="block text-sm font-medium text-[#111214]">
                                        {{ CONTACT_COPY.fields.phoneLabel }} <span class="text-[#D9481E]">*</span>
                                    </label>
                                    <input
                                        id="contact-phone"
                                        v-model="form.phone"
                                        type="tel"
                                        required
                                        :placeholder="CONTACT_COPY.fields.phonePlaceholder"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--line-hairline)] bg-[#F3F1EC] px-4 py-3 text-sm text-[#111214] placeholder-[#5A5955] focus:border-[#111214] focus:ring-0"
                                    />
                                    <p v-if="form.errors.phone" class="mt-1.5 text-xs text-[#D9481E]">
                                        {{ form.errors.phone }}
                                    </p>
                                </div>

                                <div>
                                    <label for="contact-email" class="block text-sm font-medium text-[#111214]">
                                        {{ CONTACT_COPY.fields.emailLabel }}
                                    </label>
                                    <input
                                        id="contact-email"
                                        v-model="form.email"
                                        type="email"
                                        :placeholder="CONTACT_COPY.fields.emailPlaceholder"
                                        class="mt-1.5 w-full rounded-xl border border-[var(--line-hairline)] bg-[#F3F1EC] px-4 py-3 text-sm text-[#111214] placeholder-[#5A5955] focus:border-[#111214] focus:ring-0"
                                    />
                                    <p v-if="form.errors.email" class="mt-1.5 text-xs text-[#D9481E]">
                                        {{ form.errors.email }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label for="contact-city" class="block text-sm font-medium text-[#111214]">
                                    {{ CONTACT_COPY.fields.cityLabel }}
                                </label>
                                <input
                                    id="contact-city"
                                    v-model="form.city"
                                    type="text"
                                    :placeholder="CONTACT_COPY.fields.cityPlaceholder"
                                    class="mt-1.5 w-full rounded-xl border border-[var(--line-hairline)] bg-[#F3F1EC] px-4 py-3 text-sm text-[#111214] placeholder-[#5A5955] focus:border-[#111214] focus:ring-0"
                                />
                                <p v-if="form.errors.city" class="mt-1.5 text-xs text-[#D9481E]">
                                    {{ form.errors.city }}
                                </p>
                            </div>

                            <div>
                                <label for="contact-notes" class="block text-sm font-medium text-[#111214]">
                                    {{ CONTACT_COPY.fields.notesLabel }}
                                </label>
                                <textarea
                                    id="contact-notes"
                                    v-model="form.notes"
                                    rows="4"
                                    maxlength="2000"
                                    :placeholder="CONTACT_COPY.fields.notesPlaceholder"
                                    class="mt-1.5 w-full rounded-xl border border-[var(--line-hairline)] bg-[#F3F1EC] px-4 py-3 text-sm text-[#111214] placeholder-[#5A5955] focus:border-[#111214] focus:ring-0"
                                />
                                <p v-if="form.errors.notes" class="mt-1.5 text-xs text-[#D9481E]">
                                    {{ form.errors.notes }}
                                </p>
                            </div>

                            <div class="flex flex-col gap-4 pt-2 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-xs leading-relaxed text-[#454440]">
                                    {{ CONTACT_COPY.privacyNote }}
                                </p>

                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex min-h-[48px] shrink-0 items-center justify-center rounded-full bg-[#111214] px-7 py-3.5 text-sm font-medium text-[#F3F1EC] transition-colors hover:bg-[#26282C] disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    {{ form.processing ? CONTACT_COPY.submittingLabel : CONTACT_COPY.submitLabel }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
