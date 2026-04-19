import { defineStore } from 'pinia'
import { $api } from '@/utils/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user:  useCookie('userData').value  || null,
    token: useCookie('accessToken').value || null,
  }),
  getters: {
    isAdmin:  s => s.user?.role === 'admin',
    isTrader: s => s.user?.role === 'trader',
  },
  actions: {
    async login(email, password) {
      const res = await $api('/login', { method: 'POST', body: { email, password } })
      const { token, user } = res.data
      this.token = token
      this.user  = user
      useCookie('accessToken').value      = token
      useCookie('userData').value         = user
      useCookie('userAbilityRules').value = user.role === 'admin'
        ? [{ action: 'manage', subject: 'all' }]
        : [{ action: 'read',   subject: 'Trader' }]
    },

    async logout() {
      try { await $api('/logout', { method: 'POST' }) } catch (_) { /* ignore */ }
      this.token = null
      this.user  = null
      useCookie('accessToken').value      = null
      useCookie('userData').value         = null
      useCookie('userAbilityRules').value = null
    },
  },
})
