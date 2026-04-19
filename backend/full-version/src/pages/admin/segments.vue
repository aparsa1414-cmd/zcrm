<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'manage', subject: 'all' } })

const segments   = ref([])
const loading    = ref(true)
const showDialog = ref(false)
const showMembersDialog = ref(false)
const isEditing  = ref(false)
const refForm    = ref()
const selectedSegment   = ref(null)
const allTraders        = ref([])
const selectedTraderIds = ref([])
const snackbar   = ref({ show: false, message: '', color: 'success' })
const form = ref({ name: '', description: '' })

const fetchAll = async () => {
  loading.value = true
  const [sg, tr] = await Promise.all([$api('/admin/segments'), $api('/admin/traders')])
  segments.value  = sg.data
  allTraders.value = tr.data
  loading.value = false
}
onMounted(fetchAll)

const openCreate = () => { isEditing.value = false; form.value = { name: '', description: '' }; showDialog.value = true }
const openEdit   = s  => { isEditing.value = true;  form.value = { ...s };                     showDialog.value = true }

const save = async () => {
  const { valid } = await refForm.value.validate()
  if (!valid) return
  try {
    if (isEditing.value) await $api(`/admin/segments/${form.value.id}`, { method: 'PUT',  body: form.value })
    else                  await $api('/admin/segments',                  { method: 'POST', body: form.value })
    showDialog.value = false; notify('ذخیره شد'); fetchAll()
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const deleteSegment = async s => {
  if (!confirm('آیا مطمئنید؟')) return
  await $api(`/admin/segments/${s.id}`, { method: 'DELETE' })
  notify('حذف شد', 'warning'); fetchAll()
}

const openMembers = async s => {
  selectedSegment.value   = s
  const res = await $api(`/admin/segments/${s.id}`)
  selectedTraderIds.value = (res.data.traders || []).map(t => t.id)
  showMembersDialog.value = true
}

// backend: PUT /admin/segments/{id}/traders/sync  body: { trader_ids: [] }
const saveMembers = async () => {
  await $api(`/admin/segments/${selectedSegment.value.id}/traders/sync`, {
    method: 'PUT',
    body: { trader_ids: selectedTraderIds.value },
  })
  showMembersDialog.value = false; notify('اعضا بروز شد'); fetchAll()
}

const notify = (message, color = 'success') => { snackbar.value = { show: true, message, color } }

const headers = [
  { title: 'نام گروه', key: 'name' },
  { title: 'توضیحات', key: 'description' },
  { title: 'تعداد اعضا', key: 'traders_count' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>
<template>
  <div>
    <VRow class="mb-4">
      <VCol cols="12" class="d-flex justify-space-between align-center">
        <h4 class="text-h4">گروه‌بندی تاجران</h4>
        <VBtn prepend-icon="tabler-plus" @click="openCreate">گروه جدید</VBtn>
      </VCol>
    </VRow>
    <VCard>
      <VDataTable :headers="headers" :items="segments" :loading="loading" item-value="id">
        <template #item.traders_count="{ item }">{{ item.traders_count ?? (item.traders?.length ?? 0) }}</template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="openMembers(item)">
            <VIcon icon="tabler-users" /><VTooltip activator="parent">مدیریت اعضا</VTooltip>
          </VBtn>
          <VBtn icon size="small" variant="text" @click="openEdit(item)"><VIcon icon="tabler-edit" /></VBtn>
          <VBtn icon size="small" variant="text" color="error" @click="deleteSegment(item)"><VIcon icon="tabler-trash" /></VBtn>
        </template>
      </VDataTable>
    </VCard>

    <VDialog v-model="showDialog" max-width="480">
      <VCard :title="isEditing ? 'ویرایش گروه' : 'گروه جدید'">
        <VCardText>
          <VForm ref="refForm">
            <VRow>
              <VCol cols="12"><AppTextField v-model="form.name" label="نام گروه" :rules="[requiredValidator]" /></VCol>
              <VCol cols="12"><AppTextField v-model="form.description" label="توضیحات" /></VCol>
            </VRow>
          </VForm>
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn variant="tonal" @click="showDialog = false">لغو</VBtn>
          <VBtn color="primary" @click="save">ذخیره</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>

    <VDialog v-model="showMembersDialog" max-width="500">
      <VCard :title="`اعضای گروه: ${selectedSegment?.name}`">
        <VCardText>
          <VAutocomplete v-model="selectedTraderIds" :items="allTraders" item-title="name" item-value="id" label="انتخاب تاجران" multiple chips closable-chips />
        </VCardText>
        <VCardActions class="justify-end">
          <VBtn variant="tonal" @click="showMembersDialog = false">لغو</VBtn>
          <VBtn color="primary" @click="saveMembers">ذخیره</VBtn>
        </VCardActions>
      </VCard>
    </VDialog>
    <VSnackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000">{{ snackbar.message }}</VSnackbar>
  </div>
</template>
