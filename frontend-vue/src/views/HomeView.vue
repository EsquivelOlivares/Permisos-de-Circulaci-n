<script setup>
import { ref, onMounted, computed } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';
import api from '../services/api';
import VehiculoModal from '../components/VehiculoModal.vue';
import PermisoModal from '../components/PermisoModal.vue';
import ConfirmModal from '../components/ConfirmModal.vue';
import { useToastNotifications } from '../composables/useToast';
import HistorialPermisos from '../components/HistorialPermisos.vue';
import NotificacionesBell from '../components/NotificacionesBell.vue';
import { useThemeStore } from '../stores/theme';
const themeStore = useThemeStore();

const vehiculoParaEditar = ref(null);
const editarVehiculo = (vehiculo) => {
  console.log('Vehículo a editar:', vehiculo); // <-- AGREGAR ESTO
  vehiculoParaEditar.value = vehiculo;
  usuarioParaVehiculo.value = vehiculo.Usuario; // El dueño del vehículo
  showVehiculoModal.value = true;
};

// Toast
const toast = useToastNotifications();

// Confirmación para eliminar
const showConfirmModal = ref(false);
const itemToDelete = ref(null);
const deleteType = ref('');

const confirmDelete = (item, type) => {
  itemToDelete.value = item;
  deleteType.value = type;
  showConfirmModal.value = true;
};

const handleDeleteConfirm = async () => {
  showConfirmModal.value = false;
  
  try {
    if (deleteType.value === 'vehiculo') {
      await api.delete(`/vehiculos/${itemToDelete.value.id}`);
      
      // FORMA 1: Filtrar el vehículo eliminado de la lista actual
      vehiculos.value = vehiculos.value.filter(v => v.id !== itemToDelete.value.id);
      
      toast.showSuccess('Vehículo eliminado correctamente');
    }
    // Aquí puedes agregar más tipos (usuario, permiso)
    
  } catch (e) {
    toast.showError(e.response?.data?.error || 'Error al eliminar');
  } finally {
    itemToDelete.value = null;
    deleteType.value = '';
  }
};

const handleDeleteCancel = () => {
  showConfirmModal.value = false;
  itemToDelete.value = null;
  deleteType.value = '';
};

const vehiculoSeleccionado = ref(null);
const showHistorial = ref(false);
const verHistorial = (vehiculo) => {
  vehiculoSeleccionado.value = vehiculo;
  showHistorial.value = true;
};

const authStore = useAuthStore();
const router = useRouter();

const usuarios = ref([]);
const vehiculos = ref([]);
const permisos = ref([]);
const error = ref('');
const usuarioSeleccionado = ref(null);
const cargando = ref(true);
const vista = ref('usuarios');

// Modal Agregar Vehículo
const showVehiculoModal = ref(false);
const usuarioParaVehiculo = ref(null);

// Modal cálculos automáticos
const showPermisoModal = ref(false);
const vehiculoParaPermiso = ref(null);

const abrirModalPermiso = (vehiculo) => {
  vehiculoParaPermiso.value = vehiculo;
  showPermisoModal.value = true;
};

const handlePermisoGuardado = async (nuevoPermiso) => {
  // Aquí puedes actualizar la lista de permisos si es necesario
  console.log('Permiso guardado:', nuevoPermiso);
};

// Computed para el rol
const esAdmin = computed(() => authStore.user?.role === 'admin');
const esFuncionario = computed(() => authStore.user?.role === 'funcionario');
const esCiudadano = computed(() => authStore.user?.role === 'ciudadano');

// Estadísticas
const totalUsuarios = computed(() => usuarios.value.length);
const totalVehiculos = computed(() => vehiculos.value.length);
const totalPermisos = computed(() => permisos.value.length);

onMounted(async () => {
  await cargarDatos();
});

const cargarDatos = async () => {
  try {
    if (esAdmin.value || esFuncionario.value) {
      const usersRes = await api.get('/usuarios');
      usuarios.value = usersRes.data;
      
      const vehiculosRes = await api.get('/vehiculos');
      vehiculos.value = vehiculosRes.data;
    } else {
      const userRes = await api.get('/auth/perfil');
      usuarios.value = [userRes.data];
      usuarioSeleccionado.value = userRes.data;
      
      const vehiculosRes = await api.get(`/vehiculos/usuario/${userRes.data.id}`);
      vehiculos.value = vehiculosRes.data;
    }
  } catch (e) {
    error.value = 'Error al cargar datos';
    console.error(e);
  } finally {
    cargando.value = false;
  }
};

