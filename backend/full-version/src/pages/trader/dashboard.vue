<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'read', subject: 'Trader' } })

const announcements = ref([])
const myOrders = ref([])
const myProducts = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const [ann, ord, prod] = await Promise.all([
      $api('/public/announcements'),
      $api('/trader/orders'),
      $api('/trader/products'),
    ])
    announcements.value = (ann.data || []).slice(0, 3)
    myOrders.value = ord.data || []
    myProducts.value = prod.data || []
  } finally {
    loading.value = false
  }
})

const statusColors = { pending: 'warning', confirmed: 'info', processing: 'primary', completed: 'success', cancelled: 'error' }
const statusLabels = { pending: 'در انتظار', confirmed: 'تأیید شده', processing: 'پردازش', completed: 'تکمیل', cancelled: 'لغو' }
</script>
<template>
  <div>
    <VRow class="mb-4"><VCol cols="12"><h4 class="text-h4">داشبورد تاجر</h4></VCol></VRow>

    <VRow v-if="loading">
      <VCol v-for="i in 3" :key="i" cols="12" sm="4"><VSkeletonLoader type="card" /></VCol>
    </VRow>

    <VRow v-else>
      <VCol cols="12" sm="4">
        <VCard>
          <VCardText class="d-flex align-center gap-4">
            <VAvatar color="primary" variant="tonal" size="52" rounded>
              <VIcon icon="tabler-package" size="32" />
            </VAvatar>
            <div>
              <p class="text-sm mb-0">محصولات من</p>
              <h5 class="text-h5">{{ myProducts.length }}</h5>
            </div>
          </VCardText>
        </VCard>
      </VCol>
      <VCol cols="12" sm="4">
        <VCard>
          <VCardText class="d-flex align-center gap-4">
            <VAvatar color="success" variant="tonal" size="52" rounded>
              <VIcon icon="tabler-shopping-cart" size="32" />
            </VAvatar>
            <div>
              <p class="text-sm mb-0">سفارشات من</p>
              <h5 class="text-h5">{{ myOrders.length }}</h5>
            </div>
          </VCardText>
        </VCard>
      </VCol>
      <VCol cols="12" sm="4">
        <VCard>
          <VCardText class="d-flex align-center gap-4">
            <VAvatar color="warning" variant="tonal" size="52" rounded>
              <VIcon icon="tabler-clock" size="32" />
            </VAvatar>
            <div>
              <p class="text-sm mb-0">سفارشات در انتظار</p>
              <h5 class="text-h5">{{ myOrders.filter(o => o.status === 'pending').length }}</h5>
            </div>
          </VCardText>
        </VCard>
      </VCol>

      <VCol cols="12" md="8">
        <VCard title="آخرین سفارشات">
          <VTable density="compact">
            <thead><tr><th>#</th><th>جمع کل</th><th>وضعیت</th><th>تاریخ</th></tr></thead>
            <tbody>
              <tr v-for="o in myOrders.slice(0,5)" :key="o.id">
                <td>{{ o.id }}</td>
                <td>{{ o.total_amount?.toLocaleString() }}</td>
                <td><VChip :color="statusColors[o.status]" size="x-small">{{ statusLabels[o.status] }}</VChip></td>
                <td>{{ new Date(o.created_at).toLocaleDateString('fa-IR') }}</td>
              </tr>
              <tr v-if="!myOrders.length"><td colspan="4" class="text-center text-medium-emphasis pa-4">سفارشی وجود ندارد</td></tr>
            </tbody>
          </VTable>
        </VCard>
      </VCol>

      <VCol cols="12" md="4">
        <VCard title="اطلاعیه‌ها">
          <VList density="compact">
            <VListItem v-for="a in announcements" :key="a.id" :title="a.title?.fa || a.title?.en" />
            <VListItem v-if="!announcements.length" title="اطلاعیه‌ای وجود ندارد" />
          </VList>
        </VCard>
      </VCol>
    </VRow>
  </div>
</template>
