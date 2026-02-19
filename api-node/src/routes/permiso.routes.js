const express = require('express');
const router = express.Router();
const permisoController = require('../controllers/permiso.controller');
const { verificarToken, esAdmin, esFuncionario } = require('../middlewares/auth.middleware');

// Todas las rutas requieren autenticación
router.use(verificarToken);

// Rutas de consulta
router.get('/', esFuncionario, permisoController.getPermisos); // Solo funcionarios y admin ven todos
router.get('/usuario/:usuarioId', permisoController.getPermisosByUsuario);
router.get('/vehiculo/:vehiculoId/vigente', permisoController.getPermisoVigente);
router.get('/vehiculo/:vehiculoId', permisoController.getPermisosByVehiculo);

// Crear permiso (funcionarios y admin pueden crear)
router.post('/', esFuncionario, permisoController.createPermiso);

// Anular permiso (solo admin)
router.put('/:id/anular', esAdmin, permisoController.anularPermiso);

module.exports = router;