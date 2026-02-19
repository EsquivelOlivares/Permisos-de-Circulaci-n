const Permiso = require('../models/permiso.model');
const Vehiculo = require('../models/vehiculo.model');
const Usuario = require('../models/usuario.model');

// Generar número de folio único
const generarFolio = (año) => {
  const random = Math.floor(Math.random() * 10000).toString().padStart(4, '0');
  return `PC-${año}-${random}`;
};

// Calcular fecha de vencimiento (31 de marzo del año siguiente)
const calcularVencimiento = (año) => {
  return `${año + 1}-03-31`;
};

// Obtener todos los permisos
const getPermisos = async (req, res) => {
  try {
    const permisos = await Permiso.findAll({
      include: [
        {
          model: Usuario,
          attributes: ['id', 'rut', 'nombre', 'apellido']
        },
        {
          model: Vehiculo,
          attributes: ['id', 'patente', 'marca', 'modelo']
        }
      ]
    });
    res.json(permisos);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Obtener permisos por usuario (con validación)
const getPermisosByUsuario = async (req, res) => {
  try {
    const usuarioId = req.params.usuarioId;
    
    // Verificar permisos
    if (req.userRole === 'ciudadano' && usuarioId != req.userId) {
      return res.status(403).json({ error: 'Solo puedes ver tus propios permisos' });
    }
    
    const permisos = await Permiso.findAll({
      where: { usuario_id: usuarioId },
      include: [{
        model: Vehiculo,
        attributes: ['patente', 'marca', 'modelo']
      }]
    });
    res.json(permisos);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Obtener permisos por vehículo (con validación)
const getPermisosByVehiculo = async (req, res) => {
  try {
    const vehiculoId = req.params.vehiculoId;
    
    // Obtener el vehículo para saber su dueño
    const vehiculo = await Vehiculo.findByPk(vehiculoId);
    if (!vehiculo) {
      return res.status(404).json({ error: 'Vehículo no encontrado' });
    }
    
    // Verificar permisos
    if (req.userRole === 'ciudadano' && vehiculo.usuario_id != req.userId) {
      return res.status(403).json({ error: 'Solo puedes ver permisos de tus propios vehículos' });
    }
    
    const permisos = await Permiso.findAll({
      where: { vehiculo_id: vehiculoId },
      order: [['año', 'DESC']]
    });
    res.json(permisos);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Obtener permiso vigente de un vehículo
const getPermisoVigente = async (req, res) => {
  try {
    const hoy = new Date().toISOString().split('T')[0];
    
    const permiso = await Permiso.findOne({
      where: {
        vehiculo_id: req.params.vehiculoId,
        fecha_vencimiento: { [require('sequelize').Op.gte]: hoy },
        estado: 'vigente'
      }
    });
    
    if (!permiso) {
      return res.status(404).json({ error: 'No hay permiso vigente para este vehículo' });
    }
    
    res.json(permiso);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Crear un permiso
const createPermiso = async (req, res) => {
  try {
    const { vehiculo_id, año, valor, usuario_id } = req.body;

    // Verificar que el vehículo existe
    const vehiculo = await Vehiculo.findByPk(vehiculo_id);
    if (!vehiculo) {
      return res.status(404).json({ error: 'Vehículo no encontrado' });
    }

    // Verificar que no exista ya un permiso para ese año y vehículo
    const existe = await Permiso.findOne({
      where: {
        vehiculo_id,
        año
      }
    });

    if (existe) {
      return res.status(400).json({ error: `Ya existe un permiso para el año ${año} para este vehículo` });
    }

    const folio = generarFolio(año);
    const fecha_vencimiento = calcularVencimiento(año);

    const permiso = await Permiso.create({
      folio,
      año,
      fecha_emision: new Date(),
      fecha_vencimiento,
      valor,
      usuario_id,
      vehiculo_id,
      estado: 'vigente'
    });
    
    res.status(201).json(permiso);
  } catch (error) {
    res.status(400).json({ error: error.message });
  }
};

// Anular un permiso
const anularPermiso = async (req, res) => {
  try {
    const permiso = await Permiso.findByPk(req.params.id);
    
    if (!permiso) {
      return res.status(404).json({ error: 'Permiso no encontrado' });
    }
    
    await permiso.update({ estado: 'anulado' });
    res.json({ message: 'Permiso anulado correctamente' });
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

module.exports = {
  getPermisos,
  getPermisosByUsuario,
  getPermisosByVehiculo,
  getPermisoVigente,
  createPermiso,
  anularPermiso
};