<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, Head } from '@inertiajs/vue3'

const props = defineProps({ supplier: Object })

const form = useForm({
  name: props.supplier.name,
  email: props.supplier.email,
  phone: props.supplier.phone
})

function submit() {
  form.put(`/suppliers/${props.supplier.id}`)
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Edit Supplier" />

    <div class="p-6 max-w-lg mx-auto">
      <h1 class="text-2xl font-semibold text-gray-800 mb-6">Edit Supplier</h1>

      <form @submit.prevent="submit" class="space-y-5 bg-[#fdfaf6] p-6 rounded-2xl shadow-sm border border-gray-100">

        <!-- NAME -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Supplier Name</label>
          <input v-model="form.name" placeholder="Enter supplier name"
                 class="w-full border border-gray-300 p-2 rounded-lg shadow-sm focus:ring-2 focus:ring-[#e8dccf] focus:outline-none" />
          <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">
            {{ form.errors.name }}
          </div>
        </div>

        <!-- EMAIL -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input v-model="form.email" type="email" placeholder="Enter supplier email"
                 class="w-full border border-gray-300 p-2 rounded-lg shadow-sm focus:ring-2 focus:ring-[#e8dccf] focus:outline-none" />
          <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">
            {{ form.errors.email }}
          </div>
        </div>

        <!-- PHONE -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
          <input v-model="form.phone" placeholder="Enter supplier phone"
                 class="w-full border border-gray-300 p-2 rounded-lg shadow-sm focus:ring-2 focus:ring-[#e8dccf] focus:outline-none" />
          <div v-if="form.errors.phone" class="text-red-500 text-xs mt-1">
            {{ form.errors.phone }}
          </div>
        </div>

        <!-- SUBMIT BUTTON -->
        <button type="submit"
                class="w-full bg-[#e8dccf] hover:bg-[#d6c6b0] text-gray-800 font-medium px-4 py-2 rounded-xl shadow transition">
          Update Supplier
        </button>

      </form>
    </div>
  </AuthenticatedLayout>
</template>