import { defineStore } from 'pinia';
import { ref, watch } from 'vue';

export const useThemeStore = defineStore('theme', () => {
  const isDarkMode = ref(localStorage.getItem('darkMode') === 'true');

  const toggleDarkMode = () => {
    isDarkMode.value = !isDarkMode.value;
    localStorage.setItem('darkMode', isDarkMode.value);
    aplicarTema();
  };

  const aplicarTema = () => {
    const html = document.documentElement;
    const body = document.body;
    
    if (isDarkMode.value) {
      html.setAttribute('data-bs-theme', 'dark');
      body.style.backgroundColor = '#1a1a1a';
      body.style.color = '#e0e0e0';
      
      // Cambiar color del navbar
      const navbar = document.querySelector('.navbar');
      if (navbar) {
        navbar.classList.remove('navbar-light', 'bg-white');
        navbar.classList.add('navbar-dark', 'bg-dark');
      }
    } else {
      html.setAttribute('data-bs-theme', 'light');
      body.style.backgroundColor = '#fafbfc';
      body.style.color = '#212529';
      
      // Cambiar color del navbar
      const navbar = document.querySelector('.navbar');
      if (navbar) {
        navbar.classList.remove('navbar-dark', 'bg-dark');
        navbar.classList.add('navbar-light', 'bg-white');
      }
    }
  };

  // Aplicar tema al cargar
  if (typeof window !== 'undefined') {
    aplicarTema();
  }

  // Observar cambios en isDarkMode
  watch(isDarkMode, () => {
    aplicarTema();
  });

  return {
    isDarkMode,
    toggleDarkMode
  };
});