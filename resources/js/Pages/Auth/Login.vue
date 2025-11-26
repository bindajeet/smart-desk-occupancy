<template>
  <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
    <div v-if="$page.props.jetstream.canLogin" class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
      <form @submit.prevent="submit">
        <!-- Existing email/password fields -->
        <div class="mt-4">
          <JetLabel for="email" value="Email" />
          <JetInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" required autofocus />
        </div>
        <div class="mt-4">
          <JetLabel for="password" value="Password" />
          <JetInput id="password" type="password" class="mt-1 block w-full" v-model="form.password" required autocomplete="current-password" />
        </div>
        <!-- Add Tenant Select for non-super -->
        <div v-if="needsTenantSelect" class="mt-4">
          <JetLabel for="tenant_id" value="Select Office" />
          <select v-model="form.tenant_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <option value="">Choose Tenant</option>
            <option v-for="tenant in tenants" :key="tenant.id" :value="tenant.id">{{ tenant.name }}</option>
          </select>
        </div>
        <div class="flex items-center justify-end mt-4">
          <JetButton class="ml-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
            Log in
          </JetButton>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { JetButton, JetInput, JetLabel } from '@/Jetstream';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const props = defineProps({ tenants: Array, canLogin: Boolean });
const needsTenantSelect = computed(() => !page.props.auth.user || page.props.auth.user.role !== 'super_admin');

const form = useForm({
  email: '',
  password: '',
  tenant_id: ''
});

const submit = () => {
  form.post('/login', { onFinish: () => form.reset() });
};
</script>