const seleccionarUsuario = async (usuario) => {
  usuarioSeleccionado.value = usuario;
  
  if (esAdmin.value || esFuncionario.value) {
    try {
      const vehiculosRes = await api.get(`/vehiculos/usuario/${usuario.id}`);
      vehiculos.value = vehiculosRes.data;
    } catch (e) {
      console.error('Error al cargar vehículos:', e);
    }
  }
};

// Funciones para el modal
const abrirModalVehiculo = (usuario) => {
  usuarioParaVehiculo.value = usuario;
  showVehiculoModal.value = true;
};

const handleVehiculoGuardado = async (nuevoVehiculo) => {
  // Recargar vehículos después de guardar
  if (usuarioSeleccionado.value) {
    try {
      const vehiculosRes = await api.get(`/vehiculos/usuario/${usuarioSeleccionado.value.id}`);
      vehiculos.value = vehiculosRes.data;
    } catch (e) {
      console.error('Error al recargar vehículos:', e);
    }
  }
};

const logout = () => {
  authStore.logout();
  router.push('/login');
};

const getRoleBadgeClass = (role) => {
  switch(role) {
    case 'admin': return 'admin-badge';
    case 'funcionario': return 'funcionario-badge';
    default: return 'ciudadano-badge';
  }
};

const getRoleIcon = (role) => {
  switch(role) {
    case 'admin': return 'bi-shield-lock';
    case 'funcionario': return 'bi-briefcase';
    default: return 'bi-person';
  }
};

const formatCurrency = (value) => {
  return new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP' }).format(value);
};
</script>

