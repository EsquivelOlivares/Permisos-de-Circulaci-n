import { useToast } from 'vue-toastification';

export function useToastNotifications() {
  const toast = useToast();
  
  const showSuccess = (message) => {
    toast.success(message, {
      timeout: 3000,
      icon: '✅'
    });
  };
  
  const showError = (message) => {
    toast.error(message, {
      timeout: 5000,
      icon: '❌'
    });
  };
  
  const showInfo = (message) => {
    toast.info(message, {
      timeout: 3000,
      icon: 'ℹ️'
    });
  };
  
  const showWarning = (message) => {
    toast.warning(message, {
      timeout: 4000,
      icon: '⚠️'
    });
  };
  
  return {
    showSuccess,
    showError,
    showInfo,
    showWarning
  };
}