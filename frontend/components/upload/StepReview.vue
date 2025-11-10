<script setup lang="ts">
const uploadStore = useUploadStore()
const isApproving = ref(false)

const handleApprove = async () => {
  isApproving.value = true
  try {
    await uploadStore.approveUpload()
  } catch (error) {
    console.error('Approval error:', error)
  } finally {
    isApproving.value = false
  }
}

const handleStartOver = () => {
  uploadStore.reset()
}

const extractedData = computed(() => uploadStore.currentUpload?.extracted_data || {})
</script>

<template>
  <div class="space-y-6 animate-fade-in">
    <div>
      <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">
        Review & Approve
      </h2>
      <p class="text-gray-600 dark:text-gray-400 text-base">
        Review the extracted information and approve if correct
      </p>
    </div>

    <UAlert
      v-if="uploadStore.currentUpload?.approved"
      color="green"
      variant="soft"
      title="Approved"
      description="This document has been approved and the upload is complete."
    />

    <UAlert
      v-if="uploadStore.error"
      color="red"
      variant="soft"
      title="Error"
      :description="uploadStore.error"
    />

    <!-- Summary Card -->
    <div class="relative animate-slide-up">
      <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-sky-500/10 rounded-2xl blur-xl opacity-50"></div>
      <UCard class="relative border border-purple-200 dark:border-purple-800 shadow-lg overflow-hidden">
        <template #header>
          <div class="flex items-center space-x-3">
            <div class="p-2 bg-gradient-to-br from-purple-100 to-sky-100 dark:from-purple-900/30 dark:to-sky-900/30 rounded-lg">
              <UIcon name="i-heroicons-document-text" class="w-5 h-5 text-purple-600 dark:text-purple-400" />
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">
              Summary
            </h3>
          </div>
        </template>

        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-5">
          <pre class="whitespace-pre-wrap text-sm text-gray-700 dark:text-gray-300 leading-relaxed">{{ uploadStore.currentUpload?.summary }}</pre>
        </div>
      </UCard>
    </div>

    <!-- Employee Information -->
    <UCard 
      v-if="extractedData.employee && Object.keys(extractedData.employee).length > 0" 
      class="border border-gray-200 dark:border-gray-700 shadow-md hover:shadow-lg transition-shadow duration-300 animate-slide-up"
      style="animation-delay: 0.1s"
    >
      <template #header>
        <div class="flex items-center space-x-3">
          <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
            <UIcon name="i-heroicons-user" class="w-5 h-5 text-blue-600 dark:text-blue-400" />
          </div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-white">
            Employee Information
          </h3>
        </div>
      </template>

      <dl class="space-y-3">
        <div 
          v-for="(value, key) in extractedData.employee" 
          :key="key" 
          class="flex justify-between items-center p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
        >
          <dt class="text-sm font-medium text-gray-600 dark:text-gray-400 capitalize">{{ String(key).replace(/_/g, ' ') }}</dt>
          <dd class="font-semibold text-gray-900 dark:text-white">{{ value }}</dd>
        </div>
      </dl>
    </UCard>

    <!-- Employer Information -->
    <UCard 
      v-if="extractedData.employer && Object.keys(extractedData.employer).length > 0" 
      class="border border-gray-200 dark:border-gray-700 shadow-md hover:shadow-lg transition-shadow duration-300 animate-slide-up"
      style="animation-delay: 0.2s"
    >
      <template #header>
        <div class="flex items-center space-x-3">
          <div class="p-2 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
            <UIcon name="i-heroicons-building-office" class="w-5 h-5 text-purple-600 dark:text-purple-400" />
          </div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-white">
            Employer Information
          </h3>
        </div>
      </template>

      <dl class="space-y-3">
        <div 
          v-for="(value, key) in extractedData.employer" 
          :key="key" 
          class="flex justify-between items-center p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
        >
          <dt class="text-sm font-medium text-gray-600 dark:text-gray-400 capitalize">{{ String(key).replace(/_/g, ' ') }}</dt>
          <dd class="font-semibold text-gray-900 dark:text-white">{{ value }}</dd>
        </div>
      </dl>
    </UCard>

    <!-- Pay Period -->
    <UCard 
      v-if="extractedData.pay_period && Object.keys(extractedData.pay_period).length > 0" 
      class="border border-gray-200 dark:border-gray-700 shadow-md hover:shadow-lg transition-shadow duration-300 animate-slide-up"
      style="animation-delay: 0.3s"
    >
      <template #header>
        <div class="flex items-center space-x-3">
          <div class="p-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
            <UIcon name="i-heroicons-calendar" class="w-5 h-5 text-indigo-600 dark:text-indigo-400" />
          </div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-white">
            Pay Period
          </h3>
        </div>
      </template>

      <dl class="space-y-3">
        <div 
          v-for="(value, key) in extractedData.pay_period" 
          :key="key" 
          class="flex justify-between items-center p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
        >
          <dt class="text-sm font-medium text-gray-600 dark:text-gray-400 capitalize">{{ String(key).replace(/_/g, ' ') }}</dt>
          <dd class="font-semibold text-gray-900 dark:text-white">{{ value }}</dd>
        </div>
      </dl>
    </UCard>

    <!-- Totals -->
    <UCard 
      v-if="extractedData.totals && Object.keys(extractedData.totals).length > 0" 
      class="border border-emerald-200 dark:border-emerald-800 shadow-md hover:shadow-lg transition-shadow duration-300 animate-slide-up bg-gradient-to-br from-emerald-50/50 to-green-50/50 dark:from-emerald-950/20 dark:to-green-950/20"
      style="animation-delay: 0.4s"
    >
      <template #header>
        <div class="flex items-center space-x-3">
          <div class="p-2 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg">
            <UIcon name="i-heroicons-currency-dollar" class="w-5 h-5 text-emerald-600 dark:text-emerald-400" />
          </div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-white">
            Payment Totals
          </h3>
        </div>
      </template>

      <dl class="space-y-3">
        <div 
          v-for="(value, key) in extractedData.totals" 
          :key="key" 
          class="flex justify-between items-center p-3 rounded-lg hover:bg-emerald-100/50 dark:hover:bg-emerald-900/20 transition-colors"
        >
          <dt class="text-sm font-medium text-gray-600 dark:text-gray-400 capitalize">{{ String(key).replace(/_/g, ' ') }}</dt>
          <dd class="font-bold text-emerald-700 dark:text-emerald-300 text-lg">
            <template v-if="typeof value === 'number'">
              ${{ value.toFixed(2) }}
            </template>
            <template v-else>
              {{ value }}
            </template>
          </dd>
        </div>
      </dl>
    </UCard>

    <!-- Actions -->
    <div class="flex justify-between items-center pt-6 animate-fade-in" style="animation-delay: 0.5s">
      <UButton
        color="gray"
        variant="outline"
        size="lg"
        @click="handleStartOver"
        :disabled="isApproving"
        class="border-2 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
      >
        <template #leading>
          <UIcon name="i-heroicons-arrow-path" />
        </template>
        Upload Another
      </UButton>

      <UButton
        v-if="!uploadStore.currentUpload?.approved"
        size="xl"
        :loading="isApproving"
        @click="handleApprove"
        class="px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 shadow-lg transition-all duration-300"
      >
        <template #leading>
          <UIcon name="i-heroicons-check-circle" class="w-5 h-5" />
        </template>
        Approve & Complete
      </UButton>

      <UButton
        v-else
        size="xl"
        @click="handleStartOver"
        class="px-8 py-3 bg-gradient-to-r from-sky-600 to-blue-500 hover:from-sky-700 hover:to-blue-600 shadow-lg transition-all duration-300"
      >
        <template #leading>
          <UIcon name="i-heroicons-document-plus" class="w-5 h-5" />
        </template>
        Upload Another Document
      </UButton>
    </div>
  </div>
</template>
