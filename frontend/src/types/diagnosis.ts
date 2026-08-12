export type PlantProblemStatus = 'pending' | 'diagnosed' | 'failed' | 'confirmed'

export type PlantProblemType =
  | 'pest'
  | 'disease'
  | 'nutrient_deficiency'
  | 'environmental_stress'
  | 'unknown'

export interface DiagnosisSuggestion {
  type: PlantProblemType
  label: string
  confidence: number
}

export interface PlantDiagnosis {
  id: number
  status: PlantProblemStatus
  provider: string | null
  suggestions: DiagnosisSuggestion[]
  requires_manual_review: boolean
  confirmed_type: PlantProblemType | null
  confirmed_at: string | null
}
