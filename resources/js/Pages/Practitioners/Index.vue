<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    practitioners: Object,
    filters: Object,
});

const form = useForm({
    search: props.filters.search || '',
});

const submitSearch = () => {
    form.get(route('practitioners.index'));
};
</script>

<template>
    <Head title="Rechercher un praticien - Physionurse" />

    <div class="min-h-screen bg-gray-50 flex flex-col">
        <!-- Header Navbar -->
        <header class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <Link href="/" class="text-2xl font-extrabold text-[#059669]">Physionurse</Link>
                    <div class="flex-1 max-w-2xl mx-8">
                        <form @submit.prevent="submitSearch" class="relative flex items-center">
                            <input v-model="form.search" type="text" placeholder="Nom, spécialité, ville..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-full focus:ring-[#059669] focus:border-[#059669]" />
                            <svg class="absolute left-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <button type="submit" class="absolute right-2 bg-[#059669] text-white p-1.5 rounded-full hover:bg-[#047857]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                    <div>
                        <Link v-if="$page.props.auth?.user" href="/dashboard" class="text-sm font-semibold text-gray-700">Mon compte</Link>
                        <Link v-else :href="route('login')" class="text-sm font-semibold text-gray-700">Se connecter</Link>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">
                {{ practitioners.total }} {{ practitioners.total > 1 ? 'résultats' : 'résultat' }} <span v-if="filters.search">pour "{{ filters.search }}"</span>
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <!-- Filters Sidebar -->
                <div class="md:col-span-3">
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-4 border-b pb-2">Filtres</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Disponibilité</label>
                                <select class="w-full border-gray-300 rounded-lg text-sm focus:ring-[#059669] focus:border-[#059669]">
                                    <option>Peu importe</option>
                                    <option>Aujourd'hui</option>
                                    <option>Dans les 3 jours</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Honoraires</label>
                                <label class="inline-flex items-center text-sm">
                                    <input type="checkbox" class="rounded border-gray-300 text-[#059669] focus:ring-[#059669]" />
                                    <span class="ml-2 text-gray-600">Secteur 1</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Results List -->
                <div class="md:col-span-9 space-y-4">
                    <div v-for="practitioner in practitioners.data" :key="practitioner.id" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition flex flex-col sm:flex-row gap-6">
                        <!-- Info -->
                        <div class="flex-1">
                            <div class="flex items-start gap-4">
                                <div class="w-16 h-16 bg-[#e0f2fe] text-[#0369a1] rounded-full flex items-center justify-center text-xl font-bold font-serif shrink-0">
                                    {{ practitioner.user.name.charAt(0).toUpperCase() }}
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">
                                        Dr. {{ practitioner.user.name }}
                                    </h2>
                                    <p class="text-[#059669] font-medium">{{ practitioner.specialty }}</p>
                                    <p class="text-gray-500 text-sm mt-1 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        {{ practitioner.location }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Action -->
                        <div class="sm:w-64 border-t sm:border-t-0 sm:border-l border-gray-100 pt-4 sm:pt-0 sm:pl-6 flex flex-col justify-center">
                            <Link :href="route('practitioners.show', practitioner.id)" class="w-full bg-[#059669] hover:bg-[#047857] text-white text-center px-4 py-2.5 rounded-lg text-sm font-bold transition shadow-sm">
                                Prendre rendez-vous
                            </Link>
                            <p class="text-xs text-center text-gray-500 mt-3">Prochain RDV : N/A</p>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-if="practitioners.data.length === 0" class="text-center py-16 bg-white rounded-2xl border border-gray-100">
                        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun praticien trouvé</h3>
                        <p class="mt-1 text-sm text-gray-500">Essayez de modifier vos critères de recherche.</p>
                    </div>

                    <!-- Pagination (Basic) -->
                    <div v-if="practitioners.links && practitioners.links.length > 3" class="flex justify-center mt-8">
                        <div class="flex bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                            <component
                                :is="link.url ? 'Link' : 'span'"
                                v-for="(link, k) in practitioners.links"
                                :key="k"
                                :href="link.url"
                                v-html="link.label"
                                class="px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 border-r border-gray-100 last:border-r-0"
                                :class="{'bg-[#059669] text-white hover:bg-[#047857]': link.active, 'text-gray-400': !link.url}"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
