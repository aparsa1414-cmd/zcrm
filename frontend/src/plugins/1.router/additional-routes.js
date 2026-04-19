export const redirects = [
  {
    path: '/',
    name: 'index',
    redirect: to => {
      const role = useCookie('userData').value?.role
      if (role === 'admin')  return { name: 'admin-dashboard' }
      if (role === 'trader') return { name: 'trader-dashboard' }
      return { name: 'login', query: to.query }
    },
  },
]

export const routes = [
  { path: '/admin/dashboard',     name: 'admin-dashboard',     component: () => import('@/pages/admin/dashboard.vue'),     meta: { action: 'manage', subject: 'all' } },
  { path: '/admin/traders',       name: 'admin-traders',       component: () => import('@/pages/admin/traders.vue'),       meta: { action: 'manage', subject: 'all' } },
  { path: '/admin/products',      name: 'admin-products',      component: () => import('@/pages/admin/products.vue'),      meta: { action: 'manage', subject: 'all' } },
  { path: '/admin/segments',      name: 'admin-segments',      component: () => import('@/pages/admin/segments.vue'),      meta: { action: 'manage', subject: 'all' } },
  { path: '/admin/orders',        name: 'admin-orders',        component: () => import('@/pages/admin/orders.vue'),        meta: { action: 'manage', subject: 'all' } },
  { path: '/admin/services',      name: 'admin-services',      component: () => import('@/pages/admin/services.vue'),      meta: { action: 'manage', subject: 'all' } },
  { path: '/admin/announcements', name: 'admin-announcements', component: () => import('@/pages/admin/announcements.vue'), meta: { action: 'manage', subject: 'all' } },
  { path: '/admin/articles',      name: 'admin-articles',      component: () => import('@/pages/admin/articles.vue'),      meta: { action: 'manage', subject: 'all' } },

  { path: '/trader/dashboard', name: 'trader-dashboard', component: () => import('@/pages/trader/dashboard.vue'), meta: { action: 'read', subject: 'Trader' } },
  { path: '/trader/catalog',   name: 'trader-catalog',   component: () => import('@/pages/trader/catalog.vue'),  meta: { action: 'read', subject: 'Trader' } },
  { path: '/trader/products',  name: 'trader-products',  component: () => import('@/pages/trader/products.vue'), meta: { action: 'read', subject: 'Trader' } },
  { path: '/trader/orders',    name: 'trader-orders',    component: () => import('@/pages/trader/orders.vue'),   meta: { action: 'read', subject: 'Trader' } },
  { path: '/trader/chat',      name: 'trader-chat',      component: () => import('@/pages/trader/chat.vue'),     meta: { action: 'read', subject: 'Trader' } },
  { path: '/trader/services',  name: 'trader-services',  component: () => import('@/pages/trader/services.vue'), meta: { action: 'read', subject: 'Trader' } },
]
