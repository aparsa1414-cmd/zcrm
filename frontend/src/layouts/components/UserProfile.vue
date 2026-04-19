<script setup>
import { PerfectScrollbar } from 'vue3-perfect-scrollbar'
import { useAuthStore } from '@/stores/auth'

const router    = useRouter()
const ability   = useAbility()
const authStore = useAuthStore()
const userData  = useCookie('userData')

const logout = async () => {
  await authStore.logout()
  ability.update([])
  await router.push({ name: 'login' })
}

const roleLabel = computed(() => {
  const r = userData.value?.role
  if (r === 'admin')  return 'مدیر سیستم'
  if (r === 'trader') return 'تاجر'
  return r
})
</script>

<template>
  <VBadge v-if="userData" dot bordered location="bottom right" offset-x="1" offset-y="2" color="success">
    <VAvatar size="38" class="cursor-pointer" color="primary" variant="tonal">
      <VIcon icon="tabler-user" />

      <VMenu activator="parent" width="220" location="bottom end" offset="12px">
        <VList>
          <VListItem>
            <div class="d-flex gap-2 align-center">
              <VListItemAction>
                <VBadge dot location="bottom right" offset-x="3" offset-y="3" color="success" bordered>
                  <VAvatar color="primary" variant="tonal" size="36">
                    <VIcon icon="tabler-user" />
                  </VAvatar>
                </VBadge>
              </VListItemAction>
              <div>
                <h6 class="text-h6 font-weight-medium">{{ userData.name }}</h6>
                <VListItemSubtitle class="text-capitalize text-disabled">{{ roleLabel }}</VListItemSubtitle>
              </div>
            </div>
          </VListItem>

          <VDivider class="my-2" />

          <PerfectScrollbar :options="{ wheelPropagation: false }">
            <div class="px-4 py-2">
              <VBtn block size="small" color="error" append-icon="tabler-logout" @click="logout">
                خروج
              </VBtn>
            </div>
          </PerfectScrollbar>
        </VList>
      </VMenu>
    </VAvatar>
  </VBadge>
</template>
