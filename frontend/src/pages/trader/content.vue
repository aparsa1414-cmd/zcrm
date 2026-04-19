<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'read', subject: 'Trader' } })

const contents = ref([])
const loading = ref(true)
const selected = ref(null)
const showDialog = ref(false)
const tab = ref('fa')

const fetch = async () => {
  loading.value = true
  try { const res = await $api('/trader/services/content'); contents.value = res.data }
  finally { loading.value = false }
}
onMounted(fetch)

const viewContent = async item => {
  const res = await $api(`/trader/services/content/${item.id}`)
  selected.value = res.data
  tab.value = 'fa'
  showDialog.value = true
}

const headers = [
  { title: 'عنوان', key: 'title' },
  { title: 'نوع درخواست', key: 'service_type' },
  { title: 'تاریخ', key: 'created_at' },
  { title: 'عملیات', key: 'actions', sortable: false },
]
const langs = ['fa', 'en', 'ar', 'ru', 'zh']
</script>

<template>
  <div>
    <VRow class="mb-4"><VCol cols="12"><h4 class="text-h4">محتوای تحویل گرفته</h4></VCol></VRow>
    <VCard>
      <VDataTable :headers="headers" :items="contents" :loading="loading" item-value="id">
        <template #item.title="{ item }">{{ item.title?.fa || item.title?.en || '-' }}</template>
        <template #item.service_type="{ item }">{{ item.service_request?.service_type || '-' }}</template>
        <template #item.created_at="{ item }">{{ new Date(item.created_at).toLocaleDateString('fa-IR') }}</template>
        <template #item.actions="{ item }">
          <VBtn icon size="small" variant="text" @click="viewContent(item)"><VIcon icon="tabler-eye" /></VBtn>
        </template>
      </VDataTable>
    </VCard>

    <VDialog v-model="showDialog" max-width="700">
      <VCard v-if="selected" title="محتوای تحویلی">
        <VCardText>
          <VTabs v-model="tab">
            <VTab v-for="lang in langs.filter(l => selected.content?.[l])" :key="lang" :value="lang">{{ lang.toUpperCase() }}</VTab>
          </VTabs>
          <VWindow v-model="tab" class="mt-4">
            <VWindowItem v-for="lang in langs" :key="lang" :value="lang">
              <h6 class="text-h6 mb-2">{{ selected.title?.[lang] }}</h6>
              <p class="text-body-1 whitespace-pre-wrap">{{ selected.content?.[lang] }}</p>
              <div v-if="selected.seo_keywords?.[lang]?.length" class="mt-3">
                <strong>کلمات کلیدی:</strong>
                <VChip v-for="kw in selected.seo_keywords[lang]" :key="kw" size="small" class="ma-1">{{ kw }}</VChip>
              </div>
            </VWindowItem>
          </VWindow>
        </VCardText>
        <VCardActions class="justify-end"><VBtn @click="showDialog = false">بستن</VBtn></VCardActions>
      </VCard>
    </VDialog>
  </div>
</template>
