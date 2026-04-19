<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'manage', subject: 'all' } })

const items = ref([])
const loading = ref(true)
const showDialog = ref(false)
const isEditing = ref(false)
const refForm = ref()
const snackbar = ref({ show: false, message: '', color: 'success' })
const form = ref({ title_fa: '', title_en: '', body_fa: '', body_en: '', is_active: true })

const fetch = async () => {
  loading.value = true
  try { const res = await $api('/admin/announcements'); items.value = res.data }
  finally { loading.value = false }
}
onMounted(fetch)

const openCreate = () => { isEditing.value = false; form.value = { title_fa: '', title_en: '', body_fa: '', body_en: '', is_active: true }; showDialog.value = true }
const openEdit = item => {
  isEditing.value = true
  form.value = {
    id: item.id,
    title_fa: item.title?.fa || '',
    title_en: item.title?.en || '',
    body_fa: item.body?.fa || '',
    body_en: item.body?.en || '',
    is_active: item.is_active,
  }
  showDialog.value = true
}

const save = async () => {
  const { valid } = await refForm.value.validate()
  if (!valid) return
  const body = {
    title: { fa: form.value.title_fa, en: form.value.title_en },
    body: { fa: form.value.body_fa, en: form.value.body_en },
    is_active: form.value.is_active,
  }
  try {
    if (isEditing.value) await $api(`/admin/announcements/${form.value.id}`, { method: 'PUT', body })
    else await $api('/admin/announcements', { method: 'POST', body })
    showDialog.value = false; notify('ذخیره شد'); fetch()
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const deleteItem = async item => {
  if (!confirm('آیا مطمئنید؟')) return
  await $api(`/admin/announcements/${item.id}`, { method: 'DELETE' })
  notify('حذف شد', 'warning'); fetch()
}

const notify = (message, color = 'success') => { snackbar.value = { show: true, message, color } }
const headers = [
  { title: 'عنوان (فارسی)', key: 'title_fa' },
  { title: 'عنوان (انگلیسی)', key: 'title_en' },
  { title: 'وضعیت', key: 'is_active' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>
<template>
  <div>
    <VRow class="mb-4">
      <VCol cols="12" class="d-flex justify-space-between align-center">
        <h4 class="text-h4">اطلاعیه‌ها</h4>
        <VBtn prepend-icon="tabler-plus" @click="openCreate">اطلاعیه جدید</VBtn>
      </VCol>
    </VRow>
    <VCard>
      <VDataTable :headers="headers" :items="items" :loading="loading" item-value="id">
        <template #item.title_fa="{ item }">{{ item.title?.fa || '-' }}</template>
        <template #item.title_en="{ item }">{{ item.title?.en || '-' }}</template>
        <template #item.is_active="{ item }">
          <VChip :color="item.is_active ? 'success' : 'secondary'" size="small">{{ item.is_active ? 'فعال' : 'غیرفعال' }}</VChip>
        </template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="openEdit(item)"><VIcon icon="tabler-edit" /></VBtn>
          <VBtn icon size="small" variant="text" color="error" @click="deleteItem(item)"><VIcon icon="tabler-trash" /></VBtn>
        </template>
      </VDataTable>
    </VCard>

    <VDialog v-model="showDialog" max-width="640">
      <VCard :title="isEditing ? 'ویرایش اطلاعیه' : 'اطلاعیه جدید'">
        <VCardText>
          <VForm ref="refForm">
            <VRow>
              <VCol cols="12" md="6"><AppTextField v-model="form.title_fa" label="عنوان (فارسی)" :rules="[requiredValidator]" /></VCol>
              <VCol cols="12" md="6"><AppTextField v-model="form.title_en" label="عنوان (انگلیسی)" /></VCol>
              <VCol cols="12" md="6"><VTextarea v-model="form.body_fa" label="متن (فارسی)" rows="3" /></VCol>
              <VCol cols="12" md="6"><VTextarea v-model="form.body_en" label="متن (انگلیسی)" rows="3" /></VCol>
              <VCol cols="12"><VSwitch v-model="form.is_active" label="فعال" /></VCol>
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
