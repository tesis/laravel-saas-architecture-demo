import { apiGet, apiPost } from './client'
import type { Harvest, RecordHarvestPayload } from '@/types/harvest'
import type { Planting } from '@/types/planting'

interface Resource<T> {
  data: T
}

export function fetchHarvests(plantingId: number): Promise<{ data: Harvest[] }> {
  return apiGet(`/plantings/${plantingId}/harvests`)
}

export function recordHarvest(
  plantingId: number,
  payload: RecordHarvestPayload,
): Promise<Resource<Planting>> {
  return apiPost(`/plantings/${plantingId}/harvests`, payload)
}
