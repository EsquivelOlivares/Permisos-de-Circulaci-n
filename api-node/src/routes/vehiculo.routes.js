const express = require('express');
const router = express.Router();
const vehiculoController = require('../controllers/vehiculo.controller');
const { verificarToken, esAdmin, esFuncionario } = require('../middlewares/auth.middleware');

// Todas las rutas requieren autenticación
router.use(verificarToken);

// Rutas de consulta (accesibles según rol)
router.get('/', esFuncionario, vehiculoController.getVehiculos); // Solo funcionarios y admin ven todos
router.get('/usuario/:usuarioId', vehiculoController.getVehiculosByUsuario);
router.get('/patente/:patente', esFuncionario, vehiculoController.getVehiculoByPatente); // Solo funcionarios

// Crear vehículo (cualquier usuario puede crear para sí mismo, pero validamos en controlador)
router.post('/', vehiculoController.createVehiculo);

// Modificar y eliminar (solo admin)
router.put('/:id', esAdmin, vehiculoController.updateVehiculo);
router.delete('/:id', esAdmin, vehiculoController.deleteVehiculo);

module.exports = router;