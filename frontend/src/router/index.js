import { Capacitor } from '@capacitor/core'
import { createRouter, createWebHashHistory, createWebHistory } from 'vue-router'
import ManageDoggos from '@/views/ManageDoggos.vue';
import feedingPlans from '@/views/feedingPlans.vue';



const router = createRouter({
  history: Capacitor.isNativePlatform()
    ? createWebHashHistory(import.meta.env.BASE_URL)
    : createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      alias: '/doggos',
      name: 'Doggo Manager',
      component: ManageDoggos,
    },
    {
      path: '/feedingPlans',
      name: 'Feeding Plans',
      component: feedingPlans
    }
    // {
      
    // }
  ],
})

export default router
