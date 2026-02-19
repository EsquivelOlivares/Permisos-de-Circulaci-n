const express = require('express');
const router = express.Router();
const calculoController = require('../controllers/calculo.controller');
const { verificarToken } = require('../middlewares/auth.middleware');

// Rutas públicas (no requieren autenticación para calcular)
router.post('/calcular', calculoController.calcular);
router.get('/tasas', calculoController.getTasas);
router.get('/avaluos', calculoController.getAvaluosReferencia);

module.exports = router;