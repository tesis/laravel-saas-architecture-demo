import { ref } from 'vue'
import { endPlanting, fetchPlantings } from '@/api/planting'
import { ApiError } from '@/api/client'
import type { Planting, PlantingOutcome } from '@/types/planting'

export function usePlanting() {
  const plantings = ref<Planting[]>([])
  const isLoading = ref(false)
  const error = ref<string | null>(null)

  async function loadPlantings() {
    isLoading.value = true
    error.value = null

    try {
      const response = await fetchPlantings()
      plantings.value = response.data
    } catch (e) {
      error.value = e instanceof ApiError ? e.message : 'Failed to load plantings.'
    } finally {
      isLoading.value = false
    }
  }

  async function end(
    planting: Planting,
    outcome: Exclude<PlantingOutcome, 'harvested'>,
    endedAt: string,
  ) {
    const response = await endPlanting(planting.id, { outcome, ended_at: endedAt })
    const index = plantings.value.findIndex((p) => p.id === planting.id)
    if (index !== -1) {
      plantings.value[index] = response.data
    }
  }

  return { plantings, isLoading, error, loadPlantings, end }
}
