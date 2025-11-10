<script setup lang="ts">
const uploadStore = useUploadStore()

const steps = [
  { number: 1, title: 'Select File', description: 'Choose your paystub document' },
  { number: 2, title: 'Upload', description: 'Upload to server' },
  { number: 3, title: 'Processing', description: 'AI analysis in progress' },
  { number: 4, title: 'Review', description: 'Review and approve' },
]

const currentStepInfo = computed(() => {
  return steps[uploadStore.currentStep - 1]
})
</script>

<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12">
    <UContainer>
      <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
          <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
            DocuFlow
          </h1>
          <p class="text-lg text-gray-600 dark:text-gray-400">
            AI-Powered Paystub Document Processing
          </p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8">
          <div class="flex items-center justify-between">
            <div
              v-for="(step, index) in steps"
              :key="step.number"
              class="flex-1"
              :class="{ 'flex items-center': index < steps.length - 1 }"
            >
              <div class="flex flex-col items-center">
                <div
                  class="w-12 h-12 rounded-full flex items-center justify-center font-bold transition-colors"
                  :class="{
                    'bg-primary-500 text-white': uploadStore.currentStep === step.number,
                    'bg-green-500 text-white': uploadStore.currentStep > step.number,
                    'bg-gray-300 dark:bg-gray-700 text-gray-600 dark:text-gray-400': uploadStore.currentStep < step.number,
                  }"
                >
                  <UIcon
                    v-if="uploadStore.currentStep > step.number"
                    name="i-heroicons-check"
                    class="w-6 h-6"
                  />
                  <span v-else>{{ step.number }}</span>
                </div>
                <div class="mt-2 text-center">
                  <p
                    class="text-sm font-medium"
                    :class="{
                      'text-gray-900 dark:text-white': uploadStore.currentStep === step.number,
                      'text-gray-600 dark:text-gray-400': uploadStore.currentStep !== step.number,
                    }"
                  >
                    {{ step.title }}
                  </p>
                  <p class="text-xs text-gray-500 dark:text-gray-500 hidden sm:block">
                    {{ step.description }}
                  </p>
                </div>
              </div>

              <!-- Connector Line -->
              <div
                v-if="index < steps.length - 1"
                class="flex-1 h-1 mx-4 mt-[-2.5rem]"
                :class="{
                  'bg-green-500': uploadStore.currentStep > step.number,
                  'bg-gray-300 dark:bg-gray-700': uploadStore.currentStep <= step.number,
                }"
              />
            </div>
          </div>
        </div>

        <!-- Main Content Card -->
        <UCard class="shadow-xl">
          <div class="p-6">
            <!-- Step 1: File Selection -->
            <UploadStepFileSelect v-if="uploadStore.currentStep === 1" />

            <!-- Step 2: Upload with Progress -->
            <UploadStepUpload v-else-if="uploadStore.currentStep === 2" />

            <!-- Step 3: Processing -->
            <UploadStepProcessing v-else-if="uploadStore.currentStep === 3" />

            <!-- Step 4: Review & Approve -->
            <UploadStepReview v-else-if="uploadStore.currentStep === 4" />
          </div>
        </UCard>

        <!-- Footer -->
        <div class="mt-8 text-center text-sm text-gray-500 dark:text-gray-400">
          <p>Powered by Google Cloud Document AI</p>
        </div>
      </div>
    </UContainer>
  </div>
</template>
