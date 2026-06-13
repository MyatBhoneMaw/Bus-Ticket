import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import VueDeviceDetect from '@basitcodeenv/vue3-device-detect'


createApp(App)
  .use(router)
  .use(VueDeviceDetect)
  .mount('#app')