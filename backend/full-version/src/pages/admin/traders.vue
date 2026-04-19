<script setup>
import { $api } from '@/utils/api'

definePage({ meta: { action: 'manage', subject: 'all' } })

const traders = ref([])
const loading = ref(true)
const showDialog = ref(false)
const isEditing = ref(false)
const refForm = ref()
const snackbar = ref({ show: false, message: '', color: 'success' })

const defaultForm = () => ({
  name: '', email: '', password: '', phone: '', company_name: '', sector: '',
})
const form = ref(defaultForm())

const fetchTraders = async () => {
  loading.value = true
  try {
    const res = await $api('/admin/traders')
    traders.value = res.data
  } finally {
    loading.value = false
  }
}

onMounted(fetchTraders)

const openCreate = () => {
  isEditing.value = false
  form.value = defaultForm()
  showDialog.value = true
}

const openEdit = trader => {
  isEditing.value = true
  form.value = { ...trader, password: '' }
  showDialog.value = true
}

const saveTrader = async () => {
  const { valid } = await refForm.value.validate()
  if (!valid) return
  try {
    if (isEditing.value) {
      await $api(`/admin/traders/${form.value.id}`, { method: 'PUT', body: form.value })
    } else {
      await $api('/admin/traders', { method: 'POST', body: form.value })
    }
    showDialog.value = false
    notify('ذخیره شد', 'success')
    fetchTraders()
  } catch (err) {
    notify(err?.data?.message || 'خطا در ذخیره', 'error')
  }
}

const toggleActive = async trader => {
  try {
    await $api(`/admin/traders/${trader.id}/toggle-active`, { method: 'PATCH' })
    trader.status = trader.status === 'active' ? 'inactive' : 'active'
    notify('وضعیت تغییر کرد', 'success')
  } catch {
    notify('خطا', 'error')
  }
}

const notify = (message, color = 'success') => {
  snackbar.value = { show: true, message, color }
}

const headers = [
  { title: 'نام', key: 'name' },
  { title: 'ایمیل', key: 'email' },
  { title: 'شرکت', key: 'company_name' },
  { title: 'حوزه کاری', key: 'sector' },
  { title: 'وضعیت', key: 'status' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>

<template>
  <div>
    <VRow class="mb-4">
      <VCol cols="12" class="d-flex justify-space-between align-center">
        <h4 class="text-h4">مدیریت تاجران</h4>
        <VBtn prepend-icon="tabler-plus" @click="openCreate">تاجر جدید</VBtn>
      </VCol>
    </VRow>

    <VCard>
      <VDataTable
        :headers="headers"
        :items="traders"
        :loading="loading"
        item-value="id"
      >
        <template #item.status="{ item }">
          <VChip :color="item.status === 'active' ? 'success' : 'error'" size="small">
            {{ item.status === 'active' ? 'فعال' : 'غیرفعال' }}
          </VChip>
        </template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="openEdit(item)">
            <VIcon icon="tabler-edit" />
          </VBtn>
          <VBtn icon size="small" variant="text" :color="item.status === 'active' ? 'error' : 'success'" @click="toggleActive(item)">
            <VIcon :icon="item.status === 'active' ? 'tabler-user-off' : 'tabler-user-check'" />
          </VBtn>
        </template>
      </VDataTable>
    </VCard>

    <!-- Dialog -->
    <VDialog v-model="showDialog" max-width="600">
      <VCard :title="isEditing ? 'ویرایش تاجر' : 'افزودن تاجر'">
        <VCardText>
          <VForm ref="refForm" @submit.prevent="saveTrader">
            <VRow>
              <VCol cols="12" md="6">
                <AppTextField v-model="form.name" label="نام" :rules="[requiredValidator]" />
              </VCol>
              <VCol cols="12" md="6">
                <AppTextField v-model="form.email" label="ایمیل" type="email" :rules="[requiredValidator, emailValidator]" />
              </VCol>
              <VCol cols="12" md="6">
                <AppTextField v-model="form.password" label="رمز عبور" type="password" :rules="isEditing ? [] : [requiredValidator]" :placeholder="isEditing ? '(بدون تغییر)' : ''" />
              </VCol>
              <VCol cols="12" md="6">
                <AppTextField v-model="form.phone" label="تلفن" />
              </VCol>
              <VCol cols="12" md="6">
                <AppTextField v-model="form.company_name" label="نام شرکت" />
              </VCol>
              <VCol cols="12" md="6">
                <AppTextField v-model="form.sector" label="حوزه کاری" />
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn variant="tonal" @click="showDialog = false">لغو</VBtn>
          <VBtn color="primary" @click="saveTrader">ذخیره</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <VSnackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000">
      {{ snackbar.message }}
    </VSnackbar>
  </div>
</template>
