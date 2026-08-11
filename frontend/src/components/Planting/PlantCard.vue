<script setup lang="ts">
import type { Planting } from '@/types/planting'

defineProps<{ planting: Planting }>()
defineEmits<{
  recordHarvest: [planting: Planting]
  endPlanting: [planting: Planting]
  scanProblem: [planting: Planting]
}>()
</script>

<template>
  <article class="plant-card">
    <header>
      <h3>{{ planting.plant.name }}</h3>
      <span class="status" :class="planting.status">{{ planting.status }}</span>
    </header>

    <dl>
      <div v-if="planting.location_note">
        <dt>Location</dt>
        <dd>{{ planting.location_note }}</dd>
      </div>
      <div v-if="planting.quantity">
        <dt>Quantity</dt>
        <dd>{{ planting.quantity }}</dd>
      </div>
      <div v-if="planting.planted_at">
        <dt>Planted</dt>
        <dd>{{ planting.planted_at }}</dd>
      </div>
    </dl>

    <footer v-if="planting.status === 'active'">
      <button type="button" @click="$emit('recordHarvest', planting)">Record harvest</button>
      <button type="button" @click="$emit('scanProblem', planting)">Scan for problems</button>
      <button type="button" class="secondary" @click="$emit('endPlanting', planting)">End planting</button>
    </footer>
    <footer v-else>
      <span class="outcome">Outcome: {{ planting.outcome }}</span>
    </footer>
  </article>
</template>

<style scoped>
.plant-card {
  border: 1px solid #ccc;
  padding: 1rem;
}

header {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
}

.status {
  font-size: 0.75rem;
  text-transform: uppercase;
}

.status.active {
  color: #2f7d32;
}

.status.ended {
  color: #666;
}

dl {
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 0.25rem 0.75rem;
  margin: 0.75rem 0;
}

dt {
  font-weight: 600;
  color: #555;
}

dd {
  margin: 0;
}

footer {
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
}

button.secondary {
  background: transparent;
}
</style>
