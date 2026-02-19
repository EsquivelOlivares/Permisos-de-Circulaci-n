const jwt = require('jsonwebtoken');

const verificarToken = (req, res, next) => {
  try {
    // Obtener token del header
    const authHeader = req.headers['authorization'];
    const token = authHeader && authHeader.split(' ')[1]; // Bearer TOKEN

    if (!token) {
      return res.status(401).json({ error: 'Acceso denegado. Token no proporcionado' });
    }

    // Verificar token
    const decoded = jwt.verify(token, process.env.JWT_SECRET);
    
    // Guardar datos del usuario en la request
    req.userId = decoded.id;
    req.userRut = decoded.rut;
    req.userRole = decoded.role;
    
    next();
  } catch (error) {
    if (error.name === 'TokenExpiredError') {
      return res.status(401).json({ error: 'Token expirado' });
    }
    if (error.name === 'JsonWebTokenError') {
      return res.status(401).json({ error: 'Token inválido' });
    }
    return res.status(500).json({ error: error.message });
  }
};

// Middleware para verificar si es admin
const esAdmin = (req, res, next) => {
  if (req.userRole !== 'admin') {
    return res.status(403).json({ error: 'Acceso denegado. Se requiere rol de administrador' });
  }
  next();
};

// Middleware para verificar si es funcionario o admin
const esFuncionario = (req, res, next) => {
  if (req.userRole !== 'funcionario' && req.userRole !== 'admin') {
    return res.status(403).json({ error: 'Acceso denegado. Se requiere rol de funcionario' });
  }
  next();
};

module.exports = {
  verificarToken,
  esAdmin,
  esFuncionario
};