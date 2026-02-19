const Usuario = require('../models/usuario.model');
const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');

// Registro de nuevo usuario
const register = async (req, res) => {
  try {
    const { rut, nombre, apellido, email, telefono, direccion, comuna, password } = req.body;

    // Verificar si el usuario ya existe
    const existeUsuario = await Usuario.findOne({ where: { rut } });
    if (existeUsuario) {
      return res.status(400).json({ error: 'El RUT ya está registrado' });
    }

    // Crear usuario (el password se encripta automáticamente por el hook del modelo)
    const usuario = await Usuario.create({
      rut,
      nombre,
      apellido,
      email,
      telefono,
      direccion,
      comuna,
      password
    });

    // Generar token JWT
    const token = jwt.sign(
      { id: usuario.id, rut: usuario.rut, role: usuario.role },
      process.env.JWT_SECRET,
      { expiresIn: process.env.JWT_EXPIRE }
    );

    res.status(201).json({
      message: 'Usuario registrado correctamente',
      token,
      user: {
        id: usuario.id,
        rut: usuario.rut,
        nombre: usuario.nombre,
        apellido: usuario.apellido,
        email: usuario.email,
        role: usuario.role
      }
    });
  } catch (error) {
    res.status(400).json({ error: error.message });
  }
};

const { Op } = require('sequelize');

// Función para formatear RUT (12.345.678-9)
const formatearRut = (rut) => {
  if (!rut) return '';
  const rutLimpio = rut.replace(/\./g, '').replace(/-/g, '');
  if (rutLimpio.length < 2) return rutLimpio;
  const cuerpo = rutLimpio.slice(0, -1);
  const dv = rutLimpio.slice(-1);
  const cuerpoFormateado = cuerpo.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  return `${cuerpoFormateado}-${dv}`;
};

// Login de usuario
const login = async (req, res) => {
  try {
    const { rut, password } = req.body;

    // Limpiar el RUT recibido
    const rutLimpio = rut.replace(/\./g, '').replace(/-/g, '');
    
    // Buscar usuario por RUT (con o sin formato)
    const usuario = await Usuario.findOne({ 
      where: {
        [Op.or]: [
          { rut: rut }, // Buscar como viene
          { rut: rutLimpio }, // Buscar sin formato
          { rut: formatearRut(rutLimpio) } // Buscar con formato
        ]
      }
    });
    
    if (!usuario) {
      return res.status(401).json({ error: 'RUT o contraseña incorrectos' });
    }

    // Generar token
    const token = jwt.sign(
      { id: usuario.id, rut: usuario.rut, role: usuario.role },
      process.env.JWT_SECRET,
      { expiresIn: process.env.JWT_EXPIRE }
    );

    res.json({
      message: 'Login exitoso',
      token,
      user: {
        id: usuario.id,
        rut: usuario.rut,
        nombre: usuario.nombre,
        apellido: usuario.apellido,
        email: usuario.email,
        role: usuario.role
      }
    });
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Obtener perfil del usuario actual
const getPerfil = async (req, res) => {
  try {
    const usuario = await Usuario.findByPk(req.userId, {
      attributes: { exclude: ['password'] }
    });
    
    if (!usuario) {
      return res.status(404).json({ error: 'Usuario no encontrado' });
    }

    res.json(usuario);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

module.exports = {
  register,
  login,
  getPerfil
};