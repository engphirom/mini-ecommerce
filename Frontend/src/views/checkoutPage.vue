<script setup lang="ts">
import { reactive, ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useCart, type Customer } from '../cart'
import StoreHeader from '../components/StoreHeader.vue'
import api from '@/services/api.ts'

const router = useRouter()
const { items, total, placeOrder } = useCart()

const form = reactive<Customer>({ name: '', email: '', phone: '', address: '' })
const errors = reactive<Record<keyof Customer, string>>({ name: '', email: '', phone: '', address: '' })
const submitting = ref(false)
const submitError = ref('')

const validate = () => {
  errors.name = form.name.trim().length < 2 ? 'Enter your full name.' : ''
  errors.email = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim()) ? '' : 'Enter a valid email address.'
  errors.phone = /^[+\d][\d\s-]{6,}$/.test(form.phone.trim()) ? '' : 'Enter a valid phone number.'
  errors.address = form.address.trim().length < 5 ? 'Enter your delivery address.' : ''
  return !Object.values(errors).some(Boolean)
}

const submit = async () => {
  if (submitting.value || !validate()) return
  submitting.value = true
  submitError.value = ''
  try {
    const customer = {
      name: form.name.trim(),
      email: form.email.trim(),
      phone: form.phone.trim(),
      address: form.address.trim(),
    }

    const { data } = await api.post('/orders', {
      ...customer,
      items: items.value.map((i) => ({ product_id: i.id, quantity: i.quantity })),
    })

    placeOrder(customer, data) // saves lastOrder + clears the cart
    router.replace({ name: 'order-confirmation' })
  } catch (err) {
    console.error('Checkout failed:', err)

  const e = err as {
    message?: string
    response?: { status?: number; data?: { message?: string } }
  }

  submitError.value =
    e.response?.data?.message ??
    (e.response ? `Server error (${e.response.status})` : e.message) ??
    'Could not place your order. Please try again.'

  submitting.value = false
  }
}

onMounted(() => {
  if (!items.value.length) router.replace({ name: 'cart' })
})
</script>

<template>
  <main class="container py-5">
    <StoreHeader title="Checkout" back />

    <form class="row g-4" novalidate @submit.prevent="submit">
      <div class="col-12 col-lg-7">
        <div class="panel">
          <h3 class="h5 mb-4">Delivery details</h3>

          <div class="mb-3">
            <label for="name" class="form-label">Full name</label>
            <input id="name" v-model="form.name" type="text" class="form-control" :class="{ 'is-invalid': errors.name }"
              autocomplete="name" />
            <div class="invalid-feedback">{{ errors.name }}</div>
          </div>

          <div class="row">
            <div class="col-12 col-sm-6 mb-3">
              <label for="email" class="form-label">Email</label>
              <input id="email" v-model="form.email" type="email" class="form-control"
                :class="{ 'is-invalid': errors.email }" autocomplete="email" />
              <div class="invalid-feedback">{{ errors.email }}</div>
            </div>
            <div class="col-12 col-sm-6 mb-3">
              <label for="phone" class="form-label">Phone</label>
              <input id="phone" v-model="form.phone" type="tel" class="form-control"
                :class="{ 'is-invalid': errors.phone }" autocomplete="tel" />
              <div class="invalid-feedback">{{ errors.phone }}</div>
            </div>
          </div>

          <div>
            <label for="address" class="form-label">Address</label>
            <textarea id="address" v-model="form.address" rows="3" class="form-control"
              :class="{ 'is-invalid': errors.address }" autocomplete="street-address"></textarea>
            <div class="invalid-feedback">{{ errors.address }}</div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-5">
        <div class="panel summary">
          <h3 class="h5 mb-3">Order summary</h3>

          <ul class="list-unstyled mb-3">
            <li v-for="item in items" :key="item.id" class="price-row mb-2">
              <span class="text-truncate me-3">{{ item.name }} <span class="muted-light">× {{ item.quantity
                  }}</span></span>
              <span>${{ (item.price * item.quantity).toFixed(2) }}</span>
            </li>
          </ul>

          <hr class="border-secondary" />
          <div class="price-row muted-light mb-2"><span>Shipping</span><span>Free</span></div>
          <div class="price-row fs-5 fw-semibold mb-4"><span>Total</span><span>${{ total.toFixed(2) }}</span></div>

          <p v-if="submitError" class="text-danger small">{{ submitError }}</p>
          <button type="submit" class="btn-store w-100" :disabled="submitting || !items.length">
            <span v-if="submitting" class="spinner-border spinner-border-sm" role="status"></span>
            Place order
          </button>
        </div>
      </div>
    </form>
  </main>
</template>

<style scoped>
.container {
  max-width: 1200px;
}

.summary {
  position: sticky;
  top: 24px;
}

.panel .form-label {
  color: #c9c9c9;
}
</style>