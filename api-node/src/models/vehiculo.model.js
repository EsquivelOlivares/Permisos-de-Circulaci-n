const { DataTypes } = require('sequelize');
const { sequelize } = require('../config/database');
const Usuario = require('./usuario.model');

const Vehiculo = sequelize.define('Vehiculo', {
  id: {
    type: DataTypes.INTEGER,
    primaryKey: true,
    autoIncrement: true
  },
  patente: {
    type: DataTypes.STRING(10),
    allowNull: false,
    unique: true,
    validate: {
      is: /^[A-Z0-9]{2,4}[0-9]{2,4}$/ // Formato chileno: BBBB11 o BBBB111
    }
  },
  marca: {
    type: DataTypes.STRING(50),
    allowNull: false
  },
  modelo: {
    type: DataTypes.STRING(50),
    allowNull: false
  },
  año: {
    type: DataTypes.INTEGER,
    allowNull: false,
    validate: {
      min: 1900,
      max: new Date().getFullYear() + 1
    }
  },
  tipo: {
    type: DataTypes.ENUM('automovil', 'camioneta', 'moto', 'camion', 'bus'),
    allowNull: false
  },
  color: {
    type: DataTypes.STRING(30)
  },
  numero_motor: {
    type: DataTypes.STRING(50)
  },
  numero_chasis: {
    type: DataTypes.STRING(50)
  },
  avaluo_fiscal: {
    type: DataTypes.DECIMAL(10, 0),
    allowNull: false
  },
  usuario_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
    references: {
      model: Usuario,
      key: 'id'
    }
  }
}, {
  tableName: 'vehiculos'
});

// Definir relación: Un usuario tiene muchos vehículos
Usuario.hasMany(Vehiculo, { foreignKey: 'usuario_id' });
Vehiculo.belongsTo(Usuario, { foreignKey: 'usuario_id' });

module.exports = Vehiculo;