export type HarvestUnit = 'count' | 'weight_kg'

export interface Harvest {
  id: number
  unit: HarvestUnit
  quantity: number | null
  weight_kg: number | null
  harvested_at: string
  notes: string | null
}

export interface RecordHarvestPayload {
  quantity?: number
  weight_kg?: number
  harvested_at: string
  notes?: string
}
