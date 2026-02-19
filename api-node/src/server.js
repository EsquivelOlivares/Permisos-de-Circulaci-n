const express = require('express');
const cors = require('cors');
const morgan = require('morgan');
require('dotenv').config();

const { sequelize, testConnection } = require('./config/database');
const Usuario = require('./models/usuario.model');
const Vehiculo = require('./models/vehiculo.model');
const Permiso = require('./models/permiso.model');



const app = express();
const PORT = process.env.PORT || 3000;

// Middlewares
app.use(cors({
  origin: ['http://localhost:5173', 'http://localhost:8000'], // Vue y Laravel
  credentials: true
}));
app.use(morgan('dev'));
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Rutas
app.use('/api/usuarios', require('./routes/usuario.routes'));
app.use('/api/vehiculos', require('./routes/vehiculo.routes'));
app.use('/api/permisos', require('./routes/permiso.routes'));
app.use('/api/auth', require('./routes/auth.routes'));
app.use('/api/calculo', require('./routes/calculo.routes'));
app.use('/api/pagos', require('./routes/pago.routes'));
app.use('/api/notificaciones', require('./routes/notificacion.routes'));


const Notificacion = require('./models/notificacion.model');

// Ruta de prueba
app.get('/api/health', (req, res) => {
  res.json({ 
    status: 'OK', 
    message: 'API funcionando',
    time: new Date().toISOString()
  });
});

// Iniciar servidor
const startServer = async () => {
  await testConnection();
  
  // Sincronizar modelos con la base de datos
  await sequelize.sync({ alter: true });
  console.log('✅ Modelos sincronizados con la BD');
  
  app.listen(PORT, () => {
    console.log(`🚀 Servidor en http://localhost:${PORT}`);
  });
};

startServer();