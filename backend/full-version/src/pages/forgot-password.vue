<script setup>
import { VNodeRenderer } from '@layouts/components/VNodeRenderer'
import { themeConfig } from '@themeConfig'
definePage({ meta: { layout: 'blank', unauthenticatedOnly: true } })
const router = useRouter()
</script>
<template>
  <VRow no-gutters class="auth-wrapper bg-surface">
    <VCol cols="12" class="d-flex align-center justify-center">
      <VCard flat :max-width="460" class="mt-12 pa-4">
        <VCardText class="text-center">
          <VNodeRenderer :nodes="themeConfig.app.logo" class="mb-4" />
          <h4 class="text-h4 mb-2">فراموشی رمز عبور</h4>
          <p class="mb-6 text-medium-emphasis">
            برای بازیابی رمز عبور با ادمین سیستم تماس بگیرید.
          </p>
          <VBtn variant="tonal" @click="router.replace({ name: 'login' })">
            بازگشت به صفحه ورود
          </VBtn>
        </VCardText>
      </VCard>
    </VCol>
  </VRow>
</template>
<style lang="scss">
@use "@core/scss/template/pages/page-auth";
</style>
