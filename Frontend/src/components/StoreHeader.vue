<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useCart } from '../cart'

defineProps<{ title: string; back?: boolean }>()

const router = useRouter()
const { totalItems } = useCart()
</script>

<template>
  <header class="d-flex justify-content-between align-items-center mb-5">
    <div class="d-flex align-items-center gap-3">
      <button v-if="back" class="round-btn" aria-label="Go back" @click="router.back()">
        <i class="bi bi-arrow-left"></i>
      </button>
      <h2 class="fw-bold mb-0 title">{{ title }}</h2>
    </div>

    <button class="round-btn position-relative" aria-label="Shopping cart" @click="router.push({ name: 'cart' })">
      <i class="bi bi-bag"></i>
      <span v-if="totalItems" class="badge-count">{{ totalItems }}</span>
    </button>
  </header>
</template>

<style scoped>
.title { font-size: 30px; color: #252525; }
.round-btn {
  width: 42px; height: 42px; border: none; border-radius: 50%;
  background: #292929; color: #fff; font-size: 20px;
  display: flex; align-items: center; justify-content: center; cursor: pointer;
}
.badge-count {
  position: absolute; top: -4px; right: -4px; min-width: 20px; height: 20px;
  padding: 0 5px; border-radius: 10px; background: #ff5555; color: #fff;
  font-size: 12px; line-height: 20px; font-weight: 600;
}
@media (max-width: 576px) { .title { font-size: 24px; } }
</style>