<template>
  <div class="min-vh-100" style="background-color: #fafbfc;">
    <!-- Navbar minimalista -->
    <nav class="navbar navbar-expand-lg" :class="themeStore.isDarkMode ? 'navbar-dark bg-dark' : 'navbar-light bg-white'">
      <div class="container-fluid px-4">
        <span class="navbar-brand d-flex align-items-center">
          <i class="bi bi-car-front fs-2 me-2" style="color: #3b82f6;"></i>
          <div>
            <span class="fw-semibold fs-4" style="color: #1a202c;">Sistema de Permisos</span>
          </div>
        </span>
        
        <div class="d-flex align-items-center gap-2">
          <!-- NOTIFICACIONES -->
          <NotificacionesBell v-if="authStore.isAuthenticated" />
          
          <!-- BOTÓN MODO OSCURO -->
          <button 
            class="btn btn-light border-0 rounded-circle p-2" 
            @click="themeStore.toggleDarkMode"
            :title="themeStore.isDarkMode ? 'Modo claro' : 'Modo oscuro'"
            style="background: transparent; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"
          >
            <i :class="themeStore.isDarkMode ? 'bi bi-sun fs-5' : 'bi bi-moon-stars fs-5'"></i>
          </button>
          
          <!-- DROPDOWN USUARIO -->
          <div class="dropdown">
            <button class="btn btn-light dropdown-toggle d-flex align-items-center border-0" type="button" data-bs-toggle="dropdown" style="background: transparent; padding: 5px 10px;">
              <div class="rounded-circle p-2 me-2" style="background: #f1f5f9; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                <i :class="`bi ${getRoleIcon(authStore.user?.role)}`" style="color: #64748b;"></i>
              </div>
              <div class="text-start">
                <div class="small" style="color: #1a202c; line-height: 1.2;">{{ authStore.user?.nombre }} {{ authStore.user?.apellido }}</div>
                <span :class="`badge ${getRoleBadgeClass(authStore.user?.role)}`" style="font-size: 10px;">
                  {{ authStore.user?.role }}
                </span>
              </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
              <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Mi Perfil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="#" @click="logout"><i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión</a></li>
            </ul>
          </div>
        </div>
      </div>
    </nav>

    

    <div class="container-fluid px-4 py-4">
      <div v-if="cargando" class="text-center py-5">
        <div class="spinner-border" style="color: #3b82f6;" role="status">
          <span class="visually-hidden">Cargando...</span>
        </div>
      </div>

      <div v-else-if="error" class="alert alert-danger">
        {{ error }}
      </div>

      <div v-else>
        <!-- Stats Cards con acentos de color -->
        <div v-if="esAdmin || esFuncionario" class="row g-3 mb-4">
          <div class="col-md-4">
            <div class="card stat-card stat-card-blue border-0">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h6 class="text-muted mb-2">Usuarios</h6>
                    <h2 class="mb-0 fw-semibold">{{ totalUsuarios }}</h2>
                  </div>
                  <i class="bi bi-people fs-1" style="color: #3b82f6;"></i>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card stat-card stat-card-green border-0">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h6 class="text-muted mb-2">Vehículos</h6>
                    <h2 class="mb-0 fw-semibold">{{ totalVehiculos }}</h2>
                  </div>
                  <i class="bi bi-truck fs-1" style="color: #10b981;"></i>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card stat-card stat-card-yellow border-0">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h6 class="text-muted mb-2">Permisos</h6>
                    <h2 class="mb-0 fw-semibold">{{ totalPermisos }}</h2>
                  </div>
                  <i class="bi bi-file-text fs-1" style="color: #f59e0b;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Tabs minimalistas -->
        <div v-if="esAdmin || esFuncionario" class="mb-4">
          <ul class="nav">
            <li class="nav-item">
              <a class="nav-link" :class="{ active: vista === 'usuarios' }" href="#" @click.prevent="vista = 'usuarios'">
                <i class="bi bi-people me-2"></i>Usuarios
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" :class="{ active: vista === 'vehiculos' }" href="#" @click.prevent="vista = 'vehiculos'">
                <i class="bi bi-truck me-2"></i>Vehículos
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" :class="{ active: vista === 'permisos' }" href="#" @click.prevent="vista = 'permisos'">
                <i class="bi bi-file-text me-2"></i>Permisos
              </a>
            </li>
          </ul>
        </div>

        <!-- Vista de Usuarios -->
        <div v-if="vista === 'usuarios'" class="row g-4">
          <div :class="esAdmin || esFuncionario ? 'col-lg-4' : 'col-12'">
            <div class="card border-0 shadow-sm">
              <div class="card-header bg-white border-0 pt-4">
                <h5 class="card-title mb-0" style="color: #1a202c;">
                  <i class="bi bi-people-fill me-2" style="color: #3b82f6;"></i>
                  {{ esAdmin || esFuncionario ? 'Lista de Usuarios' : 'Mis Datos' }}
                </h5>
              </div>
              <div class="list-group list-group-flush" v-if="esAdmin || esFuncionario">
                <button 
                  v-for="user in usuarios" 
                  :key="user.id"
                  @click="seleccionarUsuario(user)"
                  class="list-group-item list-group-item-action d-flex align-items-center border-0 py-3"
                  :class="{ 'active': usuarioSeleccionado?.id === user.id }"
                >
                  <div class="avatar-circle me-3">
                    <i :class="`bi ${getRoleIcon(user.role)}`"></i>
                  </div>
                  <div class="flex-grow-1 text-start">
                    <div class="fw-medium">{{ user.nombre }} {{ user.apellido }}</div>
                    <small class="text-muted">{{ user.rut }}</small>
                  </div>
                  <span :class="`badge ${getRoleBadgeClass(user.role)} rounded-pill`">
                    {{ user.role }}
                  </span>
                </button>
              </div>
              <div v-else class="card-body">
                <div class="text-center mb-4">
                  <div class="avatar-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                    <i :class="`bi ${getRoleIcon(usuarios[0]?.role)}`" style="font-size: 2rem;"></i>
                  </div>
                  <h5 class="fw-medium">{{ usuarios[0]?.nombre }} {{ usuarios[0]?.apellido }}</h5>
                  <span :class="`badge ${getRoleBadgeClass(usuarios[0]?.role)}`">{{ usuarios[0]?.role }}</span>
                </div>
                <div class="border-top pt-3">
                  <p class="mb-2"><i class="bi bi-envelope me-2" style="color: #3b82f6;"></i> {{ usuarios[0]?.email }}</p>
                  <p class="mb-2"><i class="bi bi-telephone me-2" style="color: #10b981;"></i> {{ usuarios[0]?.telefono || 'No registrado' }}</p>
                  <p class="mb-2"><i class="bi bi-geo-alt me-2" style="color: #f59e0b;"></i> {{ usuarios[0]?.direccion || 'No registrada' }}</p>
                  <p class="mb-0"><i class="bi bi-building me-2" style="color: #64748b;"></i> {{ usuarios[0]?.comuna || 'No registrada' }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Detalles del usuario seleccionado -->
          <div v-if="(esAdmin || esFuncionario) && usuarioSeleccionado" class="col-lg-8">
            <div class="card border-0 shadow-sm">
              <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0" style="color: #1a202c;">
                  <i class="bi bi-person-vcard me-2" style="color: #3b82f6;"></i>
                  Detalles de {{ usuarioSeleccionado.nombre }}
                </h5>
                <button v-if="esAdmin" class="btn btn-outline-secondary btn-sm">
                  <i class="bi bi-pencil me-1"></i> Editar
                </button>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="text-muted small mb-1">RUT</label>
                      <p class="fw-medium">{{ usuarioSeleccionado.rut }}</p>
                    </div>
                    <div class="mb-3">
                      <label class="text-muted small mb-1">Email</label>
                      <p class="fw-medium">{{ usuarioSeleccionado.email }}</p>
                    </div>
                    <div class="mb-3">
                      <label class="text-muted small mb-1">Teléfono</label>
                      <p class="fw-medium">{{ usuarioSeleccionado.telefono || 'No registrado' }}</p>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="text-muted small mb-1">Dirección</label>
                      <p class="fw-medium">{{ usuarioSeleccionado.direccion || 'No registrada' }}</p>
                    </div>
                    <div class="mb-3">
                      <label class="text-muted small mb-1">Comuna</label>
                      <p class="fw-medium">{{ usuarioSeleccionado.comuna || 'No registrada' }}</p>
                    </div>
                    <div class="mb-3">
                      <label class="text-muted small mb-1">Rol</label>
                      <p><span :class="`badge ${getRoleBadgeClass(usuarioSeleccionado.role)}`">{{ usuarioSeleccionado.role }}</span></p>
                    </div>
                  </div>
                </div>

                <!-- Vehículos del usuario -->
                <h6 class="fw-medium mt-4 mb-3">
                  <i class="bi bi-truck me-2" style="color: #10b981;"></i>
                  Vehículos Registrados
                  <button 
                    v-if="esAdmin || esFuncionario"
                    class="btn btn-sm btn-outline-primary ms-2"
                    @click="abrirModalVehiculo(usuarioSeleccionado)"
                  >
                    <i class="bi bi-plus-circle me-1"></i>
                    Agregar
                  </button>
                </h6>
                <div v-if="vehiculos.length === 0" class="text-center py-4" style="background: #f8fafc; border-radius: 8px;">
                  <i class="bi bi-car-front text-muted" style="font-size: 2rem;"></i>
                  <p class="text-muted mt-2">No tiene vehículos registrados</p>
                </div>
                <div v-else class="row g-3">
                  <div v-for="vehiculo in vehiculos" :key="vehiculo.id" class="col-md-6">
                    <div class="card border-0" style="background: #f8fafc;">
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                          <div>
                            <h6 class="fw-medium">{{ vehiculo.marca }} {{ vehiculo.modelo }}</h6>
                            <p class="mb-1 small text-muted"><span class="text-secondary">Patente:</span> {{ vehiculo.patente }}</p>
                            <p class="mb-1 small text-muted"><span class="text-secondary">Año:</span> {{ vehiculo.año }}</p>
                            <p class="mb-0 small text-muted"><span class="text-secondary">Avalúo:</span> {{ formatCurrency(vehiculo.avaluo_fiscal) }}</p>
                          </div>
                          <div class="d-flex flex-column align-items-end gap-2">
                            <span class="badge" :style="{ background: vehiculo.color === 'Rojo' ? '#fee2e2' : '#f1f5f9', color: vehiculo.color === 'Rojo' ? '#b91c1c' : '#475569' }">
                              {{ vehiculo.color }}
                            </span>
                            <div class="d-flex gap-1">
                              <!-- NUEVO BOTÓN EDITAR -->
                              <button 
                                v-if="esAdmin || (esCiudadano && vehiculo.usuario_id === authStore.user?.id)"
                                class="btn btn-sm btn-outline-warning"
                                @click="editarVehiculo(vehiculo)"
                                title="Editar"
                              >
                                <i class="bi bi-pencil"></i>
                              </button>
                              
                              <button 
                                class="btn btn-sm btn-outline-info"
                                @click="verHistorial(vehiculo)"
                                title="Ver historial"
                              >
                                <i class="bi bi-clock-history"></i>
                              </button>
                              
                              <button 
                                v-if="esFuncionario || esAdmin"
                                class="btn btn-sm btn-outline-success"
                                @click="abrirModalPermiso(vehiculo)"
                                title="Emitir permiso"
                              >
                                <i class="bi bi-file-text"></i>
                              </button>
                              
                              <button 
                                v-if="esAdmin || (esCiudadano && vehiculo.usuario_id === authStore.user?.id)"
                                class="btn btn-sm btn-outline-danger"
                                @click="confirmDelete(vehiculo, 'vehiculo')"
                                title="Eliminar"
                              >
                                <i class="bi bi-trash"></i>
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Vista de Vehículos -->
        <div v-if="vista === 'vehiculos'" class="row">
          <div class="col-12">
            <div class="card border-0 shadow-sm">
              <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0" style="color: #1a202c;">
                  <i class="bi bi-truck me-2" style="color: #10b981;"></i>
                  Todos los Vehículos
                </h5>
                <button v-if="esAdmin" class="btn btn-primary btn-sm" style="background: #3b82f6; border: none;">
                  <i class="bi bi-plus-circle me-1"></i>
                  Nuevo Vehículo
                </button>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover align-middle">
                    <thead class="text-muted" style="background: #f8fafc;">
                      <tr>
                        <th>Patente</th>
                        <th>Marca/Modelo</th>
                        <th>Año</th>
                        <th>Dueño</th>
                        <th>Avalúo</th>
                        <th>Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="vehiculo in vehiculos" :key="vehiculo.id">
                        <td><span class="badge" style="background: #f1f5f9; color: #1e293b;">{{ vehiculo.patente }}</span></td>
                        <td>{{ vehiculo.marca }} {{ vehiculo.modelo }}</td>
                        <td>{{ vehiculo.año }}</td>
                        <td>{{ vehiculo.Usuario?.nombre }} {{ vehiculo.Usuario?.apellido }}</td>
                        <td>{{ formatCurrency(vehiculo.avaluo_fiscal) }}</td>
                        <td>
                          <button 
                            class="btn btn-sm btn-outline-warning me-1"
                            @click="editarVehiculo(vehiculo)"
                            title="Editar"
                          >
                            <i class="bi bi-pencil"></i>
                          </button>
                          <button 
                            v-if="esAdmin || (esCiudadano && vehiculo.usuario_id === authStore.user?.id)"
                            class="btn btn-sm btn-outline-danger"
                            @click="confirmDelete(vehiculo, 'vehiculo')"
                            title="Eliminar"
                          >
                            <i class="bi bi-trash"></i>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Vista de Permisos -->
        <div v-if="vista === 'permisos'" class="row">
          <div class="col-12">
            <div class="card border-0 shadow-sm">
              <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0" style="color: #1a202c;">
                  <i class="bi bi-file-text me-2" style="color: #f59e0b;"></i>
                  Permisos de Circulación
                </h5>
                <button v-if="esFuncionario || esAdmin" class="btn btn-success btn-sm" style="background: #10b981; border: none;">
                  <i class="bi bi-plus-circle me-1"></i>
                  Emitir Permiso
                </button>
              </div>
              <div class="card-body">
                <div class="alert" style="background: #f8fafc; border: none; color: #475569;">
                  <i class="bi bi-info-circle me-2" style="color: #3b82f6;"></i>
                  Módulo de permisos en desarrollo
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal para crear vehículo -->
    <VehiculoModal 
      :show="showVehiculoModal"
      :usuario-id="usuarioParaVehiculo?.id"
      :usuario-nombre="usuarioParaVehiculo?.nombre"
      :vehiculo-to-edit="vehiculoParaEditar" 
      @close="showVehiculoModal = false; vehiculoParaEditar = null"
      @saved="handleVehiculoGuardado"
    />
    
    <PermisoModal 
      :show="showPermisoModal"
      :vehiculo="vehiculoParaPermiso"
      :vehiculo-nombre="vehiculoParaPermiso?.marca + ' ' + vehiculoParaPermiso?.modelo"
      @close="showPermisoModal = false"
      @saved="handlePermisoGuardado"
    />
    <!-- Modal de confirmación -->
    <ConfirmModal 
      :show="showConfirmModal"
      title="Confirmar eliminación"
      :message="`¿Estás seguro de que deseas eliminar el vehículo ${itemToDelete?.patente}?`"
      confirm-text="Eliminar"
      cancel-text="Cancelar"
      confirm-class="btn-danger"
      @confirm="handleDeleteConfirm"
      @cancel="handleDeleteCancel"
    />

    <!-- Modal para ver historial -->
    <div v-if="showHistorial" class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class=" bg-info text-white">
            <h5 class="modal-title">
              <i class="bi bi-clock-history me-2"></i>
              Historial de Permisos
            </h5>
            <button type="button" class="btn-close btn-close-white" @click="showHistorial = false"></button>
          </div>
          <div class="modal-body">
            <HistorialPermisos 
              v-if="vehiculoSeleccionado"
              :vehiculo-id="vehiculoSeleccionado.id"
              :vehiculo-patente="vehiculoSeleccionado.patente"
            />
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showHistorial = false">
              Cerrar
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

</template>

<style scoped>


/* Estilos minimalistas con acentos de color */

/* Stats cards */
.stat-card {
  background: white;
  border-radius: 12px;
  padding: 0.5rem;
  transition: transform 0.2s;
}

.stat-card-blue {
  border-top: 4px solid #3b82f6 !important;
}

.stat-card-green {
  border-top: 4px solid #10b981 !important;
}

.stat-card-yellow {
  border-top: 4px solid #f59e0b !important;
}

.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05) !important;
}

