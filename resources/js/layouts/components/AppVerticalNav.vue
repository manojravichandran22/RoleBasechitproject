<script setup>
import { computed } from "vue";
import VerticalNav from "@layouts/components/VerticalNav.vue";
import { useLayoutConfigStore } from "@layouts/stores/config";
import { useAuthStore } from "@/stores/auth";
import getFilteredVerticalNav from "@/navigation/vertical/filtered";

const configStore = useLayoutConfigStore();
const auth = useAuthStore();

// Overlay state (Vuexy requirement)
const isOverlayNavActive = computed({
  get: () => configStore.isVerticalOverlayNavActive ?? false,
  set: (v) => (configStore.isVerticalOverlayNavActive = v),
});

const toggleIsOverlayNavActive = (value) => {
  configStore.isVerticalOverlayNavActive = value;
};

// Filtered navigation
const navigationItems = computed(() => getFilteredVerticalNav());
</script>

<template>
  <!-- 🔒 THIS LINE IS THE REAL FIX -->
  <!-- Sidebar will NOT render until auth is ready -->
  <VerticalNav
    v-if="auth.loaded"
    :nav-items="navigationItems"
    :is-overlay-nav-active="isOverlayNavActive"
    :toggle-is-overlay-nav-active="toggleIsOverlayNavActive"
  />
</template>
