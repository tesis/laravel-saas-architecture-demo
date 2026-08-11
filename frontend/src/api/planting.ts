import { apiGet, apiPost } from './client'
import type { Planting, PlantingOutcome } from '@/types/planting'

interface Paginated<T> {
  data: T[]
}

interface Resource<T> {
  data: T
}

export function fetchPlantings(): Promise<Paginated<Planting>> {
  return apiGet('/plantings')
}

export function fetchPlanting(id: number): Promise<Resource<Planting>> {
  return apiGet(`/plantings/${id}`)
}

export function endPlanting(
  id: number,
  payload: { outcome: Exclude<PlantingOutcome, 'harvested'>; ended_at: string },
): Promise<Resource<Planting>> {
  return apiPost(`/plantings/${id}/end`, payload)
}
