<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'read', subject: 'Trader' } })

const orders   = ref([])
const loading  = ref(true)
const snackbar = ref({ show: false, message: '', color: 'success' })
const showReceiptDialog = ref(false)
const showDetailDialog  = ref(false)
const selectedOrder     = ref(null)
const receiptForm       = ref({ amount: '', currency: 'IRR', file: null })

const statusColors = { pending:'warning', confirmed:'info', processing:'primary', completed:'success', cancelled:'error' }
const statusLabels = { pending:'در انتظار', confirmed:'تأیید شده', processing:'در پردازش', completed:'تکمیل شده', cancelled:'لغو شده' }
const receiptColors = { pending:'warning', verified:'success', rejected:'error' }
const receiptLabels = { pending:'در انتظار', verified:'تأیید شده', rejected:'رد شده' }

const fetch = async () => {
  loading.value = true
  try { const res = await $api('/trader/orders'); orders.value = res.data }
  finally { loading.value = false }
}
onMounted(fetch)

const viewOrder   = o => { selectedOrder.value = o; showDetailDialog.value  = true }
const openReceipt = o => {
  selectedOrder.value   = o
  receiptForm.value     = { amount: '', currency: 'IRR', file: null }
  showReceiptDialog.value = true
}

const uploadReceipt = async () => {
  if (!receiptForm.value.file || !receiptForm.value.amount) {
    notify('لطفاً فیش و مبلغ را وارد کنید', 'error'); return
  }
  try {
    const fd = new FormData()
    fd.append('receipt', receiptForm.value.file)
    fd.append('amount',   receiptForm.value.amount)
    fd.append('currency', receiptForm.value.currency)
    await $api(`/trader/orders/${selectedOrder.value.id}/receipts`, { method: 'POST', body: fd })
    showReceiptDialog.value = false; notify('فیش آپلود شد'); fetch()
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const notify = (msg, color = 'success') => { snackbar.value = { show: true, message: msg, color } }

const headers = [
  { title: '#', key: 'id' },
  { title: 'جمع کل (تومان)', key: 'total_amount' },
  { title: 'وضعیت', key: 'status' },
  { title: 'فیش', key: 'receipts' },
  { title: 'تاریخ', key: 'created_at' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>
<template>
  <div>
    <VRow class="mb-4"><VCol cols="12"><h4 class="text-h4">سفارشات من</h4></VCol></VRow>
    <VCard>
      <VDataTable :headers="headers" :items="orders" :loading="loading" item-value="id">
        <template #item.total_amount="{ item }">{{ item.total_amount?.toLocaleString() }}</template>
        <template #item.status="{ item }">
          <VChip :color="statusColors[item.status]" size="small">{{ statusLabels[item.status] }}</VChip>
        </template>
        <template #item.receipts="{ item }">
          <VChip size="x-small" :color="item.receipts?.length ? 'success' : 'secondary'">
            {{ item.receipts?.length || 0 }} فیش
          </VChip>
        </template>
        <template #item.created_at="{ item }">{{ new Date(item.created_at).toLocaleDateString('fa-IR') }}</template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="viewOrder(item)">
            <VIcon icon="tabler-eye" /><VTooltip activator="parent">جزئیات</VTooltip>
          </VBtn>
          <VBtn v-if="item.status !== 'completed' && item.status !== 'cancelled'"
            icon size="small" variant="text" color="success" @click="openReceipt(item)">
            <VIcon icon="tabler-upload" /><VTooltip activator="parent">آپلود فیش</VTooltip>
          </VBtn>
        </template>
      </VDataTable>
    </VCard>

    <!-- Detail Dialog -->
    <VDialog v-model="showDetailDialog" max-width="640">
      <VCard v-if="selectedOrder" title="جزئیات سفارش">
        <VCardText>
          <VRow>
            <VCol cols="6"><strong>شماره:</strong> #{{ selectedOrder.id }}</VCol>
            <VCol cols="6"><strong>وضعیت:</strong> {{ statusLabels[selectedOrder.status] }}</VCol>
            <VCol cols="6"><strong>جمع کل:</strong> {{ selectedOrder.total_amount?.toLocaleString() }} تومان</VCol>
            <VCol cols="6"><strong>تاریخ:</strong> {{ new Date(selectedOrder.created_at).toLocaleDateString('fa-IR') }}</VCol>
          </VRow>
          <h6 class="text-h6 mt-4 mb-2">آیتم‌ها</h6>
          <VTable density="compact">
            <thead><tr><th>محصول</th><th>تعداد</th><th>قیمت</th><th>جمع</th></tr></thead>
            <tbody>
              <tr v-for="item in selectedOrder.items" :key="item.id">
                <td>{{ item.product?.title?.fa || item.product?.title?.en || '-' }}</td>
                <td>{{ item.quantity }}</td>
                <td>{{ item.unit_price?.toLocaleString() }}</td>
                <td>{{ item.total_price?.toLocaleString() }}</td>
              </tr>
            </tbody>
          </VTable>
          <h6 class="text-h6 mt-4 mb-2">فیش‌ها</h6>
          <div v-if="selectedOrder.receipts?.length">
            <VChip v-for="r in selectedOrder.receipts" :key="r.id"
              :color="receiptColors[r.status]" class="me-2 mb-2" size="small">
              {{ r.amount?.toLocaleString() }} — {{ receiptLabels[r.status] }}
            </VChip>
          </div>
          <p v-else class="text-sm text-medium-emphasis">فیشی آپلود نشده</p>
        </VCardText>
        <VCardActions class="justify-end"><VBtn @click="showDetailDialog = false">بستن</VBtn></VCardActions>
      </VCard>
    </VDialog>

    <!-- Upload Receipt Dialog -->
    <VDialog v-model="showReceiptDialog" max-width="420">
      <VCard title="آپلود فیش پرداخت">
        <VCardText>
          <VRow>
            <VCol cols="12">
              <AppTextField v-model.number="receiptForm.amount" label="مبلغ پرداختی (تومان)" type="number" :rules="[requiredValidator]" />
            </VCol>
            <VCol cols="12">
              <VSelect v-model="receiptForm.currency" :items="['IRR','USD','EUR']" label="واحد ارز" />
            </VCol>
            <VCol cols="12">
              <VFileInput v-model="receiptForm.file" label="فایل فیش" accept="image/*,application/pdf" prepend-icon="tabler-paperclip" :rules="[requiredValidator]" />
            </VCol>
          </VRow>
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn variant="tonal" @click="showReceiptDialog = false">لغو</VBtn>
          <VBtn color="primary" @click="uploadReceipt">آپلود</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>
    <VSnackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000">{{ snackbar.message }}</VSnackbar>
  </div>
</template>
