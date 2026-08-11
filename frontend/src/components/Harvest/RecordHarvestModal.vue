<script setup lang="ts">
import { ref } from 'vue'
import type { Planting } from '@/types/planting'
import type { RecordHarvestPayload } from '@/types/harvest'

const props = defineProps<{ planting: Planting }>()
const emit = defineEmits<{
  close: []
  confirm: [payload: RecordHarvestPayload]
}>()

const mode = ref<'quantity' | 'weight'>('quantity')
const quantity = ref(1)
const weightKg = ref(0.5)
const harvestedAt = ref(new Date().toISOString().slice(0, 10))
const notes = ref('')

function submit() {
  const payload: RecordHarvestPayload = {
    harvested_at: harvestedAt.value,
    notes: notes.value || undefined,
    ...(mode.value === 'quantity' ? { quantity: quantity.value } : { weight_kg: weightKg.value }),
  }

  emit('confirm', payload)
}
</script>

<template>
  <div class="modal">
    <h3>Record harvest — {{ props.planting.plant.name }}</h3>

    <fieldset>
      <label><input v-model="mode" type="radio" value="quantity" /> Count</label>
      <label><input v-model="mode" type="radio" value="weight" /> Weight (kg)</label>
    </fieldset>

    <label v-if="mode === 'quantity'">
      Quantity
      <input v-model.number="quantity" type="number" min="1" />
    </label>
    <label v-else>
      Weight (kg)
      <input v-model.number="weightKg" type="number" min="0.01" step="0.01" />
    </label>

    <label>
      Date
      <input v-model="harvestedAt" type="date" />
    </label>

    <label>
      Notes
      <textarea v-model="notes" rows="2"></textarea>
    </label>

    <div class="actions">
      <button type="button" @click="submit">Save harvest</button>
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

fieldset {
  display: flex;
  gap: 1rem;
  border: none;
  padding: 0;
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
