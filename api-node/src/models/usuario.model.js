const { DataTypes } = require('sequelize');
const { sequelize } = require('../config/database');
const bcrypt = require('bcryptjs');

const Usuario = sequelize.define('Usuario', {
  id: {
    type: DataTypes.INTEGER,
    primaryKey: true,
    autoIncrement: true
  },
  rut: {
    type: DataTypes.STRING(12),
    allowNull: false,
    unique: true,
    // validate: {
    //   // Validación más flexible (acepta 12345678-9 o 12.345.678-9)
    //   isValidRut(value) {
    //     // Limpiar el RUT
    //     const rutLimpio = value.replace(/\./g, '').replace(/-/g, '');
        
    //     // Validar largo
    //     if (rutLimpio.length < 8 || rutLimpio.length > 9) {
    //       throw new Error('RUT debe tener entre 8 y 9 caracteres');
    //     }
        
    //     // Validar que los primeros caracteres sean números
    //     const cuerpo = rutLimpio.slice(0, -1);
    //     const dv = rutLimpio.slice(-1).toUpperCase();
        
    //     if (!/^\d+$/.test(cuerpo)) {
    //       throw new Error('RUT inválido');
    //     }
        
    //     if (!/^[0-9K]$/.test(dv)) {
    //       throw new Error('Dígito verificador inválido');
    //     }
        
    //     // Cálculo del DV (opcional - puedes comentarlo si quieres)
    //     let suma = 0;
    //     let multiplo = 2;
        
    //     for (let i = cuerpo.length - 1; i >= 0; i--) {
    //       suma += parseInt(cuerpo.charAt(i)) * multiplo;
    //       multiplo = multiplo === 7 ? 2 : multiplo + 1;
    //     }
        
    //     const dvEsperado = 11 - (suma % 11);
    //     const dvCalculado = dvEsperado === 11 ? '0' : dvEsperado === 10 ? 'K' : dvEsperado.toString();
        
    //     if (dvCalculado !== dv) {
    //       throw new Error('RUT inválido');
    //     }
    //   }
    // }
  },
  nombre: {
    type: DataTypes.STRING(100),
    allowNull: false
  },
  apellido: {
    type: DataTypes.STRING(100),
    allowNull: false
  },
  email: {
    type: DataTypes.STRING(100),
    allowNull: false,
    validate: {
      isEmail: true
    }
  },
  telefono: {
    type: DataTypes.STRING(20)
  },
  direccion: {
    type: DataTypes.STRING(200)
  },
  comuna: {
    type: DataTypes.STRING(50)
  },
  password: {
    type: DataTypes.STRING(255),
    allowNull: false
  },
  role: {
    type: DataTypes.ENUM('ciudadano', 'funcionario', 'admin'),
    defaultValue: 'ciudadano'
  },
  activo: {
    type: DataTypes.BOOLEAN,
    defaultValue: true
  }
}, {
  tableName: 'usuarios',
  hooks: {
    beforeCreate: async (usuario) => {
      if (usuario.password) {
        const salt = await bcrypt.genSalt(10);
        usuario.password = await bcrypt.hash(usuario.password, salt);
      }
    },
    beforeUpdate: async (usuario) => {
      if (usuario.changed('password')) {
        const salt = await bcrypt.genSalt(10);
        usuario.password = await bcrypt.hash(usuario.password, salt);
      }
    }
  }
});

// Método para comparar contraseñas
Usuario.prototype.comparePassword = async function(password) {
  return await bcrypt.compare(password, this.password);
};

module.exports = Usuario;