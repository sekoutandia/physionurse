<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});

const form = useForm({
    search: ''
});

const submitSearch = () => {
    form.get(route('practitioners.index'));
};

const popularSpecialties = ['Généraliste', 'Dentiste', 'Gynécologue', 'Pédiatre', 'Ophtalmologue', 'Dermatologue'];
</script>

<template>
    <Head title="Prenez rendez-vous en ligne - Physionurse" />

    <div class="min-h-screen bg-gray-50 text-gray-800 font-sans">
        <!-- Header -->
        <header class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center">
                        <Link href="/" class="flex items-center gap-2">
                            <span class="text-3xl font-extrabold text-[#059669]">Physionurse</span>
                        </Link>
                    </div>
                    <div class="hidden sm:flex sm:items-center sm:gap-6">
                        <template v-if="$page.props.auth?.user">
                            <Link href="/dashboard" class="text-sm font-semibold text-gray-700 hover:text-[#059669] transition">Mon compte</Link>
                        </template>
                        <template v-else-if="canLogin">
                            <Link :href="route('login')" class="text-sm font-semibold text-gray-700 hover:text-[#059669] transition">Se connecter</Link>
                            <Link v-if="canRegister" :href="route('register')" class="bg-[#059669] hover:bg-[#047857] text-white px-5 py-2.5 rounded-full text-sm font-semibold transition shadow-md hover:shadow-lg">
                                S'inscrire
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <main>
            <div class="relative bg-[#001f3f] overflow-hidden">
                <div class="absolute inset-0">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#001f3f] to-[#013a75] opacity-90"></div>
                </div>
                <div class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 sm:px-6 lg:px-8">
                    <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl mb-6">
                        Trouvez un professionnel de santé<br/> et réservez en ligne.
                    </h1>
                    <p class="mt-4 max-w-2xl text-xl text-blue-100">
                        Prenez rendez-vous 24h/24 et 7j/7 avec un médecin, un dentiste, un kiné...
                    </p>

                    <!-- Search Box -->
                    <div class="mt-10 bg-white p-2 rounded-2xl shadow-2xl max-w-3xl flex items-center transform transition-transform duration-300 hover:scale-[1.01]">
                        <form @submit.prevent="submitSearch" class="flex w-full">
                            <div class="flex-1 relative flex items-center px-4">
                                <svg class="h-6 w-6 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <input v-model="form.search" type="text" class="w-full border-0 focus:ring-0 text-lg py-3 text-gray-900 placeholder-gray-500 rounded-l-xl" placeholder="Nom, spécialité..." />
                            </div>
                            <button type="submit" class="bg-[#eab308] hover:bg-[#ca8a04] text-white px-8 py-4 rounded-xl text-lg font-bold transition shadow-lg shrink-0">
                                Rechercher
                            </button>
                        </form>
                    </div>

                    <!-- Popular Specialties -->
                    <div class="mt-10">
                        <p class="text-sm font-medium text-blue-200 mb-3">Recherches fréquentes :</p>
                        <div class="flex flex-wrap gap-3">
                            <button v-for="spec in popularSpecialties" :key="spec" @click="form.search = spec; submitSearch()" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white px-4 py-2 rounded-full text-sm font-medium backdrop-blur-sm transition">
                                {{ spec }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="py-20 bg-gray-50 relative z-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto mb-16">
                        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Pourquoi choisir Physionurse ?</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                        <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-shadow border border-gray-100 flex flex-col items-center text-center">
                            <div class="h-14 w-14 bg-emerald-100 rounded-2xl flex items-center justify-center mb-6">
                                <svg class="h-8 w-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Gain de temps</h3>
                            <p class="text-gray-500">Prenez rendez-vous en quelques clics sans passer par le secrétariat.</p>
                        </div>
                        <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-shadow border border-gray-100 flex flex-col items-center text-center">
                            <div class="h-14 w-14 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">100% Sécurisé</h3>
                            <p class="text-gray-500">Vos données de santé sont cryptées et hébergées sur des serveurs agréés.</p>
                        </div>
                        <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-shadow border border-gray-100 flex flex-col items-center text-center">
                            <div class="h-14 w-14 bg-yellow-100 rounded-2xl flex items-center justify-center mb-6">
                                <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Rappels SMS</h3>
                            <p class="text-gray-500">N'oubliez plus vos rendez-vous grâce aux rappels SMS et emails automatisés.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="bg-white border-t border-gray-200 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-gray-400 text-sm">
                    &copy; 2026 Physionurse. Tous droits réservés.
                </p>
            </div>
        </footer>
    </div>
</template>
