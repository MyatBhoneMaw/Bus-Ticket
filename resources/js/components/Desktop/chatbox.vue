<script setup>
import { ref } from "vue";

const message = ref("");
const messages = ref([
    {
        role: "assistant",
        content: "Hello! How can I help you today?",
    },
]);

const sendMessage = () => {
    if (!message.value.trim()) return;

    messages.value.push({
        role: "user",
        content: message.value,
    });

    message.value = "";
};
</script>

<template>
    <div class="flex flex-col h-screen bg-slate-100">
        <!-- Header -->
        <div class="bg-slate-900 text-white p-4 text-center font-semibold">
            AI Chat
        </div>

        <!-- Messages -->
        <div class="flex-1 overflow-y-auto p-4 space-y-4">
            <div
                v-for="(msg, index) in messages"
                :key="index"
                class="flex"
                :class="msg.role === 'user' ? 'justify-end' : 'justify-start'"
            >
                <div
                    class="max-w-[80%] px-4 py-2 rounded-2xl"
                    :class="
                        msg.role === 'user'
                            ? 'bg-blue-600 text-white'
                            : 'bg-white shadow'
                    "
                >
                    {{ msg.content }}
                </div>
            </div>
        </div>

        <!-- Input -->
        <div class="border-t bg-white p-4">
            <div class="flex gap-2">
                <input
                    v-model="message"
                    @keyup.enter="sendMessage"
                    type="text"
                    placeholder="Type a message..."
                    class="flex-1 border rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />

                <button
                    @click="sendMessage"
                    class="bg-blue-600 text-white px-5 py-2 rounded-xl hover:bg-blue-700"
                >
                    Send
                </button>
            </div>
        </div>
    </div>
</template>
