<script setup lang="ts">
import type { Harvest } from '@/types/harvest'

defineProps<{ harvests: Harvest[] }>()
</script>

<template>
  <ul class="harvest-history">
    <li v-for="harvest in harvests" :key="harvest.id">
      <span class="date">{{ harvest.harvested_at }}</span>
      <span class="amount">
        <template v-if="harvest.unit === 'count'">{{ harvest.quantity }}</template>
        <template v-else>{{ harvest.weight_kg }} kg</template>
      </span>
      <span v-if="harvest.notes" class="notes">{{ harvest.notes }}</span>
    </li>
    <li v-if="harvests.length === 0" class="empty">No harvests recorded yet.</li>
  </ul>
</template>

<style scoped>
.harvest-history {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

li {
  display: flex;
  gap: 0.75rem;
  font-size: 0.9rem;
}

.date {
  color: #555;
}

.amount {
  font-weight: 600;
}

.notes {
  color: #777;
}

.empty {
  color: #999;
}
</style>
