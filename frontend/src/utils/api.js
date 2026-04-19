import { ofetch } from 'ofetch'

export const $api = ofetch.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
  async onRequest({ options }) {
    const accessToken = useCookie('accessToken').value
    if (accessToken)
      options.headers.append('Authorization', `Bearer ${accessToken}`)

    const lang = useCookie('language').value || 'fa'
    options.headers.append('Accept-Language', lang)
    options.headers.append('Accept', 'application/json')
  },
})
