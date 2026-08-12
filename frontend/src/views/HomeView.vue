<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { usePlanting } from '@/composables/usePlanting'
import { useHarvest } from '@/composables/useHarvest'
import { usePlantHealth } from '@/composables/usePlantHealth'
import PlantCard from '@/components/Planting/PlantCard.vue'
import EndPlantingModal from '@/components/Planting/EndPlantingModal.vue'
import RecordHarvestModal from '@/components/Harvest/RecordHarvestModal.vue'
import HarvestHistory from '@/components/Harvest/HarvestHistory.vue'
import ScanPlantModal from '@/components/PlantHealth/ScanPlantModal.vue'
import DiagnosisResult from '@/components/PlantHealth/DiagnosisResult.vue'
import type { Planting } from '@/types/planting'

const { plantings, isLoading, error, loadPlantings, end } = usePlanting()
const { submit: submitHarvest } = useHarvest()
const { diagnosis, isConfirming, scan, confirm: confirmDiagnosis } = usePlantHealth()

const activeModal = ref<'harvest' | 'end' | 'scan' | null>(null)
const selectedPlanting = ref<Planting | null>(null)

onMounted(loadPlantings)

function openModal(kind: 'harvest' | 'end' | 'scan', planting: Planting) {
  selectedPlanting.value = planting
  activeModal.value = kind
}

function closeModal() {
  activeModal.value = null
  selectedPlanting.value = null
}

async function handleRecordHarvest(payload: Parameters<typeof submitHarvest>[1]) {
  if (!selectedPlanting.value) return
  const updated = await submitHarvest(selectedPlanting.value.id, payload)
  if (updated) {
    const index = plantings.value.findIndex((p) => p.id === updated.id)
    if (index !== -1) plantings.value[index] = updated
  }
  closeModal()
}

async function handleEndPlanting(outcome: 'failed' | 'removed', endedAt: string) {
  if (!selectedPlanting.value) return
  await end(selectedPlanting.value, outcome, endedAt)
  closeModal()
}

async function handleScan(image: File) {
  if (!selectedPlanting.value) return
  await scan(selectedPlanting.value.id, image)
}
</script>

<template>
  <main class="home">
    <p v-if="isLoading">Loading plantings…</p>
    <p v-else-if="error" class="error">{{ error }}</p>

    <div v-else class="plantings-grid">
      <div v-for="planting in plantings" :key="planting.id" class="planting-column">
        <PlantCard
          :planting="planting"
          @record-harvest="openModal('harvest', planting)"
          @end-planting="openModal('end', planting)"
          @scan-problem="openModal('scan', planting)"
        />
        <HarvestHistory :harvests="planting.harvests ?? []" />
      </div>
    </div>

    <div v-if="activeModal" class="overlay">
      <RecordHarvestModal
        v-if="activeModal === 'harvest' && selectedPlanting"
        :planting="selectedPlanting"
        @close="closeModal"
        @confirm="handleRecordHarvest"
      />
      <EndPlantingModal
        v-else-if="activeModal === 'end' && selectedPlanting"
        :planting="selectedPlanting"
        @close="closeModal"
        @confirm="handleEndPlanting"
      />
      <div v-else-if="activeModal === 'scan' && selectedPlanting" class="scan-flow">
        <ScanPlantModal v-if="!diagnosis" :planting="selectedPlanting" @close="closeModal" @scan="handleScan" />
        <div v-else class="scan-result">
          <DiagnosisResult :diagnosis="diagnosis" :is-confirming="isConfirming" @confirm="confirmDiagnosis" />
          <button type="button" class="secondary" @click="closeModal">Close</button>
        </div>
      </div>
    </div>
  </main>
</template>

<style scoped>
.home {
  padding: 1.5rem;
}

.plantings-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 1rem;
}

.planting-column {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  display: flex;
  align-items: center;
  justify-content: center;
}

.scan-result {
  background: #fff;
  border: 1px solid #ccc;
  padding: 1rem;
  display: flex;
  flex-direction: column;
  gap: 1rem;
  max-width: 320px;
}

.error {
  color: #b3261e;
}
</style>
