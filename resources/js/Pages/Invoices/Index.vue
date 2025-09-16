<template>
  <AppLayout>
    <div class="px-4 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-2xl font-semibold text-gray-900">Invoices</h1>
          <p class="mt-2 text-sm text-gray-700">
            A list of all your invoices including their details and status.
          </p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
          <a href="/invoices/create" class="btn-primary">
            Create Invoice
          </a>
        </div>
      </div>

      <!-- Success Message -->
      <div v-if="$page.props.flash?.success" class="mt-4 rounded-md bg-green-50 p-4">
        <div class="text-sm text-green-700">
          {{ $page.props.flash.success }}
        </div>
      </div>

      <!-- Invoice Table -->
      <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
          <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
              <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wide">
                      Invoice Number
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wide">
                      Client
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wide">
                      Amount
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wide">
                      Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wide">
                      Due Date
                    </th>
                    <th class="relative px-6 py-3">
                      <span class="sr-only">Actions</span>
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="invoice in invoices" :key="invoice.id">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                      {{ invoice.invoice_number }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {{ invoice.client_name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      ${{ formatCurrency(invoice.total_amount) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="statusClass(invoice.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                        {{ invoice.status }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {{ formatDate(invoice.due_date) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                      <div class="flex space-x-2">
                        <a :href="`/invoices/${invoice.id}`" class="text-primary-500 hover:text-primary-600">
                          View
                        </a>
                        <a :href="`/invoices/${invoice.id}/edit`" class="text-accent-500 hover:text-accent-600">
                          Edit
                        </a>
                        <a :href="`/invoices/${invoice.id}/pdf`" class="text-green-600 hover:text-green-700">
                          PDF
                        </a>
                        <button @click="deleteInvoice(invoice.id)" class="text-red-600 hover:text-red-700">
                          Delete
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script>
import AppLayout from '../Layout/AppLayout.vue'
import { router } from '@inertiajs/vue3'

export default {
  components: {
    AppLayout
  },
  props: {
    invoices: Array
  },
  methods: {
    formatCurrency(amount) {
      return parseFloat(amount).toFixed(2)
    },
    formatDate(date) {
      return new Date(date).toLocaleDateString()
    },
    statusClass(status) {
      const classes = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'paid': 'bg-green-100 text-green-800',
        'overdue': 'bg-red-100 text-red-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    },
    deleteInvoice(id) {
      if (confirm('Are you sure you want to delete this invoice?')) {
        router.delete(`/invoices/${id}`)
      }
    }
  }
}
</script>