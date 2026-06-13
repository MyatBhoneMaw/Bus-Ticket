<script setup>
import { ref } from "vue";

const isOpen = ref(false);
</script>

<template>
    <header class="bg-slate-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <router-link to="/" class="text-xl font-bold">
                    MyApp
                </router-link>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex items-center gap-6">
                    <router-link to="/chat-box" class="hover:text-blue-400">
                        Chat Box
                    </router-link>

                    <!-- <router-link to="/about" class="hover:text-blue-400">
                        About
                    </router-link> -->

                    <!-- <router-link to="/contact" class="hover:text-blue-400">
                        Contact
                    </router-link> -->
                </nav>

                <!-- Mobile Button -->
                <button @click="isOpen = !isOpen" class="md:hidden">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div
                v-show="isOpen"
                class="md:hidden py-3 border-t border-slate-700"
            >
                <nav class="flex flex-col gap-3">
                    <router-link
                        to="/"
                        @click="isOpen = false"
                        class="hover:text-blue-400"
                    >
                        Home
                    </router-link>

                    <router-link
                        to="/about"
                        @click="isOpen = false"
                        class="hover:text-blue-400"
                    >
                        About
                    </router-link>

                    <router-link
                        to="/contact"
                        @click="isOpen = false"
                        class="hover:text-blue-400"
                    >
                        Contact
                    </router-link>
                </nav>
            </div>
        </div>
    </header>
</template>
