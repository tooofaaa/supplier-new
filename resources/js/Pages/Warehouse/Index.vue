<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Warehouse, MapPin, Package, Calendar, CheckSquare } from 'lucide-vue-next';

const props = defineProps({
    zones:      Array,
    myBookings: Array,
});

const bookingForm = useForm({
    zone_id:      '',
    size_sqm:     '',
    start_date:   '',
    end_date:     '',
    requirements: [],
});

const availableRequirements = [
    { id: 'refrigeration',  label: 'Refrigeration' },
    { id: 'hazmat',         label: 'Hazardous Materials' },
    { id: 'security',       label: 'Enhanced Security' },
    { id: 'racking',        label: 'Racking Provided' },
    { id: 'forklift',       label: 'Forklift Access' },
];

function submitBooking() {
    bookingForm.post(route('warehouse.book'));
}

const formatCurrency = (v) =>
    new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(v ?? 0);

const formatDate = (d) => d ? new Date(d).toLocaleDateString('en-SA', { day: 'numeric', month: 'short', year: 'numeric' }) : '—';

const bookingStatusClass = (s) => ({
    pending:   'badge-warning',
    confirmed: 'badge-success',
    active:    'badge-success',
    expired:   'badge-neutral',
    cancelled: 'badge-danger',
}[s] ?? 'badge-neutral');

const selectedZone = computed(() => props.zones?.find(z => z.id == bookingForm.zone_id));

const capacityPct = (z) => z.total_capacity > 0 ? Math.round((z.used_capacity / z.total_capacity) * 100) : 0;

const capitalize = (s) => s ? s.charAt(0).toUpperCase() + s.slice(1) : '';
</script>

