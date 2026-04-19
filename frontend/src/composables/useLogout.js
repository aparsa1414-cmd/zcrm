import { useAuthStore } from '@/stores/auth'

export function useLogout() {
  const authStore = useAuthStore()
  const router    = useRouter()
  const ability   = useAbility()

  const logout = async () => {
    await authStore.logout()
    ability.update([])
    router.push({ name: 'login' })
  }

  return { logout }
}
