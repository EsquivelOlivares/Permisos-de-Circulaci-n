<script setup>
import { ref, onMounted } from 'vue';
import api from '../services/api';

const props = defineProps({
  vehiculoId: Number,
  vehiculoPatente: String
});

const permisos = ref([]);
const cargando = ref(true);
const error = ref('');

onMounted(async () => {
  await cargarHistorial();
});

const cargarHistorial = async () => {
  try {
    const response = await api.get(`/permisos/vehiculo/${props.vehiculoId}`);
    permisos.value = response.data.sort((a, b) => b.año - a.año); // Ordenar por año descendente
  } catch (e) {
    error.value = 'Error al cargar historial';
    console.error(e);
  } finally {
    cargando.value = false;
  }
};

const formatCurrency = (value) => {
  return new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP' }).format(value);
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('es-CL');
};

const getEstadoBadgeClass = (estado) => {
  switch(estado) {
    case 'vigente': return 'bg-success';
    case 'vencido': return 'bg-secondary';
    case 'anulado': return 'bg-danger';
    default: return 'bg-secondary';
  }
};

const descargarPDF = (permisoId) => {
  const token = localStorage.getItem('token');
  window.open(`http://localhost:8000/api/reportes/permiso/${permisoId}?token=${token}`, '_blank');
};
</script>

<template>
  <div class="historial-container">
    <h6 class="fw-medium mb-3">
      <i class="bi bi-clock-history me-2" style="color: #3b82f6;"></i>
      Historial de Permisos - {{ vehiculoPatente }}
    </h6>
    
    <div v-if="cargando" class="text-center py-3">
      <div class="spinner-border spinner-border-sm text-primary" role="status">
        <span class="visually-hidden">Cargando...</span>
      </div>
    </div>
    
    <div v-else-if="error" class="alert alert-danger py-2">
      {{ error }}
    </div>
    
    <div v-else-if="permisos.length === 0" class="text-center py-4" style="background: #f8fafc; border-radius: 8px;">
      <i class="bi bi-file-text text-muted" style="font-size: 2rem;"></i>
      <p class="text-muted mt-2">No hay permisos registrados para este vehículo</p>
    </div>
    
    <div v-else class="timeline">
      <div v-for="permiso in permisos" :key="permiso.id" class="timeline-item mb-3">
        <div class="d-flex">
          <div class="timeline-marker mt-1">
            <span class="badge rounded-pill" :class="getEstadoBadgeClass(permiso.estado)">&nbsp;</span>
          </div>
          <div class="timeline-content ms-3 flex-grow-1">
            <div class="card border-0" style="background: #f8fafc;">
              <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <span class="fw-bold">{{ permiso.año }}</span>
                    <span class="badge ms-2" :class="getEstadoBadgeClass(permiso.estado)">
                      {{ permiso.estado }}
                    </span>
                  </div>
                  <div class="d-flex gap-2 align-items-center">
                    <span class="text-success fw-bold">{{ formatCurrency(permiso.valor) }}</span>
                    <button 
                      class="btn btn-sm btn-outline-primary" 
                      @click="descargarPDF(permiso.id)"
                      title="Descargar PDF"
                    >
                      <i class="bi bi-file-pdf"></i>
                    </button>
                  </div>
                </div>
                <div class="small text-muted mt-1">
                  <i class="bi bi-calendar me-1"></i> Emisión: {{ formatDate(permiso.fecha_emision) }}
                  <span class="mx-2">|</span>
                  <i class="bi bi-calendar-x me-1"></i> Vence: {{ formatDate(permiso.fecha_vencimiento) }}
                </div>
                <div class="small text-muted">
                  <i class="bi bi-upc-scan me-1"></i> Folio: {{ permiso.folio }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.timeline-marker .badge {
  width: 12px;
  height: 12px;
  padding: 0;
  display: inline-block;
}

.timeline-item:last-child .timeline-content {
  margin-bottom: 0;
}
</style>