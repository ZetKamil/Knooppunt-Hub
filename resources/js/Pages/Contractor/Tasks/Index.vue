<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import { ClipboardCopy, ExternalLink, CheckSquare } from '@lucide/vue';

const props = defineProps({
    tasks: {
        type: Array,
        required: true,
    },
    statuses: {
        type: Array,
        required: true,
    },
});

const drafts = reactive(
    Object.fromEntries(
        props.tasks.map((t) => [
            t.id,
            {
                status: t.status,
                deliverable_url: t.deliverable_url ?? '',
                contractor_notes: t.contractor_notes ?? '',
            },
        ]),
    ),
);

function copyText(text) {
    navigator.clipboard?.writeText(text);
}

function saveTask(taskId) {
    router.patch(route('contractor.tasks.update', taskId), drafts[taskId], {
        preserveScroll: true,
    });
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Mijn Opdrachten" />

        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Uitvoeringsopdrachten (Contractor)
                </h2>
                <p class="text-sm text-gray-500">
                    Alleen uw toegewezen briefings, teksten en opleverlinks
                </p>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
                <div v-if="$page.props.flash?.success" class="rounded-lg bg-emerald-50 p-3 text-sm font-medium text-emerald-800">
                    {{ $page.props.flash.success }}
                </div>

                <div v-if="tasks.length === 0" class="rounded-xl bg-white p-8 text-center text-sm text-gray-500 shadow-sm">
                    Geen openstaande opdrachten toegewezen.
                </div>

                <div
                    v-for="task in tasks"
                    :key="task.id"
                    class="space-y-4 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100"
                >
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <span class="inline-flex items-center gap-1 rounded bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700">
                                <CheckSquare class="h-3.5 w-3.5" />
                                {{ task.tenant_name }} <span v-if="task.tenant_city">({{ task.tenant_city }})</span>
                            </span>
                            <h3 class="mt-2 text-base font-bold text-gray-900">{{ task.title }}</h3>
                            <p class="mt-1 text-sm text-gray-600">{{ task.instructions }}</p>
                        </div>

                        <select v-model="drafts[task.id].status" class="rounded-lg border-gray-300 text-xs font-medium">
                            <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
                        </select>
                    </div>

                    <!-- Creative Brief & Copy Pack -->
                    <div v-if="task.creative_brief" class="rounded-lg bg-slate-50 p-3 text-xs text-slate-700">
                        <p class="font-semibold text-slate-900">Creative Brief:</p>
                        <p class="mt-1">{{ task.creative_brief.visual_direction }}</p>
                        <p v-if="task.creative_brief.overlay_text" class="mt-1 font-mono text-indigo-700">
                            Overlay: {{ task.creative_brief.overlay_text }}
                        </p>
                    </div>

                    <div v-if="task.meta_ad_copy?.primary_texts?.length" class="space-y-2 rounded-lg bg-gray-50 p-3 text-xs">
                        <p class="font-semibold text-gray-800">Meta Advertentieteksten (1-klik kopiëren):</p>
                        <div
                            v-for="(txt, idx) in task.meta_ad_copy.primary_texts"
                            :key="idx"
                            class="flex items-start justify-between gap-2 rounded bg-white p-2 ring-1 ring-gray-200"
                        >
                            <p class="whitespace-pre-line text-gray-700">{{ txt }}</p>
                            <button
                                type="button"
                                @click="copyText(txt)"
                                class="shrink-0 rounded bg-gray-100 p-1.5 text-gray-600 hover:bg-gray-200"
                                title="Kopiëren"
                            >
                                <ClipboardCopy class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>

                    <!-- Client Assets -->
                    <div v-if="task.assets?.length" class="flex flex-wrap gap-2">
                        <a
                            v-for="asset in task.assets"
                            :key="asset.id"
                            :href="asset.external_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-50"
                        >
                            <ExternalLink class="h-3 w-3" />
                            {{ asset.label }}
                        </a>
                    </div>

                    <!-- Deliverable Submission -->
                    <div class="grid grid-cols-1 gap-3 border-t border-gray-100 pt-3 sm:grid-cols-3">
                        <input
                            v-model="drafts[task.id].deliverable_url"
                            type="url"
                            placeholder="Oplever-URL (Drive / Canva / Meta ID)"
                            class="rounded-lg border-gray-300 text-xs sm:col-span-2"
                        />
                        <button
                            type="button"
                            @click="saveTask(task.id)"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700"
                        >
                            Opslaan &amp; status bijwerken
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
