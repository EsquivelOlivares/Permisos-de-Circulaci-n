const pagoService = require('../services/pago.service');

// Iniciar pago
const iniciarPago = async (req, res) => {
  try {
    const { monto, ordenCompra, sessionId } = req.body;
    
    // Validar datos
    if (!monto || !ordenCompra) {
      return res.status(400).json({ error: 'Monto y orden de compra son requeridos' });
    }
    
    // URL de retorno (donde vuelve después del pago)
    const returnUrl = `${req.protocol}://${req.get('host')}/api/pagos/webpay/retorno`;
    
    // Iniciar transacción
    const transaccion = await pagoService.iniciarTransaccion(
      monto,
      ordenCompra,
      sessionId || `session_${Date.now()}`,
      returnUrl
    );
    
    res.json(transaccion);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Mostrar formulario de pago (simulado)
const mostrarFormulario = (req, res) => {
  const { token, monto } = req.query;
  
  if (!token) {
    return res.status(400).send('Token no proporcionado');
  }
  
  const montoNum = parseInt(monto) || 100000;
  const html = pagoService.generarFormulario(token, montoNum);
  res.send(html);
};

// Confirmar pago
const confirmarPago = async (req, res) => {
  try {
    const { token } = req.body;
    
    if (!token) {
      return res.status(400).json({ error: 'Token no proporcionado' });
    }
    
    // Confirmar transacción
    const resultado = await pagoService.confirmarTransaccion(token);
    
    res.json(resultado);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Retorno desde WebPay (éxito/fracaso)
const retornoPago = (req, res) => {
  const { token_ws } = req.query;
  
  // Simular respuesta exitosa
  const autorizacion = Math.floor(Math.random() * 1000000).toString().padStart(6, '0');
  const ordenCompra = `OC-${Date.now()}`;
  
  const html = pagoService.generarExito(autorizacion, ordenCompra);
  res.send(html);
};

// Webhook para notificaciones (simulado)
const webhook = (req, res) => {
  console.log('Webhook recibido:', req.body);
  res.json({ received: true });
};

module.exports = {
  iniciarPago,
  mostrarFormulario,
  confirmarPago,
  retornoPago,
  webhook
};