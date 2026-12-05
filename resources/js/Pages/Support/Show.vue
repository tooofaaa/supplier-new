<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, User, MessageCircle, Clock } from 'lucide-vue-next';

const props = defineProps({
    ticket:   Object,
    messages: Array,
});

const statusClass = (s) => ({
    open:        'badge-warning',
    in_progress: 'badge-info',
    resolved:    'badge-success',
    closed:      'badge-neutral',
}[s] ?? 'badge-neutral');

const priorityClass = (p) => ({
    urgent: 'badge-danger',
    high:   'badge-danger',
    medium: 'badge-warning',
    low:    'badge-neutral',
}[p] ?? 'badge-neutral');

const formatDateTime = (d) => d ? new Date(d).toLocaleString('en-SA', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '—';

const capitalize = (s) => s ? s.charAt(0).toUpperCase() + s.slice(1).replace(/_/g, ' ') : '';
</script>

<template>
    <Head :title="'Ticket #' + ticket.id" />
    <AppLayout>
        <!-- Back -->
        <div class="flex items-center gap-3 mb-6">
            <Link :href="route('support.index')" class="btn-ghost p-2 rounded-lg">
                <ArrowLeft class="w-4 h-4" />
            </Link>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-mono text-xs text-text-tertiary">#{{ ticket.id }}</span>
                    <h1 class="text-xl font-bold text-text-primary">{{ ticket.subject }}</h1>
                </div>
                <div class="flex items-center gap-2 mt-1 flex-wrap">
                    <span :class="statusClass(ticket.status)">{{ capitalize(ticket.status) }}</span>
                    <span v-if="ticket.priority" :class="priorityClass(ticket.priority)">{{ capitalize(ticket.priority) }}</span>
                    <span v-if="ticket.category" class="badge-neutral">{{ ticket.category }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            <!-- Conversation thread -->
            <div class="lg:col-span-2">
                <div class="card">
                    <h2 class="section-title mb-4">Conversation</h2>

                    <div v-if="!messages?.length" class="flex flex-col items-center py-10 text-center">
                        <MessageCircle class="w-8 h-8 text-text-tertiary mb-2" />
                        <p class="text-sm text-text-secondary">No messages yet</p>
                    </div>

                    <div v-else class="space-y-4">
                        <div
                            v-for="msg in messages"
                            :key="msg.id"
                            :class="['flex gap-3', msg.sender_type === 'admin' ? 'flex-row' : 'flex-row-reverse']"
                        >
                            <!-- Avatar -->
                            <div :class="['w-8 h-8 rounded-full flex items-center justify-center shrink-0 mt-0.5', msg.sender_type === 'admin' ? 'bg-brand-soft' : 'bg-surface-overlay']">
                                <User :class="['w-4 h-4', msg.sender_type === 'admin' ? 'text-brand' : 'text-text-secondary']" />
                            </div>

                            <!-- Bubble -->
                            <div class="max-w-[80%]">
                                <div :class="['flex items-baseline gap-2 mb-1', msg.sender_type === 'admin' ? 'flex-row' : 'flex-row-reverse']">
                                    <span class="text-xs font-semibold text-text-primary">
                                        {{ msg.sender_name ?? (msg.sender_type === 'admin' ? 'Support' : 'You') }}
                                    </span>
                                    <span class="text-[10px] text-text-tertiary">{{ formatDateTime(msg.created_at) }}</span>
                                </div>
                                <div
                                    :class="[
                                        'rounded-xl px-4 py-3 text-sm leading-relaxed',
                                        msg.sender_type === 'admin'
                                            ? 'bg-surface-overlay text-text-primary rounded-tl-none'
                                            : 'bg-brand-soft text-text-primary rounded-tr-none',
                                    ]"
                                >
                                    {{ msg.message }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Read-only note -->
                    <div class="mt-6 pt-4 border-t border-border text-center">
                        <p class="text-xs text-text-tertiary flex items-center justify-center gap-1.5">
                            <Clock class="w-3.5 h-3.5" />
                            Replies are managed by our support team. We'll get back to you soon.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Ticket info -->
            <div class="space-y-4">
                <div class="card">
                    <h2 class="text-sm font-semibold text-text-primary mb-4">Ticket Details</h2>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-text-secondary">Status</dt>
                            <dd><span :class="statusClass(ticket.status)">{{ capitalize(ticket.status) }}</span></dd>
                        </div>
                        <div v-if="ticket.priority" class="flex justify-between">
                            <dt class="text-text-secondary">Priority</dt>
                            <dd><span :class="priorityClass(ticket.priority)">{{ capitalize(ticket.priority) }}</span></dd>
                        </div>
                        <div v-if="ticket.category" class="flex justify-between">
                            <dt class="text-text-secondary">Category</dt>
                            <dd class="text-text-primary">{{ ticket.category }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-text-secondary">Created</dt>
                            <dd class="text-text-primary text-xs">{{ formatDateTime(ticket.created_at) }}</dd>
                        </div>
                        <div v-if="ticket.updated_at !== ticket.created_at" class="flex justify-between">
                            <dt class="text-text-secondary">Last Update</dt>
                            <dd class="text-text-primary text-xs">{{ formatDateTime(ticket.updated_at) }}</dd>
                        </div>
                    </dl>
                </div>

                <Link :href="route('support.index')" class="btn-secondary w-full justify-center">
                    <ArrowLeft class="w-4 h-4" /> Back to Tickets
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
