<script setup>
import { ref, watch } from 'vue';
import api from '../services/api';

const props = defineProps({
  show: Boolean,
  usuarioId: Number,
  usuarioNombre: String,
  vehiculoToEdit: Object
});


const emit = defineEmits(['close', 'saved']);

const formData = ref({
  patente: '',
  marca: '',
  modelo: '',
  año: new Date().getFullYear(),
  tipo: 'automovil',
  color: '',
  numero_motor: '',
  numero_chasis: '',
  avaluo_fiscal: '',
  usuario_id: props.usuarioId
});

const cargando = ref(false);
const error = ref('');
const success = ref('');

// Resetear formulario cuando se abre
// Resetear formulario cuando se abre
watch(() => props.show, (nuevoValor) => {
  console.log('📢 Modal show cambió a:', nuevoValor);
  console.log('📢 vehiculoToEdit:', props.vehiculoToEdit);
  
  if (nuevoValor) {
    if (props.vehiculoToEdit) {
      console.log('✏️ MODO EDICIÓN - Datos recibidos:', props.vehiculoToEdit);
      
      // Asegurarse de que los campos existan
      formData.value = {
        id: props.vehiculoToEdit.id || '',
        patente: props.vehiculoToEdit.patente || '',
        marca: props.vehiculoToEdit.marca || '',
        modelo: props.vehiculoToEdit.modelo || '',
        año: props.vehiculoToEdit.año || new Date().getFullYear(),
        tipo: props.vehiculoToEdit.tipo || 'automovil',
        color: props.vehiculoToEdit.color || '',
        numero_motor: props.vehiculoToEdit.numero_motor || '',
        numero_chasis: props.vehiculoToEdit.numero_chasis || '',
        avaluo_fiscal: props.vehiculoToEdit.avaluo_fiscal || '',
        usuario_id: props.usuarioId
      };
      
      console.log('📝 Formulario cargado:', formData.value);
    } else {
      console.log('➕ MODO CREACIÓN');
      formData.value = {
        patente: '',
        marca: '',
        modelo: '',
        año: new Date().getFullYear(),
        tipo: 'automovil',
        color: '',
        numero_motor: '',
        numero_chasis: '',
        avaluo_fiscal: '',
        usuario_id: props.usuarioId
      };
    }
    error.value = '';
    success.value = '';
  }
});

// Calcular avalúo sugerido según tipo y año
const sugerirAvaluo = () => {
  const avaluosBase = {
    'automovil': 8000000,
    'camioneta': 12000000,
    'moto': 2000000,
    'camion': 25000000,
    'bus': 35000000
  };
  
  const base = avaluosBase[formData.value.tipo] || 5000000;
  const añoActual = new Date().getFullYear();
  const añosAntiguedad = añoActual - formData.value.año;
  const depreciacion = Math.max(0.3, 1 - (añosAntiguedad * 0.05));
  
  formData.value.avaluo_fiscal = Math.round(base * depreciacion / 1000) * 1000;
};

const handleSubmit = async () => {
  if (!formData.value.patente || !formData.value.marca || !formData.value.modelo || !formData.value.avaluo_fiscal) {
    error.value = 'Por favor completa los campos obligatorios';
    return;
  }
  
  cargando.value = true;
  error.value = '';
  success.value = '';
  
  try {
    // Asegurarse de que usuario_id esté presente
    formData.value.usuario_id = props.usuarioId;
    
    console.log('Enviando datos:', formData.value); // <-- AGREGAR PARA DEPURAR
    
    let response;
    if (props.vehiculoToEdit) {
      response = await api.put(`/vehiculos/${props.vehiculoToEdit.id}`, formData.value);
      success.value = 'Vehículo actualizado correctamente';
    } else {
      response = await api.post('/vehiculos', formData.value);
      success.value = 'Vehículo creado correctamente';
    }
    
    emit('saved', response.data);
    
    setTimeout(() => {
      emit('close');
    }, 1000);
    
  } catch (e) {
    console.error('Error completo:', e); // <-- AGREGAR
    error.value = e.response?.data?.error || 'Error al guardar vehículo';
  } finally {
    cargando.value = false;
  }
};
const tiposVehiculo = [
  { value: 'automovil', label: 'Automóvil' },
  { value: 'camioneta', label: 'Camioneta' },
  { value: 'moto', label: 'Moto' },
  { value: 'camion', label: 'Camión' },
  { value: 'bus', label: 'Bus' }
];
</script>

