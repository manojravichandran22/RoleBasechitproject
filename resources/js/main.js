// Fix for "Added non-passive event listener" warning
(function () {
  const originalAddEventListener = EventTarget.prototype.addEventListener
  EventTarget.prototype.addEventListener = function (type, listener, options) {
    let newOptions = options
    if (type === 'wheel' || type === 'touchstart' || type === 'touchmove') {
      if (typeof options === 'boolean') {
        newOptions = { capture: options, passive: true }
      } else if (typeof options === 'object') {
        newOptions = { ...options }
        if (newOptions.passive === undefined) newOptions.passive = true
      } else {
        newOptions = { passive: true }
      }
    }
    return originalAddEventListener.call(this, type, listener, newOptions)
  }
})()

import App from '@/App.vue'
import { registerPlugins } from '@core/utils/plugins'
import { createPinia } from 'pinia'
import { createApp } from 'vue'
// Vuexy styles (this already includes Vuetify styles)
import '@core-scss/template/index.scss'
import '@styles/styles.scss'
const app = createApp(App)
app.use(createPinia())  // ✅ REQUIRED

registerPlugins(app)
app.mount('#app')
