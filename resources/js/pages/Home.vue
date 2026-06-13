<script setup lang="ts">
import { isDesktop, isMobile } from "@basitcodeenv/vue3-device-detect";
import Home from "../Desktop/home.vue";
</script>

<template>
    <div v-if="isDesktop">
        <Home />
    </div>

    <div v-if="isMobile">
        <h1>Mobile</h1>
    </div>
</template>
