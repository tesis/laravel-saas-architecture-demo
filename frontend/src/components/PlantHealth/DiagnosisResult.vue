<script setup lang="ts">
import { ref, watch } from 'vue'
import type { PlantDiagnosis, PlantProblemType } from '@/types/diagnosis'

const props = defineProps<{ diagnosis: PlantDiagnosis; isConfirming: boolean }>()
const emit = defineEmits<{ confirm: [type: PlantProblemType] }>()

const selectedType = ref<PlantProblemType | null>(null)

watch(
  () => props.diagnosis.suggestions,
  (suggestions) => {
    // Pre-fills the top suggestion as a convenience default only — the user
    // still has to press Confirm, and can change the selection first. Never
    // submitted automatically, especially when requires_manual_review is set.
    selectedType.value = suggestions[0]?.type ?? null
  },
  { immediate: true },
)

function confirm() {
  if (selectedType.value) {
    emit('confirm', selectedType.value)
  }
}
</script>

<template>
  <div class="diagnosis-result">
    <p v-if="diagnosis.status === 'pending'" class="pending">Analyzing image…</p>

    <p v-else-if="diagnosis.status === 'failed'" class="failed">
      Couldn't analyze this image. Please try another photo.
    </p>

    <template v-else>
      <p v-if="diagnosis.requires_manual_review" class="review-notice">
        None of the suggestions below are highly confident — please pick the correct one
        yourself rather than trusting the top guess.
      </p>

      <ul class="suggestions">
        <li v-for="suggestion in diagnosis.suggestions" :key="suggestion.type + suggestion.label">
          <label>
            <input
              v-model="selectedType"
              type="radio"
              :value="suggestion.type"
              :disabled="diagnosis.status === 'confirmed'"
            />
            {{ suggestion.label }}
            <span class="confidence">{{ Math.round(suggestion.confidence * 100) }}%</span>
          </label>
        </li>
      </ul>

      <p v-if="diagnosis.status === 'confirmed'" class="confirmed">
        Confirmed as: <strong>{{ diagnosis.confirmed_type }}</strong>
      </p>
      <button v-else type="button" :disabled="!selectedType || isConfirming" @click="confirm">
        Confirm diagnosis
      </button>
    </template>
  </div>
</template>

<style scoped>
.diagnosis-result {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.review-notice {
  color: #a15c00;
  font-size: 0.85rem;
}

.suggestions {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}

.confidence {
  color: #777;
  font-size: 0.8rem;
}

.confirmed {
  color: #2f7d32;
}

.failed {
  color: #b3261e;
}
</style>
