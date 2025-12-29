import rawNav from '@/navigation/vertical'
import { useAuthStore } from '@/stores/auth'
import { computed } from 'vue'

export function useVerticalNav() {
  const auth = useAuthStore()

  return computed(() => {
    if (!auth.loaded) return []

    return rawNav.filter(item => {
      if (item.children) {
        item.children = item.children.filter(
          child => !child.permission || auth.can(child.permission)
        )
      }

      if (item.permission && !auth.can(item.permission)) return false
      if (item.children && item.children.length === 0) return false

      return true
    })
  })
}
