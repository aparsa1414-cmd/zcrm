import adminNav  from './zcrm-admin'
import traderNav from './zcrm-trader'

export default useCookie('userData').value?.role === 'admin' ? adminNav : traderNav
