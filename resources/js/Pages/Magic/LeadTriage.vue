<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    tenantName: String,
    lead: Object,
    statuses: Array,
    updateUrl: String,
    noteUrl: String,
});

const statusForm = useForm({
    status: props.lead.status,
});

const noteForm = useForm({
    content: '',
});

function changeStatus(newStatus) {
    statusForm.status = newStatus;
    statusForm.patch(props.updateUrl, { preserveScroll: true });
}

function submitNote() {
    noteForm.post(props.noteUrl, {
        preserveScroll: true,
        onSuccess: () => noteForm.reset(),
    });
}
</script>

<template>
    <div class="min-h-screen bg-slate-100 px-4 py-6 text-slate-900">
        <Head :title="`${lead.full_name} — ${tenantName}`" />

        <div class="mx-auto max-w-md space-y-4">
            <div class="rounded-2xl bg-white p-5 shadow">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ tenantName }}</p>
                <h1 class="mt-1 text-2xl font-bold">{{ lead.full_name }}</h1>
                <p class="text-sm text-slate-600">{{ lead.phone }} · {{ lead.status_label }}</p>

                <a
                    :href="`tel:${lead.phone}`"
                    class="mt-4 flex w-full items-center justify-center rounded-xl bg-emerald-600 px-4 py-3.5 text-base font-bold text-white shadow hover:bg-emerald-700"
                >
                    📞 Bel nu ({{ lead.phone }})
                </a>

                <div v-if="Object.keys(lead.extra_data).length" class="mt-4 space-y-1 rounded-xl bg-slate-50 p-3 text-sm">
                    <p v-for="(val, key) in lead.extra_data" :key="key">
                        <span class="font-medium text-slate-700">{{ key }}:</span> {{ val }}
                    </p>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow">
                <h2 class="mb-3 text-sm font-semibold text-slate-700">Status wijzigen</h2>
                <div class="grid grid-cols-2 gap-2">
                    <button
                        v-for="s in statuses"
                        :key="s.value"
                        type="button"
                        @click="changeStatus(s.value)"
                        :disabled="statusForm.processing"
                        class="rounded-lg border px-3 py-2 text-sm font-medium transition"
                        :class="lead.status === s.value ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'"
                    >
                        {{ s.label }}
                    </button>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow">
                <h2 class="mb-2 text-sm font-semibold text-slate-700">Snelle notitie</h2>
                <form @submit.prevent="submitNote" class="space-y-2">
                    <textarea
                        v-model="noteForm.content"
                        rows="2"
                        required
                        placeholder="Bv. Gesproken, komt maandag langs..."
                        class="w-full rounded-lg border-slate-300 text-sm"
                    />
                    <button
                        type="submit"
                        :disabled="noteForm.processing"
                        class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                    >
                        Notitie opslaan
                    </button>
                </form>

                <div v-if="lead.activities.length" class="mt-4 space-y-2 border-t border-slate-100 pt-3 text-xs text-slate-600">
                    <div v-for="act in lead.activities" :key="act.id">
                        <span class="font-semibold text-slate-800">{{ act.type_label }}</span> ({{ act.created_at }}): {{ act.content }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>