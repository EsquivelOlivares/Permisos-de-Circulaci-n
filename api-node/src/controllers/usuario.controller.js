const Usuario = require('../models/usuario.model');
const Vehiculo = require('../models/vehiculo.model');

// Obtener todos los usuarios (con filtro por rol)
const getUsuarios = async (req, res) => {
  try {
    let where = {};
    
    // Si es ciudadano, solo ve su propio usuario
    if (req.userRole === 'ciudadano') {
      where.id = req.userId;
    }
    // Si es funcionario, ve todos los ciudadanos pero no admins
    else if (req.userRole === 'funcionario') {
      where.role = 'ciudadano';
    }
    // Admin ve todo (sin filtro)
    
    const usuarios = await Usuario.findAll({
      where,
      attributes: { exclude: ['password'] }
    });
    res.json(usuarios);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Obtener un usuario por ID (con permisos)
const getUsuarioById = async (req, res) => {
  try {
    const usuario = await Usuario.findByPk(req.params.id, {
      attributes: { exclude: ['password'] },
      include: [{
        model: Vehiculo,
        as: 'Vehiculos'
      }]
    });
    
    if (!usuario) {
      return res.status(404).json({ error: 'Usuario no encontrado' });
    }
    
    // Verificar permisos
    if (req.userRole === 'ciudadano' && usuario.id !== req.userId) {
      return res.status(403).json({ error: 'No tienes permiso para ver este usuario' });
    }
    
    if (req.userRole === 'funcionario' && usuario.role === 'admin') {
      return res.status(403).json({ error: 'No tienes permiso para ver este usuario' });
    }
    
    res.json(usuario);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Crear usuario (por ahora sin encriptar password)
const createUsuario = async (req, res) => {
  try {
    const { rut, nombre, apellido, email, telefono, direccion, comuna, password } = req.body;
    
    const usuario = await Usuario.create({
      rut,
      nombre,
      apellido,
      email,
      telefono,
      direccion,
      comuna,
      password // TEMPORAL: después encriptaremos
    });
    
    res.status(201).json({
      id: usuario.id,
      rut: usuario.rut,
      nombre: usuario.nombre,
      email: usuario.email
    });
  } catch (error) {
    res.status(400).json({ error: error.message });
  }
};

// Actualizar usuario
const updateUsuario = async (req, res) => {
  try {
    const usuario = await Usuario.findByPk(req.params.id);
    
    if (!usuario) {
      return res.status(404).json({ error: 'Usuario no encontrado' });
    }
    
    await usuario.update(req.body);
    
    res.json({
      id: usuario.id,
      rut: usuario.rut,
      nombre: usuario.nombre,
      email: usuario.email
    });
  } catch (error) {
    res.status(400).json({ error: error.message });
  }
};

// Eliminar usuario (soft delete - desactivar)
const deleteUsuario = async (req, res) => {
  try {
    const usuario = await Usuario.findByPk(req.params.id);
    
    if (!usuario) {
      return res.status(404).json({ error: 'Usuario no encontrado' });
    }
    
    await usuario.update({ activo: false });
    
    res.json({ message: 'Usuario desactivado correctamente' });
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

module.exports = {
  getUsuarios,
  getUsuarioById,
  createUsuario,
  updateUsuario,
  deleteUsuario
};