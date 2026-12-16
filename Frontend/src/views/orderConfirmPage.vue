<script setup lang="ts">
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useCart } from '../cart'

const PLACEHOLDER = '/placeholder.png'
const router = useRouter()
const { lastOrder } = useCart()

const onImageError = (e: Event) => {
  const img = e.target as HTMLImageElement
  if (!img.src.endsWith(PLACEHOLDER)) img.src = PLACEHOLDER
}

// Nothing to confirm (e.g. someone opened this URL directly)
onMounted(() => {
  if (!lastOrder.value) router.replace({ name: 'home' })
})
</script>

<template>
  <main v-if="lastOrder" class="container py-5">
    <div class="text-center mb-5">
      <div class="check"><i class="bi bi-check-lg"></i></div>
      <h2 class="fw-bold mt-3">Thank you, {{ lastOrder.customer.name.split(' ')[0] }}!</h2>
      <p class="text-muted mb-1">Your order <strong>{{ lastOrder.id }}</strong> has been placed.</p>
      <p class="text-muted">We'll send the details to {{ lastOrder.customer.email }}.</p>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-12 col-lg-7">
        <div class="panel">
          <h3 class="h5 mb-3">Items</h3>
          <div v-for="item in lastOrder.items" :key="item.id" class="line">
            <div class="thumb panel-light">
              <img :src="item.image" :alt="item.name" @error="onImageError" />
            </div>
            <div class="flex-grow-1">
              <p class="mb-0 fw-medium">{{ item.name }}</p>
              <p class="mb-0 muted-light small">${{ item.price.toFixed(2) }} × {{ item.quantity }}</p>
            </div>
            <strong>${{ (item.price * item.quantity).toFixed(2) }}</strong>
          </div>
          <hr class="border-secondary" />
          <div class="price-row fs-5 fw-semibold"><span>Total</span><span>${{ lastOrder.total.toFixed(2) }}</span></div>
        </div>
      </div>

      <div class="col-12 col-lg-5">
        <div class="panel h-100">
          <h3 class="h5 mb-3">Delivery to</h3>
          <p class="mb-1">{{ lastOrder.customer.name }}</p>
          <p class="mb-1 muted-light">{{ lastOrder.customer.address }}</p>
          <p class="mb-1 muted-light">{{ lastOrder.customer.phone }}</p>
          <p class="mb-0 muted-light">{{ lastOrder.customer.email }}</p>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <RouterLink :to="{ name: 'home' }" class="btn-store dark">Continue shopping</RouterLink>
    </div>
  </main>
</template>

<style scoped>
.container { max-width: 1200px; }
.check {
  width: 72px; height: 72px; margin: 0 auto; border-radius: 50%;
  background: #292929; color: #fff; font-size: 38px;
  display: flex; align-items: center; justify-content: center;
}
.line { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
.thumb { width: 56px; height: 56px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; border-radius: 14px; }
.thumb img { width: 100%; height: 100%; object-fit: contain; padding: 4px; }
</style>