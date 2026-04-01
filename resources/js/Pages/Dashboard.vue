<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'

defineProps({
  totalProducts: Number,
  totalSuppliers: Number,
  lowStocks: {
    type: Array,
    default: () => []
  }
})
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>

    <!-- HEADER -->
    <template #header>
      <div class="flex justify-between items-center">
        <div>
          <h2 class="text-2xl font-semibold text-gray-800">Dashboard</h2>
          <p class="text-sm text-gray-400">
            {{ new Date().toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' }) }}
          </p>
        </div>
      </div>
    </template>

    <div class="p-6 bg-[#fdfaf6] min-h-screen space-y-10">

      <!-- STATS (NEW STYLE) -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- CARD -->
        <div class="p-6 rounded-2xl bg-[#f6efe7] shadow-sm hover:shadow-md transition space-y-4">
          <div class="flex justify-between items-center">
            <span class="text-gray-500 text-sm">Products</span>
            <span class="bg-[#e8dccf] px-2 py-1 rounded text-xs">📦</span>
          </div>
          <h1 class="text-4xl font-semibold text-gray-800">
            {{ totalProducts }}
          </h1>
        </div>

        <!-- CARD -->
        <div class="p-6 rounded-2xl bg-[#f6efe7] shadow-sm hover:shadow-md transition space-y-4">
          <div class="flex justify-between items-center">
            <span class="text-gray-500 text-sm">Suppliers</span>
            <span class="bg-[#e8dccf] px-2 py-1 rounded text-xs">👥</span>
          </div>
          <h1 class="text-4xl font-semibold text-gray-800">
            {{ totalSuppliers }}
          </h1>
        </div>

      </div>

      <!-- LOW STOCK (NEW STRUCTURE) -->
      <div class="space-y-4">

        <!-- TITLE -->
        <div class="flex justify-between items-center">
          <h3 class="text-lg font-semibold text-gray-700">
            Low Stock Items
          </h3>

          <span class="text-sm bg-[#e8dccf] px-3 py-1 rounded-full text-gray-700">
            {{ lowStocks.length }} items
          </span>
        </div>

        <!-- LIST STYLE INSTEAD OF HEAVY TABLE -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 divide-y divide-gray-100">

          <!-- ITEMS -->
          <div 
            v-for="item in lowStocks" 
            :key="item.id"
            class="flex justify-between items-center px-6 py-4 hover:bg-[#faf6f1] transition"
          >
            <div>
              <p class="text-gray-800 font-medium">
                {{ item.product?.name }}
              </p>
              <p class="text-sm text-gray-400">
                {{ item.quantity }} units left
              </p>
            </div>

            <span class="text-xs px-3 py-1 rounded-full bg-[#f3d6d0] text-[#a94442]">
              Low
            </span>
          </div>

          <!-- EMPTY -->
          <div v-if="lowStocks.length === 0" class="p-6 text-center text-gray-400">
            All stocks are good ✨
          </div>

        </div>

      </div>

    </div>
  </AuthenticatedLayout>
</template>