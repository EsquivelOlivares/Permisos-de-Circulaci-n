<script setup>
import { ref } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';
import { validarRutSimple, limpiarRut } from '../utils/rut';

const authStore = useAuthStore();
const router = useRouter();

const rut = ref('');
const password = ref('');
const error = ref('');
const cargando = ref(false);

// FUNCIÓN PARA FORMATEAR RUT
const onRutInput = (event) => {
  let value = event.target.value;
  
  value = value.replace(/[^0-9kK]/g, '');
  
  if (value.length > 9) {
    value = value.slice(0, 9);
  }
  
  if (value.length >= 2) {
    const cuerpo = value.slice(0, -1);
    const dv = value.slice(-1);
    const cuerpoFormateado = cuerpo.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    rut.value = `${cuerpoFormateado}-${dv}`;
  } else {
    rut.value = value;
  }
};

const handleSubmit = async () => {
  // Validar RUT
  if (!validarRutSimple(rut.value)) {
    error.value = 'RUT inválido';
    return;
  }
  
  console.log('1. Iniciando handleSubmit');
  console.log('2. RUT:', rut.value);
  console.log('3. Password:', password.value);
  
  if (!rut.value || !password.value) {
    error.value = 'Por favor completa todos los campos';
    return;
  }
  
  cargando.value = true;
  error.value = '';
  
  try {
    console.log('4. Llamando a authStore.login...');
    // IMPORTANTE: Enviar el RUT tal como está (con formato)
    const result = await authStore.login(rut.value, password.value);
    console.log('5. Resultado:', result);
    
    if (result.success) {
      console.log('6. Login exitoso, redirigiendo...');
      router.push('/');
    } else {
      console.log('7. Login falló:', result.error);
      error.value = result.error;
    }
  } catch (e) {
    console.log('8. Error inesperado:', e);
    error.value = 'Error inesperado al conectar con el servidor';
  } finally {
    cargando.value = false;
  }
};


</script>

<template>
  <div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0 rounded-4">
          <div class="card-body p-5">
            <!-- Logo o título -->
            <div class="text-center mb-4">
              <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                <span class="fs-1">🚗</span>
              </div>
              <h2 class="fw-bold text-primary">Permisos de Circulación</h2>
              <p class="text-muted">Sistema de gestión municipal</p>
            </div>

            <!-- Formulario -->
            <form @submit.prevent="handleSubmit">
              <!-- RUT -->
              <div class="mb-3">
                <label for="rut" class="form-label fw-semibold">RUT</label>
                <input 
                  id="rut"
                  v-model="rut"
                  @input="onRutInput"
                  type="text"
                  placeholder="12.345.678-9"
                  :disabled="cargando"
                  class="form-control"
                >
              </div>

              <!-- Contraseña -->
              <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Contraseña</label>
                <input 
                  type="password" 
                  class="form-control form-control-lg" 
                  id="password"
                  v-model="password"
                  placeholder="••••••"
                  :disabled="cargando"
                >
              </div>

              <!-- Mensaje de error -->
              <div v-if="error" class="alert alert-danger" role="alert">
                {{ error }}
              </div>

              <!-- Botón -->
              <button 
                type="submit" 
                class="btn btn-primary btn-lg w-100 mb-3"
                :disabled="cargando"
              >
                <span v-if="cargando">
                  <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                  Ingresando...
                </span>
                <span v-else>Ingresar</span>
              </button>

              <!-- Link de registro -->
              <p class="text-center mb-0">
                ¿No tienes cuenta? 
                <router-link to="/registro" class="text-primary text-decoration-none fw-semibold">
                  Regístrate aquí
                </router-link>
              </p>
            </form>
          </div>
        </div>
        
        <!-- Footer -->
        <p class="text-center text-muted mt-4">
          © 2026 - Sistema de Permisos de Circulación
        </p>
      </div>
    </div>
  </div>
</template>