<template>
    <Head title="Warehouse" />
    <AppLayout>
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">Warehouse</h1>
            <p class="text-sm text-text-secondary mt-0.5">Book storage space in our fulfilment centres</p>
        </div>

        <!-- Available zones -->
        <div class="mb-6">
            <h2 class="section-title mb-3">Available Zones</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div
                    v-for="zone in zones"
                    :key="zone.id"
                    :class="['card cursor-pointer transition-all border-2', bookingForm.zone_id == zone.id ? 'border-brand' : 'border-border hover:border-border-strong']"
                    @click="bookingForm.zone_id = zone.id"
                >
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="font-semibold text-text-primary">{{ zone.name }}</p>
                            <p class="text-xs text-text-secondary flex items-center gap-1 mt-0.5">
                                <MapPin class="w-3 h-3" /> {{ zone.location }}
                            </p>
                        </div>
                        <div v-if="bookingForm.zone_id == zone.id" class="w-6 h-6 rounded-full bg-brand-solid flex items-center justify-center">
                            <CheckSquare class="w-3.5 h-3.5 text-white" />
                        </div>
                    </div>

                    <!-- Capacity bar -->
                    <div class="mb-3">
                        <div class="flex justify-between text-xs text-text-secondary mb-1">
                            <span>Capacity used</span>
                            <span>{{ capacityPct(zone) }}%</span>
                        </div>
                        <div class="h-1.5 bg-surface-overlay rounded-full overflow-hidden">
                            <div
                                class="h-full rounded-full transition-all"
                                :class="capacityPct(zone) > 80 ? 'bg-status-warning' : 'bg-status-success'"
                                :style="{ width: capacityPct(zone) + '%' }"
                            />
                        </div>
                        <p class="text-[10px] text-text-tertiary mt-1">
                            {{ zone.available_capacity ?? (zone.total_capacity - zone.used_capacity) }} sqm available
                        </p>
                    </div>

                    <p class="text-sm font-semibold text-text-primary">{{ formatCurrency(zone.rate_per_sqm ?? zone.rate) }}<span class="text-xs font-normal text-text-secondary"> / sqm / month</span></p>
                </div>

                <div v-if="!zones?.length" class="card col-span-full flex flex-col items-center py-10 text-center">
                    <Warehouse class="w-10 h-10 text-text-tertiary mb-2" />
                    <p class="text-sm text-text-secondary">No zones available at the moment</p>
                </div>
            </div>
        </div>

        <!-- Booking form -->
        <div class="card mb-6">
            <h2 class="text-sm font-semibold text-text-primary mb-5">Book Storage Space</h2>
            <form @submit.prevent="submitBooking" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Zone <span class="text-status-danger">*</span></label>
                        <select v-model="bookingForm.zone_id" class="input" required>
                            <option value="">— Select zone —</option>
                            <option v-for="zone in zones" :key="zone.id" :value="zone.id">{{ zone.name }} — {{ zone.location }}</option>
                        </select>
                        <p v-if="bookingForm.errors.zone_id" class="mt-1 text-xs text-status-danger">{{ bookingForm.errors.zone_id }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Size (sqm) <span class="text-status-danger">*</span></label>
                        <input v-model="bookingForm.size_sqm" type="number" min="1" class="input" placeholder="e.g. 50" required />
                        <p v-if="bookingForm.errors.size_sqm" class="mt-1 text-xs text-status-danger">{{ bookingForm.errors.size_sqm }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Start Date <span class="text-status-danger">*</span></label>
                        <input v-model="bookingForm.start_date" type="date" class="input" required />
                        <p v-if="bookingForm.errors.start_date" class="mt-1 text-xs text-status-danger">{{ bookingForm.errors.start_date }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">End Date <span class="text-status-danger">*</span></label>
                        <input v-model="bookingForm.end_date" type="date" class="input" required />
                        <p v-if="bookingForm.errors.end_date" class="mt-1 text-xs text-status-danger">{{ bookingForm.errors.end_date }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-2">Special Requirements</label>
                    <div class="flex flex-wrap gap-2">
                        <label
                            v-for="req in availableRequirements"
                            :key="req.id"
                            :class="['flex items-center gap-1.5 px-3 py-1.5 text-xs rounded-full border cursor-pointer transition-colors', bookingForm.requirements.includes(req.id) ? 'bg-brand-soft border-brand text-brand' : 'border-border text-text-secondary hover:border-border-strong']"
                        >
                            <input type="checkbox" v-model="bookingForm.requirements" :value="req.id" class="sr-only" />
                            {{ req.label }}
                        </label>
                    </div>
                </div>

                <!-- Estimated cost -->
                <div v-if="selectedZone && bookingForm.size_sqm && bookingForm.start_date && bookingForm.end_date" class="bg-surface-overlay rounded-xl p-3 text-sm flex items-center justify-between">
                    <span class="text-text-secondary text-xs">Estimated Cost</span>
                    <span class="font-bold text-text-primary">
                        {{
                            formatCurrency(
                                (selectedZone.rate_per_sqm ?? selectedZone.rate ?? 0)
                                * Number(bookingForm.size_sqm)
                                * Math.max(1, Math.ceil((new Date(bookingForm.end_date) - new Date(bookingForm.start_date)) / (1000 * 60 * 60 * 24 * 30)))
                            )
                        }}
                    </span>
                </div>

                <div class="flex justify-end">
                    <button type="submit" :disabled="bookingForm.processing" class="btn-primary">
                        <Calendar class="w-4 h-4" />
                        {{ bookingForm.processing ? 'Booking…' : 'Request Booking' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- My bookings -->
        <div class="card">
            <h2 class="section-title mb-4">My Bookings</h2>

            <div v-if="!myBookings?.length" class="flex flex-col items-center justify-center py-10 text-center">
                <Package class="w-8 h-8 text-text-tertiary mb-2" />
                <p class="text-sm text-text-secondary">No bookings yet</p>
            </div>

            <div v-else class="table-wrapper -mx-1">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Zone</th>
                            <th>Size (sqm)</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                            <th>Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="booking in myBookings" :key="booking.id">
                            <td class="font-medium">{{ booking.zone?.name ?? '—' }}</td>
                            <td>{{ booking.size_sqm }}</td>
                            <td class="text-text-secondary text-xs">{{ formatDate(booking.start_date) }}</td>
                            <td class="text-text-secondary text-xs">{{ formatDate(booking.end_date) }}</td>
                            <td><span :class="bookingStatusClass(booking.status)">{{ capitalize(booking.status) }}</span></td>
                            <td class="font-medium">{{ formatCurrency(booking.total_cost ?? booking.cost) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
