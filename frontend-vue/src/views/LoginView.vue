<script setup>
import LoginForm from '../components/LoginForm.vue';
</script>

<template>
  <div class="min-vh-100" style="background-color: #f8f9fa;">
    <LoginForm />
  </div>
</template>

<style scoped>
.login-view {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>