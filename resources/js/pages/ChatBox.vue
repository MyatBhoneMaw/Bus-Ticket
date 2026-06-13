<script setup>
import { isDesktop, isMobile } from "@basitcodeenv/vue3-device-detect";
import Chatbox from "../components/Desktop/chatbox.vue";
</script>

<template>
    <div v-if="isDesktop">
        <Chatbox />
    </div>

    <div v-if="isMobile">
        <h1>Mobile</h1>
    </div>
</template>
