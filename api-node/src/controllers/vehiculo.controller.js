const Vehiculo = require('../models/vehiculo.model');
const Usuario = require('../models/usuario.model');

// Obtener todos los vehículos
const getVehiculos = async (req, res) => {
  try {
    const vehiculos = await Vehiculo.findAll({
      include: [{
        model: Usuario,
        attributes: ['id', 'rut', 'nombre', 'apellido']
      }]
    });
    res.json(vehiculos);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Obtener vehículos de un usuario específico (con permisos)
const getVehiculosByUsuario = async (req, res) => {
  try {
    const usuarioId = req.params.usuarioId;
    
    // Verificar permisos
    if (req.userRole === 'ciudadano' && usuarioId != req.userId) {
      return res.status(403).json({ error: 'Solo puedes ver tus propios vehículos' });
    }
    
    const vehiculos = await Vehiculo.findAll({
      where: { usuario_id: usuarioId }
    });
    res.json(vehiculos);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Obtener un vehículo por patente
const getVehiculoByPatente = async (req, res) => {
  try {
    const vehiculo = await Vehiculo.findOne({
      where: { patente: req.params.patente.toUpperCase() },
      include: [{
        model: Usuario,
        attributes: ['id', 'rut', 'nombre', 'apellido']
      }]
    });
    
    if (!vehiculo) {
      return res.status(404).json({ error: 'Vehículo no encontrado' });
    }
    
    res.json(vehiculo);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Crear un vehículo
const createVehiculo = async (req, res) => {
  try {
    const {
      patente, marca, modelo, año, tipo, color,
      numero_motor, numero_chasis, avaluo_fiscal, usuario_id
    } = req.body;

    // Verificar que un ciudadano solo cree vehículos para sí mismo
    if (req.userRole === 'ciudadano' && usuario_id != req.userId) {
      return res.status(403).json({ error: 'Solo puedes crear vehículos para ti mismo' });
    }

    // Verificar que el usuario existe
    const usuario = await Usuario.findByPk(usuario_id);
    if (!usuario) {
      return res.status(404).json({ error: 'Usuario no encontrado' });
    }

    // Verificar permisos según rol del usuario destino
    if (req.userRole === 'funcionario' && usuario.role === 'admin') {
      return res.status(403).json({ error: 'No puedes crear vehículos para administradores' });
    }

    const vehiculo = await Vehiculo.create({
      patente: patente.toUpperCase(),
      marca,
      modelo,
      año,
      tipo,
      color,
      numero_motor,
      numero_chasis,
      avaluo_fiscal,
      usuario_id
    });
    
    res.status(201).json(vehiculo);
  } catch (error) {
    res.status(400).json({ error: error.message });
  }
};

// Actualizar vehículo
const updateVehiculo = async (req, res) => {
  try {
    const vehiculo = await Vehiculo.findByPk(req.params.id);
    
    if (!vehiculo) {
      return res.status(404).json({ error: 'Vehículo no encontrado' });
    }
    
    await vehiculo.update(req.body);
    res.json(vehiculo);
  } catch (error) {
    res.status(400).json({ error: error.message });
  }
};

// Eliminar vehículo
const deleteVehiculo = async (req, res) => {
  try {
    const vehiculo = await Vehiculo.findByPk(req.params.id);
    
    if (!vehiculo) {
      return res.status(404).json({ error: 'Vehículo no encontrado' });
    }
    
    await vehiculo.destroy();
    res.json({ message: 'Vehículo eliminado correctamente' });
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

module.exports = {
  getVehiculos,
  getVehiculosByUsuario,
  getVehiculoByPatente,
  createVehiculo,
  updateVehiculo,
  deleteVehiculo
};