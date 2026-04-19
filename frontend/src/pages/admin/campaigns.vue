<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'manage', subject: 'all' } })

const campaigns = ref([])
const loading = ref(true)
const snackbar = ref({ show: false, message: '', color: 'success' })
const selected = ref(null)
const showDialog = ref(false)
const editForm = ref({})

const statusColors = { pending: 'warning', active: 'success', completed: 'secondary', cancelled: 'error' }
const statusLabels = { pending: 'در انتظار', active: 'فعال', completed: 'تکمیل شده', cancelled: 'لغو شده' }
const placementLabels = { homepage_banner: 'بنر صفحه اصلی', category_banner: 'بنر دسته‌بندی', newsletter: 'خبرنامه', sponsored_listing: 'لیست اسپانسر' }

const fetch = async () => {
  loading.value = true
  try { const res = await $api('/admin/services/campaigns'); campaigns.value = res.data }
  finally { loading.value = false }
}
onMounted(fetch)

const openEdit = item => {
  selected.value = item
  editForm.value = { placement: item.placement, start_date: item.start_date, end_date: item.end_date, budget: item.budget, status: item.status }
  showDialog.value = true
}

const save = async () => {
  try {
    await $api(`/admin/services/campaigns/${selected.value.id}`, { method: 'PATCH', body: editForm.value })
    notify('کمپین آپدیت شد')
    showDialog.value = false
    fetch()
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const notify = (message, color = 'success') => { snackbar.value = { show: true, message, color } }

const headers = [
  { title: 'تاجر', key: 'trader' },
  { title: 'جایگاه', key: 'placement' },
  { title: 'بودجه', key: 'budget' },
  { title: 'شروع', key: 'start_date' },
  { title: 'پایان', key: 'end_date' },
  { title: 'وضعیت', key: 'status' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>

<template>
  <div>
    <VRow class="mb-4"><VCol cols="12"><h4 class="text-h4">کمپین‌های تبلیغاتی</h4></VCol></VRow>
    <VCard>
      <VDataTable :headers="headers" :items="campaigns" :loading="loading" item-value="id">
        <template #item.trader="{ item }">{{ item.service_request?.trader?.name || '-' }}</template>
        <template #item.placement="{ item }">{{ placementLabels[item.placement] || item.placement }}</template>
        <template #item.budget="{ item }">{{ Number(item.budget).toLocaleString() }}</template>
        <template #item.status="{ item }">
          <VChip :color="statusColors[item.status]" size="small">{{ statusLabels[item.status] }}</VChip>
        </template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="openEdit(item)"><VIcon icon="tabler-edit" /></VBtn>
        </template>
      </VDataTable>
    </VCard>

    <VDialog v-model="showDialog" max-width="500">
      <VCard title="ویرایش کمپین">
        <VCardText>
          <VRow>
            <VCol cols="12">
              <VSelect v-model="editForm.placement" :items="Object.entries(placementLabels).map(([v,t])=>({title:t,value:v}))" item-title="title" item-value="value" label="جایگاه" />
            </VCol>
            <VCol cols="6">
              <AppTextField v-model="editForm.start_date" label="تاریخ شروع" type="date" />
            </VCol>
            <VCol cols="6">
              <AppTextField v-model="editForm.end_date" label="تاریخ پایان" type="date" />
            </VCol>
            <VCol cols="6">
              <AppTextField v-model.number="editForm.budget" label="بودجه" type="number" />
            </VCol>
            <VCol cols="6">
              <VSelect v-model="editForm.status" :items="Object.entries(statusLabels).map(([v,t])=>({title:t,value:v}))" item-title="title" item-value="value" label="وضعیت" />
            </VCol>
          </VRow>
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn variant="tonal" @click="showDialog = false">لغو</VBtn>
          <VBtn color="primary" @click="save">ذخیره</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>
    <VSnackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000">{{ snackbar.message }}</VSnackbar>
  </div>
</template>
