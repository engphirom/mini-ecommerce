<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useCart } from '../cart'

const router = useRouter()
const { lastOrder } = useCart()

const totalText = computed(() => Number(lastOrder.value?.total ?? 0).toFixed(2))

onMounted(() => {
  if (!lastOrder.value) router.replace({ name: 'home' })
})
</script>

<template>
  <main v-if="lastOrder" class="container py-5 text-center">
    <h2 class="mb-3">Thank you for your order!</h2>
    <p class="mb-1">Order ID: <strong>#{{ lastOrder.id }}</strong></p>
    <p class="mb-4">Total: <strong>${{ totalText }}</strong></p>
    <router-link :to="{ name: 'home' }" class="btn-store">Continue shopping</router-link>
  </main>
</template>