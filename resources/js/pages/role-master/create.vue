<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();

// Form state
const form = ref({
    name: "",
    role: "",
    short_name: "",
    status: 1,
});

const isLoading = ref(false);
const errorMessage = ref("");

// Submit form
const submitForm = async () => {
    try {
        isLoading.value = true;
        errorMessage.value = "";

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content");

        const response = await fetch("/roles/create", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify({
                name: form.value.name,
                role: form.value.role,
                short_name: form.value.short_name,
                status: form.value.status ? 1 : 0,
            }),
        });

        if (response.ok) {
            alert("Role created successfully!");
            router.push("/role-master");
        } else {
            const error = await response.json();
            if (response.status === 422 && error.errors) {
                // Collect all error messages into a single string
                errorMessage.value = Object.values(error.errors).flat().join(", ");
            } else {
                errorMessage.value = error.message || "Failed to create role";
            }
        }
    } catch (error) {
        console.error("Error:", error);
        errorMessage.value = "An error occurred while creating the role";
    } finally {
        isLoading.value = false;
    }
};

const handleShortNameKeypress = (event) => {
    if (!/[A-Za-z]/.test(event.key)) {
        event.preventDefault();
    }
};

</script>

<template>
    <h1 class="mb-6">Add New Role</h1>

    <VRow>
        <VCol cols="12" md="8">
            <VCard title="Create Role">
                <VCardText>
                    <!-- Error Message -->
                    <VAlert v-if="errorMessage" type="error" class="mb-4" closable @click="errorMessage = ''">
                        {{ errorMessage }}
                    </VAlert>

                    <!-- Form -->
                    <VForm @submit.prevent="submitForm">
                        <VRow>
                            <VCol cols="12">
                                <VTextField label="Role Name" v-model="form.name"
                                    placeholder="Enter role name (letters only)" required variant="outlined"
                                    @input="form.name = form.name.replace(/[^\p{L}\s]/gu, '')" />
                            </VCol>

                            <VCol cols="12">
                                <VTextField label="Role" v-model="form.role" placeholder="Enter role (numbers only)"
                                    required variant="outlined" @input="form.role = form.role.replace(/[^\d]/g, '')" />
                            </VCol>

                            <VCol cols="12">
                                <VTextField label="Short Name" v-model="form.short_name"
                                    placeholder="Enter short name (8 chars, caps only)" required maxlength="8"
                                    variant="outlined"
                                    @input="form.short_name = form.short_name.toUpperCase().replace(/[^A-Z]/g, '').slice(0, 8)"
                                    @keypress="handleShortNameKeypress" />
                            </VCol>

                            <VCol cols="12">
                                <VSwitch label="Active Status" v-model="form.status" :true-value="1" :false-value="0"
                                    color="success" />
                            </VCol>
                        </VRow>

                        <!-- Buttons -->
                        <div class="mt-6">
                            <VBtn color="primary" type="submit" :disabled="isLoading" :loading="isLoading">
                                Create Role
                            </VBtn>

                            <VBtn color="secondary" variant="tonal" class="ml-2" @click="cancel">
                                Cancel
                            </VBtn>
                        </div>
                    </VForm>
                </VCardText>
            </VCard>
        </VCol>
    </VRow>
</template>
