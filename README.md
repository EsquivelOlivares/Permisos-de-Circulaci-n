Permisos de Circulación

## ⚡ INICIO RÁPIDO (5 minutos)

### 1. **Requisitos**
- Node.js
- MySQL

### 2. **Instalar y ejecutar**

```bash
# Clonar
git clone https://github.com/EsquivelOlivares/Permisos-de-Circulaci-n.git
cd Permisos-de-Circulaci-n

# Configurar BD (una vez)
mysql -u root -e "CREATE DATABASE sigeper;"

# Backend (Terminal 1)
cd api-node
npm install
npm run dev

# Frontend (Terminal 2)
cd frontend-vue
npm install
npm run dev

# Panel de reportes (Laravel)  (Terminal 3)
cd admin-laravel
composer install
php artisan serve

# LISTO! Abrir http://localhost:5173

Usuarios de prueba
Admin: 11.111.111-1 / admin123
