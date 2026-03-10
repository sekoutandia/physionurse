<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    practitioner: Object,
});

const page = usePage();
const isAuthenticated = !!page.props.auth?.user;

const bookAppointment = (availabilityId, startTime) => {
    if (!isAuthenticated) {
        alert("Vous devez être connecté pour prendre rendez-vous.");
        return;
    }
    
    if (confirm(`Confirmez-vous le rendez-vous le ${new Date(startTime).toLocaleString('fr-FR')} ?`)) {
        const form = useForm({
            practitioner_id: props.practitioner.id,
            availability_id: availabilityId,
            start_time: startTime,
            notes: ''
        });
        
        form.post(route('appointments.store'), {
            preserveScroll: true,
            onError: (errors) => alert("Une erreur est survenue lors de la réservation.")
        });
    }
};

// Group availabilities by day
const groupedAvailabilities = props.practitioner.availabilities.reduce((acc, slot) => {
    const date = new Date(slot.start_time).toLocaleDateString('fr-FR', { weekday: 'short', day: 'numeric', month: 'short' });
    if (!acc[date]) acc[date] = [];
    acc[date].push(slot);
    return acc;
}, {});
</script>

<template>
    <Head :title="`Dr. ${practitioner.user.name} - Physionurse`" />

    <div class="min-h-screen bg-gray-50">
        <header class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <Link href="/" class="text-2xl font-extrabold text-[#059669]">Physionurse</Link>
                    <div>
                        <Link v-if="isAuthenticated" href="/dashboard" class="text-sm font-semibold text-gray-700">Mon compte</Link>
                        <Link v-else :href="route('login')" class="text-sm font-semibold text-gray-700">Se connecter</Link>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full block sm:flex gap-8">
            <!-- Profile Info -->
            <div class="flex-1">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
                    <div class="flex items-center gap-6 mb-6">
                        <div class="w-24 h-24 bg-[#e0f2fe] text-[#0369a1] rounded-full flex items-center justify-center text-3xl font-bold font-serif shadow-inner">
                            {{ practitioner.user.name.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                            <h1 class="text-3xl font-extrabold text-gray-900">Dr. {{ practitioner.user.name }}</h1>
                            <p class="text-lg text-[#059669] font-medium">{{ practitioner.specialty }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4 text-gray-600">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <div>
                                <p class="font-medium text-gray-900">Adresse du cabinet</p>
                                <p>{{ practitioner.location }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <div>
                                <p class="font-medium text-gray-900">Présentation</p>
                                <p class="text-sm mt-1 whitespace-pre-line">{{ practitioner.bio || 'Aucune présentation renseignée pour ce praticien.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Calendar -->
            <div class="w-full sm:w-[400px]">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden sticky top-24">
                    <div class="bg-[#001f3f] px-6 py-4">
                        <h2 class="text-lg font-bold text-white text-center">Prenez votre rendez-vous</h2>
                    </div>
                    
                    <div class="p-6">
                        <p v-if="!practitioner.availabilities.length" class="text-center text-gray-500 py-10">
                            Aucune disponibilité dans les prochains jours.
                        </p>
                        
                        <div v-else class="flex gap-4 overflow-x-auto pb-4 snap-x">
                            <div v-for="(slots, date) in groupedAvailabilities" :key="date" class="min-w-[120px] snap-start">
                                <div class="text-center font-bold text-[#001f3f] mb-4 pb-2 border-b-2 border-[#eab308] capitalize">
                                    {{ date }}
                                </div>
                                <div class="space-y-2">
                                    <button 
                                        v-for="slot in slots" 
                                        :key="slot.id"
                                        @click="bookAppointment(slot.id, slot.start_time)"
                                        class="w-full py-2 bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white rounded-lg text-sm font-semibold transition ring-1 ring-blue-100"
                                    >
                                        {{ new Date(slot.start_time).toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'}) }}
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div v-if="!isAuthenticated" class="mt-6 text-center text-sm text-gray-500 bg-gray-50 p-3 rounded-xl border border-dashed border-gray-300">
                            Vous devez <Link :href="route('login')" class="text-[#059669] font-bold hover:underline">vous connecter</Link> pour réserver.
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
