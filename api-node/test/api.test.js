const request = require('supertest');
const app = require('../src/server');

describe('API Tests', () => {
  test('Health check endpoint', async () => {
    const response = await request(app).get('/api/health');
    expect(response.statusCode).toBe(200);
    expect(response.body.status).toBe('OK');
  });

  test('Cálculo de permiso', async () => {
    const response = await request(app)
      .post('/api/calculo/calcular')
      .send({
        tipo: 'automovil',
        año: 2023,
        comuna: 'Santiago'
      });
    expect(response.statusCode).toBe(200);
    expect(response.body.valor_permiso).toBeDefined();
  });
});