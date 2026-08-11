import type { Harvest } from './harvest'

export type PlantingStatus = 'active' | 'ended'
export type PlantingOutcome = 'harvested' | 'failed' | 'removed'
export type HarvestType = 'single' | 'continuous'

export interface PlantSummary {
  id: number
  name: string
  default_harvest_type: HarvestType
}

export interface Planting {
  id: number
  plant: PlantSummary
  location_note: string | null
  quantity: number | null
  status: PlantingStatus
  outcome: PlantingOutcome | null
  planted_at: string | null
  ended_at: string | null
  harvests?: Harvest[]
}
