<script setup lang="ts">
// Test if store works
try {
  const uploadStore = useUploadStore()
  console.log('Store loaded:', uploadStore)
} catch (e) {
  console.error('Store error:', e)
}
</script>

<template>
  <div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-4xl font-bold mb-4">DocuFlow</h1>
      <p>Testing basic setup...</p>
      
      <UCard class="mt-8">
        <p>If you see this card, Nuxt UI is working!</p>
      </UCard>
    </div>
  </div>
</template>
