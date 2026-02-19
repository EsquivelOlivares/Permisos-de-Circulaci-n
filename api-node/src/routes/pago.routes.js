const express = require('express');
const router = express.Router();
const pagoController = require('../controllers/pago.controller');
const { verificarToken } = require('../middlewares/auth.middleware');

// Rutas públicas de WebPay
router.get('/webpay/form', pagoController.mostrarFormulario);
router.post('/webpay/confirmar', pagoController.confirmarPago);
router.get('/webpay/retorno', pagoController.retornoPago);
router.post('/webpay/webhook', pagoController.webhook);

// Rutas protegidas
router.post('/iniciar', verificarToken, pagoController.iniciarPago);

module.exports = router;