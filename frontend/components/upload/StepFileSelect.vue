<script setup lang="ts">
const uploadStore = useUploadStore()
const fileInput = ref<HTMLInputElement | null>(null)
const isDragging = ref(false)

const handleFileChange = (event: Event) => {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0] || null
  
  if (file) {
    const validation = uploadStore.validateFile(file)
    if (validation.valid) {
      uploadStore.setSelectedFile(file)
    } else {
      uploadStore.error = validation.error || 'Invalid file'
      if (fileInput.value) {
        fileInput.value.value = ''
      }
    }
  }
}

const handleDragOver = (event: DragEvent) => {
  event.preventDefault()
  isDragging.value = true
}

const handleDragLeave = () => {
  isDragging.value = false
}

const handleDrop = (event: DragEvent) => {
  event.preventDefault()
  isDragging.value = false
  
  const file = event.dataTransfer?.files[0]
  if (file) {
    const validation = uploadStore.validateFile(file)
    if (validation.valid) {
      uploadStore.setSelectedFile(file)
    } else {
      uploadStore.error = validation.error || 'Invalid file'
    }
  }
}

const formatFileSize = (bytes: number): string => {
  if (bytes === 0) return '0 Bytes'
  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i]
}

const handleNext = () => {
  if (uploadStore.selectedFile) {
    uploadStore.goToStep(2)
  }
}

const clearFile = () => {
  uploadStore.setSelectedFile(null)
  if (fileInput.value) {
    fileInput.value.value = ''
  }
}
</script>

<template>
  <div class="space-y-6 animate-fade-in">
    <div>
      <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">
        Select Paystub Document
      </h2>
      <p class="text-gray-600 dark:text-gray-400 text-base">
        Upload a PDF, JPG, JPEG, or PNG file (max 10MB)
      </p>
    </div>

    <UAlert
      v-if="uploadStore.error"
      color="red"
      variant="soft"
      title="Validation Error"
      :description="uploadStore.error"
      :close-button="{ icon: 'i-heroicons-x-mark-20-solid' }"
      @close="uploadStore.error = null"
    />

    <div class="relative">
      <div class="absolute inset-0 bg-gradient-to-r from-sky-500/10 to-purple-500/10 rounded-2xl blur-xl opacity-50"></div>
      <UCard class="relative border border-gray-200 dark:border-gray-700 shadow-lg">
        <div class="space-y-4">
          <div
            class="border-2 border-dashed rounded-xl p-12 text-center transition-all duration-300 cursor-pointer group relative overflow-hidden"
            :class="{
              'border-sky-500 bg-sky-50 dark:bg-sky-950/20 scale-[1.02]': isDragging,
              'border-gray-300 dark:border-gray-600 hover:border-sky-400 dark:hover:border-sky-500 hover:bg-gray-50 dark:hover:bg-gray-800/50': !isDragging,
            }"
            @click="fileInput?.click()"
            @dragover="handleDragOver"
            @dragleave="handleDragLeave"
            @drop="handleDrop"
          >
            <div class="absolute inset-0 bg-gradient-to-br from-sky-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative">
              <div class="mb-5 transform transition-transform duration-300" :class="{ 'scale-110': isDragging }">
                <div class="inline-flex p-4 rounded-full bg-gradient-to-br from-sky-100 to-purple-100 dark:from-sky-900/30 dark:to-purple-900/30">
                  <UIcon name="i-heroicons-document-arrow-up" class="w-12 h-12 text-sky-600 dark:text-sky-400" />
                </div>
              </div>
              <p class="text-xl font-semibold text-gray-900 dark:text-white mb-2 transition-colors">
                <template v-if="isDragging">
                  Drop your file here
                </template>
                <template v-else>
                  Click to select a file
                </template>
              </p>
              <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                or drag and drop
              </p>
              <div class="flex items-center justify-center space-x-4 text-xs text-gray-500 dark:text-gray-500">
                <div class="flex items-center space-x-1">
                  <UIcon name="i-heroicons-document" class="w-3 h-3" />
                  <span>PDF, JPG, PNG</span>
                </div>
                <span>•</span>
                <div class="flex items-center space-x-1">
                  <UIcon name="i-heroicons-arrow-up-tray" class="w-3 h-3" />
                  <span>Max 10MB</span>
                </div>
              </div>
            </div>
            <input
              ref="fileInput"
              type="file"
              accept=".pdf,.jpg,.jpeg,.png"
              class="hidden"
              @change="handleFileChange"
            />
          </div>

          <div v-if="uploadStore.selectedFile" class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-950/20 dark:to-emerald-950/20 border border-green-200 dark:border-green-800 rounded-xl p-5 animate-scale-in">
            <div class="flex items-center justify-between">
              <div class="flex items-center space-x-4">
                <div class="p-3 bg-green-100 dark:bg-green-900/30 rounded-lg">
                  <UIcon name="i-heroicons-document-text" class="w-7 h-7 text-green-600 dark:text-green-400" />
                </div>
                <div>
                  <p class="font-semibold text-gray-900 dark:text-white text-base">
                    {{ uploadStore.selectedFile.name }}
                  </p>
                  <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center space-x-2 mt-1">
                    <UIcon name="i-heroicons-check-circle" class="w-4 h-4 text-green-600" />
                    <span>{{ formatFileSize(uploadStore.selectedFile.size) }}</span>
                  </p>
                </div>
              </div>
              <UButton
                color="gray"
                variant="ghost"
                size="lg"
                icon="i-heroicons-x-mark"
                class="hover:bg-red-100 dark:hover:bg-red-900/20 transition-colors"
                @click="clearFile"
              />
            </div>
          </div>
        </div>
      </UCard>
    </div>

    <div class="flex justify-end">
      <UButton
        size="xl"
        :disabled="!uploadStore.hasSelectedFile"
        class="px-8 py-3 bg-gradient-to-r from-sky-600 to-blue-500 hover:from-sky-700 hover:to-blue-600 shadow-lg transition-all duration-300"
        @click="handleNext"
      >
        Continue
        <template #trailing>
          <UIcon name="i-heroicons-arrow-right" class="w-5 h-5" />
        </template>
      </UButton>
    </div>
  </div>
</template>
