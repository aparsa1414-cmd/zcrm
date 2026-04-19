<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'manage', subject: 'all' } })

const stats = ref(null)
const loading = ref(true)

onMounted(async () => {
  try { const res = await $api('/admin/dashboard'); stats.value = res.data }
  finally { loading.value = false }
})
</script>

<template>
  <div>
    <VRow class="mb-4"><VCol cols="12"><h4 class="text-h4">داشبورد ادمین</h4></VCol></VRow>

    <VRow v-if="loading">
      <VCol v-for="i in 4" :key="i" cols="12" sm="6" lg="3"><VSkeletonLoader type="card" /></VCol>
    </VRow>

    <VRow v-else-if="stats">
      <VCol cols="12" sm="6" lg="3">
        <VCard>
          <VCardText class="d-flex align-center gap-4">
            <VAvatar color="primary" variant="tonal" size="52" rounded><VIcon icon="tabler-users" size="32" /></VAvatar>
            <div>
              <p class="text-sm mb-0">تاجران فعال</p>
              <h5 class="text-h5">{{ stats.traders?.approved ?? 0 }}</h5>
              <p class="text-xs text-medium-emphasis mb-0">از مجموع {{ stats.traders?.total ?? 0 }}</p>
            </div>
          </VCardText>
        </VCard>
      </VCol>

      <VCol cols="12" sm="6" lg="3">
        <VCard>
          <VCardText class="d-flex align-center gap-4">
            <VAvatar color="warning" variant="tonal" size="52" rounded><VIcon icon="tabler-packages" size="32" /></VAvatar>
            <div>
              <p class="text-sm mb-0">محصولات در انتظار</p>
              <h5 class="text-h5">{{ stats.products?.pending ?? 0 }}</h5>
              <p class="text-xs text-medium-emphasis mb-0">از مجموع {{ stats.products?.total ?? 0 }}</p>
            </div>
          </VCardText>
        </VCard>
      </VCol>

      <VCol cols="12" sm="6" lg="3">
        <VCard>
          <VCardText class="d-flex align-center gap-4">
            <VAvatar color="success" variant="tonal" size="52" rounded><VIcon icon="tabler-shopping-cart" size="32" /></VAvatar>
            <div>
              <p class="text-sm mb-0">سفارشات</p>
              <h5 class="text-h5">{{ stats.orders?.total ?? 0 }}</h5>
              <p class="text-xs text-medium-emphasis mb-0">{{ stats.orders?.pending ?? 0 }} در انتظار</p>
            </div>
          </VCardText>
        </VCard>
      </VCol>

      <VCol cols="12" sm="6" lg="3">
        <VCard>
          <VCardText class="d-flex align-center gap-4">
            <VAvatar color="info" variant="tonal" size="52" rounded><VIcon icon="tabler-briefcase" size="32" /></VAvatar>
            <div>
              <p class="text-sm mb-0">درخواست‌های خدمات</p>
              <h5 class="text-h5">{{ stats.service_requests?.pending ?? 0 }}</h5>
              <p class="text-xs text-medium-emphasis mb-0">از مجموع {{ stats.service_requests?.total ?? 0 }}</p>
            </div>
          </VCardText>
        </VCard>
      </VCol>
    </VRow>
  </div>
</template>
