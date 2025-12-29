<script setup>
import { onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

// ID from URL → /role-master/edit/5
const roleId = route.params.id

// Form state
const form = ref({
  name: '',
  role: '',
  short_name: '',
  status: 1,
})

const isLoading = ref(false)
const errorMessage = ref('')

// Fetch role data
const fetchRole = async () => {
  try {
    const response = await fetch(`/roles/show/${roleId}`)
    if (!response.ok) {
      errorMessage.value = 'Failed to load role'
      return
    }

    const data = await response.json()
    form.value = {
      name: data.name,
      role: String(data.role),
      short_name: data.short_name,
      status: data.status,
    }
  } catch (err) {
    console.error(err)
    errorMessage.value = 'Something went wrong'
  }
}

// Update role
const updateRole = async () => {
  try {
    isLoading.value = true
    errorMessage.value = ''

    const csrfToken = document
      .querySelector('meta[name="csrf-token"]')
      ?.getAttribute('content')

    const response = await fetch(`/roles/update/${roleId}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      body: JSON.stringify({
        name: form.value.name,
        role: form.value.role,
        short_name: form.value.short_name,
        status: form.value.status ? 1 : 0,
      }),
    })


    if (!response.ok) {
      const err = await response.json()
      if (response.status === 422 && err.errors) {
        // Collect all error messages into a single string
        errorMessage.value = Object.values(err.errors).flat().join(", ")
      } else {
        errorMessage.value = err.message || 'Update failed'
      }
      return
    }

    alert('Role updated successfully')
    router.push('/role-master')   // ✅ BACK TO TABLE
  } catch (err) {
    console.error(err)
    errorMessage.value = 'Unexpected error occurred'
  } finally {
    isLoading.value = false
  }
}

const handleShortNameKeypress = (event) => {
  if (!/[A-Za-z]/.test(event.key)) {
    event.preventDefault()
  }
}

const cancel = () => {
  router.push('/role-master')
}

onMounted(fetchRole)
</script>

<template>
  <h1 class="mb-6">Edit Role</h1>

  <VRow>
    <VCol cols="12" md="8">
      <VCard>
        <VCardTitle>Edit Role</VCardTitle>

        <VCardText>
          <VAlert v-if="errorMessage" type="error" class="mb-4" closable @click="errorMessage = ''">
            {{ errorMessage }}
          </VAlert>

          <VForm @submit.prevent="updateRole">
            <VRow>
              <VCol cols="12">
                <VTextField label="Role Name" v-model="form.name" placeholder="Enter role name (letters only)" required
                  variant="outlined" @input="form.name = form.name.replace(/[^\p{L}\s]/gu, '')" />
              </VCol>

              <VCol cols="12">
                <VTextField label="Role" v-model="form.role" placeholder="Enter role (numbers only)" required
                  variant="outlined" @input="form.role = form.role.replace(/[^\d]/g, '')" />
              </VCol>

              <VCol cols="12">
                <VTextField label="Short Name" v-model="form.short_name"
                  placeholder="Enter short name (8 chars, caps only)" required maxlength="8" variant="outlined"
                  @input="form.short_name = form.short_name.toUpperCase().replace(/[^A-Z]/g, '').slice(0, 8)"
                  @keypress="handleShortNameKeypress" />
              </VCol>

              <VCol cols="12">
                <VSwitch label="Active Status" v-model="form.status" :true-value="1" :false-value="0" color="success" />
              </VCol>
            </VRow>

            <div class="mt-6 d-flex gap-2">
              <VBtn color="primary" type="submit" :loading="isLoading" :disabled="isLoading">
                Update Role
              </VBtn>

              <VBtn color="secondary" variant="tonal" @click="cancel">
                Cancel
              </VBtn>
            </div>
          </VForm>
        </VCardText>
      </VCard>
    </VCol>
  </VRow>
</template>
