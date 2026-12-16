<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useCart } from '../cart.ts'
import StoreHeader from '../components/StoreHeader.vue'

const PLACEHOLDER = '/placeholder.png'
const router = useRouter()
const { items, total, totalItems, updateQuantity, removeItem, clearCart } = useCart()

const onImageError = (e: Event) => {
  const img = e.target as HTMLImageElement
  if (!img.src.endsWith(PLACEHOLDER)) img.src = PLACEHOLDER
}
</script>

<template>
  <main class="container py-5">
    <StoreHeader title="Your cart" back />

    <div v-if="!items.length" class="text-center py-5">
      <i class="bi bi-bag fs-1 text-muted"></i>
      <p class="text-muted my-3">Your cart is empty. Add a product to get started.</p>
      <RouterLink :to="{ name: 'home' }" class="btn-store dark">Browse products</RouterLink>
    </div>

    <div v-else class="row g-4">
      <div class="col-12 col-lg-8">
        <div class="d-flex flex-column gap-3">
          <div v-for="item in items" :key="item.id" class="panel cart-row">
            <RouterLink :to="{ name: 'product', params: { id: item.id } }" class="thumb panel-light">
              <img :src="item.image" :alt="item.name" @error="onImageError" />
            </RouterLink>

            <div class="flex-grow-1 min-w-0">
              <RouterLink :to="{ name: 'product', params: { id: item.id } }" class="item-name">{{ item.name }}</RouterLink>
              <p class="muted-light mb-2">${{ item.price.toFixed(2) }} each</p>
              <div class="qty">
                <button :disabled="item.quantity <= 1" aria-label="Decrease quantity"
                  @click="updateQuantity(item.id, item.quantity - 1)"><i class="bi bi-dash"></i></button>
                <span>{{ item.quantity }}</span>
                <button :disabled="!!item.stock && item.quantity >= item.stock" aria-label="Increase quantity"
                  @click="updateQuantity(item.id, item.quantity + 1)"><i class="bi bi-plus"></i></button>
              </div>
            </div>

            <div class="text-end">
              <p class="fs-5 fw-semibold mb-2">${{ (item.price * item.quantity).toFixed(2) }}</p>
              <button class="remove-btn" aria-label="Remove item" @click="removeItem(item.id)">
                <i class="bi bi-trash"></i>
              </button>
            </div>
          </div>
        </div>
        <button class="btn btn-link text-muted mt-3 p-0" @click="clearCart">Clear cart</button>
      </div>

      <div class="col-12 col-lg-4">
        <div class="panel summary">
          <h3 class="h5 mb-3">Order summary</h3>
          <div class="price-row muted-light mb-2"><span>Items ({{ totalItems }})</span><span>${{ total.toFixed(2) }}</span></div>
          <div class="price-row muted-light mb-3"><span>Shipping</span><span>Free</span></div>
          <hr class="border-secondary" />
          <div class="price-row fs-5 fw-semibold mb-4"><span>Total</span><span>${{ total.toFixed(2) }}</span></div>
          <button class="btn-store w-100" @click="router.push({ name: 'checkout' })">Go to checkout</button>
          <RouterLink :to="{ name: 'home' }" class="d-block text-center mt-3 muted-light">Continue shopping</RouterLink>
        </div>
      </div>
    </div>
  </main>
</template>

<style scoped>
.container { max-width: 1200px; }
.cart-row { display: flex; gap: 16px; align-items: center; padding: 14px; }
.thumb { width: 96px; height: 96px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; }
.thumb img { width: 100%; height: 100%; object-fit: contain; padding: 8px; }
.item-name { color: #fff; font-weight: 500; font-size: 17px; text-decoration: none; display: block; }
.min-w-0 { min-width: 0; }
.remove-btn { border: none; background: transparent; color: #ff5555; font-size: 20px; cursor: pointer; }
.summary { position: sticky; top: 24px; }
</style>