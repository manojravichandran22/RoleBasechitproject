<script setup>
import { onMounted, ref } from "vue";

const roles = ref([]);

// Fetch roles
const fetchRoles = async () => {
  try {
    const response = await fetch("/roles");
    // if (!response.ok) {
    //   console.error(`HTTP Error: ${response.status}`);
    //   return;
    // }
    const data = await response.json();
    roles.value = data.roles;
  } catch (error) {
    console.error("Error fetching roles:", error);
  }
};

// Delete role
const deleteRole = async (id) => {
  if (!confirm("Are you sure you want to delete this role?")) return;

  try {
    const response = await fetch(`/roles/delete/${id}`, {
      method: "DELETE",
      headers: {
        "X-CSRF-TOKEN": document
          .querySelector('meta[name="csrf-token"]')
          .getAttribute("content"),
      },
    });

    const result = await response.json();

    if (!response.ok) {
      alert(result.message || "Delete failed");
      return;
    }

    alert(result.message);
    fetchRoles(); // refresh table
  } catch (error) {
    console.error("Error deleting role:", error);
  }
};

onMounted(() => {
  fetchRoles();
});

// Table headers
const headers = [
  { title: "Name", key: "name" },
  { title: "Role", key: "role" },
  { title: "Short Name", key: "short_name" },
  { title: "Status", key: "status" },
  { title: "Date", key: "created_at" },
  { title: "Actions", key: "actions", sortable: false },
];

//show role details
const selectedRole = ref(null);
const viewDialog = ref(false);

const showDetails = async (id) => {
  try {
    const response = await fetch(`/roles/show/${id}`);
    if (!response.ok) {
      alert("Failed to fetch role details");
      return;
    }

    selectedRole.value = await response.json();
    viewDialog.value = true;
  } catch (error) {
    console.error("View error:", error);
  }
};

// Format date
// function formatDate(dateStr) {
//   if (!dateStr) return "";
//   const d = new Date(dateStr);
//   if (isNaN(d)) return dateStr;
//   return d.toLocaleDateString();
// }
</script>

<template>
  <h1 class="mb-6">Role Master</h1>

  <VRow>
    <VCol cols="12">
      <VCard title="Role List">
        <VCardText>
          <!-- Add Role Button -->
          <div class="mb-4">
            <VBtn color="success" to="/role-master/create"> Add Role </VBtn>
          </div>

          <VDataTable :headers="headers" :items="roles" item-key="id">
            <!-- Status -->
            <template #item.status="{ value }">
              <VChip :color="value === 1 ? 'success' : 'error'">
                {{ value === 1 ? "Active" : "Inactive" }}
              </VChip>
            </template>

            <!-- Created date -->
            <template #item.created_at="{ value }">
              {{ formatDate(value) }}
            </template>

            <!-- Actions -->
            <template #item.actions="{ item }">
              <VBtn
                size="small"
                color="info"
                variant="tonal"
                @click="showDetails(item.id)"
              >
                View
              </VBtn>
              <VBtn
                size="small"
                color="primary"
                variant="tonal"
                class="ml-2"
                :to="`/role-master/edit/${item.id}`"
              >
                Edit
              </VBtn>

              <VBtn
                color="error"
                size="small"
                variant="tonal"
                class="ml-2"
                @click="deleteRole(item.id)"
              >
                Delete
              </VBtn>
            </template>
          </VDataTable>
        </VCardText>
      </VCard>
    </VCol>
  </VRow>
  <!-- View Role Dialog -->
  <VDialog v-model="viewDialog" max-width="500">
    <VCard>
      <VCardTitle class="text-h6"> Role Details </VCardTitle>

      <VCardText v-if="selectedRole">
        <VList density="compact">
          <VListItem>
            <strong>Name:</strong> {{ selectedRole.name }}
          </VListItem>

          <VListItem>
            <strong>Role:</strong> {{ selectedRole.role }}
          </VListItem>

          <VListItem>
            <strong>Short Name:</strong> {{ selectedRole.short_name }}
          </VListItem>

          <VListItem>
            <strong>Status:</strong>
            <VChip
              size="small"
              :color="selectedRole.status === 1 ? 'success' : 'error'"
            >
              {{ selectedRole.status === 1 ? "Active" : "Inactive" }}
            </VChip>
          </VListItem>
        </VList>
      </VCardText>

      <VCardActions>
        <VSpacer />
        <VBtn color="primary" @click="viewDialog = false"> Close </VBtn>
      </VCardActions>
    </VCard>
  </VDialog>
</template>
