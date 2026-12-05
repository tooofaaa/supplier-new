<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Users, UserPlus, ShieldCheck, UserX, Mail, AlertCircle } from 'lucide-vue-next';

const props = defineProps({
    staff: Array,
});

const showInviteForm = ref(false);

const inviteForm = useForm({
    email: '',
    role:  'staff',
});

function invite() {
    inviteForm.post(route('staff.invite'), {
        onSuccess: () => {
            inviteForm.reset();
            showInviteForm.value = false;
        },
    });
}

function revoke(id) {
    if (!confirm('Revoke this staff member\'s access?')) return;
    router.delete(route('staff.revoke', id), { preserveScroll: true });
}

const roleLabel  = (r) => ({ owner: 'Owner', staff: 'Staff' }[r] ?? r);
const roleClass  = (r) => ({ owner: 'badge-brand', staff: 'badge-neutral' }[r] ?? 'badge-neutral');

const formatDate = (d) => {
    if (!d) return '—';
    return new Date(d).toLocaleDateString('en-SA', { day: 'numeric', month: 'short', year: 'numeric' });
};
</script>

<template>
    <Head title="Staff" />
    <AppLayout>
        <!-- Header -->
        <div class="section-header mb-6">
            <div>
                <h1 class="text-xl font-bold text-text-primary">Team & Staff</h1>
                <p class="text-sm text-text-secondary mt-0.5">Manage who has access to your supplier portal</p>
            </div>
            <button @click="showInviteForm = !showInviteForm" class="btn-primary">
                <UserPlus class="w-4 h-4" />
                Invite Member
            </button>
        </div>

        <!-- Invite form -->
        <div v-if="showInviteForm" class="card mb-6">
            <h2 class="text-sm font-semibold text-text-primary mb-4 flex items-center gap-2">
                <UserPlus class="w-4 h-4 text-brand" />
                Invite a Team Member
            </h2>
            <form @submit.prevent="invite" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">
                            Email Address <span class="text-status-danger">*</span>
                        </label>
                        <div class="relative">
                            <Mail class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary pointer-events-none" />
                            <input
                                v-model="inviteForm.email"
                                type="email"
                                class="input pl-9"
                                placeholder="staff@company.com"
                                required
                                autocomplete="off"
                            />
                        </div>
                        <p v-if="inviteForm.errors.email" class="mt-1 text-xs text-status-danger flex items-center gap-1">
                            <AlertCircle class="w-3 h-3" /> {{ inviteForm.errors.email }}
                        </p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">
                            Role <span class="text-status-danger">*</span>
                        </label>
                        <select v-model="inviteForm.role" class="input" required>
                            <option value="staff">Staff — standard access</option>
                            <option value="owner">Owner — full access</option>
                        </select>
                        <p v-if="inviteForm.errors.role" class="mt-1 text-xs text-status-danger flex items-center gap-1">
                            <AlertCircle class="w-3 h-3" /> {{ inviteForm.errors.role }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3">
                    <button type="button" @click="showInviteForm = false; inviteForm.reset()" class="btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" :disabled="inviteForm.processing" class="btn-primary">
                        <UserPlus class="w-4 h-4" />
                        {{ inviteForm.processing ? 'Sending…' : 'Send Invitation' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Staff list -->
        <div class="card">
            <h2 class="section-title mb-4 flex items-center gap-2">
                <Users class="w-4 h-4 text-brand" />
                Team Members
                <span class="ml-auto text-xs font-normal text-text-secondary">{{ staff?.length ?? 0 }} member{{ (staff?.length ?? 0) !== 1 ? 's' : '' }}</span>
            </h2>

            <!-- Empty state -->
            <div v-if="!staff?.length" class="flex flex-col items-center justify-center py-14 text-center">
                <Users class="w-10 h-10 text-text-tertiary mb-3" />
                <h3 class="text-sm font-semibold text-text-primary mb-1">No team members yet</h3>
                <p class="text-xs text-text-secondary mb-4">Invite colleagues to help manage your supplier portal</p>
                <button @click="showInviteForm = true" class="btn-primary text-xs">
                    <UserPlus class="w-3.5 h-3.5" />
                    Invite First Member
                </button>
            </div>

            <!-- Table -->
            <div v-else class="table-wrapper -mx-1">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Added</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="member in staff" :key="member.id">
                            <!-- Member identity -->
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-brand-soft flex items-center justify-center shrink-0">
                                        <span class="text-xs font-bold text-brand">
                                            {{ (member.name ?? member.email ?? '#').charAt(0).toUpperCase() }}
                                        </span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-text-primary truncate">
                                            {{ member.name ?? '—' }}
                                        </p>
                                        <p class="text-xs text-text-secondary truncate">
                                            {{ member.email ?? `User #${member.portal_user_id}` }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Role badge -->
                            <td>
                                <span :class="['badge flex items-center gap-1 w-fit', roleClass(member.role)]">
                                    <ShieldCheck v-if="member.role === 'owner'" class="w-3 h-3" />
                                    {{ roleLabel(member.role) }}
                                </span>
                            </td>

                            <!-- Active / Pending -->
                            <td>
                                <span :class="member.is_active ? 'badge-success' : 'badge-warning'">
                                    {{ member.is_active ? 'Active' : 'Pending' }}
                                </span>
                            </td>

                            <!-- Date -->
                            <td class="text-xs text-text-secondary">{{ formatDate(member.created_at) }}</td>

                            <!-- Revoke action -->
                            <td class="text-right">
                                <button
                                    v-if="member.is_active || member.portal_user_id"
                                    @click="revoke(member.id)"
                                    class="btn-ghost text-xs text-status-danger hover:text-status-danger flex items-center gap-1 ml-auto"
                                    title="Revoke access"
                                >
                                    <UserX class="w-3.5 h-3.5" />
                                    Revoke
                                </button>
                                <span v-else class="text-xs text-text-disabled">—</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