/* Tabs personalizados */
.nav .nav-link {
  color: #64748b;
  padding: 0.75rem 1.5rem;
  border-radius: 0;
  font-weight: 400;
  transition: all 0.2s;
}

.nav .nav-link:hover {
  color: #1a202c;
  background: transparent;
}

.nav .nav-link.active {
  color: #1a202c;
  font-weight: 500;
  background: transparent;
  border-bottom: 2px solid #3b82f6;
}

/* Avatar circle */
.avatar-circle {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #f1f5f9;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #64748b;
}

/* List group items */
.list-group-item {
  border: none;
  border-bottom: 1px solid #f1f5f9;
  padding: 1rem 1.25rem;
  transition: all 0.2s;
  cursor: pointer;
}

.list-group-item:last-child {
  border-bottom: none;
}

.list-group-item.active {
  background: #f8fafc !important;
  border-left: 3px solid #3b82f6 !important;
}

.list-group-item.active .avatar-circle {
  background: #e2e8f0;
}

/* Badges por rol */
.admin-badge {
  background: #eff6ff !important;
  color: #1e40af !important;
  font-weight: 400;
  padding: 0.35rem 0.75rem;
}

.funcionario-badge {
  background: #fffbeb !important;
  color: #92400e !important;
  font-weight: 400;
  padding: 0.35rem 0.75rem;
}

