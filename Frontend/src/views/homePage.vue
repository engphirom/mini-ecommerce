<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
// import api, { BACKEND_URL } from '@/services/api'
import api, { imageUrl } from '@/services/api'
import { useCart } from '../cart'

interface ApiProduct {
  product_id: number
  name: string
  description: string | null
  price: string | number // MySQL decimals come back as strings
  stock: number
  image_url: string | null
}

interface Product {
  id: number
  name: string
  brand: string
  price: number
  image: string
  stock: number
  favorite: boolean
}

const PLACEHOLDER = '/placeholder.png'

const router = useRouter()
const { addItem, totalItems } = useCart()

const products = ref<Product[]>([])
const loading = ref(true)
const error = ref('')
const addedId = ref<number | null>(null)
let addedTimer: ReturnType<typeof setTimeout> | undefined

const getProducts = async () => {
  loading.value = true
  error.value = ''
  try {
    const { data } = await api.get<ApiProduct[]>('/products')
    products.value = data.map((item) => ({
      id: item.product_id,
      name: item.name,
      brand: item.description ?? '',
      price: Number(item.price),
      image: imageUrl(item.image_url),
      stock: item.stock,
      favorite: false,
    }))
  } catch (err) {
    console.error('Error fetching products:', err)
    error.value = 'Failed to load products. Please try again.'
  } finally {
    loading.value = false
  }
}

const toggleFavorite = (productId: number) => {
  const product = products.value.find((item) => item.id === productId)
  if (product) product.favorite = !product.favorite
}

const addToCart = (productId: number) => {
  const product = products.value.find((item) => item.id === productId)
  if (!product || product.stock <= 0) return
  addItem({ id: product.id, name: product.name, price: product.price, image: product.image, stock: product.stock })
  addedId.value = productId
  clearTimeout(addedTimer)
  addedTimer = setTimeout(() => (addedId.value = null), 1000)
}

const onImageError = (e: Event) => {
  const img = e.target as HTMLImageElement
  if (!img.src.endsWith(PLACEHOLDER)) img.src = PLACEHOLDER
}

onMounted(getProducts)
onUnmounted(() => clearTimeout(addedTimer))
</script>

<template>
  <main class="container py-5">
    <!-- Header -->
    <header class="store-header d-flex justify-content-between align-items-center mb-5">
      <h2 class="fw-bold mb-0">Mini Store</h2>

      <div class="d-flex gap-3">
        <button class="header-btn" aria-label="Notifications">
          <i class="bi bi-bell"></i>
        </button>

        <button class="header-btn position-relative" aria-label="Shopping cart" @click="router.push({ name: 'cart' })">
          <i class="bi bi-cart"></i>
          <span v-if="totalItems" class="cart-badge">{{ totalItems }}</span>
        </button>

        <button class="header-btn" aria-label="User profile">
          <i class="bi bi-person"></i>
        </button>
      </div>
    </header>

    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border" role="status"></div>
    </div>

    <div v-else-if="error" class="alert alert-danger">
      {{ error }}
      <button class="btn btn-sm btn-outline-danger ms-2" @click="getProducts">Retry</button>
    </div>

    <p v-else-if="!products.length" class="text-center text-muted py-5">No products available.</p>

    <!-- Products -->
    <div v-else class="row g-4">
      <div v-for="product in products" :key="product.id" class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="product-card">
          <div class="image-wrap">
            <RouterLink :to="{ name: 'product', params: { id: product.id } }" class="product-image">
              <img :src="product.image" :alt="product.name" @error="onImageError" />
            </RouterLink>

            <button class="favorite-btn" :class="{ active: product.favorite }" @click="toggleFavorite(product.id)"
              aria-label="Toggle favorite">
              <i :class="product.favorite ? 'bi bi-heart-fill' : 'bi bi-heart'"></i>
            </button>
          </div>

          <div class="product-info">
            <RouterLink :to="{ name: 'product', params: { id: product.id } }" class="product-details">
              <h5 class="product-name" :title="product.name">{{ product.name }}</h5>
              <p class="product-brand">{{ product.brand }}</p>
            </RouterLink>

            <div class="product-bottom d-flex justify-content-between align-items-center">
              <h3 class="product-price mb-0">${{ product.price.toFixed(2) }}</h3>

              <button class="cart-btn" :disabled="product.stock <= 0" :title="product.stock <= 0 ? 'Out of stock' : ''"
                @click="addToCart(product.id)" aria-label="Add to cart">
                <i :class="addedId === product.id ? 'bi bi-check2' : 'bi bi-cart'"></i>
                <!-- <i class="bi bi-cart"></i> -->
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<style scoped>
.container {
  max-width: 1200px;
}

.store-header h2 {
  font-size: 30px;
  color: #252525;
}

.header-btn {
  width: 42px;
  height: 42px;
  border: none;
  border-radius: 50%;
  background: #292929;
  color: white;
  font-size: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
}

.cart-badge {
  position: absolute;
  top: -4px;
  right: -4px;
  min-width: 20px;
  height: 20px;
  padding: 0 5px;
  border-radius: 10px;
  background: #ff5555;
  color: white;
  font-size: 12px;
  line-height: 20px;
  font-weight: 600;
}

.product-card {
  width: 100%;
  max-width: 280px;
  margin: 0 auto;
  background-color: #292929;
  padding: 7px;
  border-radius: 27px;
  overflow: hidden;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.image-wrap {
  position: relative;
}

.product-image {
  display: flex;
  width: 100%;
  height: 195px;
  background-color: #ededed;
  border-radius: 22px;
  overflow: hidden;
  justify-content: center;
  align-items: center;
  text-decoration: none;
}

.product-image img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  padding: 12px;
  transition: transform 0.3s ease;
}

.favorite-btn {
  position: absolute;
  top: 10px;
  right: 10px;
  z-index: 1;
  width: 32px;
  height: 32px;
  border: none;
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 19px;
  cursor: pointer;
}

.favorite-btn.active {
  color: #ff5555;
}

.favorite-btn i{
  color: red;
}

.product-info {
  padding: 9px 5px 2px;
  color: white;
}

.product-details {
  display: block;
  color: inherit;
  text-decoration: none;
}

.product-name {
  margin: 0;
  font-size: 17px;
  font-weight: 500;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.product-brand {
  margin: 2px 0 12px;
  font-size: 13px;
  color: #c9c9c9;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.product-price {
  font-size: 30px;
  font-weight: 600;
  color: white;
}

.cart-btn {
  width: 52px;
  height: 52px;
  border: none;
  border-radius: 19px;
  background-color: #f8f8f8;
  color: #292929;
  font-size: 25px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.cart-btn:hover:not(:disabled) {
  background-color: #dcdcdc;
}

.cart-btn:disabled {
  opacity: 0.4;
  cursor: not-allowed;
}

@media (max-width: 576px) {
  .store-header h2 {
    font-size: 24px;
  }

  .product-card {
    max-width: 300px;
  }
}
</style>