import { apiGet, apiPost, apiUpload } from './client'
import type { PlantDiagnosis, PlantProblemType } from '@/types/diagnosis'

interface Resource<T> {
  data: T
}

export function scanPlantProblem(plantingId: number, image: File): Promise<Resource<PlantDiagnosis>> {
  const formData = new FormData()
  formData.append('image', image)

  return apiUpload(`/plantings/${plantingId}/plant-problems`, formData)
}

export function fetchDiagnosis(plantProblemId: number): Promise<Resource<PlantDiagnosis>> {
  return apiGet(`/plant-problems/${plantProblemId}`)
}

export function confirmDiagnosis(
  plantProblemId: number,
  confirmedType: PlantProblemType,
): Promise<Resource<PlantDiagnosis>> {
  return apiPost(`/plant-problems/${plantProblemId}/confirm`, { confirmed_type: confirmedType })
}
