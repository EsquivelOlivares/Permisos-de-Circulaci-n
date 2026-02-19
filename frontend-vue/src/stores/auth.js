import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import api from '../services/api';

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('token') || null);
  const user = ref(JSON.parse(localStorage.getItem('user') || 'null'));

  const isAuthenticated = computed(() => !!token.value);
  const isAdmin = computed(() => user.value?.role === 'admin');
  const isFuncionario = computed(() => ['admin', 'funcionario'].includes(user.value?.role));

  // Configurar el token en Axios
  const setAuthHeader = (newToken) => {
    if (newToken) {
      api.defaults.headers.common['Authorization'] = `Bearer ${newToken}`;
    } else {
      delete api.defaults.headers.common['Authorization'];
    }
  };

  // Inicializar header si hay token guardado
  if (token.value) {
    setAuthHeader(token.value);
  }

  const login = async (rut, password) => {
    try {
      const response = await api.post('/auth/login', { rut, password });
      
      token.value = response.data.token;
      user.value = response.data.user;
      
      localStorage.setItem('token', token.value);
      localStorage.setItem('user', JSON.stringify(user.value));
      
      setAuthHeader(token.value);
      
      return { success: true };
    } catch (error) {
      return { 
        success: false, 
        error: error.response?.data?.error || 'Error al iniciar sesión' 
      };
    }
  };

  const register = async (userData) => {
    try {
      const response = await api.post('/auth/register', userData);
      
      token.value = response.data.token;
      user.value = response.data.user;
      
      localStorage.setItem('token', token.value);
      localStorage.setItem('user', JSON.stringify(user.value));
      
      setAuthHeader(token.value);
      
      return { success: true };
    } catch (error) {
      return { 
        success: false, 
        error: error.response?.data?.error || 'Error al registrarse' 
      };
    }
  };

  const logout = () => {
    token.value = null;
    user.value = null;
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    setAuthHeader(null);
  };

  const checkAuth = async () => {
    if (!token.value) return false;
    
    try {
      const response = await api.get('/auth/perfil');
      user.value = response.data;
      return true;
    } catch (error) {
      logout();
      return false;
    }
  };

  return {
    token,
    user,
    isAuthenticated,
    isAdmin,
    isFuncionario,
    login,
    register,
    logout,
    checkAuth
  };
});