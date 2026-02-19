<script setup>
import { ref, onMounted } from 'vue';
import api from '../services/api';

const props = defineProps({
  usuarioId: {
    type: Number,
    required: true
  }
});

const vehiculos = ref([]);
const cargando = ref(false);
const error = ref('');

onMounted(async () => {
  await cargarVehiculos();
});

const cargarVehiculos = async () => {
  cargando.value = true;
  try {
    const response = await api.get(`/vehiculos/usuario/${props.usuarioId}`);
    vehiculos.value = response.data;
  } catch (e) {
    error.value = 'Error al cargar vehículos';
    console.error(e);
  } finally {
    cargando.value = false;
  }
};
</script>

<template>
  <div class="vehiculos-container">
    <h3>🚗 Vehículos del usuario</h3>
    
    <div v-if="cargando">Cargando vehículos...</div>
    <div v-else-if="error" class="error">{{ error }}</div>
    <div v-else-if="vehiculos.length === 0" class="info">
      No hay vehículos registrados
    </div>
    <div v-else>
      <div v-for="v in vehiculos" :key="v.id" class="vehiculo-card">
        <p><strong>Patente:</strong> {{ v.patente }}</p>
        <p><strong>Marca/Modelo:</strong> {{ v.marca }} {{ v.modelo }} ({{ v.año }})</p>
        <p><strong>Color:</strong> {{ v.color }}</p>
        <p><strong>Avalúo:</strong> ${{ v.avaluo_fiscal.toLocaleString('es-CL') }}</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.vehiculos-container {
  margin-top: 20px;
}
.vehiculo-card {
  border: 1px solid #ddd;
  padding: 10px;
  margin-bottom: 10px;
  border-radius: 5px;
  background-color: #f9f9f9;
}
.error {
  color: red;
}
.info {
  color: #666;
  font-style: italic;
}
h3 {
  color: #2c3e50;
}
</style>