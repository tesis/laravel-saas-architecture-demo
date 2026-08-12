import { describe, expect, it } from 'vitest'
import { mount } from '@vue/test-utils'
import DiagnosisResult from '../PlantHealth/DiagnosisResult.vue'
import type { PlantDiagnosis } from '@/types/diagnosis'

function diagnosisFixture(overrides: Partial<PlantDiagnosis> = {}): PlantDiagnosis {
  return {
    id: 1,
    status: 'diagnosed',
    provider: 'fake',
    suggestions: [
      { type: 'pest', label: 'Aphid infestation', confidence: 0.82 },
      { type: 'disease', label: 'Powdery mildew', confidence: 0.41 },
    ],
    requires_manual_review: false,
    confirmed_type: null,
    confirmed_at: null,
    ...overrides,
  }
}

describe('DiagnosisResult', () => {
  it('does not emit confirm until the user clicks the button', () => {
    const wrapper = mount(DiagnosisResult, {
      props: { diagnosis: diagnosisFixture(), isConfirming: false },
    })

    expect(wrapper.emitted('confirm')).toBeUndefined()
  })

  it('emits the currently selected type when confirmed', async () => {
    const wrapper = mount(DiagnosisResult, {
      props: { diagnosis: diagnosisFixture(), isConfirming: false },
    })

    await wrapper.find('button').trigger('click')

    expect(wrapper.emitted('confirm')?.[0]).toEqual(['pest'])
  })

  it('shows a manual-review notice for low-confidence diagnoses', () => {
    const wrapper = mount(DiagnosisResult, {
      props: { diagnosis: diagnosisFixture({ requires_manual_review: true }), isConfirming: false },
    })

    expect(wrapper.text()).toContain('pick the correct one yourself')
  })

  it('does not show the manual-review notice for confident diagnoses', () => {
    const wrapper = mount(DiagnosisResult, {
      props: { diagnosis: diagnosisFixture({ requires_manual_review: false }), isConfirming: false },
    })

    expect(wrapper.text()).not.toContain('pick the correct one yourself')
  })
})
