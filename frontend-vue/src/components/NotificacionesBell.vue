<script setup>
import { ref, onMounted, computed } from 'vue';
import api from '../services/api';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();
const notificaciones = ref([]);
const noLeidas = ref(0);
const showDropdown = ref(false);
const cargando = ref(false);

const fetchNotificaciones = async () => {
  if (!authStore.isAuthenticated) return;
  
  cargando.value = true;
  try {
    const response = await api.get('/notificaciones');
    notificaciones.value = response.data.notificaciones;
    noLeidas.value = response.data.no_leidas;
  } catch (error) {
    console.error('Error al cargar notificaciones:', error);
  } finally {
    cargando.value = false;
  }
};

const marcarComoLeida = async (id) => {
  try {
    await api.put(`/notificaciones/${id}/leer`);
    await fetchNotificaciones();
  } catch (error) {
    console.error('Error al marcar notificación:', error);
  }
};

const marcarTodasLeidas = async () => {
  try {
    await api.put('/notificaciones/leer-todas');
    await fetchNotificaciones();
  } catch (error) {
    console.error('Error al marcar todas:', error);
  }
};

const getIconoClass = (tipo) => {
  switch(tipo) {
    case 'success': return 'bi-check-circle text-success';
    case 'warning': return 'bi-exclamation-triangle text-warning';
    case 'danger': return 'bi-x-circle text-danger';
    default: return 'bi-info-circle text-info';
  }
};

const getBadgeClass = (tipo) => {
  switch(tipo) {
    case 'success': return 'bg-success';
    case 'warning': return 'bg-warning text-dark';
    case 'danger': return 'bg-danger';
    default: return 'bg-info';
  }
};

const formatearFecha = (fecha) => {
  return new Date(fecha).toLocaleDateString('es-CL', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};

onMounted(() => {
  fetchNotificaciones();
  // Recargar cada 5 minutos
  setInterval(fetchNotificaciones, 300000);
});
</script>

<template>
  <div class="dropdown">
    <button 
      class="btn btn-light position-relative border-0" 
      type="button"
      @click="showDropdown = !showDropdown"
      style="background: transparent;"
    >
      <i class="bi bi-bell fs-5"></i>
      <span v-if="noLeidas > 0" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        {{ noLeidas }}
        <span class="visually-hidden">notificaciones no leídas</span>
      </span>
    </button>

    <div v-if="showDropdown" class="dropdown-menu dropdown-menu-end show" style="width: 350px; max-height: 500px; overflow-y: auto;">
      <div class="dropdown-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Notificaciones</span>
        <button 
          v-if="noLeidas > 0"
          class="btn btn-sm btn-link p-0" 
          @click="marcarTodasLeidas"
        >
          Marcar todas como leídas
        </button>
      </div>

      <div v-if="cargando" class="text-center py-3">
        <div class="spinner-border spinner-border-sm text-primary" role="status">
          <span class="visually-hidden">Cargando...</span>
        </div>
      </div>

      <div v-else-if="notificaciones.length === 0" class="text-center py-4 text-muted">
        <i class="bi bi-inbox fs-1"></i>
        <p class="mt-2">No tienes notificaciones</p>
      </div>

      <div v-else>
        <div 
          v-for="notif in notificaciones" 
          :key="notif.id"
          class="dropdown-item border-bottom"
          :class="{ 'bg-light': !notif.leida }"
          @click="marcarComoLeida(notif.id)"
        >
          <div class="d-flex gap-2">
            <div class="mt-1">
              <i :class="`bi ${getIconoClass(notif.tipo)} fs-5`"></i>
            </div>
            <div class="flex-grow-1">
              <div class="d-flex justify-content-between align-items-start">
                <h6 class="mb-1 fw-bold">{{ notif.titulo }}</h6>
                <span :class="`badge ${getBadgeClass(notif.tipo)} ms-2`" v-if="!notif.leida">
                  Nuevo
                </span>
              </div>
              <p class="mb-1 small text-muted">{{ notif.mensaje }}</p>
              <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">{{ formatearFecha(notif.created_at) }}</small>
                <a v-if="notif.accion_url" :href="notif.accion_url" class="small text-primary">
                  {{ notif.accion_texto || 'Ver más' }}
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.dropdown-menu {
  margin-top: 10px;
  border: none;
  box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}

.dropdown-item {
  white-space: normal;
  cursor: pointer;
  padding: 12px 15px;
}

.dropdown-item:hover {
  background-color: #f8f9fa;
}
</style>