<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { Bell, CheckCheck } from 'lucide-vue-next';

const props = defineProps({
    notifications: Object,
});

const markAllForm = useForm({});

function markAllRead() {
    markAllForm.post(route('notifications.read-all'));
}

function markRead(id) {
    router.patch(route('notifications.read', id), {}, { preserveState: true });
}

const formatDateTime = (d) => {
    if (!d) return '';
    const date = new Date(d);
    const now  = new Date();
    const diff = Math.floor((now - date) / 1000);
    if (diff < 60)   return 'just now';
    if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
    if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
    return date.toLocaleDateString('en-SA', { day: 'numeric', month: 'short' });
};

const typeIcon = (type) => ({
    order:    '🛒',
    payment:  '💰',
    product:  '📦',
    system:   '⚙️',
    alert:    '⚠️',
}[type] ?? '🔔');
</script>

<template>
    <Head title="Notifications" />
    <AppLayout>
        <!-- Header -->
        <div class="section-header mb-6">
            <div>
                <h1 class="text-xl font-bold text-text-primary">Notifications</h1>
                <p class="text-sm text-text-secondary mt-0.5">Stay up to date with your store activity</p>
            </div>
            <button
                v-if="notifications?.data?.some(n => !n.read_at)"
                @click="markAllRead"
                :disabled="markAllForm.processing"
                class="btn-secondary text-xs"
            >
                <CheckCheck class="w-3.5 h-3.5" /> Mark all read
            </button>
        </div>

        <!-- Empty state -->
        <div v-if="!notifications?.data?.length" class="card flex flex-col items-center justify-center py-16 text-center">
            <Bell class="w-10 h-10 text-text-tertiary mb-3" />
            <h3 class="text-sm font-semibold text-text-primary mb-1">All caught up</h3>
            <p class="text-xs text-text-secondary">You have no notifications right now</p>
        </div>

        <!-- Notifications list -->
        <div v-else class="card divide-y divide-border">
            <div
                v-for="notif in notifications.data"
                :key="notif.id"
                :class="['flex items-start gap-3 py-3.5 px-4 transition-colors', !notif.read_at ? 'bg-brand-soft/30' : 'hover:bg-surface-overlay']"
                @click="!notif.read_at && markRead(notif.id)"
            >
                <!-- Unread dot + icon -->
                <div class="relative shrink-0 mt-0.5">
                    <div class="w-9 h-9 rounded-full bg-surface-overlay flex items-center justify-center text-base">
                        {{ typeIcon(notif.type ?? notif.data?.type) }}
                    </div>
                    <span
                        v-if="!notif.read_at"
                        class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-brand-solid border-2 border-surface-raised"
                    />
                </div>

                <!-- Content -->
                <div class="flex-1 min-w-0">
                    <p :class="['text-sm text-text-primary leading-snug', !notif.read_at ? 'font-semibold' : 'font-medium']">
                        {{ notif.data?.title ?? notif.title ?? 'Notification' }}
                    </p>
                    <p v-if="notif.data?.message ?? notif.message" class="text-xs text-text-secondary mt-0.5 leading-relaxed">
                        {{ notif.data?.message ?? notif.message }}
                    </p>
                    <p class="text-[10px] text-text-tertiary mt-1">{{ formatDateTime(notif.created_at) }}</p>
                </div>

                <!-- Mark read -->
                <button
                    v-if="!notif.read_at"
                    @click.stop="markRead(notif.id)"
                    class="shrink-0 w-7 h-7 rounded-lg btn-ghost p-0 flex items-center justify-center"
                    title="Mark as read"
                >
                    <CheckCheck class="w-3.5 h-3.5" />
                </button>
            </div>
        </div>

        <!-- Pagination -->
        <div v-if="notifications?.links?.length > 3" class="flex justify-center gap-1 mt-4">
            <template v-for="link in notifications.links" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    :class="['px-3 py-1.5 text-xs rounded-lg border transition-colors', link.active ? 'bg-brand-solid text-white border-brand-solid' : 'border-border text-text-secondary hover:bg-surface-overlay']"
                    v-html="link.label"
                />
                <span v-else class="px-3 py-1.5 text-xs rounded-lg border border-border text-text-disabled" v-html="link.label" />
            </template>
        </div>
    </AppLayout>
</template>
