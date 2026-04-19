<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'manage', subject: 'all' } })

const requests = ref([])
const loading = ref(true)
const snackbar = ref({ show: false, message: '', color: 'success' })
const showDetailDialog = ref(false)
const showContentDialog = ref(false)
const selected = ref(null)
const adminNotes = ref('')
const contentForm = ref({ title: { fa: '', en: '' }, content: { fa: '', en: '' }, seo_keywords: { fa: [], en: [] } })
const contentKeywordInput = ref({ fa: '', en: '' })

const statusColors = { pending: 'warning', reviewing: 'info', approved: 'success', in_progress: 'primary', completed: 'secondary', rejected: 'error' }
const statusLabels = { pending: 'در انتظار', reviewing: 'در بررسی', approved: 'تأیید شده', in_progress: 'در حال اجرا', completed: 'تکمیل شده', rejected: 'رد شده' }
const typeLabels = { promotion: 'پروموشن', advertising: 'تبلیغات', content_creation: 'تولید محتوا' }

const fetchRequests = async () => {
  loading.value = true
  try { const res = await $api('/admin/services/requests'); requests.value = res.data }
  finally { loading.value = false }
}
onMounted(fetchRequests)

const viewRequest = req => {
  selected.value = req
  adminNotes.value = req.admin_notes || ''
  showDetailDialog.value = true
}

