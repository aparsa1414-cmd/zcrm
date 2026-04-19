<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'manage', subject: 'all' } })

const items = ref([])
const loading = ref(true)
const showDialog = ref(false)
const isEditing = ref(false)
const refForm = ref()
const snackbar = ref({ show: false, message: '', color: 'success' })
const form = ref({ title_fa: '', title_en: '', content_fa: '', content_en: '', is_published: false })

const fetch = async () => {
  loading.value = true
  try { const res = await $api('/admin/articles'); items.value = res.data }
  finally { loading.value = false }
}
onMounted(fetch)

const openCreate = () => { isEditing.value = false; form.value = { title_fa: '', title_en: '', content_fa: '', content_en: '', is_published: false }; showDialog.value = true }
const openEdit = item => {
  isEditing.value = true
  form.value = { id: item.id, title_fa: item.title?.fa || '', title_en: item.title?.en || '', content_fa: item.content?.fa || '', content_en: item.content?.en || '', is_published: item.is_published }
  showDialog.value = true
}

const save = async () => {
  const { valid } = await refForm.value.validate()
  if (!valid) return
  const body = { title: { fa: form.value.title_fa, en: form.value.title_en }, content: { fa: form.value.content_fa, en: form.value.content_en }, is_published: form.value.is_published }
  try {
    if (isEditing.value) await $api(`/admin/articles/${form.value.id}`, { method: 'PUT', body })
    else await $api('/admin/articles', { method: 'POST', body })
    showDialog.value = false; notify('ذخیره شد'); fetch()
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const deleteItem = async item => {
  if (!confirm('آیا مطمئنید؟')) return
  await $api(`/admin/articles/${item.id}`, { method: 'DELETE' })
  notify('حذف شد', 'warning'); fetch()
}

const publish = async item => {
  await $api(`/admin/articles/${item.id}/publish`, { method: 'PATCH' })
  item.is_published = true; notify('منتشر شد')
}

const notify = (msg, color = 'success') => { snackbar.value = { show: true, message: msg, color } }
const headers = [
  { title: 'عنوان (فارسی)', key: 'title_fa' },
  { title: 'وضعیت', key: 'is_published' },
  { title: 'تاریخ', key: 'created_at' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>
<template>
  <div>
    <VRow class="mb-4">
      <VCol cols="12" class="d-flex justify-space-between align-center">
        <h4 class="text-h4">مقالات</h4>
        <VBtn prepend-icon="tabler-plus" @click="openCreate">مقاله جدید</VBtn>
      </VCol>
    </VRow>
    <VCard>
      <VDataTable :headers="headers" :items="items" :loading="loading" item-value="id">
        <template #item.title_fa="{ item }">{{ item.title?.fa || '-' }}</template>
        <template #item.is_published="{ item }">
          <VChip :color="item.is_published ? 'success' : 'warning'" size="small">{{ item.is_published ? 'منتشر شده' : 'پیش‌نویس' }}</VChip>
        </template>
        <template #item.created_at="{ item }">{{ new Date(item.created_at).toLocaleDateString('fa-IR') }}</template>
        <template #item.actions="{ item }">
          <VBtn v-if="!item.is_published" icon size="small" variant="text" color="success" @click="publish(item)"><VIcon icon="tabler-send" /><VTooltip activator="parent">انتشار</VTooltip></VBtn>
          <VBtn icon size="small" variant="text" @click="openEdit(item)"><VIcon icon="tabler-edit" /></VBtn>
          <VBtn icon size="small" variant="text" color="error" @click="deleteItem(item)"><VIcon icon="tabler-trash" /></VBtn>
        </template>
      </VDataTable>
    </VCard>

    <VDialog v-model="showDialog" max-width="700">
      <VCard :title="isEditing ? 'ویرایش مقاله' : 'مقاله جدید'">
        <VCardText>
          <VForm ref="refForm">
            <VRow>
              <VCol cols="12" md="6"><AppTextField v-model="form.title_fa" label="عنوان (فارسی)" :rules="[requiredValidator]" /></VCol>
              <VCol cols="12" md="6"><AppTextField v-model="form.title_en" label="عنوان (انگلیسی)" /></VCol>
              <VCol cols="12" md="6"><VTextarea v-model="form.content_fa" label="محتوا (فارسی)" rows="5" /></VCol>
              <VCol cols="12" md="6"><VTextarea v-model="form.content_en" label="محتوا (انگلیسی)" rows="5" /></VCol>
              <VCol cols="12"><VSwitch v-model="form.is_published" label="انتشار فوری" /></VCol>
            </VRow>
          </VForm>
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
