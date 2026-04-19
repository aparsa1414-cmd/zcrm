<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'read', subject: 'Trader' } })

const requests = ref([])
const loading = ref(true)
const showDialog = ref(false)
const showDetailDialog = ref(false)
const selected = ref(null)
const refForm = ref()
const snackbar = ref({ show: false, message: '', color: 'success' })
const products = ref([])

const form = ref({
  service_type: 'promotion',
  product_id: null,
  request_details: { notes: '', duration_days: 14 },
  languages: [],
})

const serviceTypes = [
  { title: 'پروموشن محصول', value: 'promotion' },
  { title: 'کمپین تبلیغاتی', value: 'advertising' },
  { title: 'تولید محتوای چندزبانه', value: 'content_creation' },
]
const languageOptions = [
  { title: 'فارسی', value: 'fa' },
  { title: 'انگلیسی', value: 'en' },
  { title: 'عربی', value: 'ar' },
  { title: 'روسی', value: 'ru' },
  { title: 'چینی', value: 'zh' },
]

const statusColors = { pending: 'warning', reviewing: 'info', approved: 'success', in_progress: 'primary', completed: 'secondary', rejected: 'error' }
const statusLabels = { pending: 'در انتظار', reviewing: 'در بررسی', approved: 'تأیید شده', in_progress: 'در حال اجرا', completed: 'تکمیل شده', rejected: 'رد شده' }
const typeLabels = { promotion: 'پروموشن', advertising: 'تبلیغات', content_creation: 'تولید محتوا' }

const fetch = async () => {
  loading.value = true
  try {
    const [srv, prod] = await Promise.all([$api('/trader/services/requests'), $api('/trader/products')])
    requests.value = srv.data
    products.value = prod.data.filter(p => p.status === 'approved')
  } finally { loading.value = false }
}
onMounted(fetch)

const openCreate = () => {
  form.value = { service_type: 'promotion', product_id: null, request_details: { notes: '', duration_days: 14 }, languages: [] }
  showDialog.value = true
}

const save = async () => {
  const { valid } = await refForm.value.validate()
  if (!valid) return
  const body = {
    service_type: form.value.service_type,
    product_id: form.value.product_id,
    request_details: form.value.request_details,
    languages: form.value.languages,
  }
  try {
    await $api('/trader/services/requests', { method: 'POST', body })
    showDialog.value = false
    notify('درخواست ارسال شد')
    fetch()
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const viewDetail = req => { selected.value = req; showDetailDialog.value = true }
const notify = (msg, color = 'success') => { snackbar.value = { show: true, message: msg, color } }

const getProductTitle = p => p?.title?.fa || p?.title?.en || '-'
const headers = [
  { title: 'نوع خدمت', key: 'service_type' },
  { title: 'محصول', key: 'product' },
  { title: 'وضعیت', key: 'status' },
  { title: 'تاریخ', key: 'created_at' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>
<template>
  <div>
    <VRow class="mb-4">
      <VCol cols="12" class="d-flex justify-space-between align-center">
        <h4 class="text-h4">درخواست‌های خدمات</h4>
        <VBtn prepend-icon="tabler-plus" @click="openCreate">درخواست جدید</VBtn>
      </VCol>
    </VRow>
    <VCard>
      <VDataTable :headers="headers" :items="requests" :loading="loading" item-value="id">
        <template #item.service_type="{ item }">
          <VChip size="small">{{ typeLabels[item.service_type] || item.service_type }}</VChip>
        </template>
        <template #item.product="{ item }">{{ getProductTitle(item.product) }}</template>
        <template #item.status="{ item }">
          <VChip :color="statusColors[item.status]" size="small">{{ statusLabels[item.status] }}</VChip>
        </template>
        <template #item.created_at="{ item }">{{ new Date(item.created_at).toLocaleDateString('fa-IR') }}</template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="viewDetail(item)"><VIcon icon="tabler-eye" /></VBtn>
        </template>
      </VDataTable>
    </VCard>

    <!-- New Request Dialog -->
    <VDialog v-model="showDialog" max-width="600">
      <VCard title="درخواست خدمت جدید">
        <VCardText>
          <VForm ref="refForm">
            <VRow>
              <VCol cols="12">
                <VSelect v-model="form.service_type" :items="serviceTypes" item-title="title" item-value="value" label="نوع خدمت" :rules="[requiredValidator]" />
              </VCol>
              <VCol cols="12" v-if="form.service_type !== 'advertising'">
                <VSelect v-model="form.product_id" :items="products" item-title="title.fa" item-value="id" label="محصول مرتبط (اختیاری)" clearable />
              </VCol>
              <VCol cols="12" v-if="form.service_type === 'content_creation'">
                <VSelect v-model="form.languages" :items="languageOptions" item-title="title" item-value="value" label="زبان‌های مورد نیاز" multiple chips closable-chips :rules="[v => v.length > 0 || 'حداقل یک زبان انتخاب کنید']" />
              </VCol>
              <VCol cols="12" v-if="form.service_type !== 'content_creation'">
                <AppTextField v-model.number="form.request_details.duration_days" label="مدت زمان (روز)" type="number" min="1" />
              </VCol>
              <VCol cols="12">
                <VTextarea v-model="form.request_details.notes" label="توضیحات و دستورالعمل" rows="3" />
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn variant="tonal" @click="showDialog = false">لغو</VBtn>
          <VBtn color="primary" @click="save">ارسال درخواست</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <!-- Detail Dialog -->
    <VDialog v-model="showDetailDialog" max-width="500">
      <VCard v-if="selected" title="جزئیات درخواست">
        <VCardText>
          <VRow>
            <VCol cols="6"><strong>نوع:</strong> {{ typeLabels[selected.service_type] }}</VCol>
            <VCol cols="6"><strong>وضعیت:</strong> <VChip :color="statusColors[selected.status]" size="small">{{ statusLabels[selected.status] }}</VChip></VCol>
            <VCol cols="12" v-if="selected.admin_notes"><strong>یادداشت ادمین:</strong><br>{{ selected.admin_notes }}</VCol>
            <VCol cols="12"><strong>جزئیات:</strong><pre class="text-sm mt-1 pa-2 bg-surface rounded">{{ JSON.stringify(selected.request_details, null, 2) }}</pre></VCol>
          </VRow>
        </VCardText>
        <VCardActions class="justify-end"><VBtn @click="showDetailDialog = false">بستن</VBtn></VCardActions>
      </VCard>
    </VDialog>
    <VSnackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000">{{ snackbar.message }}</VSnackbar>
  </div>
</template>
