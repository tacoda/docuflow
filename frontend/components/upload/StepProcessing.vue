<script setup lang="ts">
const uploadStore = useUploadStore()
</script>

<template>
  <div class="space-y-6 animate-fade-in">
    <div>
      <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">
        Processing Document
      </h2>
      <p class="text-gray-600 dark:text-gray-400 text-base">
        Our AI is analyzing your paystub and extracting key information
      </p>
    </div>

    <UAlert
      v-if="uploadStore.error"
      color="red"
      variant="soft"
      title="Processing Error"
      :description="uploadStore.error"
    />

    <UAlert
      v-else-if="uploadStore.hasFailed"
      color="red"
      variant="soft"
      title="Processing Failed"
      description="The document could not be processed. Please try again with a different file."
    />

    <div class="relative">
      <div class="absolute inset-0 bg-gradient-to-r from-sky-500/10 to-purple-500/10 rounded-2xl blur-xl opacity-50"></div>
      <UCard class="relative border border-gray-200 dark:border-gray-700 shadow-lg">
        <div class="space-y-6">
          <div class="flex items-center justify-center py-12">
            <div class="text-center space-y-6">
              <Transition name="scale" mode="out-in">
                <div v-if="uploadStore.isProcessing" key="processing" class="flex justify-center">
                  <div class="relative">
                    <div class="absolute inset-0 bg-sky-500/20 blur-2xl animate-pulse-slow"></div>
                    <div class="relative p-6 bg-gradient-to-br from-sky-100 to-purple-100 dark:from-sky-900/30 dark:to-purple-900/30 rounded-full">
                      <UIcon 
                        name="i-heroicons-cog-6-tooth" 
                        class="w-16 h-16 text-sky-600 dark:text-sky-400 animate-spin"
                      />
                    </div>
                  </div>
                </div>
                <div v-else-if="uploadStore.hasFailed" key="failed" class="flex justify-center">
                  <div class="p-6 bg-red-100 dark:bg-red-900/30 rounded-full">
                    <UIcon 
                      name="i-heroicons-x-circle" 
                      class="w-16 h-16 text-red-600 dark:text-red-400" 
                    />
                  </div>
                </div>
              </Transition>
              
              <div>
                <p class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                  <template v-if="uploadStore.isProcessing">
                    Analyzing document...
                  </template>
                  <template v-else-if="uploadStore.hasFailed">
                    Processing failed
                  </template>
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                  <template v-if="uploadStore.isProcessing">
                    This may take a few moments
                  </template>
                  <template v-else-if="uploadStore.hasFailed">
                    Please try again or contact support
                  </template>
                </p>
              </div>
              
              <div v-if="uploadStore.isProcessing" class="flex items-center justify-center space-x-2">
                <div class="w-2 h-2 bg-sky-500 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
                <div class="w-2 h-2 bg-sky-500 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
                <div class="w-2 h-2 bg-sky-500 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
              </div>
            </div>
          </div>

          <div v-if="uploadStore.currentUpload" class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
            <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-5">
              <dl class="space-y-3">
                <div class="flex justify-between items-center">
                  <dt class="text-sm font-medium text-gray-600 dark:text-gray-400 flex items-center space-x-2">
                    <UIcon name="i-heroicons-document" class="w-4 h-4" />
                    <span>File:</span>
                  </dt>
                  <dd class="font-semibold text-gray-900 dark:text-white">
                    {{ uploadStore.currentUpload.original_filename }}
                  </dd>
                </div>
                <div class="flex justify-between items-center">
                  <dt class="text-sm font-medium text-gray-600 dark:text-gray-400 flex items-center space-x-2">
                    <UIcon name="i-heroicons-signal" class="w-4 h-4" />
                    <span>Status:</span>
                  </dt>
                  <dd>
                    <UBadge 
                      :color="uploadStore.currentUpload.status === 'processing' ? 'blue' : 
                              uploadStore.currentUpload.status === 'completed' ? 'green' : 
                              'red'"
                      variant="soft"
                      size="lg"
                    >
                      {{ uploadStore.currentUpload.status }}
                    </UBadge>
                  </dd>
                </div>
                <div class="flex justify-between items-center">
                  <dt class="text-sm font-medium text-gray-600 dark:text-gray-400 flex items-center space-x-2">
                    <UIcon name="i-heroicons-clock" class="w-4 h-4" />
                    <span>Uploaded:</span>
                  </dt>
                  <dd class="font-semibold text-gray-900 dark:text-white">
                    {{ new Date(uploadStore.currentUpload.created_at).toLocaleString() }}
                  </dd>
                </div>
              </dl>
            </div>
          </div>
        </div>
      </UCard>
    </div>

    <div v-if="uploadStore.hasFailed" class="flex justify-between">
      <UButton
        color="gray"
        variant="ghost"
        @click="uploadStore.reset()"
      >
        <template #leading>
          <UIcon name="i-heroicons-arrow-left" />
        </template>
        Start Over
      </UButton>
    </div>
  </div>
</template>

<style scoped>
.scale-enter-active,
.scale-leave-active {
  transition: all 0.3s ease;
}

.scale-enter-from,
.scale-leave-to {
  opacity: 0;
  transform: scale(0.9);
}
</style>