<template>
  <Teleport to="body">
    <div v-if="show" class="modal fade show d-block" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header" :class="vehiculoToEdit ? 'bg-warning' : 'bg-primary'">
            <h5 class="modal-title text-white">
              <i :class="vehiculoToEdit ? 'bi bi-pencil' : 'bi bi-truck'"></i>
              {{ vehiculoToEdit ? 'Editar Vehículo' : 'Nuevo Vehículo' }} para {{ usuarioNombre }}
            </h5>
            <button type="button" class="btn-close btn-close-white" @click="emit('close')"></button>
          </div>
          
          <div class="modal-body">
            <form @submit.prevent="handleSubmit">
              <!-- Patente y tipo -->
              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label fw-bold">Patente *</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    v-model="formData.patente"
                    placeholder="ABCD12"
                    :disabled="cargando"
                    required
                  >
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-bold">Tipo *</label>
                  <select class="form-select" v-model="formData.tipo" :disabled="cargando" @change="sugerirAvaluo">
                    <option v-for="tipo in tiposVehiculo" :key="tipo.value" :value="tipo.value">
                      {{ tipo.label }}
                    </option>
                  </select>
                </div>
              </div>
              
              <!-- Marca y modelo -->
              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label fw-bold">Marca *</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    v-model="formData.marca"
                    placeholder="Toyota"
                    :disabled="cargando"
                    required
                  >
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-bold">Modelo *</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    v-model="formData.modelo"
                    placeholder="Corolla"
                    :disabled="cargando"
                    required
                  >
                </div>
              </div>
              
              <!-- Año y color -->
              <div class="row mb-3">
                <div class="col-md-4">
                  <label class="form-label fw-bold">Año *</label>
                  <input 
                    type="number" 
                    class="form-control" 
                    v-model.number="formData.año"
                    :min="1990"
                    :max="new Date().getFullYear() + 1"
                    :disabled="cargando"
                    @change="sugerirAvaluo"
                    required
                  >
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-bold">Color</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    v-model="formData.color"
                    placeholder="Rojo"
                    :disabled="cargando"
                  >
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-bold">Avalúo Fiscal *</label>
                  <input 
                    type="number" 
                    class="form-control" 
                    v-model.number="formData.avaluo_fiscal"
                    placeholder="8500000"
                    :disabled="cargando"
                    required
                  >
                  <small class="text-muted">Click en "Sugerir" para calcular automático</small>
                </div>
              </div>
              
              <!-- Número motor y chasis -->
              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label fw-bold">Número Motor</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    v-model="formData.numero_motor"
                    :disabled="cargando"
                  >
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-bold">Número Chasis</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    v-model="formData.numero_chasis"
                    :disabled="cargando"
                  >
                </div>
              </div>
              
              <!-- Mensajes -->
              <div v-if="error" class="alert alert-danger">
                {{ error }}
              </div>
              <div v-if="success" class="alert alert-success">
                {{ success }}
              </div>
              
              <div class="d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-secondary" @click="emit('close')" :disabled="cargando">
                  Cancelar
                </button>
                <button type="button" class="btn btn-info" @click="sugerirAvaluo" :disabled="cargando">
                  <i class="bi bi-calculator me-1"></i>
                  Sugerir Avalúo
                </button>
                <button type="submit" class="btn btn-primary" :disabled="cargando">
                  <span v-if="cargando">
                    <span class="spinner-border spinner-border-sm me-1"></span>
                    Guardando...
                  </span>
                  <span v-else>
                    <i class="bi bi-save me-1"></i>
                    Guardar Vehículo
                  </span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
      
      <!-- Fondo oscuro -->
      <div class="modal-backdrop fade show"></div>
    </div>
  </Teleport>
</template>

<style scoped>
.modal {
  background-color: rgba(0, 0, 0, 0.5);
  z-index: 1050;
}

.modal-dialog {
  z-index: 1055;
}

.modal-backdrop {
  z-index: 1040;
}

/* Para asegurar que los inputs sean clickeables */
.modal input,
.modal select,
.modal button,
.modal textarea {
  position: relative;
  z-index: 1060;
}
</style>