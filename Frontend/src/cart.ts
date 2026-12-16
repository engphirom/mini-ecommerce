import { computed, ref, watch } from 'vue'

export interface CartItem {
  id: number
  name: string
  price: number
  image: string
  quantity: number
  stock?: number // optional: max quantity allowed (pass it from the product pages)
}

export interface Customer {
  name: string
  email: string
  phone: string
  address: string
}

export interface Order {
  id: string
  total: number
  customer: Customer
  items: CartItem[]
}

const CART_KEY = 'mini-store-cart'
const ORDER_KEY = 'mini-store-last-order'

const round2 = (n: number) => Math.round(n * 100) / 100

const read = <T>(storage: Storage, key: string, fallback: T): T => {
  try {
    const raw = storage.getItem(key)
    return raw ? (JSON.parse(raw) as T) : fallback
  } catch {
    return fallback
  }
}

const write = (storage: Storage, key: string, value: unknown) => {
  try {
    storage.setItem(key, JSON.stringify(value))
  } catch (err) {
    console.error(`Could not save "${key}":`, err)
  }
}

// Drop anything that isn't a valid cart item (corrupted or old data)
const loadItems = (): CartItem[] => {
  const raw = read<unknown>(localStorage, CART_KEY, [])
  if (!Array.isArray(raw)) return []
  return raw.filter(
    (i): i is CartItem =>
      i &&
      Number.isInteger(i.id) &&
      typeof i.name === 'string' &&
      Number.isFinite(i.price) &&
      Number.isInteger(i.quantity) &&
      i.quantity > 0,
  )
}

const clamp = (quantity: number, stock?: number) => {
  const q = Math.max(1, Math.floor(Number(quantity)) || 1)
  return stock && stock > 0 ? Math.min(q, stock) : q
}

// Module-level state => shared by every component that calls useCart()
const items = ref<CartItem[]>(loadItems())
const lastOrder = ref<Order | null>(read<Order | null>(sessionStorage, ORDER_KEY, null))

watch(items, (v) => write(localStorage, CART_KEY, v), { deep: true })
watch(lastOrder, (v) => write(sessionStorage, ORDER_KEY, v), { deep: true })

// Keep the cart in sync across browser tabs
window.addEventListener('storage', (e) => {
  if (e.key === CART_KEY) items.value = loadItems()
})

export function useCart() {
  const totalItems = computed(() => items.value.reduce((n, i) => n + i.quantity, 0))
  const total = computed(() => round2(items.value.reduce((sum, i) => sum + i.price * i.quantity, 0)))

  const addItem = (product: Omit<CartItem, 'quantity'>, quantity = 1) => {
    const existing = items.value.find((i) => i.id === product.id)
    if (existing) {
      existing.stock = product.stock ?? existing.stock // refresh stock info
      existing.quantity = clamp(existing.quantity + clamp(quantity), existing.stock)
    } else {
      items.value.push({ ...product, quantity: clamp(quantity, product.stock) })
    }
  }

  const updateQuantity = (id: number, quantity: number) => {
    const item = items.value.find((i) => i.id === id)
    if (!item) return
    item.quantity = clamp(quantity, item.stock)
  }

  const removeItem = (id: number) => {
    items.value = items.value.filter((i) => i.id !== id)
  }

  const clearCart = () => {
    items.value = []
  }

const placeOrder = (customer: Customer, serverOrder: { order_id: number; total: number }): Order => {
  const order: Order = {
    id: String(serverOrder.order_id),
    total: Number(serverOrder.total),
    customer,
    items: items.value.map((i) => ({ ...i })),
  }
  lastOrder.value = order
  clearCart()
  return order
}

  return { items, totalItems, total, lastOrder, addItem, updateQuantity, removeItem, clearCart, placeOrder }
}