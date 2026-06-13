<template>
    <Header />
    <div class="container">
        <!-- Header -->
        <header class="header">
            <h1>🚌 Bus Ticket Booking</h1>
            <p>Find and book your seat easily</p>
        </header>

        <!-- Search Box -->
        <div class="search-box">
            <div class="row">
                <div class="field">
                    <label>From</label>
                    <select v-model="from">
                        <option disabled value="">Select City</option>
                        <option>Yangon</option>
                        <option>Mandalay</option>
                        <option>Bago</option>
                        <option>Naypyidaw</option>
                    </select>
                </div>

                <div class="field">
                    <label>To</label>
                    <select v-model="to">
                        <option disabled value="">Select City</option>
                        <option>Yangon</option>
                        <option>Mandalay</option>
                        <option>Bago</option>
                        <option>Naypyidaw</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <label>Date</label>
                    <input type="date" v-model="date" />
                </div>

                <button class="btn" @click="searchTickets">
                    🔍 Search Buses
                </button>
            </div>
        </div>

        <!-- Popular Routes -->
        <section class="routes">
            <h2>🔥 Popular Routes</h2>

            <div class="cards">
                <div class="card" v-for="(route, index) in routes" :key="index">
                    <h3>{{ route.from }} → {{ route.to }}</h3>
                    <p>From {{ route.price }} MMK</p>
                    <button @click="selectRoute(route)">Book Now</button>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref } from "vue";
import Header from "../components/Desktop/header.vue";

const from = ref("");
const to = ref("");
const date = ref("");

const routes = ref([
    { from: "Yangon", to: "Mandalay", price: "25,000" },
    { from: "Yangon", to: "Bago", price: "5,000" },
    { from: "Mandalay", to: "Naypyidaw", price: "15,000" },
]);

const searchTickets = () => {
    console.log("Searching:", {
        from: from.value,
        to: to.value,
        date: date.value,
    });
};

const selectRoute = (route) => {
    from.value = route.from;
    to.value = route.to;
};
</script>

<style scoped>
.container {
    max-width: 900px;
    margin: auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.header {
    text-align: center;
    margin-bottom: 20px;
}

.header h1 {
    margin: 0;
    font-size: 28px;
}

.search-box {
    background: #f8f9ff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.row {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}

.field {
    flex: 1;
    display: flex;
    flex-direction: column;
}

label {
    font-size: 14px;
    margin-bottom: 5px;
}

select,
input {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.btn {
    padding: 10px 20px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.btn:hover {
    background: #1e40af;
}

.routes {
    margin-top: 30px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
}

.card {
    padding: 15px;
    border-radius: 12px;
    background: white;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    text-align: center;
}

.card button {
    margin-top: 10px;
    padding: 8px 12px;
    border: none;
    background: #10b981;
    color: white;
    border-radius: 6px;
    cursor: pointer;
}

.card button:hover {
    background: #059669;
}
</style>
