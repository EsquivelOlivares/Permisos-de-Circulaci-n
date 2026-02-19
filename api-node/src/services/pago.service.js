// Simulación de WebPay
class PagoService {
  // Iniciar transacción
  async iniciarTransaccion(monto, ordenCompra, sessionId, returnUrl) {
    // Simular creación de transacción
    const token = `token_${Date.now()}_${Math.random().toString(36).substring(7)}`;
    
    return {
      token,
      url: 'http://localhost:3000/api/pagos/webpay/form', // URL simulada
      orden_compra: ordenCompra,
      monto,
      session_id: sessionId
    };
  }
  
  // Confirmar transacción
  async confirmarTransaccion(token) {
    // Simular confirmación exitosa
    return {
      estado: 'AUTORIZADO',
      codigo_autorizacion: Math.floor(Math.random() * 1000000).toString().padStart(6, '0'),
      tarjeta: '**** **** **** 1234',
      fecha_transaccion: new Date().toISOString(),
      monto: 100000, // Esto debería venir de la BD
      orden_compra: `OC-${Date.now()}`
    };
  }
  
  // Simular formulario de pago
  generarFormulario(token, monto) {
    return `
      <!DOCTYPE html>
      <html>
      <head>
        <title>WebPay Simulado</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
      </head>
      <body class="bg-light">
        <div class="container mt-5">
          <div class="row justify-content-center">
            <div class="col-md-6">
              <div class="card shadow">
                <div class="card-header bg-primary text-white">
                  <h4 class="mb-0">WebPay Simulado</h4>
                </div>
                <div class="card-body">
                  <h5 class="card-title">Detalle del Pago</h5>
                  <p class="card-text">
                    <strong>Monto:</strong> $${monto.toLocaleString('es-CL')}<br>
                    <strong>Orden de Compra:</strong> ${token}<br>
                    <strong>Estado:</strong> Pendiente
                  </p>
                  
                  <div class="alert alert-info">
                    <strong>Tarjetas de prueba:</strong><br>
                    VISA: 4051885600446623<br>
                    Mastercard: 5416929872035391<br>
                    CVV: 123<br>
                    Fecha: cualquier fecha futura
                  </div>
                  
                  <form action="/api/pagos/webpay/confirmar" method="POST">
                    <input type="hidden" name="token" value="${token}">
                    
                    <div class="mb-3">
                      <label class="form-label">Número Tarjeta</label>
                      <input type="text" class="form-control" value="4051885600446623" required>
                    </div>
                    
                    <div class="row mb-3">
                      <div class="col">
                        <label class="form-label">Mes Exp.</label>
                        <input type="text" class="form-control" value="12" required>
                      </div>
                      <div class="col">
                        <label class="form-label">Año Exp.</label>
                        <input type="text" class="form-control" value="25" required>
                      </div>
                      <div class="col">
                        <label class="form-label">CVV</label>
                        <input type="text" class="form-control" value="123" required>
                      </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">Pagar</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </body>
      </html>
    `;
  }
  
  // Generar página de éxito
  generarExito(autorizacion, ordenCompra) {
    return `
      <!DOCTYPE html>
      <html>
      <head>
        <title>Pago Exitoso</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
      </head>
      <body class="bg-light">
        <div class="container mt-5">
          <div class="row justify-content-center">
            <div class="col-md-6">
              <div class="card shadow border-success">
                <div class="card-header bg-success text-white">
                  <h4 class="mb-0">✅ Pago Exitoso</h4>
                </div>
                <div class="card-body">
                  <h5 class="card-title">Transacción Aprobada</h5>
                  <p class="card-text">
                    <strong>Código Autorización:</strong> ${autorizacion}<br>
                    <strong>Orden de Compra:</strong> ${ordenCompra}<br>
                    <strong>Fecha:</strong> ${new Date().toLocaleString('es-CL')}
                  </p>
                  
                  <div class="alert alert-success">
                    Tu pago ha sido procesado correctamente. Puedes cerrar esta ventana.
                  </div>
                  
                  <a href="/" class="btn btn-primary">Volver al inicio</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </body>
      </html>
    `;
  }
}

module.exports = new PagoService();