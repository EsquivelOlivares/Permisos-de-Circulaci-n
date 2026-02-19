<script setup>
import { ref } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';
import { validarRutSimple, formatearRut, limpiarRut } from '../utils/rut';

const authStore = useAuthStore();
const router = useRouter();

const formData = ref({
  rut: '',
  nombre: '',
  apellido: '',
  email: '',
  telefono: '',
  direccion: '',
  comuna: '',
  password: '',
  password2: ''
});

const onRutInput = (event) => {
  let value = event.target.value;
  
  // Eliminar caracteres no válidos (solo números y K)
  value = value.replace(/[^0-9kK]/g, '');
  
  // Limitar largo
  if (value.length > 9) {
    value = value.slice(0, 9);
  }
  
  // Formatear automáticamente si tiene al menos 2 caracteres
  if (value.length >= 2) {
    const cuerpo = value.slice(0, -1);
    const dv = value.slice(-1);
    
    // Agregar puntos al cuerpo
    const cuerpoFormateado = cuerpo.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    
    formData.value.rut = `${cuerpoFormateado}-${dv}`;
  } else {
    formData.value.rut = value;
  }
};

const error = ref('');
const cargando = ref(false);

const handleSubmit = async () => {
  // Validar RUT con la versión simple por ahora
  if (!validarRutSimple(formData.value.rut)) {
    error.value = 'RUT inválido';
    return;
  }
  
  // Limpiar RUT antes de enviar (para guardar sin formato)
  formData.value.rut = limpiarRut(formData.value.rut);

  // Validaciones básicas
  if (!formData.value.rut || !formData.value.nombre || !formData.value.apellido || 
      !formData.value.email || !formData.value.password || !formData.value.password2) {
    error.value = 'Por favor completa todos los campos obligatorios';
    return;
  }
  
  if (formData.value.password !== formData.value.password2) {
    error.value = 'Las contraseñas no coinciden';
    return;
  }
  
  if (formData.value.password.length < 6) {
    error.value = 'La contraseña debe tener al menos 6 caracteres';
    return;
  }
  
  cargando.value = true;
  error.value = '';
  
  
  // Crear objeto con datos para enviar
  const userData = {
    rut: formData.value.rut,
    nombre: formData.value.nombre,
    apellido: formData.value.apellido,
    email: formData.value.email,
    telefono: formData.value.telefono || null,
    direccion: formData.value.direccion || null,
    comuna: formData.value.comuna || null,
    password: formData.value.password
  };
  
  const result = await authStore.register(userData);
  
  if (result.success) {
    router.push('/'); // Redirigir al inicio después del registro
  } else {
    error.value = result.error;
  }
  
  cargando.value = false;
};
</script>

<template>
  <div class="register-container">
    <h2>Registro de Usuario</h2>
    
    <form @submit.prevent="handleSubmit">
      <div class="form-row">
        <div class="form-group">
          <label for="rut">RUT *</label>
          <input 
            id="rut"
            v-model="formData.rut"
            @input="onRutInput"
            type="text"
            placeholder="12.345.678-9"
            :disabled="cargando"
            class="form-control"
          >
        </div>
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label for="nombre">Nombre *</label>
          <input 
            id="nombre"
            v-model="formData.nombre"
            type="text"
            :disabled="cargando"
          >
        </div>
        
        <div class="form-group">
          <label for="apellido">Apellido *</label>
          <input 
            id="apellido"
            v-model="formData.apellido"
            type="text"
            :disabled="cargando"
          >
        </div>
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label for="email">Email *</label>
          <input 
            id="email"
            v-model="formData.email"
            type="email"
            placeholder="correo@ejemplo.com"
            :disabled="cargando"
          >
        </div>
        
        <div class="form-group">
          <label for="telefono">Teléfono</label>
          <input 
            id="telefono"
            v-model="formData.telefono"
            type="tel"
            placeholder="912345678"
            :disabled="cargando"
          >
        </div>
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label for="direccion">Dirección</label>
          <input 
            id="direccion"
            v-model="formData.direccion"
            type="text"
            :disabled="cargando"
          >
        </div>
        
        <div class="form-group">
          <label for="comuna">Comuna</label>
          <input 
            id="comuna"
            v-model="formData.comuna"
            type="text"
            :disabled="cargando"
          >
        </div>
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label for="password">Contraseña *</label>
          <input 
            id="password"
            v-model="formData.password"
            type="password"
            placeholder="••••••"
            :disabled="cargando"
          >
        </div>
        
        <div class="form-group">
          <label for="password2">Repetir Contraseña *</label>
          <input 
            id="password2"
            v-model="formData.password2"
            type="password"
            placeholder="••••••"
            :disabled="cargando"
          >
        </div>
      </div>
      
      <div v-if="error" class="error">
        {{ error }}
      </div>
      
      <div class="form-actions">
        <button type="submit" :disabled="cargando">
          {{ cargando ? 'Registrando...' : 'Registrarse' }}
        </button>
        
        <router-link to="/login" class="cancel-btn">
          Volver al Login
        </router-link>
      </div>
    </form>
  </div>
</template>

<style scoped>
.register-container {
  max-width: 600px;
  margin: 40px auto;
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 8px;
  background-color: white;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

h2 {
  text-align: center;
  color: #2c3e50;
  margin-bottom: 30px;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
  margin-bottom: 15px;
}

.form-group {
  margin-bottom: 0;
}

label {
  display: block;
  margin-bottom: 5px;
  color: #666;
  font-weight: bold;
  font-size: 14px;
}

input {
  width: 100%;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
  box-sizing: border-box;
}

input:focus {
  outline: none;
  border-color: #2196f3;
  box-shadow: 0 0 0 2px rgba(33,150,243,0.1);
}

button {
  width: 100%;
  padding: 12px;
  background-color: #4caf50;
  color: white;
  border: none;
  border-radius: 4px;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
  transition: background-color 0.3s;
  margin-bottom: 10px;
}

button:hover:not(:disabled) {
  background-color: #388e3c;
}

button:disabled {
  background-color: #ccc;
  cursor: not-allowed;
}

.error {
  color: #f44336;
  margin: 20px 0;
  padding: 10px;
  background-color: #ffebee;
  border-radius: 4px;
  text-align: center;
}

.form-actions {
  margin-top: 20px;
}

.cancel-btn {
  display: block;
  text-align: center;
  color: #666;
  text-decoration: none;
  padding: 8px;
}

.cancel-btn:hover {
  color: #2196f3;
  text-decoration: underline;
}
</style>