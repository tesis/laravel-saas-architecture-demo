<script setup lang="ts">
import { ref } from 'vue'
import type { Planting, PlantingOutcome } from '@/types/planting'

const props = defineProps<{ planting: Planting }>()
const emit = defineEmits<{
  close: []
  confirm: [outcome: Exclude<PlantingOutcome, 'harvested'>, endedAt: string]
}>()

const outcome = ref<Exclude<PlantingOutcome, 'harvested'>>('removed')
const endedAt = ref(new Date().toISOString().slice(0, 10))

function submit() {
  emit('confirm', outcome.value, endedAt.value)
}
</script>

<template>
  <div class="modal">
    <h3>End {{ props.planting.plant.name }}</h3>

    <label>
      Reason
      <select v-model="outcome">
        <option value="removed">Removed</option>
        <option value="failed">Failed</option>
      </select>
    </label>

    <label>
      Date
      <input v-model="endedAt" type="date" />
    </label>

    <div class="actions">
      <button type="button" @click="submit">Confirm</button>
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

label {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.actions {
  display: flex;
  gap: 0.5rem;
}
</style>
