<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'manage', subject: 'all' } })

const orders   = ref([])
const loading  = ref(true)
const snackbar = ref({ show: false, message: '', color: 'success' })
const showDetailDialog = ref(false)
const selectedOrder    = ref(null)

const statusColors = { pending:'warning', confirmed:'info', processing:'primary', completed:'success', cancelled:'error' }
const statusLabels = { pending:'در انتظار', confirmed:'تأیید شده', processing:'در حال پردازش', completed:'تکمیل شده', cancelled:'لغو شده' }

const fetchOrders = async () => {
  loading.value = true
  try { const res = await $api('/admin/orders'); orders.value = res.data }
  finally { loading.value = false }
}
onMounted(fetchOrders)

const viewOrder = order => { selectedOrder.value = order; showDetailDialog.value = true }

const changeStatus = async (order, status) => {
  try {
    await $api(`/admin/orders/${order.id}`, { method: 'PATCH', body: { status } })
    order.status = status
    notify('وضعیت بروز شد')
  } catch { notify('خطا', 'error') }
}

// backend: PATCH /admin/receipts/{receipt}/verify  body: { approved: bool, admin_note }
const verifyReceipt = async (receipt, approved) => {
  try {
    await $api(`/admin/receipts/${receipt.id}/verify`, {
      method: 'PATCH',
      body: { approved, admin_note: '' },
    })
    notify(approved ? 'فیش تأیید شد' : 'فیش رد شد', approved ? 'success' : 'warning')
    fetchOrders()
    showDetailDialog.value = false
  } catch { notify('خطا', 'error') }
}

const notify = (message, color = 'success') => { snackbar.value = { show: true, message, color } }

const headers = [
  { title: '#', key: 'id' },
  { title: 'تاجر', key: 'trader' },
  { title: 'جمع کل (تومان)', key: 'total_amount' },
  { title: 'وضعیت', key: 'status' },
  { title: 'تاریخ', key: 'created_at' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>
<template>
  <div>
    <VRow class="mb-4"><VCol cols="12"><h4 class="text-h4">مدیریت سفارشات</h4></VCol></VRow>
    <VCard>
      <VDataTable :headers="headers" :items="orders" :loading="loading" item-value="id">
        <template #item.trader="{ item }">{{ item.trader?.name || '-' }}</template>
        <template #item.total_amount="{ item }">{{ item.total_amount?.toLocaleString() }}</template>
        <template #item.status="{ item }">
          <VChip :color="statusColors[item.status]" size="small">{{ statusLabels[item.status] }}</VChip>
        </template>
        <template #item.created_at="{ item }">{{ new Date(item.created_at).toLocaleDateString('fa-IR') }}</template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="viewOrder(item)">
            <VIcon icon="tabler-eye" /><VTooltip activator="parent">جزئیات</VTooltip>
          </VBtn>
          <VMenu>
            <template #activator="{ props }">
              <VBtn icon size="small" variant="text" v-bind="props"><VIcon icon="tabler-dots-vertical" /></VBtn>
            </template>
            <VList density="compact">
              <VListItem v-for="s in Object.keys(statusLabels)" :key="s"
                :title="statusLabels[s]"
                :disabled="item.status === s"
                @click="changeStatus(item, s)" />
            </VList>
          </VMenu>
        </template>
      </VDataTable>
    </VCard>

    <VDialog v-model="showDetailDialog" max-width="720">
      <VCard v-if="selectedOrder" title="جزئیات سفارش">
        <VCardText>
          <VRow class="mb-2">
            <VCol cols="6"><strong>تاجر:</strong> {{ selectedOrder.trader?.name }}</VCol>
            <VCol cols="6"><strong>وضعیت:</strong> <VChip :color="statusColors[selectedOrder.status]" size="small">{{ statusLabels[selectedOrder.status] }}</VChip></VCol>
            <VCol cols="6"><strong>جمع کل:</strong> {{ selectedOrder.total_amount?.toLocaleString() }} تومان</VCol>
            <VCol cols="6"><strong>تاریخ:</strong> {{ new Date(selectedOrder.created_at).toLocaleDateString('fa-IR') }}</VCol>
          </VRow>

          <h6 class="text-h6 mt-4 mb-2">آیتم‌های سفارش</h6>
          <VTable density="compact">
            <thead><tr><th>محصول</th><th>تعداد</th><th>قیمت واحد</th><th>جمع</th></tr></thead>
            <tbody>
              <tr v-for="item in selectedOrder.items" :key="item.id">
                <td>{{ item.product?.title?.fa || item.product?.title?.en || '-' }}</td>
                <td>{{ item.quantity }}</td>
                <td>{{ item.unit_price?.toLocaleString() }}</td>
                <td>{{ item.total_price?.toLocaleString() }}</td>
              </tr>
            </tbody>
          </VTable>

          <h6 class="text-h6 mt-4 mb-2">فیش‌های پرداخت</h6>
          <div v-if="selectedOrder.receipts?.length">
            <VCard v-for="r in selectedOrder.receipts" :key="r.id" variant="outlined" class="mb-2 pa-3">
              <div class="d-flex align-center justify-space-between flex-wrap gap-2">
                <div class="d-flex align-center gap-2">
                  <VChip :color="{ pending:'warning', verified:'success', rejected:'error' }[r.status]" size="small">
                    {{ { pending:'در انتظار', verified:'تأیید شده', rejected:'رد شده' }[r.status] }}
                  </VChip>
                  <span class="text-sm">{{ r.amount?.toLocaleString() }} تومان</span>
                </div>
                <div v-if="r.status === 'pending'" class="d-flex gap-2">
                  <VBtn size="small" color="success" @click="verifyReceipt(r, true)">تأیید</VBtn>
                  <VBtn size="small" color="error" @click="verifyReceipt(r, false)">رد</VBtn>
                </div>
              </div>
            </VCard>
          </div>
          <p v-else class="text-sm text-medium-emphasis">فیشی آپلود نشده</p>
        </VCardText>
        <VCardActions class="justify-end"><VBtn @click="showDetailDialog = false">بستن</VBtn></VCardActions>
      </VCard>
    </VDialog>
    <VSnackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000">{{ snackbar.message }}</VSnackbar>
  </div>
</template>
