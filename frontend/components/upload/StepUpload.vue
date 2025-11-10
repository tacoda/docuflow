<script setup lang="ts">
const uploadStore = useUploadStore()

const handleUpload = async () => {
  try {
    await uploadStore.uploadFile()
  } catch (error) {
    console.error('Upload error:', error)
  }
}

const handleBack = () => {
  uploadStore.goToStep(1)
}

onMounted(() => {
  // Auto-start upload when step is displayed
  if (uploadStore.selectedFile && !uploadStore.currentUpload) {
    handleUpload()
  }
})
</script>

<template>
  <div class="space-y-6 animate-fade-in">
    <div>
      <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">
        Uploading Document
      </h2>
      <p class="text-gray-600 dark:text-gray-400 text-base">
        Please wait while your file is being uploaded
      </p>
    </div>

    <UAlert
      v-if="uploadStore.error"
      color="red"
      variant="soft"
      title="Upload Error"
      :description="uploadStore.error"
    />

    <div class="relative">
      <div class="absolute inset-0 bg-gradient-to-r from-sky-500/10 to-purple-500/10 rounded-2xl blur-xl opacity-50"></div>
      <UCard class="relative border border-gray-200 dark:border-gray-700 shadow-lg">
        <div class="space-y-6">
          <div v-if="uploadStore.selectedFile" class="flex items-center space-x-4 p-4 bg-gray-50 dark:bg-gray-800/50 rounded-xl">
            <div class="p-3 bg-sky-100 dark:bg-sky-900/30 rounded-lg">
              <UIcon name="i-heroicons-document-text" class="w-8 h-8 text-sky-600 dark:text-sky-400" />
            </div>
            <div class="flex-1">
              <p class="font-semibold text-gray-900 dark:text-white text-base">
                {{ uploadStore.selectedFile.name }}
              </p>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                {{ (uploadStore.selectedFile.size / 1024 / 1024).toFixed(2) }} MB
              </p>
            </div>
          </div>

          <div class="space-y-3">
            <div class="flex justify-between items-center">
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Upload Progress</span>
              <span class="text-lg font-bold text-sky-600 dark:text-sky-400">
                {{ uploadStore.uploadProgress }}%
              </span>
            </div>
            <div class="relative h-3 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
              <div 
                class="absolute inset-y-0 left-0 bg-gradient-to-r from-sky-500 via-blue-400 to-purple-500 rounded-full transition-all duration-300 ease-out"
                :style="{ width: uploadStore.uploadProgress + '%' }"
              >
                <div v-if="uploadStore.isUploading" class="absolute inset-0 bg-gradient-shimmer animate-shimmer"></div>
              </div>
            </div>
          </div>

          <Transition name="fade" mode="out-in">
            <div v-if="uploadStore.isUploading" key="uploading" class="flex items-center space-x-3 text-sm text-gray-700 dark:text-gray-300 bg-blue-50 dark:bg-blue-950/20 p-4 rounded-xl border border-blue-200 dark:border-blue-800">
              <UIcon name="i-heroicons-arrow-path" class="w-5 h-5 animate-spin text-sky-600" />
              <span class="font-medium">Uploading file...</span>
            </div>

            <div v-else-if="uploadStore.uploadProgress === 100" key="complete" class="flex items-center space-x-3 text-sm text-green-700 dark:text-green-300 bg-green-50 dark:bg-green-950/20 p-4 rounded-xl border border-green-200 dark:border-green-800 animate-scale-in">
              <UIcon name="i-heroicons-check-circle" class="w-6 h-6 text-green-600" />
              <span class="font-medium">Upload complete! Preparing for processing...</span>
            </div>
          </Transition>
        </div>
      </UCard>
    </div>

    <div class="flex justify-between">
      <UButton
        color="gray"
        variant="ghost"
        :disabled="uploadStore.isUploading"
        @click="handleBack"
      >
        <template #leading>
          <UIcon name="i-heroicons-arrow-left" />
        </template>
        Back
      </UButton>
    </div>
  </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
