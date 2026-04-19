<script setup>
definePage({ meta: { layout: 'blank', public: true } })
const router = useRouter()
const userData = useCookie('userData')
const role = userData.value?.role

const goHome = () => {
  if (role === 'admin') router.push({ name: 'admin-dashboard' })
  else if (role === 'trader') router.push({ name: 'trader-dashboard' })
  else router.push({ name: 'login' })
}
</script>
<template>
  <div class="misc-wrapper">
    <div class="text-center">
      <h2 class="mb-2 text-h2">دسترسی مجاز نیست 🔐</h2>
      <p class="mb-6 text-base">شما مجوز دسترسی به این صفحه را ندارید.</p>
      <VBtn color="primary" @click="goHome">بازگشت به خانه</VBtn>
    </div>
  </div>
</template>
<style lang="scss">
@use "@core/scss/template/pages/misc";
</style>
