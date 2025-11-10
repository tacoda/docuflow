<script setup>
const error = ref(null);

onErrorCaptured((err) => {
  console.error("App error:", err);
  error.value = err;
  return false;
});
</script>

<template>
  <div class="wrapper min-h-screen bg-gray-100">
    <NuxtRouteAnnouncer />
    <Transition name="fade" mode="out-in">
      <div
        v-if="error"
        class="min-h-screen flex items-center justify-center bg-red-50 dark:bg-red-950 p-6"
      >
        <div
          class="max-w-2xl w-full bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-8 animate-scale-in"
        >
          <div class="flex items-start space-x-4">
            <div class="flex-shrink-0">
              <UIcon
                name="i-heroicons-exclamation-triangle"
                class="w-12 h-12 text-red-500"
              />
            </div>
            <div class="flex-1">
              <h1
                class="text-2xl font-bold text-red-600 dark:text-red-400 mb-4"
              >
                Application Error
              </h1>
              <pre
                class="whitespace-pre-wrap text-sm text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-900 rounded-lg p-4 overflow-auto max-h-96"
                >{{ error }}</pre
              >
            </div>
          </div>
        </div>
      </div>
      <NuxtPage v-else />
    </Transition>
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

.wrapper {
  background-color: #f7f7f7;
}
</style>
