import { canNavigate } from '@layouts/plugins/casl'

export const setupGuards = router => {
  router.beforeEach(to => {
    if (to.meta.public) return

    const isLoggedIn = !!(useCookie('userData').value && useCookie('accessToken').value)

    if (to.meta.unauthenticatedOnly) {
      return isLoggedIn ? '/' : undefined
    }

    if (!isLoggedIn) {
      return { name: 'login', query: { to: to.fullPath !== '/' ? to.path : undefined } }
    }

    if (!canNavigate(to) && to.matched.length) {
      return { name: 'not-authorized' }
    }
  })
}
