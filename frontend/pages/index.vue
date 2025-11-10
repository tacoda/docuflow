<script setup lang="ts">
const uploadStore = useUploadStore();

const steps = [
  {
    number: 1,
    title: "Select File",
    description: "Choose your paystub document",
  },
  { number: 2, title: "Upload", description: "Upload to server" },
  { number: 3, title: "Processing", description: "AI analysis in progress" },
  { number: 4, title: "Review", description: "Review and approve" },
];

const currentStepInfo = computed(() => {
  return steps[uploadStore.currentStep - 1];
});
</script>

<template>
  <div
    class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50/30 to-purple-50/30 dark:from-gray-900 dark:via-gray-900 dark:to-gray-900 py-12 transition-colors duration-500"
  >
    <UContainer>
      <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12 animate-fade-in">
          <div class="inline-block mb-4">
            <div class="relative">
              <div
                class="absolute inset-0 bg-gradient-to-r from-sky-400 to-purple-400 blur-2xl opacity-20 animate-pulse-slow"
              ></div>
              <h1
                class="relative text-5xl font-bold bg-gradient-to-r from-sky-600 via-blue-500 to-purple-600 bg-clip-text text-transparent mb-2"
              >
                DocuFlow
              </h1>
            </div>
          </div>
          <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            AI-Powered Paystub Document Processing
          </p>
          <div
            class="mt-3 flex items-center justify-center space-x-2 text-sm text-gray-500 dark:text-gray-500"
          >
            <UIcon name="i-heroicons-sparkles" class="w-4 h-4" />
            <span>Powered by Google Cloud Document AI</span>
          </div>
        </div>

        <!-- Progress Steps -->
        <div class="mb-10 animate-slide-down">
          <div class="relative">
            <!-- Connector Lines Container -->
            <div class="absolute top-7 left-0 right-0 flex items-center px-[7%]">
              <div
                v-for="(step, index) in steps.slice(0, -1)"
                :key="'line-' + step.number"
                class="flex-1 h-1.5 rounded-full transition-all duration-500 relative overflow-hidden"
                :class="[
                  index === 0 ? 'ml-14' : 'mx-2',
                  index === steps.length - 2 ? 'mr-14' : '',
                  uploadStore.currentStep > step.number
                    ? 'bg-gradient-to-r from-green-500 to-emerald-500'
                    : 'bg-gray-200 dark:bg-gray-700'
                ]"
              >
                <div
                  v-if="uploadStore.currentStep > step.number"
                  class="absolute inset-0 bg-gradient-shimmer animate-shimmer"
                ></div>
              </div>
            </div>

            <!-- Steps -->
            <div class="grid grid-cols-4 gap-4 relative z-10">
              <div
                v-for="step in steps"
                :key="step.number"
                class="flex flex-col items-center"
              >
                <div
                  class="w-14 h-14 rounded-full flex items-center justify-center font-bold transition-all duration-300 transform"
                  :class="{
                    'bg-gradient-to-br from-sky-500 to-blue-600 text-white shadow-lg shadow-blue-500/50 scale-110':
                      uploadStore.currentStep === step.number,
                    'bg-gradient-to-br from-green-500 to-emerald-600 text-white shadow-md':
                      uploadStore.currentStep > step.number,
                    'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400':
                      uploadStore.currentStep < step.number,
                  }"
                >
                  <UIcon
                    v-if="uploadStore.currentStep > step.number"
                    name="i-heroicons-check"
                    class="w-7 h-7"
                  />
                  <span v-else class="text-lg">{{ step.number }}</span>
                </div>
                <div class="mt-3 text-center">
                  <p
                    class="text-sm font-semibold transition-colors duration-300 whitespace-nowrap"
                    :class="{
                      'text-gray-900 dark:text-white':
                        uploadStore.currentStep === step.number,
                      'text-gray-600 dark:text-gray-400':
                        uploadStore.currentStep !== step.number,
                    }"
                  >
                    {{ step.title }}
                  </p>
                  <p
                    class="text-xs text-gray-500 dark:text-gray-500 hidden sm:block mt-1"
                  >
                    {{ step.description }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Content Card -->
        <div class="animate-slide-up">
          <UCard
            class="shadow-2xl border border-gray-100 dark:border-gray-800 overflow-hidden backdrop-blur-sm bg-white/95 dark:bg-gray-900/95"
          >
            <div class="p-8">
              <Transition name="slide" mode="out-in">
                <!-- Step 1: File Selection -->
                <UploadStepFileSelect
                  v-if="uploadStore.currentStep === 1"
                  key="step1"
                />

                <!-- Step 2: Upload with Progress -->
                <UploadStepUpload
                  v-else-if="uploadStore.currentStep === 2"
                  key="step2"
                />

                <!-- Step 3: Processing -->
                <UploadStepProcessing
                  v-else-if="uploadStore.currentStep === 3"
                  key="step3"
                />

                <!-- Step 4: Review & Approve -->
                <UploadStepReview
                  v-else-if="uploadStore.currentStep === 4"
                  key="step4"
                />
              </Transition>
            </div>
          </UCard>
        </div>

        <!-- Footer -->
        <div class="mt-10 text-center">
          <div
            class="inline-flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400 bg-white/50 dark:bg-gray-800/50 rounded-full px-4 py-2 backdrop-blur-sm"
          >
            <UIcon name="i-heroicons-shield-check" class="w-4 h-4" />
            <span>Secure & Confidential Processing</span>
          </div>
        </div>
      </div>
    </UContainer>
  </div>
</template>

<style scoped>
.slide-enter-active,
.slide-leave-active {
  transition: all 0.3s ease;
}

.slide-enter-from {
  opacity: 0;
  transform: translateX(20px);
}

.slide-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}
</style>
