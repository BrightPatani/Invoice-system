<template>
  <AppLayout>
    <div class="px-4 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-2xl font-semibold text-gray-900">Edit Invoice</h1>
        <p class="mt-2 text-sm text-gray-700">
          Update the invoice details below.
        </p>
      </div>

      <!-- Form -->
      <form @submit.prevent="submit" class="space-y-8 divide-y divide-gray-200">
        <div class="space-y-8 divide-y divide-gray-200">
          <!-- Invoice Details -->
          <div>
            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
              <div class="sm:col-span-2">
                <label for="invoice_number" class="block text-sm font-medium text-gray-700">
                  Invoice Number
                </label>
                <input
                  type="text"
                  v-model="form.invoice_number"
                  id="invoice_number"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                />
                <p v-if="errors.invoice_number" class="mt-1 text-sm text-red-600">
                  {{ errors.invoice_number }}
                </p>
              </div>

              <div class="sm:col-span-2">
                <label for="issue_date" class="block text-sm font-medium text-gray-700">
                  Issue Date
                </label>
                <input
                  type="date"
                  v-model="form.issue_date"
                  id="issue_date"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                />
                <p v-if="errors.issue_date" class="mt-1 text-sm text-red-600">
                  {{ errors.issue_date }}
                </p>
              </div>

              <div class="sm:col-span-2">
                <label for="due_date" class="block text-sm font-medium text-gray-700">
                  Due Date
                </label>
                <input
                  type="date"
                  v-model="form.due_date"
                  id="due_date"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                />
                <p v-if="errors.due_date" class="mt-1 text-sm text-red-600">
                  {{ errors.due_date }}
                </p>
              </div>

              <div class="sm:col-span-3">
                <label for="client_name" class="block text-sm font-medium text-gray-700">
                  Client Name
                </label>
                <input
                  type="text"
                  v-model="form.client_name"
                  id="client_name"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                />
                <p v-if="errors.client_name" class="mt-1 text-sm text-red-600">
                  {{ errors.client_name }}
                </p>
              </div>

              <div class="sm:col-span-2">
                <label for="status" class="block text-sm font-medium text-gray-700">
                  Status
                </label>
                <select
                  v-model="form.status"
                  id="status"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                >
                  <option value="pending">Pending</option>
                  <option value="paid">Paid</option>
                  <option value="overdue">Overdue</option>
                </select>
              </div>

              <div class="sm:col-span-1">
                <label for="tax_rate" class="block text-sm font-medium text-gray-700">
                  Tax Rate (%)
                </label>
                <input
                  type="number"
                  v-model="form.tax_rate"
                  id="tax_rate"
                  step="0.01"
                  min="0"
                  max="100"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                />
              </div>

              <div class="sm:col-span-6">
                <label for="description" class="block text-sm font-medium text-gray-700">
                  Description
                </label>
                <textarea
                  v-model="form.description"
                  id="description"
                  rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                ></textarea>
              </div>
            </div>
          </div>

          <!-- Invoice Items -->
          <div class="pt-8">
            <div class="flex justify-between items-center mb-6">
              <h3 class="text-lg leading-6 font-medium text-gray-900">Invoice Items</h3>
              <button
                type="button"
                @click="addItem"
                class="btn-secondary"
              >
                Add Item
              </button>
            </div>

            <div class="space-y-4">
              <div
                v-for="(item, index) in form.items"
                :key="index"
                class="bg-gray-50 p-4 rounded-lg border border-gray-200"
              >
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-5">
                  <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">
                      Description
                    </label>
                    <input
                      type="text"
                      v-model="item.description"
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                    />
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700">
                      Quantity
                    </label>
                    <input
                      type="number"
                      v-model="item.quantity"
                      min="1"
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                    />
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700">
                      Unit Price ($)
                    </label>
                    <input
                      type="number"
                      v-model="item.unit_price"
                      step="0.01"
                      min="0"
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                    />
                  </div>
                  <div class="flex items-end">
                    <div class="flex-1">
                      <label class="block text-sm font-medium text-gray-700">
                        Total ($)
                      </label>
                      <input
                        type="text"
                        :value="(item.quantity * item.unit_price).toFixed(2)"
                        readonly
                        class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm sm:text-sm"
                      />
                    </div>
                    <button
                      type="button"
                      @click="removeItem(index)"
                      class="ml-2 text-red-600 hover:text-red-700"
                    >
                      <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Invoice Summary -->
            <div class="mt-6 bg-white p-6 rounded-lg border border-gray-200">
              <h4 class="text-lg font-medium text-gray-900 mb-4">Invoice Summary</h4>
              <div class="space-y-2">
                <div class="flex justify-between">
                  <span class="text-gray-600">Subtotal:</span>
                  <span class="font-medium">${{ subtotal.toFixed(2) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Tax ({{ form.tax_rate }}%):</span>
                  <span class="font-medium">${{ taxAmount.toFixed(2) }}</span>
                </div>
                <div class="flex justify-between border-t pt-2">
                  <span class="text-lg font-semibold">Total:</span>
                  <span class="text-lg font-semibold text-primary-600">${{ total.toFixed(2) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Notes -->
          <div class="pt-8">
            <div class="sm:col-span-6">
              <label for="notes" class="block text-sm font-medium text-gray-700">
                Notes
              </label>
              <textarea
                v-model="form.notes"
                id="notes"
                rows="3"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                placeholder="Additional notes or payment terms..."
              ></textarea>
            </div>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="pt-8">
          <div class="flex justify-end space-x-3">
            <a href="/invoices" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
              Cancel
            </a>
            <button
              type="submit"
              :disabled="processing"
              class="btn-primary"
            >
              {{ processing ? 'Updating...' : 'Update Invoice' }}
            </button>
          </div>
        </div>
      </form>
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
    invoice: Object
  },
  data() {
    return {
      processing: false,
      form: {
        invoice_number: this.invoice.invoice_number,
        issue_date: this.invoice.issue_date,
        due_date: this.invoice.due_date,
        client_name: this.invoice.client_name,
        description: this.invoice.description || '',
        tax_rate: this.invoice.tax_rate,
        status: this.invoice.status,
        notes: this.invoice.notes || '',
        items: this.invoice.items.map(item => ({
          id: item.id,
          description: item.description,
          quantity: item.quantity,
          unit_price: item.unit_price
        }))
      },
      errors: {}
    }
  },
  computed: {
    subtotal() {
      return this.form.items.reduce((sum, item) => {
        return sum + (item.quantity * item.unit_price)
      }, 0)
    },
    taxAmount() {
      return this.subtotal * (this.form.tax_rate / 100)
    },
    total() {
      return this.subtotal + this.taxAmount
    }
  },
  methods: {
    addItem() {
      this.form.items.push({
        description: '',
        quantity: 1,
        unit_price: 0
      })
    },
    removeItem(index) {
      if (this.form.items.length > 1) {
        this.form.items.splice(index, 1)
      }
    },
    submit() {
      this.processing = true
      this.errors = {}

      router.put(`/invoices/${this.invoice.id}`, this.form, {
        onError: (errors) => {
          this.errors = errors
          this.processing = false
        },
        onFinish: () => {
          this.processing = false
        }
      })
    }
  }
}
</script>