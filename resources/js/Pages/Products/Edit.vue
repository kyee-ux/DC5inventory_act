<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, Head } from '@inertiajs/vue3'

const props = defineProps({
  product: Object,
  suppliers: Array
})

const form = useForm({
  name: props.product.name,
  price: Number(props.product.price) || 0,
  supplier_id: props.product.supplier_id,
  stock: Number(props.product.inventory?.quantity) || 0
})

function submit() {
  form.put(`/products/${props.product.id}`, {
    onError: (errors) => {
      console.error('Validation errors:', errors);
    }
  })
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Edit Product" />

    <div class="p-6 max-w-lg mx-auto">
      <h1 class="text-2xl font-semibold text-gray-800 mb-6">Edit Product</h1>

      <form @submit.prevent="submit" class="space-y-5 bg-[#fdfaf6] p-6 rounded-2xl shadow-sm border border-gray-100">

        <!-- NAME -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
          <input v-model="form.name"
                 placeholder="Enter product name"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8dccf] transition" />
          <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">
            {{ form.errors.name }}
          </div>
        </div>

        <!-- PRICE -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
          <input v-model="form.price" type="number" min="0"
                 placeholder="Enter price"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8dccf] transition" />
          <div v-if="form.errors.price" class="text-red-500 text-xs mt-1">
            {{ form.errors.price }}
          </div>
        </div>

        <!-- SUPPLIER -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
          <select v-model="form.supplier_id"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8dccf] transition">
            <option value="">Select Supplier</option>
            <option v-for="s in suppliers" :key="s.id" :value="s.id">
              {{ s.name }}
            </option>
          </select>
          <div v-if="form.errors.supplier_id" class="text-red-500 text-xs mt-1">
            {{ form.errors.supplier_id }}
          </div>
        </div>

        <!-- STOCK -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity</label>
          <input v-model="form.stock" type="number" min="0"
                 placeholder="Enter stock quantity"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8dccf] transition" />
          <div v-if="form.errors.stock" class="text-red-500 text-xs mt-1">
            {{ form.errors.stock }}
          </div>
        </div>

        <!-- SUBMIT -->
        <button type="submit"
                class="w-full bg-[#e8dccf] text-gray-800 font-medium px-4 py-2 rounded-xl shadow-sm hover:shadow transition">
          Update Product
        </button>

      </form>
    </div>
  </AuthenticatedLayout>
</template>