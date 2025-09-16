<template>
  <AppLayout>
    <div class="px-4 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="mb-8 flex justify-between items-center">
        <div>
          <h1 class="text-2xl font-semibold text-gray-900">Invoice {{ invoice.invoice_number }}</h1>
          <p class="mt-2 text-sm text-gray-700">
            Invoice details and items
          </p>
        </div>
        <div class="flex space-x-3">
          <a :href="`/invoices/${invoice.id}/edit`" class="btn-secondary">
            Edit Invoice
          </a>
          <a :href="`/invoices/${invoice.id}/pdf`" class="btn-primary">
            Download PDF
          </a>
        </div>
      </div>

      <!-- Invoice Card -->
      <div class="bg-white shadow-lg rounded-lg overflow-hidden" style="border-top: 4px solid #003686;">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-8 py-6 text-white">
          <div class="flex justify-between items-start">
            <div>
              <h2 class="text-3xl font-bold">INVOICE</h2>
              <p class="text-primary-100 mt-1">{{ invoice.invoice_number }}</p>
            </div>
            <div class="text-right">
              <div class="bg-white bg-opacity-20 rounded-lg px-4 py-2">
                <span :class="statusBadgeClass(invoice.status)" class="inline-flex px-3 py-1 text-sm font-semibold rounded-full">
                  {{ invoice.status.toUpperCase() }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Invoice Details -->
        <div class="px-8 py-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <!-- Bill To -->
            <div>
              <h3 class="text-lg font-semibold text-gray-900 mb-3">Bill To:</h3>
              <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xl font-medium text-gray-900">{{ invoice.client_name }}</p>
                <p v-if="invoice.description" class="text-gray-600 mt-2">{{ invoice.description }}</p>
              </div>
            </div>

            <!-- Invoice Info -->
            <div>
              <h3 class="text-lg font-semibold text-gray-900 mb-3">Invoice Information:</h3>
              <div class="space-y-3">
                <div class="flex justify-between">
                  <span class="text-gray-600">Issue Date:</span>
                  <span class="font-medium">{{ formatDate(invoice.issue_date) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Due Date:</span>
                  <span class="font-medium">{{ formatDate(invoice.due_date) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Status:</span>
                  <span :class="statusClass(invoice.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                    {{ invoice.status }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Items Table -->
          <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Items:</h3>
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-primary-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-primary-700 uppercase tracking-wider">
                      Description
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-primary-700 uppercase tracking-wider">
                      Qty
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-primary-700 uppercase tracking-wider">
                      Unit Price
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-primary-700 uppercase tracking-wider">
                      Total
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="item in invoice.items" :key="item.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ item.description }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                      {{ item.quantity }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                      ${{ formatCurrency(item.unit_price) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right font-medium">
                      ${{ formatCurrency(item.total) }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Totals Section -->
          <div class="flex justify-end mb-8">
            <div class="w-full max-w-sm">
              <div class="bg-gray-50 p-6 rounded-lg space-y-3">
                <div class="flex justify-between text-gray-600">
                  <span>Subtotal:</span>
                  <span class="font-medium">${{ formatCurrency(invoice.subtotal) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                  <span>Tax ({{ invoice.tax_rate }}%):</span>
                  <span class="font-medium">${{ formatCurrency(invoice.tax_amount) }}</span>
                </div>
                <div class="flex justify-between text-xl font-bold text-gray-900 border-t border-gray-300 pt-3">
                  <span>Total:</span>
                  <span class="text-accent-500">${{ formatCurrency(invoice.total_amount) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Notes Section -->
          <div v-if="invoice.notes" class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Notes:</h3>
            <div class="bg-yellow-50 border-l-4 border-accent-500 p-4 rounded-r-lg">
              <p class="text-gray-700">{{ invoice.notes }}</p>
            </div>
          </div>

          <!-- Footer -->
          <div class="border-t border-gray-200 pt-6 text-center">
            <p class="text-sm text-gray-500">
              Thank you for your business!
            </p>
          </div>
        </div>
      </div>

      <!-- Back Button -->
      <div class="mt-6">
        <a href="/invoices" class="text-primary-500 hover:text-primary-600 font-medium">
          ← Back to Invoices
        </a>
      </div>
    </div>
  </AppLayout>
</template>

<script>
import AppLayout from '../Layout/AppLayout.vue'

export default {
  components: {
    AppLayout
  },
  props: {
    invoice: Object
  },
  methods: {
    formatCurrency(amount) {
      return parseFloat(amount).toFixed(2)
    },
    formatDate(date) {
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      })
    },
    statusClass(status) {
      const classes = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'paid': 'bg-green-100 text-green-800',
        'overdue': 'bg-red-100 text-red-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    },
    statusBadgeClass(status) {
      const classes = {
        'pending': 'bg-yellow-500 text-white',
        'paid': 'bg-green-500 text-white',
        'overdue': 'bg-red-500 text-white'
      }
      return classes[status] || 'bg-gray-500 text-white'
    }
  }
}
</script>