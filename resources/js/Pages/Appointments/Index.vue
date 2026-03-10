<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    appointments: Array
});
</script>

<template>
    <Head title="Mes rendez-vous - Physionurse" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">Mes rendez-vous</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 p-6">
                    
                    <div v-if="appointments.length === 0" class="text-center py-16">
                        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Aucun rendez-vous</h3>
                        <p class="mt-1 text-gray-500">Vous n'avez pas encore pris de rendez-vous médical.</p>
                        <div class="mt-6">
                            <Link :href="route('practitioners.index')" class="bg-[#059669] text-white px-5 py-2.5 rounded-full text-sm font-semibold hover:bg-[#047857] transition shadow-md">
                                Chercher un praticien
                            </Link>
                        </div>
                    </div>

                    <div v-else class="space-y-6">
                        <div v-for="appointment in appointments" :key="appointment.id" class="flex flex-col sm:flex-row gap-6 p-6 border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition bg-gray-50/50">
                            <!-- Date Card -->
                            <div class="bg-white border sm:w-40 border-gray-100 rounded-xl p-4 text-center shrink-0 flex flex-col justify-center shadow-sm">
                                <span class="text-sm font-bold text-red-500 uppercase tracking-wider mb-1">
                                    {{ new Date(appointment.start_time).toLocaleDateString('fr-FR', { month: 'short' }) }}
                                </span>
                                <span class="text-3xl font-extrabold text-gray-900 leading-none mb-1">
                                    {{ new Date(appointment.start_time).getDate() }}
                                </span>
                                <span class="text-gray-600 font-medium">
                                    {{ new Date(appointment.start_time).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }) }}
                                </span>
                            </div>

                            <!-- Details -->
                            <div class="flex-1 flex flex-col justify-center">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-full uppercase tracking-wide">
                                        {{ appointment.status === 'scheduled' ? 'Confirmé' : appointment.status }}
                                    </span>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mt-2">
                                    Dr. {{ appointment.practitioner.user.name }}
                                </h3>
                                <p class="text-[#059669] font-medium">{{ appointment.practitioner.specialty }}</p>
                                <p class="text-gray-500 text-sm mt-2 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ appointment.practitioner.location }}
                                </p>
                            </div>
                            
                            <!-- Action (Optional) -->
                            <div class="sm:border-l border-gray-200 sm:pl-6 flex items-center justify-center">
                                <Link :href="route('practitioners.show', appointment.practitioner.id)" class="text-[#059669] hover:text-[#047857] font-semibold text-sm underline-offset-2 hover:underline">
                                    Voir le praticien
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
