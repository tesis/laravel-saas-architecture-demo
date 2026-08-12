<script setup lang="ts">
import { RouterView } from 'vue-router'
</script>

<template>
  <header class="app-header">
    <h1>Garden Demo</h1>
    <p>Planting lifecycle · harvests · plant-problem identification</p>
  </header>

  <RouterView />
</template>

<style scoped>
.app-header {
  padding: 1.5rem;
  border-bottom: 1px solid #ddd;
}

.app-header h1 {
  margin: 0;
  font-size: 1.25rem;
}

.app-header p {
  margin: 0.25rem 0 0;
  color: #666;
  font-size: 0.9rem;
}
</style>
