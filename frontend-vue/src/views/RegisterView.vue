<script setup>
import RegisterForm from '../components/RegisterForm.vue';
</script>

<template>
  <div class="register-view">
    <RegisterForm />
  </div>
</template>

<style scoped>
.register-view {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>