.ciudadano-badge {
  background: #ecfdf5 !important;
  color: #065f46 !important;
  font-weight: 400;
  padding: 0.35rem 0.75rem;
}

/* Cards generales */
.card {
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.02);
  transition: all 0.2s;
}

.card:hover {
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

/* Tablas */
.table th {
  font-weight: 500;
  font-size: 0.875rem;
  padding: 1rem 0.5rem;
}

.table td {
  padding: 1rem 0.5rem;
  color: #334155;
}

/* Botones */
.btn-outline-secondary {
  border-color: #e2e8f0;
  color: #64748b;
}

.btn-outline-secondary:hover {
  background: #f1f5f9;
  border-color: #cbd5e1;
  color: #334155;
}

.btn-outline-danger {
  border-color: #fee2e2;
  color: #ef4444;
}

.btn-outline-danger:hover {
  background: #fee2e2;
  border-color: #fecaca;
  color: #b91c1c;
}

/* Dropdown */
.dropdown-menu {
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
  border: 1px solid #f1f5f9;
  padding: 0.5rem;
}

.dropdown-item {
  border-radius: 6px;
  padding: 0.5rem 1rem;
  font-size: 0.875rem;
}

.dropdown-item:hover {
  background: #f8fafc;
}

/* Navbar */
.navbar {
  padding: 1rem 0;
}

.navbar-brand small {
  font-size: 0.75rem;
}


/* MODO OSCURO - ESTILOS FUERTES */
[data-bs-theme="dark"] {
  --bs-body-bg: #1a1a1a !important;
  --bs-body-color: #e0e0e0 !important;
  --bs-border-color: #404040 !important;
}

[data-bs-theme="dark"] body {
  background-color: #1a1a1a !important;
  color: #e0e0e0 !important;
}

[data-bs-theme="dark"] .bg-white {
  background-color: #2d2d2d !important;
}

[data-bs-theme="dark"] .navbar {
  background-color: #2d2d2d !important;
  border-color: #404040 !important;
}

[data-bs-theme="dark"] .card {
  background-color: #2d2d2d !important;
  border-color: #404040 !important;
  color: #e0e0e0 !important;
}

[data-bs-theme="dark"] .card-header {
  background-color: #333333 !important;
  border-color: #404040 !important;
  color: #e0e0e0 !important;
}

[data-bs-theme="dark"] .list-group-item {
  background-color: #2d2d2d !important;
  border-color: #404040 !important;
  color: #e0e0e0 !important;
}

[data-bs-theme="dark"] .list-group-item:hover {
  background-color: #3d3d3d !important;
}

[data-bs-theme="dark"] .list-group-item.active {
  background-color: #0d6efd !important;
  border-color: #0d6efd !important;
}

[data-bs-theme="dark"] .dropdown-menu {
  background-color: #2d2d2d !important;
  border-color: #404040 !important;
}

[data-bs-theme="dark"] .dropdown-item {
  color: #e0e0e0 !important;
}

[data-bs-theme="dark"] .dropdown-item:hover {
  background-color: #404040 !important;
  color: white !important;
}

[data-bs-theme="dark"] .text-muted {
  color: #aaa !important;
}

[data-bs-theme="dark"] .bg-light {
  background-color: #333333 !important;
}

[data-bs-theme="dark"] .bg-white {
  background-color: #2d2d2d !important;
}

[data-bs-theme="dark"] .modal-content {
  background-color: #2d2d2d !important;
  border-color: #404040 !important;
  color: #e0e0e0 !important;
}

[data-bs-theme="dark"] .modal-header {
  border-color: #404040 !important;
}

[data-bs-theme="dark"] .modal-footer {
  border-color: #404040 !important;
}

[data-bs-theme="dark"] .btn-light {
  background-color: #404040 !important;
  border-color: #555 !important;
  color: #e0e0e0 !important;
}

[data-bs-theme="dark"] .btn-light:hover {
  background-color: #555 !important;
  border-color: #666 !important;
  color: white !important;
}

[data-bs-theme="dark"] .btn-outline-secondary {
  border-color: #555 !important;
  color: #aaa !important;
}

[data-bs-theme="dark"] .btn-outline-secondary:hover {
  background-color: #404040 !important;
  color: white !important;
}

[data-bs-theme="dark"] .table {
  color: #e0e0e0 !important;
}

[data-bs-theme="dark"] .table thead th {
  background-color: #333333 !important;
  color: #aaa !important;
}

[data-bs-theme="dark"] .table td {
  border-color: #404040 !important;
}

[data-bs-theme="dark"] .table-hover tbody tr:hover {
  background-color: #333333 !important;
  color: white !important;
}

[data-bs-theme="dark"] .stat-card {
  background-color: #2d2d2d !important;
}

[data-bs-theme="dark"] .avatar-circle {
  background-color: #404040 !important;
  color: #aaa !important;
}

[data-bs-theme="dark"] .border-top {
  border-color: #404040 !important;
}

[data-bs-theme="dark"] .border-bottom {
  border-color: #404040 !important;
}

[data-bs-theme="dark"] hr {
  border-color: #404040 !important;
}

[data-bs-theme="dark"] .alert {
  background-color: #333333 !important;
  border-color: #404040 !important;
  color: #e0e0e0 !important;
}
</style>

<style>
@import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css");
</style>