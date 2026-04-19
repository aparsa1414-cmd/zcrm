<script setup>
import { $api } from '@/utils/api'

definePage({ meta: { action: 'manage', subject: 'all' } })

const products = ref([])
const loading = ref(true)
const showApproveDialog = ref(false)
const showVisibilityDialog = ref(false)
const selectedProduct = ref(null)
const marginValue = ref(0)
const snackbar = ref({ show: false, message: '', color: 'success' })

const visibilityRules = ref({ type: 'all', trader_ids: [], segment_ids: [] })
const traders = ref([])
const segments = ref([])

const fetchProducts = async () => {
  loading.value = true
  try {
    const res = await $api('/admin/products')
    products.value = res.data
  } finally {
    loading.value = false
  }
}

const fetchTradersSegments = async () => {
  const [tr, sg] = await Promise.all([
    $api('/admin/traders'),
    $api('/admin/segments'),
  ])
  traders.value = tr.data
  segments.value = sg.data
}

onMounted(() => {
  fetchProducts()
  fetchTradersSegments()
})

const openApprove = product => {
  selectedProduct.value = product
  marginValue.value = product.margin_percentage || 0
  showApproveDialog.value = true
}

const approveProduct = async () => {
  try {
    await $api(`/admin/products/${selectedProduct.value.id}/approve`, {
      method: 'PATCH',
      body: { margin_percentage: marginValue.value },
    })
    showApproveDialog.value = false
    notify('محصول تأیید شد', 'success')
    fetchProducts()
  } catch (err) {
    notify(err?.data?.message || 'خطا', 'error')
  }
}

const rejectProduct = async product => {
  try {
    await $api(`/admin/products/${product.id}/reject`, { method: 'PATCH' })
    notify('محصول رد شد', 'warning')
    fetchProducts()
  } catch {
    notify('خطا', 'error')
  }
}

const openVisibility = async product => {
  selectedProduct.value = product
  try {
    const res = await $api(`/admin/products/${product.id}/visibility`)
    visibilityRules.value = res.data || { type: 'all', trader_ids: [], segment_ids: [] }
  } catch {
    visibilityRules.value = { type: 'all', trader_ids: [], segment_ids: [] }
  }
  showVisibilityDialog.value = true
}

const saveVisibility = async () => {
  try {
    await $api(`/admin/products/${selectedProduct.value.id}/visibility`, {
      method: 'PUT',
      body: visibilityRules.value,
    })
    showVisibilityDialog.value = false
    notify('دسترسی ذخیره شد', 'success')
  } catch (err) {
    notify(err?.data?.message || 'خطا', 'error')
  }
}

const notify = (message, color = 'success') => {
  snackbar.value = { show: true, message, color }
}

const statusColor = s => ({ pending: 'warning', approved: 'success', rejected: 'error' }[s] || 'secondary')
const statusLabel = s => ({ pending: 'در انتظار', approved: 'تأیید شده', rejected: 'رد شده' }[s] || s)

const getTitle = product => {
  if (!product.title) return '-'
  if (typeof product.title === 'string') return product.title
  return product.title.fa || product.title.en || '-'
}

const headers = [
  { title: 'محصول', key: 'title' },
  { title: 'تاجر', key: 'trader' },
  { title: 'قیمت پایه', key: 'base_price' },
  { title: 'مارجین%', key: 'margin_percentage' },
  { title: 'قیمت نهایی', key: 'final_price' },
  { title: 'وضعیت', key: 'status' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>

<template>
  <div>
    <VRow class="mb-4">
      <VCol cols="12">
        <h4 class="text-h4">صف تأیید محصولات</h4>
      </VCol>
    </VRow>

    <VCard>
      <VDataTable :headers="headers" :items="products" :loading="loading" item-value="id">
        <template #item.title="{ item }">{{ getTitle(item) }}</template>
        <template #item.trader="{ item }">{{ item.trader?.name || '-' }}</template>
        <template #item.base_price="{ item }">{{ item.base_price?.toLocaleString() }} تومان</template>
        <template #item.final_price="{ item }">{{ item.final_price?.toLocaleString() || '-' }}</template>
        <template #item.status="{ item }">
          <VChip :color="statusColor(item.status)" size="small">{{ statusLabel(item.status) }}</VChip>
        </template>
        <template #item.actions="{ item }">
          <VBtn v-if="item.status === 'pending'" icon size="small" variant="text" color="success" @click="openApprove(item)">
            <VIcon icon="tabler-check" /><VTooltip activator="parent">تأیید با مارجین</VTooltip>
          </VBtn>
          <VBtn v-if="item.status === 'pending'" icon size="small" variant="text" color="error" @click="rejectProduct(item)">
            <VIcon icon="tabler-x" /><VTooltip activator="parent">رد کردن</VTooltip>
          </VBtn>
          <VBtn icon size="small" variant="text" color="info" @click="openVisibility(item)">
            <VIcon icon="tabler-eye-check" /><VTooltip activator="parent">دسترسی نمایش</VTooltip>
          </VBtn>
        </template>
      </VDataTable>
    </VCard>

    <!-- Approve Dialog -->
    <VDialog v-model="showApproveDialog" max-width="400">
      <VCard title="تأیید محصول با مارجین">
        <VCardText>
          <p class="mb-4">محصول: <strong>{{ getTitle(selectedProduct) }}</strong></p>
          <AppTextField v-model.number="marginValue" label="درصد مارجین (%)" type="number" min="0" max="100" />
          <p v-if="selectedProduct" class="text-sm mt-2 text-success">
            قیمت نهایی: {{ Math.round(selectedProduct.base_price * (1 + marginValue / 100)).toLocaleString() }} تومان
          </p>
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn variant="tonal" @click="showApproveDialog = false">لغو</VBtn>
          <VBtn color="success" @click="approveProduct">تأیید</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <!-- Visibility Dialog -->
    <VDialog v-model="showVisibilityDialog" max-width="500">
      <VCard title="تنظیم دسترسی نمایش">
        <VCardText>
          <VRadioGroup v-model="visibilityRules.type" class="mb-4">
            <VRadio label="همه تاجران" value="all" />
            <VRadio label="تاجران خاص" value="traders" />
            <VRadio label="گروه‌های خاص" value="segments" />
          </VRadioGroup>

          <VAutocomplete
            v-if="visibilityRules.type === 'traders'"
            v-model="visibilityRules.trader_ids"
            :items="traders"
            item-title="name"
            item-value="id"
            label="انتخاب تاجران"
            multiple
            chips
            closable-chips
          />

          <VAutocomplete
            v-if="visibilityRules.type === 'segments'"
            v-model="visibilityRules.segment_ids"
            :items="segments"
            item-title="name"
            item-value="id"
            label="انتخاب گروه‌ها"
            multiple
            chips
            closable-chips
          />
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn variant="tonal" @click="showVisibilityDialog = false">لغو</VBtn>
          <VBtn color="primary" @click="saveVisibility">ذخیره</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <VSnackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000">{{ snackbar.message }}</VSnackbar>
  </div>
</template>
