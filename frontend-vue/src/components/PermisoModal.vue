<script setup>
import { ref, watch } from 'vue';
import api from '../services/api';

// Calcular multa por atraso
const calcularMulta = (fechaLimite) => {
  const hoy = new Date();
  const limite = new Date(fechaLimite);
  
  // Si la fecha actual es posterior al 31 de marzo
  if (hoy > limite) {
    // Diferencia en días
    const diffTime = Math.abs(hoy - limite);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    // Multa: 1.5 UTM por mes o fracción (simplificado)
    const UTM = 65000; // Valor referencial UTM (después debería ser dinámico)
    const mesesAtraso = Math.ceil(diffDays / 30);
    const multa = mesesAtraso * 1.5 * UTM;
    
    return {
      aplica: true,
      diasAtraso: diffDays,
      mesesAtraso: mesesAtraso,
      valor: Math.round(multa / 100) * 100,
      utm: UTM
    };
  }
  
  return {
    aplica: false,
    diasAtraso: 0,
    mesesAtraso: 0,
    valor: 0
  };
};

const props = defineProps({
  show: Boolean,
  vehiculo: Object,
  vehiculoNombre: String
});

const emit = defineEmits(['close', 'saved']);

const formData = ref({
  vehiculo_id: props.vehiculo?.id,
  usuario_id: props.vehiculo?.usuario_id,
  año: new Date().getFullYear(),
  valor: 0
});

const calculo = ref(null);
const cargando = ref(false);
const cargandoCalculo = ref(false);
const error = ref('');
const success = ref('');

// Resetear formulario cuando se abre
watch(() => props.show, (nuevoValor) => {
  if (nuevoValor && props.vehiculo) {
    formData.value = {
      vehiculo_id: props.vehiculo.id,
      usuario_id: props.vehiculo.usuario_id,
      año: new Date().getFullYear(),
      valor: 0
    };
    calculo.value = null;
    error.value = '';
    success.value = '';
    
    // Calcular automáticamente al abrir
    calcularPermiso();
  }
});


// Calcular permiso
const calcularPermiso = async () => {
  if (!props.vehiculo) return;
  
  cargandoCalculo.value = true;
  error.value = '';
  
  try {
    const response = await api.post('/calculo/calcular', {
      tipo: props.vehiculo.tipo,
      año: formData.value.año,  // <-- USAR EL AÑO DEL FORMULARIO, no el del vehículo
      comuna: props.vehiculo.Usuario?.comuna || 'Santiago',
      avaluo: props.vehiculo.avaluo_fiscal
    });
    
    calculo.value = response.data;
    
    // Calcular multa si corresponde
    const fechaLimite = `${formData.value.año}-03-31`;
    const multa = calcularMulta(fechaLimite);
    
    if (multa.aplica) {
      calculo.value.multa = multa;
      calculo.value.valor_permiso = response.data.valor_permiso + multa.valor;
      formData.value.valor = calculo.value.valor_permiso;
    } else {
      formData.value.valor = response.data.valor_permiso;
    }
    
  } catch (e) {
    error.value = e.response?.data?.error || 'Error al calcular permiso';
  } finally {
    cargandoCalculo.value = false;
  }
};

// Watch para limpiar cálculo cuando cambia el año
watch(() => formData.value.año, (nuevoAño, viejoAño) => {
  if (nuevoAño !== viejoAño) {
    calculo.value = null;
    formData.value.valor = 0;
  }
});

const handleSubmit = async () => {
  if (!formData.value.valor) {
    error.value = 'Primero debe calcular el valor del permiso';
    return;
  }
  
  cargando.value = true;
  error.value = '';
  success.value = '';
  
  try {
    const response = await api.post('/permisos', {
      vehiculo_id: props.vehiculo.id,
      usuario_id: props.vehiculo.usuario_id,
      año: formData.value.año,
      valor: formData.value.valor
    });
    
    success.value = 'Permiso emitido correctamente';
    
    // Emitir evento para recargar la lista
    emit('saved', response.data);
    
    // Cerrar después de 1.5 segundos
    setTimeout(() => {
      emit('close');
    }, 1500);
    
  } catch (e) {
    error.value = e.response?.data?.error || 'Error al emitir permiso';
  } finally {
    cargando.value = false;
  }
};

