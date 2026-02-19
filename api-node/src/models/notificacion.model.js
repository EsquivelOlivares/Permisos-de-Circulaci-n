const { DataTypes } = require('sequelize');
const { sequelize } = require('../config/database');
const Usuario = require('./usuario.model');

const Notificacion = sequelize.define('Notificacion', {
  id: {
    type: DataTypes.INTEGER,
    primaryKey: true,
    autoIncrement: true
  },
  usuario_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
    references: {
      model: Usuario,
      key: 'id'
    }
  },
  titulo: {
    type: DataTypes.STRING(255),
    allowNull: false
  },
  mensaje: {
    type: DataTypes.TEXT,
    allowNull: false
  },
  tipo: {
    type: DataTypes.ENUM('info', 'success', 'warning', 'danger'),
    defaultValue: 'info'
  },
  icono: {
    type: DataTypes.STRING(50)
  },
  leida: {
    type: DataTypes.BOOLEAN,
    defaultValue: false
  },
  accion_url: {
    type: DataTypes.STRING(255)
  },
  accion_texto: {
    type: DataTypes.STRING(100)
  },
  fecha_programada: {
    type: DataTypes.DATE
  }
}, {
  tableName: 'notificaciones',
  timestamps: true
});

// Relaciones
Usuario.hasMany(Notificacion, { foreignKey: 'usuario_id' });
Notificacion.belongsTo(Usuario, { foreignKey: 'usuario_id' });

module.exports = Notificacion;