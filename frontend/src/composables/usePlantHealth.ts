import { ref } from 'vue'
import { confirmDiagnosis, fetchDiagnosis, scanPlantProblem } from '@/api/plantHealth'
import { ApiError } from '@/api/client'
import type { PlantDiagnosis, PlantProblemType } from '@/types/diagnosis'

const POLL_INTERVAL_MS = 1500
const MAX_POLLS = 20

export function usePlantHealth() {
  const diagnosis = ref<PlantDiagnosis | null>(null)
  const isScanning = ref(false)
  const isConfirming = ref(false)
  const error = ref<string | null>(null)

  async function scan(plantingId: number, image: File) {
    isScanning.value = true
    error.value = null
    diagnosis.value = null

    try {
      const response = await scanPlantProblem(plantingId, image)
      diagnosis.value = response.data
      await pollUntilResolved(response.data.id)
    } catch (e) {
      error.value = e instanceof ApiError ? e.message : 'Failed to scan plant image.'
    } finally {
      isScanning.value = false
    }
  }

  async function pollUntilResolved(plantProblemId: number) {
    for (let attempt = 0; attempt < MAX_POLLS; attempt++) {
      const response = await fetchDiagnosis(plantProblemId)
      diagnosis.value = response.data

      if (response.data.status !== 'pending') {
        return
      }

      await new Promise((resolve) => setTimeout(resolve, POLL_INTERVAL_MS))
    }
  }

  async function confirm(confirmedType: PlantProblemType) {
    if (!diagnosis.value) return

    isConfirming.value = true
    error.value = null

    try {
      const response = await confirmDiagnosis(diagnosis.value.id, confirmedType)
      diagnosis.value = response.data
    } catch (e) {
      error.value = e instanceof ApiError ? e.message : 'Failed to confirm diagnosis.'
    } finally {
      isConfirming.value = false
    }
  }

  return { diagnosis, isScanning, isConfirming, error, scan, confirm }
}
