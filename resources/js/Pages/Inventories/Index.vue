<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({
  inventories: {
    type: Array,
    default: () => []
  }
})
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Inventory" />

    <div class="p-6 bg-[#fdfaf6] min-h-screen space-y-6">

      <!-- HEADER -->
      <div class="flex justify-between items-center">
        <div>
          <h1 class="text-2xl font-semibold text-gray-800">Inventory</h1>
          <p class="text-sm text-gray-400">Stock management</p>
        </div>

        <Link href="/inventories/create"
              class="bg-[#e8dccf] text-gray-800 px-4 py-2 rounded-xl text-sm hover:shadow-md transition">
          + Add Inventory
        </Link>
      </div>

      <!-- TABLE -->
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="overflow-x-auto">
          <table class="w-full text-sm">

            <!-- HEAD -->
            <thead class="bg-[#f9f5f0] text-gray-500">
              <tr>
                <th class="px-6 py-3 text-left font-medium">Product</th>
                <th class="px-6 py-3 text-center font-medium">Quantity</th>
                <th class="px-6 py-3 text-left font-medium">Location</th>
                <th class="px-6 py-3 text-center font-medium">Status</th>
                <th class="px-6 py-3 text-center font-medium">Actions</th>
              </tr>
            </thead>

            <!-- BODY -->
            <tbody class="divide-y divide-gray-100">

              <tr 
                v-for="i in inventories" 
                :key="i.id"
                class="hover:bg-[#faf6f1] transition"
              >
                
                <!-- PRODUCT -->
                <td class="px-6 py-4 font-medium text-gray-800">
                  {{ i.product?.name }}
                </td>

                <!-- QUANTITY -->
                <td class="px-6 py-4 text-center font-semibold">
                  {{ i.quantity }}
                </td>

                <!-- LOCATION -->
                <td class="px-6 py-4 text-gray-500">
                  {{ i.location }}
                </td>

                <!-- STATUS -->
                <td class="px-6 py-4 text-center">
                  <span 
                    class="px-3 py-1 text-xs rounded-full"
                    :class="{
                      'bg-[#e8f0e6] text-green-700': i.quantity > 10,
                      'bg-[#f3d6d0] text-[#a94442]': i.quantity <= 10
                    }"
                  >
                    {{ i.quantity > 10 ? 'OK' : 'Low' }}
                  </span>
                </td>

                <!-- ACTIONS -->
                <td class="px-6 py-4 flex justify-center gap-2">
                  <Link :href="`/inventories/${i.id}/edit`"
                        class="px-3 py-1 rounded-lg bg-[#e8dccf] text-gray-700 text-xs hover:shadow transition">
                    Edit
                  </Link>

                  <Link :href="`/inventories/${i.id}`"
                        method="delete"
                        as="button"
                        @click="e => { if(!confirm('Delete this inventory?')) e.preventDefault() }"
                        class="px-3 py-1 rounded-lg bg-[#f3d6d0] text-[#a94442] text-xs hover:shadow transition">
                    Delete
                  </Link>
                </td>

              </tr>

              <!-- EMPTY -->
              <tr v-if="inventories.length === 0">
                <td colspan="5" class="px-6 py-6 text-center text-gray-400">
                  No inventory yet ✨
                </td>
              </tr>

            </tbody>

          </table>
        </div>

      </div>

    </div>
  </AuthenticatedLayout>
</template>