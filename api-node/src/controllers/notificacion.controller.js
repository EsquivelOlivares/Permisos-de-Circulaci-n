const Notificacion = require('../models/notificacion.model');
const Usuario = require('../models/usuario.model');

// Obtener notificaciones de un usuario
const getNotificaciones = async (req, res) => {
  try {
    const notificaciones = await Notificacion.findAll({
      where: { usuario_id: req.userId },
      order: [['createdAt', 'DESC']],
      limit: 50
    });
    
    const noLeidas = await Notificacion.count({
      where: { 
        usuario_id: req.userId,
        leida: false
      }
    });
    
    res.json({
      notificaciones,
      no_leidas: noLeidas
    });
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Marcar como leída
const marcarLeida = async (req, res) => {
  try {
    const notificacion = await Notificacion.findOne({
      where: { 
        id: req.params.id,
        usuario_id: req.userId
      }
    });
    
    if (!notificacion) {
      return res.status(404).json({ error: 'Notificación no encontrada' });
    }
    
    await notificacion.update({ leida: true });
    
    res.json({ message: 'Notificación marcada como leída' });
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Marcar todas como leídas
const marcarTodasLeidas = async (req, res) => {
  try {
    await Notificacion.update(
      { leida: true },
      { 
        where: { 
          usuario_id: req.userId,
          leida: false
        }
      }
    );
    
    res.json({ message: 'Todas las notificaciones marcadas como leídas' });
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

module.exports = {
  getNotificaciones,
  marcarLeida,
  marcarTodasLeidas
};