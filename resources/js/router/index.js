import { createRouter, createWebHistory } from 'vue-router'

import Home from '../pages/Home.vue'
import About from '../pages/About.vue'
import NotFound from '../pages/404.vue'
import Chatbox from '../pages/ChatBox.vue'
import ChatBox from '../pages/ChatBox.vue'

const routes = [
    { 
        path: '/', 
        name : 'Home',
        component: Home,
    },
    { 
        path: '/about', 
        name : 'About',
        component: About
    },
    { 
        path: '/chat-box', 
        name : 'ChatBox',
        component: ChatBox
    },
    {
        path: '/:pathMatch(.*)*', 
        name : 'NotFound',
        component: NotFound 
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

export default router