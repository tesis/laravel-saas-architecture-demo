import { ref } from 'vue'
import { recordHarvest } from '@/api/harvest'
import { ApiError } from '@/api/client'
import type { RecordHarvestPayload } from '@/types/harvest'
import type { Planting } from '@/types/planting'

export function useHarvest() {
  const isSubmitting = ref(false)
  const error = ref<string | null>(null)

  async function submit(plantingId: number, payload: RecordHarvestPayload): Promise<Planting | null> {
    isSubmitting.value = true
    error.value = null

    try {
      const response = await recordHarvest(plantingId, payload)
      return response.data
    } catch (e) {
      error.value = e instanceof ApiError ? e.message : 'Failed to record harvest.'
      return null
    } finally {
      isSubmitting.value = false
    }
  }

  return { isSubmitting, error, submit }
}
