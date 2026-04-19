<script setup>
import { $api } from '@/utils/api'
definePage({ meta: { action: 'read', subject: 'Trader' } })

const conversations = ref([])
const messages = ref([])
const selectedConv = ref(null)
const newMessage = ref('')
const loading = ref(true)
const sending = ref(false)
const messagesContainer = ref(null)
const snackbar = ref({ show: false, message: '', color: 'success' })

const userData = useCookie('userData')

const fetchConversations = async () => {
  loading.value = true
  try {
    const res = await $api('/trader/conversations')
    conversations.value = res.data
  } finally { loading.value = false }
}

onMounted(fetchConversations)

const selectConv = async conv => {
  selectedConv.value = conv
  try {
    const res = await $api(`/trader/conversations/${conv.id}/messages`)
    messages.value = res.data
    await $api(`/trader/conversations/${conv.id}/read`, { method: 'PATCH' })
    await nextTick(scrollToBottom)
  } catch (e) { notify('خطا در بارگذاری پیام‌ها', 'error') }
}

const sendMessage = async () => {
  if (!newMessage.value.trim() || !selectedConv.value) return
  sending.value = true
  try {
    const res = await $api(`/trader/conversations/${selectedConv.value.id}/messages`, {
      method: 'POST',
      body: { body: newMessage.value },
    })
    messages.value.push(res.data)
    newMessage.value = ''
    await nextTick(scrollToBottom)
  } catch { notify('خطا در ارسال', 'error') }
  finally { sending.value = false }
}

const startNewConv = async () => {
  try {
    const res = await $api('/trader/conversations', { method: 'POST', body: { type: 'general' } })
    conversations.value.unshift(res.data)
    await selectConv(res.data)
  } catch (e) { notify(e?.data?.message || 'خطا', 'error') }
}

const scrollToBottom = () => {
  if (messagesContainer.value)
    messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
}

const isMyMessage = msg => msg.sender_id === userData.value?.id
const notify = (msg, color = 'success') => { snackbar.value = { show: true, message: msg, color } }

const convTitle = conv => {
  if (conv.product) return conv.product?.title?.fa || conv.product?.title?.en || 'محصول'
  if (conv.order) return `سفارش #${conv.order_id}`
  return 'گفتگوی عمومی'
}
</script>
<template>
  <div>
    <VRow class="mb-4">
      <VCol cols="12" class="d-flex justify-space-between align-center">
        <h4 class="text-h4">پیام‌ها</h4>
        <VBtn prepend-icon="tabler-plus" size="small" @click="startNewConv">گفتگوی جدید</VBtn>
      </VCol>
    </VRow>

    <VCard style="height: calc(100vh - 200px); min-height: 500px;">
      <VRow no-gutters style="height: 100%;">
        <!-- Conversations list -->
        <VCol cols="12" md="4" style="border-inline-end: 1px solid rgba(var(--v-border-color), var(--v-border-opacity));">
          <div v-if="loading" class="pa-4"><VSkeletonLoader v-for="i in 4" :key="i" type="list-item-avatar" class="mb-2" /></div>
          <VList v-else select-strategy="single-independent" density="compact" style="height:100%; overflow-y:auto;">
            <VListItem
              v-for="conv in conversations"
              :key="conv.id"
              :active="selectedConv?.id === conv.id"
              color="primary"
              rounded="lg"
              class="ma-1"
              @click="selectConv(conv)"
            >
              <template #prepend>
                <VAvatar color="primary" variant="tonal" size="36">
                  <VIcon icon="tabler-message" size="18" />
                </VAvatar>
              </template>
              <VListItemTitle>{{ convTitle(conv) }}</VListItemTitle>
              <VListItemSubtitle class="text-xs">{{ new Date(conv.updated_at).toLocaleDateString('fa-IR') }}</VListItemSubtitle>
            </VListItem>
            <VListItem v-if="!conversations.length">
              <VListItemTitle class="text-medium-emphasis text-sm">گفتگویی وجود ندارد</VListItemTitle>
            </VListItem>
          </VList>
        </VCol>

        <!-- Messages area -->
        <VCol cols="12" md="8" class="d-flex flex-column" style="height:100%;">
          <div v-if="!selectedConv" class="d-flex align-center justify-center h-100 text-medium-emphasis">
            یک گفتگو را انتخاب کنید
          </div>
          <template v-else>
            <div class="pa-3" style="border-block-end: 1px solid rgba(var(--v-border-color), var(--v-border-opacity));">
              <strong>{{ convTitle(selectedConv) }}</strong>
            </div>
            <div ref="messagesContainer" class="flex-grow-1 pa-4" style="overflow-y:auto;">
              <div
                v-for="msg in messages"
                :key="msg.id"
                class="mb-3 d-flex"
                :class="isMyMessage(msg) ? 'justify-end' : 'justify-start'"
              >
                <VCard
                  :color="isMyMessage(msg) ? 'primary' : 'surface'"
                  :variant="isMyMessage(msg) ? 'elevated' : 'outlined'"
                  max-width="75%"
                  class="pa-2 px-3"
                  rounded="lg"
                >
                  <p class="mb-0 text-sm">{{ msg.body }}</p>
                  <p class="mb-0 text-xs mt-1 text-medium-emphasis">{{ new Date(msg.created_at).toLocaleTimeString('fa-IR') }}</p>
                </VCard>
              </div>
              <div v-if="!messages.length" class="text-center text-medium-emphasis pa-4">
                هنوز پیامی ارسال نشده
              </div>
            </div>
            <div class="pa-3 d-flex gap-3 align-center" style="border-block-start: 1px solid rgba(var(--v-border-color), var(--v-border-opacity));">
              <AppTextField
                v-model="newMessage"
                placeholder="پیام خود را بنویسید..."
                hide-details
                class="flex-grow-1"
                @keyup.enter="sendMessage"
              />
              <VBtn icon color="primary" :loading="sending" @click="sendMessage">
                <VIcon icon="tabler-send" />
              </VBtn>
            </div>
          </template>
        </VCol>
      </VRow>
    </VCard>
    <VSnackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000">{{ snackbar.message }}</VSnackbar>
  </div>
</template>