const formatCurrency = (value) => {
  return new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP' }).format(value);
};
</script>

<template>
  <Teleport to="body">
    <div v-if="show" class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title">
              <i class="bi bi-file-text me-2"></i>
              Emitir Permiso de Circulación
            </h5>
            <button type="button" class="btn-close btn-close-white" @click="emit('close')"></button>
          </div>
          
          <div class="modal-body">
            <div v-if="!vehiculo" class="text-center py-4">
              <p class="text-muted">No hay vehículo seleccionado</p>
            </div>
            
            <div v-else>
              <!-- Resumen del vehículo -->
              <div class="card bg-light mb-4">
                <div class="card-body">
                  <h6 class="card-title fw-bold mb-3">Vehículo</h6>
                  <div class="row">
                    <div class="col-md-6">
                      <p class="mb-1"><strong>Patente:</strong> {{ vehiculo.patente }}</p>
                      <p class="mb-1"><strong>Marca/Modelo:</strong> {{ vehiculo.marca }} {{ vehiculo.modelo }}</p>
                      <p class="mb-1"><strong>Año:</strong> {{ vehiculo.año }}</p>
                    </div>
                    <div class="col-md-6">
                      <p class="mb-1"><strong>Dueño:</strong> {{ vehiculo.Usuario?.nombre }} {{ vehiculo.Usuario?.apellido }}</p>
                      <p class="mb-1"><strong>Comuna:</strong> {{ vehiculo.Usuario?.comuna || 'Santiago' }}</p>
                      <p class="mb-1"><strong>Avalúo:</strong> {{ formatCurrency(vehiculo.avaluo_fiscal) }}</p>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- Cálculo del permiso -->
              <div class="row mb-4">
                <div class="col-md-8">
                  <label class="form-label fw-bold">Año del Permiso</label>
                  <input 
                    type="number" 
                    class="form-control"
                    v-model.number="formData.año"
                    :min="2020"
                    :max="new Date().getFullYear() + 1"
                    :disabled="cargandoCalculo"
                  >
                </div>
                <div class="col-md-4 d-flex align-items-end">
                  <button 
                    class="btn btn-info w-100"
                    @click="calcularPermiso"
                    :disabled="cargandoCalculo"
                  >
                    <span v-if="cargandoCalculo">
                      <span class="spinner-border spinner-border-sm me-1"></span>
                      Calculando...
                    </span>
                    <span v-else>
                      <i class="bi bi-calculator me-1"></i>
                      Calcular
                    </span>
                  </button>
                </div>
              </div>
              
              <!-- Resultado del cálculo -->
                <div v-if="calculo" class="card border-success mb-4">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">Resultado del Cálculo</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Avalúo Fiscal (año permiso):</strong> {{ formatCurrency(calculo.avaluo_fiscal_calculo) }}</p>
                            <p class="mb-2 text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            Avalúo vehículo: {{ formatCurrency(calculo.avaluo_fiscal_referencia) }}
                            </p>
                            <p class="mb-2"><strong>Valor Permiso:</strong> <span class="text-success fw-bold">{{ formatCurrency(calculo.valor_permiso) }}</span></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Parte SII:</strong> {{ formatCurrency(calculo.detalle.parte_sii) }}</p>
                            <p class="mb-2"><strong>Parte Municipal:</strong> {{ formatCurrency(calculo.detalle.parte_municipal) }}</p>
                            <p class="mb-0"><strong>Tasa aplicada:</strong> {{ calculo.detalle.tasa_aplicada }}</p>
                        </div>
                        </div>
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
                <button 
                  type="button" 
                  class="btn btn-success"
                  @click="handleSubmit"
                  :disabled="cargando || !calculo"
                >
                  <span v-if="cargando">
                    <span class="spinner-border spinner-border-sm me-1"></span>
                    Emitiendo...
                  </span>
                  <span v-else>
                    <i class="bi bi-check-circle me-1"></i>
                    Emitir Permiso
                  </span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>