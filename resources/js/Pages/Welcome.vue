<template>
  <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 selection:bg-red-500 selection:text-white">
    <div v-if="canLogin" class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
      <Link
        v-if="canRegister"
        :href="route('register')"
        class="font-semibold text-gray-600 hover:text-gray-900"
      >
        Register
      </Link>

      <Link
        v-if="$page.props.auth.user"
        :href="route('dashboard')"
        class="font-semibold text-gray-600 hover:text-gray-900 ml-4"
      >
        Dashboard
      </Link>

      <template v-else>
        <Link
          :href="route('login')"
          class="font-semibold text-gray-600 hover:text-gray-900 ml-4"
        >
          Log in
        </Link>
      </template>
    </div>

    <div class="max-w-7xl mx-auto p-6 lg:p-8">
      <div class="flex justify-center">
        <h1 class="text-4xl font-bold text-gray-900">Smart Desk Occupancy</h1>
      </div>

      <div class="mt-16">
        <p class="text-lg text-gray-600">Welcome to your office space management system. Live occupancy, bookings, and analytics.</p>
      </div>

      <div class="mt-8 bg-white overflow-hidden shadow sm:rounded-lg">
        <div class="bg-white px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Quick Stats</h3>
          <div class="mt-2 max-w-xl text-sm text-gray-500">
            <p>Desks monitored: {{ desksCount }}</p>
            <p>Free seats: {{ freeSeats }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const props = defineProps({
  canLogin: Boolean,
  canRegister: Boolean,
  laravelVersion: String,
  phpVersion: String,
  desksCount: Number,
  freeSeats: Number,
});
</script>