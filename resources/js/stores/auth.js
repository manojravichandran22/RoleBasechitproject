import axios from 'axios'
import { defineStore } from 'pinia'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    permissions: [],
    loaded: false,
  }),

  getters: {
    // ✅ role = 1 is Admin
    isSuperAdmin: state => Number(state.user?.role) === 1,
  },

  actions: {
    async fetchUser() {
      const res = await axios.get('/me')
      this.user = res.data
      this.permissions = res.data.permissions || []
      this.loaded = true
    },

    can(permission) {
      if (!this.loaded) return false
      return this.isSuperAdmin || this.permissions.includes(permission)
    },
  },
})
