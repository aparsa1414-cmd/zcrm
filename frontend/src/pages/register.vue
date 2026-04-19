<script setup>
definePage({ meta: { layout: 'blank', unauthenticatedOnly: true } })
const router = useRouter()
onMounted(() => router.replace({ name: 'login' }))
</script>
<template><div /></template>
