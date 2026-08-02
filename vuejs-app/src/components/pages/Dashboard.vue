<!-- <template>
  <div class="alert alert-success" role="alert">
    <p><strong>Name:</strong> {{ userStore.name }}</p>
    <p><strong>Email:</strong> {{ userStore.email }}</p>
    You are logged in successfully. This is your dashboard.
    <router-link :to="{ name: 'auth.signout' }"><i class="fas fa-sign-out-alt text-danger"></i></router-link>
  </div>
</template> -->
<script setup>
import { useUserStore } from "@/stores/user";

const userStore = useUserStore();
</script>
<template>
  <div class="alert alert-success" role="alert">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0">Welcome To Dashboard</h4>

      <router-link
        :to="{ name: 'auth.signout' }"
        class="text-danger"
        title="Logout">
        <i class="fas fa-sign-out-alt fa-lg"></i>
      </router-link>
    </div>
    <p><strong>Name:</strong> {{ userStore.name }}</p>
    <p><strong>Email:</strong> {{ userStore.email }}</p>
  </div>
</template>
