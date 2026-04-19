<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'manage', subject: 'all' } })

const promotions = ref([])
const loading = ref(true)
const snackbar = ref({ show: false, message: '', color: 'success' })
const selected = ref(null)
const showDialog = ref(false)
const editForm = ref({})

const statusColors = { pending: 'warning', active: 'success', expired: 'secondary' }
const statusLabels = { pending: 'در انتظار', active: 'فعال', expired: 'منقضی' }
const typeLabels = { featured: 'ویژه', homepage: 'صفحه اصلی', priority_rank: 'اولویت رتبه' }

const fetch = async () => {
  loading.value = true
  try { const res = await $api('/admin/services/promotions'); promotions.value = res.data }
  finally { loading.value = false }
}
onMounted(fetch)

const openEdit = item => {
  selected.value = item
  editForm.value = { promotion_type: item.promotion_type, start_date: item.start_date, end_date: item.end_date, status: item.status }
  showDialog.value = true
}

const save = async () => {
  try {
    await $api(`/admin/services/promotions/${selected.value.id}`, { method: 'PATCH', body: editForm.value })
    notify('پروموشن آپدیت شد')
    showDialog.value = false
    fetch()
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const notify = (message, color = 'success') => { snackbar.value = { show: true, message, color } }

const headers = [
  { title: 'محصول', key: 'product' },
  { title: 'نوع', key: 'promotion_type' },
  { title: 'شروع', key: 'start_date' },
  { title: 'پایان', key: 'end_date' },
  { title: 'وضعیت', key: 'status' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>

<template>
  <div>
    <VRow class="mb-4"><VCol cols="12"><h4 class="text-h4">پروموشن‌های محصولات</h4></VCol></VRow>
    <VCard>
      <VDataTable :headers="headers" :items="promotions" :loading="loading" item-value="id">
        <template #item.product="{ item }">{{ item.product?.title?.fa || item.product?.title?.en || '-' }}</template>
        <template #item.promotion_type="{ item }">
          <VChip size="small">{{ typeLabels[item.promotion_type] || item.promotion_type }}</VChip>
        </template>
        <template #item.status="{ item }">
          <VChip :color="statusColors[item.status]" size="small">{{ statusLabels[item.status] }}</VChip>
        </template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="openEdit(item)"><VIcon icon="tabler-edit" /></VBtn>
        </template>
      </VDataTable>
    </VCard>

    <VDialog v-model="showDialog" max-width="450">
      <VCard title="ویرایش پروموشن">
        <VCardText>
          <VRow>
            <VCol cols="12">
              <VSelect v-model="editForm.promotion_type" :items="Object.entries(typeLabels).map(([v,t])=>({title:t,value:v}))" item-title="title" item-value="value" label="نوع پروموشن" />
            </VCol>
            <VCol cols="6"><AppTextField v-model="editForm.start_date" label="شروع" type="date" /></VCol>
            <VCol cols="6"><AppTextField v-model="editForm.end_date" label="پایان" type="date" /></VCol>
            <VCol cols="12">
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
