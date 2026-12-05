<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { HelpCircle, Plus, Eye, X } from 'lucide-vue-next';

const props = defineProps({
    tickets: Object,
});

const showNewForm = ref(false);
const ticketForm = useForm({
    subject:  '',
    category: '',
    priority: 'medium',
    message:  '',
});

function submitTicket() {
    ticketForm.post(route('support.store'), {
        onSuccess: () => { showNewForm.value = false; ticketForm.reset(); },
    });
}

const statusClass = (s) => ({
    open:        'badge-warning',
    in_progress: 'badge-info',
    resolved:    'badge-success',
    closed:      'badge-neutral',
}[s] ?? 'badge-neutral');

const formatDate = (d) => d ? new Date(d).toLocaleDateString('en-SA', { day: 'numeric', month: 'short', year: 'numeric' }) : '—';

const capitalize = (s) => s ? s.charAt(0).toUpperCase() + s.slice(1).replace(/_/g, ' ') : '';

const categories = ['Order Issue', 'Product Issue', 'Payment', 'Technical', 'General Inquiry', 'Other'];
</script>

<template>
    <Head title="Support Tickets" />
    <AppLayout>
        <!-- Header -->
        <div class="section-header mb-6">
            <div>
                <h1 class="text-xl font-bold text-text-primary">Support</h1>
                <p class="text-sm text-text-secondary mt-0.5">Get help from our support team</p>
            </div>
            <button @click="showNewForm = !showNewForm" class="btn-primary">
                <Plus class="w-4 h-4" /> New Ticket
            </button>
        </div>

        <!-- New ticket form -->
        <div v-if="showNewForm" class="card mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-text-primary">Create New Ticket</h2>
                <button @click="showNewForm = false" class="btn-ghost p-1.5 rounded-lg">
                    <X class="w-4 h-4" />
                </button>
            </div>
            <form @submit.prevent="submitTicket" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Subject <span class="text-status-danger">*</span></label>
                    <input v-model="ticketForm.subject" type="text" class="input" placeholder="Briefly describe your issue" required />
                    <p v-if="ticketForm.errors.subject" class="mt-1 text-xs text-status-danger">{{ ticketForm.errors.subject }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Category</label>
                        <select v-model="ticketForm.category" class="input">
                            <option value="">— Select —</option>
                            <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Priority</label>
                        <select v-model="ticketForm.priority" class="input">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Message <span class="text-status-danger">*</span></label>
                    <textarea v-model="ticketForm.message" class="input min-h-28 resize-none" placeholder="Describe your issue in detail…" required />
                    <p v-if="ticketForm.errors.message" class="mt-1 text-xs text-status-danger">{{ ticketForm.errors.message }}</p>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" class="btn-secondary" @click="showNewForm = false">Cancel</button>
                    <button type="submit" :disabled="ticketForm.processing" class="btn-primary">
                        {{ ticketForm.processing ? 'Submitting…' : 'Submit Ticket' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Empty state -->
        <div v-if="!tickets?.data?.length" class="card flex flex-col items-center justify-center py-16 text-center">
            <HelpCircle class="w-10 h-10 text-text-tertiary mb-3" />
            <h3 class="text-sm font-semibold text-text-primary mb-1">No tickets yet</h3>
            <p class="text-xs text-text-secondary mb-4">Create a ticket if you need help from our team</p>
            <button @click="showNewForm = true" class="btn-primary">
                <Plus class="w-4 h-4" /> New Ticket
            </button>
        </div>

        <!-- Tickets table -->
        <div v-else>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="ticket in tickets.data" :key="ticket.id">
                            <td class="font-mono text-xs text-text-tertiary">#{{ ticket.id }}</td>
                            <td class="font-medium text-text-primary max-w-48 truncate">{{ ticket.subject }}</td>
                            <td class="text-text-secondary text-xs">{{ ticket.category ?? '—' }}</td>
                            <td>
                                <span :class="{
                                    'badge-danger': ticket.priority === 'urgent' || ticket.priority === 'high',
                                    'badge-warning': ticket.priority === 'medium',
                                    'badge-neutral': ticket.priority === 'low',
                                }">{{ capitalize(ticket.priority) }}</span>
                            </td>
                            <td><span :class="statusClass(ticket.status)">{{ capitalize(ticket.status) }}</span></td>
                            <td class="text-text-secondary text-xs">{{ formatDate(ticket.created_at) }}</td>
                            <td>
                                <Link :href="route('support.show', ticket.id)" class="btn-ghost p-1.5 rounded-lg" title="View ticket">
                                    <Eye class="w-4 h-4" />
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="tickets.links?.length > 3" class="flex justify-center gap-1 mt-4">
                <template v-for="link in tickets.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        :class="['px-3 py-1.5 text-xs rounded-lg border transition-colors', link.active ? 'bg-brand-solid text-white border-brand-solid' : 'border-border text-text-secondary hover:bg-surface-overlay']"
                        v-html="link.label"
                    />
                    <span v-else class="px-3 py-1.5 text-xs rounded-lg border border-border text-text-disabled" v-html="link.label" />
                </template>
            </div>
        </div>
    </AppLayout>
</template>
