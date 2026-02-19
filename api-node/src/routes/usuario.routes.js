const express = require('express');
const router = express.Router();
const usuarioController = require('../controllers/usuario.controller');
const { verificarToken, esAdmin, esFuncionario } = require('../middlewares/auth.middleware');

// Todas las rutas de usuarios requieren autenticación
router.use(verificarToken);

// Solo admin puede crear, actualizar y eliminar usuarios
router.get('/', usuarioController.getUsuarios);
router.get('/:id', usuarioController.getUsuarioById);
router.post('/', esAdmin, usuarioController.createUsuario);
router.put('/:id', esAdmin, usuarioController.updateUsuario);
router.delete('/:id', esAdmin, usuarioController.deleteUsuario);

module.exports = router;