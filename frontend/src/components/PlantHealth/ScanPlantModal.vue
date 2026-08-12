<script setup lang="ts">
import { ref } from 'vue'
import type { Planting } from '@/types/planting'

const props = defineProps<{ planting: Planting }>()
const emit = defineEmits<{
  close: []
  scan: [image: File]
}>()

const selectedFile = ref<File | null>(null)

function onFileChange(event: Event) {
  const input = event.target as HTMLInputElement
  selectedFile.value = input.files?.[0] ?? null
}

function submit() {
  if (selectedFile.value) {
    emit('scan', selectedFile.value)
  }
}
</script>

<template>
  <div class="modal">
    <h3>Scan {{ props.planting.plant.name }} for problems</h3>

    <input type="file" accept="image/*" @change="onFileChange" />

    <div class="actions">
      <button type="button" :disabled="!selectedFile" @click="submit">Upload &amp; scan</button>
      <button type="button" class="secondary" @click="$emit('close')">Cancel</button>
    </div>
  </div>
</template>

<style scoped>
.modal {
  border: 1px solid #ccc;
  padding: 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  max-width: 320px;
}

.actions {
  display: flex;
  gap: 0.5rem;
}
</style>
