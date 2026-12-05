<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Wallet, ArrowDownRight, ArrowUpRight, CreditCard, AlertCircle } from 'lucide-vue-next';

const props = defineProps({
    wallet:              Object,
    transactions:        Object,
    withdrawalRequests:  Array,
    bankAccounts:        Array,
});

const withdrawForm = useForm({
    amount:       '',
    bank_account_id: '',
    iban:            '',
});

function submitWithdrawal() {
    withdrawForm.post(route('wallet.withdraw'));
}

const formatCurrency = (v) =>
    new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(v ?? 0);

const formatDate = (d) => d ? new Date(d).toLocaleDateString('en-SA', { day: 'numeric', month: 'short', year: 'numeric' }) : '—';

const txTypeClass = (t) => ({
    credit:     'badge-success',
    debit:      'badge-danger',
    withdrawal: 'badge-warning',
    refund:     'badge-info',
}[t] ?? 'badge-neutral');

const withdrawStatusClass = (s) => ({
    pending:    'badge-warning',
    approved:   'badge-success',
    processing: 'badge-info',
    completed:  'badge-success',
    rejected:   'badge-danger',
}[s] ?? 'badge-neutral');

const capitalize = (s) => s ? s.charAt(0).toUpperCase() + s.slice(1) : '';
</script>

<template>
    <Head title="Wallet" />
    <AppLayout>
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">Wallet</h1>
            <p class="text-sm text-text-secondary mt-0.5">Manage earnings and withdrawals</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

            <!-- Balance card -->
            <div class="lg:col-span-2 card bg-gradient-to-br from-brand-soft to-surface-raised">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-xs font-medium text-text-secondary uppercase tracking-wide mb-1">Available Balance</p>
                        <p class="text-4xl font-bold text-text-primary tracking-tight">
                            {{ formatCurrency(wallet?.available_balance ?? wallet?.balance ?? 0) }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-brand-soft flex items-center justify-center">
                        <Wallet class="w-6 h-6 text-brand" />
                    </div>
                </div>
                <div class="flex gap-4 text-sm">
                    <div>
                        <p class="text-xs text-text-secondary">Pending</p>
                        <p class="font-semibold text-status-warning">{{ formatCurrency(wallet?.pending_balance ?? 0) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-text-secondary">Total Withdrawn</p>
                        <p class="font-semibold text-text-primary">{{ formatCurrency(wallet?.total_withdrawn ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <!-- Withdrawal form -->
            <div class="card">
                <h2 class="text-sm font-semibold text-text-primary mb-4">Request Withdrawal</h2>
                <form @submit.prevent="submitWithdrawal" class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Amount (SAR) <span class="text-status-danger">*</span></label>
                        <input v-model="withdrawForm.amount" type="number" step="0.01" min="1" class="input" placeholder="0.00" required />
                        <p v-if="withdrawForm.errors.amount" class="mt-1 text-xs text-status-danger">{{ withdrawForm.errors.amount }}</p>
                    </div>

                    <!-- Bank account selector if accounts exist -->
                    <div v-if="bankAccounts?.length">
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Bank Account <span class="text-status-danger">*</span></label>
                        <select v-model="withdrawForm.bank_account_id" class="input" required>
                            <option value="">— Select account —</option>
                            <option v-for="acc in bankAccounts" :key="acc.id" :value="acc.id">
                                {{ acc.bank_name }} — {{ acc.iban }}
                            </option>
                        </select>
                        <p v-if="withdrawForm.errors.bank_account_id" class="mt-1 text-xs text-status-danger">{{ withdrawForm.errors.bank_account_id }}</p>
                    </div>
                    <div v-else>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">IBAN <span class="text-status-danger">*</span></label>
                        <input v-model="withdrawForm.iban" type="text" class="input font-mono" placeholder="SA0000000000000000000000" required />
                        <p v-if="withdrawForm.errors.iban" class="mt-1 text-xs text-status-danger">{{ withdrawForm.errors.iban }}</p>
                    </div>

                    <div class="bg-surface-overlay rounded-lg p-2.5 flex gap-2 text-xs text-text-secondary">
                        <AlertCircle class="w-3.5 h-3.5 mt-0.5 shrink-0 text-status-warning" />
                        Withdrawals are processed within 1–3 business days.
                    </div>

                    <button type="submit" :disabled="withdrawForm.processing" class="btn-primary w-full justify-center">
                        <ArrowDownRight class="w-4 h-4" />
                        {{ withdrawForm.processing ? 'Submitting…' : 'Request Withdrawal' }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Withdrawal requests -->
        <div v-if="withdrawalRequests?.length" class="card mb-4">
            <h2 class="section-title mb-4">Withdrawal Requests</h2>
            <div class="table-wrapper -mx-1">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Amount</th>
                            <th>IBAN</th>
                            <th>Status</th>
                            <th>Requested</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="req in withdrawalRequests" :key="req.id">
                            <td class="font-semibold">{{ formatCurrency(req.amount) }}</td>
                            <td class="font-mono text-xs text-text-secondary">{{ req.iban ?? req.bankAccount?.iban ?? '—' }}</td>
                            <td><span :class="withdrawStatusClass(req.status)">{{ capitalize(req.status) }}</span></td>
                            <td class="text-text-secondary text-xs">{{ formatDate(req.created_at) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Transactions -->
        <div class="card">
            <h2 class="section-title mb-4">Transaction History</h2>

            <div v-if="!transactions?.data?.length" class="flex flex-col items-center justify-center py-10 text-center">
                <CreditCard class="w-8 h-8 text-text-tertiary mb-2" />
                <p class="text-sm text-text-secondary">No transactions yet</p>
            </div>

            <div v-else>
                <div class="table-wrapper -mx-1">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Reference</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="tx in transactions.data" :key="tx.id">
                                <td><span :class="txTypeClass(tx.type)">{{ capitalize(tx.type) }}</span></td>
                                <td>
                                    <span :class="tx.type === 'credit' ? 'text-status-success font-semibold' : 'text-status-danger font-semibold'">
                                        {{ tx.type === 'credit' ? '+' : '-' }}{{ formatCurrency(tx.amount) }}
                                    </span>
                                </td>
                                <td class="font-mono text-xs text-text-tertiary">{{ tx.reference ?? '—' }}</td>
                                <td class="text-text-secondary text-xs">{{ formatDate(tx.created_at) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="transactions.links?.length > 3" class="flex justify-center gap-1 mt-4">
                    <template v-for="link in transactions.links" :key="link.label">
                        <a
                            v-if="link.url"
                            :href="link.url"
                            :class="['px-3 py-1.5 text-xs rounded-lg border transition-colors', link.active ? 'bg-brand-solid text-white border-brand-solid' : 'border-border text-text-secondary hover:bg-surface-overlay']"
                            v-html="link.label"
                        />
                        <span v-else class="px-3 py-1.5 text-xs rounded-lg border border-border text-text-disabled" v-html="link.label" />
                    </template>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
