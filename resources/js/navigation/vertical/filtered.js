import { useAuthStore } from '@/stores/auth'
import rawNav from './index'

export default function getFilteredVerticalNav() {
  const auth = useAuthStore()

  // Wait until auth is ready
  if (!auth.loaded) return []

  return rawNav.filter(item => {
    // Filter children
    if (item.children) {
      item.children = item.children.filter(
        child => !child.permission || auth.can(child.permission)
      )
    }

    // Filter parent
    if (item.permission && !auth.can(item.permission)) return false

    // Remove empty parents
    if (item.children && item.children.length === 0) return false

    return true
  })
}
