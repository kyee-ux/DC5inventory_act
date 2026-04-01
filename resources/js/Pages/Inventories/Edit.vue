<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, Head } from '@inertiajs/vue3'

const props = defineProps({
  inventory: Object,
  products: Array
})

const form = useForm({
  product_id: props.inventory.product_id,
  quantity: props.inventory.quantity,
  location: props.inventory.location
})

function submit() {
  form.put(`/inventories/${props.inventory.id}`)
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Edit Inventory" />

    <div class="p-6 max-w-lg mx-auto">
      <h1 class="text-2xl font-semibold text-gray-800 mb-6">Edit Inventory</h1>

      <form @submit.prevent="submit" class="space-y-5 bg-[#fdfaf6] p-6 rounded-2xl shadow-sm border border-gray-100">

        <!-- Product Select -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
          <select v-model="form.product_id"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8dccf] transition">
            <option v-for="p in products" :key="p.id" :value="p.id">
              {{ p.name }}
            </option>
          </select>
          <div v-if="form.errors.product_id" class="text-red-500 text-xs mt-1">
            {{ form.errors.product_id }}
          </div>
        </div>

        <!-- Quantity -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
          <input v-model="form.quantity" type="number" min="0"
                 placeholder="Enter quantity"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8dccf] transition" />
          <div v-if="form.errors.quantity" class="text-red-500 text-xs mt-1">
            {{ form.errors.quantity }}
          </div>
        </div>

        <!-- Location -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
          <input v-model="form.location"
                 placeholder="Enter location"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8dccf] transition" />
          <div v-if="form.errors.location" class="text-red-500 text-xs mt-1">
            {{ form.errors.location }}
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full bg-[#e8dccf] text-gray-800 font-medium px-4 py-2 rounded-xl shadow-sm hover:shadow transition">
          Update Inventory
        </button>

      </form>
    </div>
  </AuthenticatedLayout>
</template>