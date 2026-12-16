import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '../views/homePage.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomePage,
    },
    {
      path: '/product/:id',
      name: 'product',
      component: () => import('../views/productPage.vue'),
    },
    {
      path: '/cart',
      name: 'cart',
      component: () => import('../views/cartPage.vue'),
    },
    {
      path: '/checkout',
      name: 'checkout',
      component: () => import('../views/checkoutPage.vue'),
    },
    {
      path: '/order-confirmation',
      name: 'order-confirmation',
      component: () => import('../views/orderConfirmPage.vue'),
    },
  ],
})

export default router