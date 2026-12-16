import { createRouter, createWebHistory } from 'vue-router'

import HomePage from '@/views/homePage.vue'
import ProductPage from '@/views/productPage.vue'
import CartPage from '@/views/cartPage.vue'
import CheckoutPage from '@/views/checkoutPage.vue'
import OrderConfirmPage from '@/views/orderConfirmPage.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'home', component: HomePage },
    { path: '/product/:id', name: 'product', component: ProductPage },
    { path: '/cart', name: 'cart', component: CartPage },
    { path: '/checkout', name: 'checkout', component: CheckoutPage },
    { path: '/order-confirmation', name: 'order-confirmation', component: OrderConfirmPage },
  ],
  scrollBehavior: () => ({ top: 0 }),
})

export default router