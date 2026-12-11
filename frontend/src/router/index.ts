import { createRouter, createWebHistory } from 'vue-router'
import ManageDoggos from '@/views/ManageDoggos.vue';


const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'Doggo Manager',
      component: ManageDoggos,
    },
    
  ],
})

export default router
