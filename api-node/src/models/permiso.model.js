const { DataTypes } = require('sequelize');
const { sequelize } = require('../config/database');
const Usuario = require('./usuario.model');
const Vehiculo = require('./vehiculo.model');

const Permiso = sequelize.define('Permiso', {
  id: {
    type: DataTypes.INTEGER,
    primaryKey: true,
    autoIncrement: true
  },
  folio: {
    type: DataTypes.STRING(20),
    allowNull: false,
    unique: true
  },
  año: {
    type: DataTypes.INTEGER,
    allowNull: false
  },
  fecha_emision: {
    type: DataTypes.DATEONLY,
    allowNull: false,
    defaultValue: DataTypes.NOW
  },
  fecha_vencimiento: {
    type: DataTypes.DATEONLY,
    allowNull: false
  },
  valor: {
    type: DataTypes.DECIMAL(10, 0),
    allowNull: false
  },
  estado: {
    type: DataTypes.ENUM('vigente', 'vencido', 'anulado'),
    defaultValue: 'vigente'
  },
  codigo_qr: {
    type: DataTypes.TEXT
  },
  usuario_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
    references: {
      model: Usuario,
      key: 'id'
    }
  },
  vehiculo_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
    references: {
      model: Vehiculo,
      key: 'id'
    }
  }
}, {
  tableName: 'permisos'
});

// Relaciones
Usuario.hasMany(Permiso, { foreignKey: 'usuario_id' });
Permiso.belongsTo(Usuario, { foreignKey: 'usuario_id' });

Vehiculo.hasMany(Permiso, { foreignKey: 'vehiculo_id' });
Permiso.belongsTo(Vehiculo, { foreignKey: 'vehiculo_id' });

module.exports = Permiso;