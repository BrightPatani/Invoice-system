<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <h1 class="text-xl font-bold text-primary-500">Invoice System</h1>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <span class="text-gray-700">{{ $page.props.auth.user?.name }}</span>
            <form @submit.prevent="logout" class="inline">
              <button type="submit" class="text-gray-500 hover:text-gray-700">
                Logout
              </button>
            </form>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <slot />
    </main>
  </div>
</template>

<script>
import { router } from '@inertiajs/vue3'

export default {
  methods: {
    logout() {
      router.post('/logout')
    }
  }
}
</script>