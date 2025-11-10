import { defineStore } from 'pinia'
import type { Ref } from 'vue'

export interface Upload {
  id: number
  filename: string
  original_filename: string
  file_path: string
  mime_type: string
  file_size: number
  status: 'uploaded' | 'processing' | 'completed' | 'failed'
  extracted_data: Record<string, any> | null
  summary: string | null
  approved: boolean
  processed_at: string | null
  approved_at: string | null
  created_at: string
  updated_at: string
}

export const useUploadStore = defineStore('upload', () => {
  const config = useRuntimeConfig()
  const apiBase = config.public.apiBase

  // State
  const currentUpload: Ref<Upload | null> = ref(null)
  const selectedFile: Ref<File | null> = ref(null)
  const uploadProgress = ref(0)
  const currentStep = ref(1)
  const error: Ref<string | null> = ref(null)
  const isUploading = ref(false)

  // Computed
  const hasSelectedFile = computed(() => selectedFile.value !== null)
  const isProcessing = computed(() => currentUpload.value?.status === 'processing')
  const isCompleted = computed(() => currentUpload.value?.status === 'completed')
  const hasFailed = computed(() => currentUpload.value?.status === 'failed')

  // Actions
  function setSelectedFile(file: File | null) {
    selectedFile.value = file
    error.value = null
  }

  function validateFile(file: File): { valid: boolean; error?: string } {
    const maxSize = 10 * 1024 * 1024 // 10MB
    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png']

    if (file.size > maxSize) {
      return { valid: false, error: 'File size must not exceed 10MB' }
    }

    if (!allowedTypes.includes(file.type)) {
      return { valid: false, error: 'Only PDF, JPG, JPEG, and PNG files are supported' }
    }

    return { valid: true }
  }

  async function uploadFile() {
    if (!selectedFile.value) {
      error.value = 'No file selected'
      return
    }

    const validation = validateFile(selectedFile.value)
    if (!validation.valid) {
      error.value = validation.error || 'Invalid file'
      return
    }

    isUploading.value = true
    error.value = null
    uploadProgress.value = 0

    try {
      const formData = new FormData()
      formData.append('file', selectedFile.value)

      const xhr = new XMLHttpRequest()

      xhr.upload.addEventListener('progress', (e) => {
        if (e.lengthComputable) {
          uploadProgress.value = Math.round((e.loaded / e.total) * 100)
        }
      })

      const response = await new Promise<Upload>((resolve, reject) => {
        xhr.open('POST', `${apiBase}/uploads`)
        
        xhr.onload = () => {
          if (xhr.status >= 200 && xhr.status < 300) {
            const data = JSON.parse(xhr.responseText)
            resolve(data.upload)
          } else {
            reject(new Error('Upload failed'))
          }
        }

        xhr.onerror = () => reject(new Error('Network error'))
        xhr.send(formData)
      })

      currentUpload.value = response
      currentStep.value = 3
      
      // Start polling for status
      startPolling()
    } catch (err: any) {
      error.value = err.message || 'Upload failed'
      throw err
    } finally {
      isUploading.value = false
    }
  }

  async function fetchUploadStatus(uploadId: number) {
    try {
      const response = await $fetch<{ upload: Upload }>(`${apiBase}/uploads/${uploadId}`)
      currentUpload.value = response.upload
      
      if (response.upload.status === 'completed') {
        currentStep.value = 4
        stopPolling()
      } else if (response.upload.status === 'failed') {
        error.value = 'Document processing failed'
        stopPolling()
      }
    } catch (err: any) {
      error.value = 'Failed to fetch upload status'
    }
  }

  let pollingInterval: ReturnType<typeof setInterval> | null = null

  function startPolling() {
    if (pollingInterval || !currentUpload.value) return

    pollingInterval = setInterval(() => {
      if (currentUpload.value) {
        fetchUploadStatus(currentUpload.value.id)
      }
    }, 2000)
  }

  function stopPolling() {
    if (pollingInterval) {
      clearInterval(pollingInterval)
      pollingInterval = null
    }
  }

  async function approveUpload() {
    if (!currentUpload.value) {
      error.value = 'No upload to approve'
      return
    }

    try {
      const response = await $fetch<{ upload: Upload }>(
        `${apiBase}/uploads/${currentUpload.value.id}/approve`,
        { method: 'POST' }
      )
      currentUpload.value = response.upload
    } catch (err: any) {
      error.value = 'Failed to approve upload'
      throw err
    }
  }

  function reset() {
    selectedFile.value = null
    currentUpload.value = null
    uploadProgress.value = 0
    currentStep.value = 1
    error.value = null
    isUploading.value = false
    stopPolling()
  }

  function goToStep(step: number) {
    currentStep.value = step
  }

  return {
    // State
    currentUpload,
    selectedFile,
    uploadProgress,
    currentStep,
    error,
    isUploading,
    
    // Computed
    hasSelectedFile,
    isProcessing,
    isCompleted,
    hasFailed,
    
    // Actions
    setSelectedFile,
    validateFile,
    uploadFile,
    fetchUploadStatus,
    approveUpload,
    reset,
    goToStep,
  }
})
