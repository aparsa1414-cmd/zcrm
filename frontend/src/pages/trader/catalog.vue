<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'read', subject: 'Trader' } })

const products         = ref([])
const loading          = ref(true)
const search           = ref('')
const selectedCategory = ref(null)
const categories       = ref([])
const showOrderDialog  = ref(false)
const selectedProduct  = ref(null)
const orderForm        = ref({ quantity: 1, notes: '' })
const snackbar         = ref({ show: false, message: '', color: 'success' })

const fetchCatalog = async () => {
  loading.value = true
  try {
    const [cat, prod] = await Promise.all([$api('/public/categories'), $api('/trader/catalog')])
    categories.value = cat.data
    products.value   = prod.data
  } finally { loading.value = false }
}
onMounted(fetchCatalog)

const filtered = computed(() => {
  let list = products.value
  if (search.value) {
    const q = search.value.toLowerCase()
    list = list.filter(p => {
      const t = p.title?.fa || p.title?.en || ''
      return t.toLowerCase().includes(q)
    })
  }
  if (selectedCategory.value) list = list.filter(p => p.category_id === selectedCategory.value)
  return list
})

const getTitle = p => p.title?.fa || p.title?.en || '-'
const getDesc  = p => p.description?.fa || p.description?.en || ''

const openOrder = product => {
  selectedProduct.value = product
  orderForm.value       = { quantity: product.moq || 1, notes: '' }
  showOrderDialog.value = true
}

const placeOrder = async () => {
  try {
    // StoreOrderRequest requires: type, items[].product_id, items[].quantity
    await $api('/trader/orders', {
      method: 'POST',
      body: {
        type:  'purchase',
        notes: orderForm.value.notes,
        items: [{ product_id: selectedProduct.value.id, quantity: orderForm.value.quantity }],
      },
    })
    showOrderDialog.value = false
    notify('سفارش ثبت شد')
  } catch (e) { notify(e?.data?.message || 'خطا در ثبت سفارش', 'error') }
}

const notify = (message, color = 'success') => { snackbar.value = { show: true, message, color } }

const totalEstimate = computed(() => {
  if (!selectedProduct.value) return 0
  return Math.round((selectedProduct.value.final_price || 0) * orderForm.value.quantity)
})
</script>
<template>
  <div>
    <VRow class="mb-4">
      <VCol cols="12"><h4 class="text-h4">کاتالوگ محصولات</h4></VCol>
      <VCol cols="12" md="6">
        <AppTextField v-model="search" label="جستجو" prepend-inner-icon="tabler-search" clearable />
      </VCol>
      <VCol cols="12" md="6">
        <VSelect v-model="selectedCategory" :items="categories" item-title="name" item-value="id" label="دسته‌بندی" clearable />
      </VCol>
    </VRow>

    <VRow v-if="loading">
      <VCol v-for="i in 6" :key="i" cols="12" sm="6" md="4"><VSkeletonLoader type="card" /></VCol>
    </VRow>

    <VRow v-else>
      <VCol v-for="product in filtered" :key="product.id" cols="12" sm="6" md="4">
        <VCard height="100%">
          <VCardText>
            <h6 class="text-h6 mb-1">{{ getTitle(product) }}</h6>
            <p v-if="getDesc(product)" class="text-sm text-medium-emphasis mb-3">{{ getDesc(product) }}</p>
            <VDivider class="mb-3" />
            <div class="d-flex justify-space-between align-center mb-2">
              <span class="text-sm">قیمت نهایی:</span>
              <strong class="text-primary">{{ product.final_price?.toLocaleString() }} تومان</strong>
            </div>
            <div class="d-flex justify-space-between align-center mb-2">
              <span class="text-sm">حداقل سفارش (MOQ):</span>
              <span class="font-weight-medium">{{ product.moq }} {{ product.unit }}</span>
            </div>
            <div class="d-flex justify-space-between align-center">
              <span class="text-sm">دسته‌بندی:</span>
              <VChip size="x-small" color="secondary">{{ product.category?.name || '-' }}</VChip>
            </div>
          </VCardText>
          <VCardActions>
            <VBtn block color="primary" variant="tonal" @click="openOrder(product)">
              <VIcon icon="tabler-shopping-cart-plus" class="me-1" />ثبت سفارش
            </VBtn>
          </VCardActions>
        </VCard>
      </VCol>
      <VCol v-if="!filtered.length && !loading" cols="12">
        <VCard><VCardText class="text-center pa-8 text-medium-emphasis">محصولی یافت نشد</VCardText></VCard>
      </VCol>
    </VRow>

    <VDialog v-model="showOrderDialog" max-width="440">
      <VCard v-if="selectedProduct" title="ثبت سفارش">
        <VCardText>
          <p class="mb-4"><strong>{{ getTitle(selectedProduct) }}</strong></p>
          <VRow>
            <VCol cols="12">
              <AppTextField
                v-model.number="orderForm.quantity"
                label="مقدار"
                type="number"
                :min="selectedProduct.moq"
                :hint="`حداقل سفارش: ${selectedProduct.moq} ${selectedProduct.unit}`"
                persistent-hint
              />
            </VCol>
            <VCol cols="12">
              <VTextarea v-model="orderForm.notes" label="توضیحات (اختیاری)" rows="2" />
            </VCol>
            <VCol cols="12">
              <div class="d-flex justify-space-between align-center pa-3 bg-surface rounded">
                <span class="text-sm">جمع تخمینی:</span>
                <strong class="text-primary text-h6">{{ totalEstimate.toLocaleString() }} تومان</strong>
              </div>
            </VCol>
          </VRow>
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn variant="tonal" @click="showOrderDialog = false">لغو</VBtn>
          <VBtn color="primary" @click="placeOrder">ثبت سفارش</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>
    <VSnackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000">{{ snackbar.message }}</VSnackbar>
  </div>
</template>
