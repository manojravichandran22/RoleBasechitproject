export default [
  {
    title: 'Dashboard',
    to: 'dashboard',
    icon: { icon: 'tabler-smart-home' },
  },
  {
    title: 'Employee',
    to: { name: 'employee' },
    icon: { icon: 'tabler-user' },
    permission: 'employee.index',
  },
  {
    title: 'Settingsss',
    icon: { icon: 'tabler-settings' },
    permission: 'role.index',
    children: [
      {
        title: 'Role Master',
        to: { name: 'role-master' },
        icon: { icon: 'tabler-user-cog' },
        permission: 'role.index',
      },
    ],
  },
]