const doAction = async action => {
  try {
    await $api(`/admin/services/requests/${selected.value.id}/${action}`, { method: 'PATCH', body: { admin_notes: adminNotes.value } })
    notify('انجام شد')
    showDetailDialog.value = false
    fetchRequests()
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const openContentDialog = () => {
  contentForm.value = { title: { fa: '', en: '' }, content: { fa: '', en: '' }, seo_keywords: { fa: [], en: [] } }
  showContentDialog.value = true
}

const addKeyword = lang => {
  const kw = contentKeywordInput.value[lang]?.trim()
  if (kw && !contentForm.value.seo_keywords[lang].includes(kw)) {
    contentForm.value.seo_keywords[lang].push(kw)
    contentKeywordInput.value[lang] = ''
  }
}

const removeKeyword = (lang, kw) => {
  contentForm.value.seo_keywords[lang] = contentForm.value.seo_keywords[lang].filter(k => k !== kw)
}

const saveContent = async () => {
  try {
    await $api(`/admin/services/requests/${selected.value.id}/content`, { method: 'POST', body: contentForm.value })
    notify('محتوا ذخیره شد')
    showContentDialog.value = false
    fetchRequests()
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const notify = (message, color = 'success') => { snackbar.value = { show: true, message, color } }

const contentTab = ref('fa')
const headers = [
  { title: 'تاجر', key: 'trader' },
  { title: 'نوع خدمت', key: 'service_type' },
  { title: 'وضعیت', key: 'status' },
  { title: 'تاریخ', key: 'created_at' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>

<template>
  <div>
    <VRow class="mb-4"><VCol cols="12"><h4 class="text-h4">درخواست‌های خدمات</h4></VCol></VRow>
    <VCard>
      <VDataTable :headers="headers" :items="requests" :loading="loading" item-value="id">
        <template #item.trader="{ item }">{{ item.trader?.name || '-' }}</template>
        <template #item.service_type="{ item }">
          <VChip size="small">{{ typeLabels[item.service_type] || item.service_type }}</VChip>
        </template>
        <template #item.status="{ item }">
          <VChip :color="statusColors[item.status]" size="small">{{ statusLabels[item.status] }}</VChip>
        </template>
        <template #item.created_at="{ item }">{{ new Date(item.created_at).toLocaleDateString('fa-IR') }}</template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="viewRequest(item)"><VIcon icon="tabler-eye" /></VBtn>
        </template>
      </VDataTable>
    </VCard>

    <!-- Detail Dialog -->
    <VDialog v-model="showDetailDialog" max-width="600">
      <VCard v-if="selected" title="جزئیات درخواست خدمت">
        <VCardText>
          <VRow class="mb-2">
            <VCol cols="6"><strong>تاجر:</strong> {{ selected.trader?.name }}</VCol>
            <VCol cols="6"><strong>نوع:</strong> {{ typeLabels[selected.service_type] }}</VCol>
            <VCol cols="6"><strong>وضعیت:</strong> <VChip :color="statusColors[selected.status]" size="small">{{ statusLabels[selected.status] }}</VChip></VCol>
            <VCol cols="12">
              <strong>جزئیات درخواست:</strong>
              <pre class="text-sm mt-1 pa-2 bg-surface rounded">{{ JSON.stringify(selected.request_details, null, 2) }}</pre>
            </VCol>
            <VCol cols="12" v-if="selected.languages?.length">
              <strong>زبان‌های درخواستی:</strong>
              <VChip v-for="l in selected.languages" :key="l" size="small" class="ma-1">{{ l }}</VChip>
            </VCol>
            <VCol cols="12">
              <AppTextField v-model="adminNotes" label="یادداشت ادمین" />
            </VCol>
          </VRow>
        </VCardText>
        <VCardActions class="justify-end flex-wrap gap-2">
          <VBtn color="info" @click="doAction('approve')" v-if="selected.status === 'pending'">بررسی</VBtn>
          <VBtn color="warning" @click="doAction('approve')" v-if="selected.status === 'reviewing'">تأیید</VBtn>
          <VBtn color="error" @click="doAction('reject')" v-if="['pending','reviewing'].includes(selected.status)">رد</VBtn>
          <VBtn color="primary" @click="doAction('start')" v-if="selected.status === 'approved'">شروع اجرا</VBtn>
          <VBtn color="secondary" variant="tonal" @click="openContentDialog" v-if="selected.service_type === 'content_creation' && selected.status === 'in_progress'">
            <VIcon start icon="tabler-file-text" />ساخت محتوا
          </VBtn>
          <VBtn color="success" @click="doAction('complete')" v-if="selected.status === 'in_progress'">تکمیل</VBtn>
          <VBtn variant="tonal" @click="showDetailDialog = false">بستن</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <!-- Content Creation Dialog -->
    <VDialog v-model="showContentDialog" max-width="700">
      <VCard title="ساخت محتوای تجاری">
        <VCardText>
          <VTabs v-model="contentTab" class="mb-4">
            <VTab value="fa">فارسی</VTab>
            <VTab value="en">English</VTab>
          </VTabs>
          <VWindow v-model="contentTab">
            <VWindowItem v-for="lang in ['fa','en']" :key="lang" :value="lang">
              <VRow>
                <VCol cols="12">
                  <AppTextField v-model="contentForm.title[lang]" :label="`عنوان (${lang})`" />
                </VCol>
                <VCol cols="12">
                  <VTextarea v-model="contentForm.content[lang]" :label="`محتوا (${lang})`" rows="5" />
                </VCol>
                <VCol cols="12">
                  <AppTextField v-model="contentKeywordInput[lang]" :label="`کلمه کلیدی (${lang})`" @keyup.enter="addKeyword(lang)" append-inner-icon="tabler-plus" @click:append-inner="addKeyword(lang)" />
                  <div class="mt-2">
                    <VChip v-for="kw in contentForm.seo_keywords[lang]" :key="kw" size="small" closable class="ma-1" @click:close="removeKeyword(lang, kw)">{{ kw }}</VChip>
                  </div>
                </VCol>
              </VRow>
            </VWindowItem>
          </VWindow>
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn variant="tonal" @click="showContentDialog = false">لغو</VBtn>
          <VBtn color="primary" @click="saveContent">ذخیره محتوا</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <VSnackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000">{{ snackbar.message }}</VSnackbar>
  </div>
</template>


