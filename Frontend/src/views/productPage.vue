<script setup lang="ts">
import { ref, computed, watch, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api, { imageUrl } from '@/services/api'
import { useCart } from '../cart'
import StoreHeader from '../components/StoreHeader.vue'

interface ApiProduct {
  product_id: number
  name: string
  description: string | null
  price: string | number
  stock: number
  image_url: string | null
}

const PLACEHOLDER = '/placeholder.png'
const route = useRoute()
const router = useRouter()
const { addItem, items } = useCart()

const product = ref<ApiProduct | null>(null)
const loading = ref(true)
const error = ref('')
const quantity = ref(1)
const added = ref(false)
let timer: ReturnType<typeof setTimeout> | undefined

const price = computed(() => Number(product.value?.price ?? 0))
const inCart = computed(() => items.value.find((i) => i.id === product.value?.product_id)?.quantity ?? 0)
// How many more the customer can still add
const available = computed(() => Math.max(0, (product.value?.stock ?? 0) - inCart.value))

const load = async () => {
  loading.value = true
  error.value = ''
  try {
    const { data } = await api.get<ApiProduct>(`/products/${route.params.id}`)
    product.value = data
    quantity.value = 1
  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  } catch (err: any) {
    error.value = err?.response?.status === 404 ? 'Product not found.' : 'Failed to load product. Please try again.'
  } finally {
    loading.value = false
  }
}

const add = () => {
  const p = product.value
  if (!p || available.value <= 0) return false
  addItem(
    { id: p.product_id, name: p.name, price: price.value, image: imageUrl(p.image_url), stock: p.stock },
    Math.min(quantity.value, available.value),
  )
  quantity.value = 1
  return true
}

const addToCart = () => {
  if (!add()) return
  added.value = true
  clearTimeout(timer)
  timer = setTimeout(() => (added.value = false), 1200)
}

const buyNow = () => {
  // Skip adding if the max is already in the cart
  if (available.value > 0) add()
  router.push({ name: 'checkout' })
}

const onImageError = (e: Event) => {
  const img = e.target as HTMLImageElement
  if (!img.src.endsWith(PLACEHOLDER)) img.src = PLACEHOLDER
}

watch(() => route.params.id, load, { immediate: true })
onUnmounted(() => clearTimeout(timer))
</script>

<template>
  <main class="container py-5">
    <StoreHeader title="Product details" back />

    <div v-if="loading" class="text-center py-5"><div class="spinner-border" role="status"></div></div>

    <div v-else-if="error" class="alert alert-danger">
      {{ error }}
      <button class="btn btn-sm btn-outline-danger ms-2" @click="load">Retry</button>
      <RouterLink :to="{ name: 'home' }" class="btn btn-sm btn-outline-secondary ms-2">Back to store</RouterLink>
    </div>

    <div v-else-if="product" class="row g-4 align-items-stretch">
      <div class="col-12 col-md-6">
        <div class="panel-light image-box">
          <img :src="imageUrl(product.image_url)" :alt="product.name" @error="onImageError" />
        </div>
      </div>

      <div class="col-12 col-md-6">
        <div class="panel h-100 d-flex flex-column">
          <h1 class="h2 fw-semibold">{{ product.name }}</h1>
          <p v-if="product.description" class="muted-light mb-3">{{ product.description }}</p>

          <p class="display-6 fw-semibold mb-1">${{ price.toFixed(2) }}</p>
          <p class="small mb-4" :class="product.stock > 0 ? 'text-success' : 'text-danger'">
            {{ product.stock > 0 ? `${product.stock} in stock` : 'Out of stock' }}
          </p>

          <div v-if="product.stock > 0" class="d-flex align-items-center gap-3 mb-2">
            <span class="muted-light">Quantity</span>
            <div class="qty">
              <button :disabled="quantity <= 1" aria-label="Decrease quantity" @click="quantity--">
                <i class="bi bi-dash"></i>
              </button>
              <span>{{ quantity }}</span>
              <button :disabled="quantity >= available" aria-label="Increase quantity" @click="quantity++">
                <i class="bi bi-plus"></i>
              </button>
            </div>
          </div>
          <p v-if="inCart" class="small muted-light">
            {{ inCart }} already in your cart<span v-if="available <= 0"> (maximum reached)</span>.
          </p>

          <div class="mt-auto d-flex flex-wrap gap-2 pt-4">
            <button class="btn-store flex-grow-1" :disabled="available <= 0" @click="addToCart">
              <i :class="added ? 'bi bi-check2' : 'bi bi-bag-plus'"></i>
              {{ added ? 'Added' : 'Add to cart' }}
            </button>
            <button class="btn-store flex-grow-1" style="background: #ff5555; color: #fff"
              :disabled="available <= 0 && !inCart" @click="buyNow">
              Buy now
            </button>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<style scoped>
.container { max-width: 1200px; }
.image-box { height: 100%; min-height: 320px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
.image-box img { width: 100%; max-height: 460px; object-fit: contain; padding: 24px; }
</style>