<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'read', subject: 'Trader' } })

const products = ref([])
const loading = ref(true)
const showDialog = ref(false)
const isEditing = ref(false)
const refForm = ref()
const categories = ref([])
const snackbar = ref({ show: false, message: '', color: 'success' })

const defaultForm = () => ({
  title_fa: '', title_en: '', title_ar: '',
  description_fa: '', description_en: '',
  base_price: '', moq: 1, unit: 'عدد',
  category_id: null,
})
const form = ref(defaultForm())
const mediaFiles = ref([])

const units = ['عدد', 'کیلوگرم', 'تن', 'کانتینر', 'متر', 'لیتر']

const fetchAll = async () => {
  loading.value = true
  try {
    const [prod, cat] = await Promise.all([$api('/trader/products'), $api('/public/categories')])
    products.value = prod.data
    categories.value = cat.data
  } finally { loading.value = false }
}
onMounted(fetchAll)

const openCreate = () => { isEditing.value = false; form.value = defaultForm(); mediaFiles.value = []; showDialog.value = true }
const openEdit = p => {
  isEditing.value = true
  form.value = {
    id: p.id,
    title_fa: p.title?.fa || '', title_en: p.title?.en || '', title_ar: p.title?.ar || '',
    description_fa: p.description?.fa || '', description_en: p.description?.en || '',
    base_price: p.base_price, moq: p.moq, unit: p.unit, category_id: p.category_id,
  }
  showDialog.value = true
}

const save = async () => {
  const { valid } = await refForm.value.validate()
  if (!valid) return
  try {
    if (isEditing.value) {
      const body = {
        title: { fa: form.value.title_fa, en: form.value.title_en, ar: form.value.title_ar },
        description: { fa: form.value.description_fa, en: form.value.description_en },
        base_price: form.value.base_price,
        moq: form.value.moq,
        unit: form.value.unit,
        category_id: form.value.category_id,
      }
      await $api(`/trader/products/${form.value.id}`, { method: 'PUT', body })
    } else {
      const fd = new FormData()
      fd.append('title[fa]', form.value.title_fa)
      fd.append('title[en]', form.value.title_en)
      fd.append('title[ar]', form.value.title_ar)
      fd.append('description[fa]', form.value.description_fa)
      fd.append('description[en]', form.value.description_en)
      fd.append('base_price', form.value.base_price)
      fd.append('moq', form.value.moq)
      fd.append('unit', form.value.unit)
      if (form.value.category_id) fd.append('category_id', form.value.category_id)
      mediaFiles.value.forEach(f => fd.append('media[]', f))
      await $api('/trader/products', { method: 'POST', body: fd })
    }
    showDialog.value = false; notify('ذخیره شد'); fetchAll()
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const deleteProduct = async p => {
  if (!confirm('آیا مطمئنید؟')) return
  await $api(`/trader/products/${p.id}`, { method: 'DELETE' })
  notify('حذف شد', 'warning'); fetchAll()
}

const getTitle = p => p.title?.fa || p.title?.en || '-'
const notify = (msg, color = 'success') => { snackbar.value = { show: true, message: msg, color } }
const statusColors = { pending: 'warning', approved: 'success', rejected: 'error' }
const statusLabels = { pending: 'در انتظار بررسی', approved: 'تأیید شده', rejected: 'رد شده' }

const headers = [
  { title: 'محصول', key: 'title' },
  { title: 'قیمت پایه', key: 'base_price' },
  { title: 'حداقل سفارش', key: 'moq' },
  { title: 'واحد', key: 'unit' },
  { title: 'وضعیت', key: 'status' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
</script>
<template>
  <div>
    <VRow class="mb-4">
      <VCol cols="12" class="d-flex justify-space-between align-center">
        <h4 class="text-h4">محصولات من</h4>
        <VBtn prepend-icon="tabler-plus" @click="openCreate">محصول جدید</VBtn>
      </VCol>
    </VRow>
    <VCard>
      <VDataTable :headers="headers" :items="products" :loading="loading" item-value="id">
        <template #item.title="{ item }">{{ getTitle(item) }}</template>
        <template #item.base_price="{ item }">{{ item.base_price?.toLocaleString() }}</template>
        <template #item.status="{ item }">
          <VChip :color="statusColors[item.status]" size="small">{{ statusLabels[item.status] || item.status }}</VChip>
        </template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="openEdit(item)"><VIcon icon="tabler-edit" /></VBtn>
          <VBtn icon size="small" variant="text" color="error" @click="deleteProduct(item)"><VIcon icon="tabler-trash" /></VBtn>
        </template>
      </VDataTable>
    </VCard>

    <VDialog v-model="showDialog" max-width="720">
      <VCard :title="isEditing ? 'ویرایش محصول' : 'محصول جدید'">
        <VCardText>
          <VForm ref="refForm">
            <VRow>
              <VCol cols="12"><p class="text-subtitle-2 mb-2">عنوان چندزبانه</p></VCol>
              <VCol cols="12" md="4"><AppTextField v-model="form.title_fa" label="عنوان فارسی" :rules="[requiredValidator]" /></VCol>
              <VCol cols="12" md="4"><AppTextField v-model="form.title_en" label="عنوان انگلیسی" /></VCol>
              <VCol cols="12" md="4"><AppTextField v-model="form.title_ar" label="عنوان عربی" /></VCol>
              <VCol cols="12" md="6"><VTextarea v-model="form.description_fa" label="توضیحات فارسی" rows="3" /></VCol>
              <VCol cols="12" md="6"><VTextarea v-model="form.description_en" label="توضیحات انگلیسی" rows="3" /></VCol>
              <VCol cols="12" md="4"><AppTextField v-model.number="form.base_price" label="قیمت پایه (تومان)" type="number" :rules="[requiredValidator]" /></VCol>
              <VCol cols="12" md="4"><AppTextField v-model.number="form.moq" label="حداقل سفارش (MOQ)" type="number" :rules="[requiredValidator]" /></VCol>
              <VCol cols="12" md="4">
                <VSelect v-model="form.unit" :items="units" label="واحد" :rules="[requiredValidator]" />
              </VCol>
              <VCol cols="12" md="6">
                <VSelect v-model="form.category_id" :items="categories" item-title="name" item-value="id" label="دسته‌بندی" clearable />
              </VCol>
              <VCol cols="12" md="6">
                <VFileInput v-model="mediaFiles" label="تصاویر محصول" multiple accept="image/*" prepend-icon="tabler-photo" />
              </VCol>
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
