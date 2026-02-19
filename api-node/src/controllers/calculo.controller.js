const calculosService = require('../services/calculos.service');

// Endpoint para calcular valor del permiso
const calcular = (req, res) => {
  try {
    const { tipo, año, comuna, avaluo } = req.body;  // año = año del permiso
    
    // Validaciones básicas
    if (!tipo || !año || !comuna) {
      return res.status(400).json({ 
        error: 'Faltan datos requeridos: tipo, año y comuna son obligatorios' 
      });
    }
    
    // Validar año
    const añoActual = new Date().getFullYear();
    if (año < 1990 || año > añoActual + 1) {
      return res.status(400).json({ error: 'Año no válido' });
    }
    
    // Realizar cálculo
    const resultado = calculosService.calcularPermiso(tipo, año, comuna, avaluo);
    
    res.json(resultado);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
};

// Endpoint para obtener tasas por comuna
const getTasas = (req, res) => {
  const tasas = {
    'Santiago': '2.5%',
    'Providencia': '2.7%',
    'Las Condes': '2.6%',
    'Ñuñoa': '2.4%',
    'Maipú': '2.3%',
    'La Florida': '2.2%',
    'Puente Alto': '2.1%'
  };
  
  res.json(tasas);
};

// Endpoint para obtener avalúos de referencia
const getAvaluosReferencia = (req, res) => {
  const { tipo, año } = req.query;
  
  if (tipo && año) {
    const avaluo = calculosService.obtenerAvaluoFiscal(tipo, parseInt(año));
    return res.json({ tipo, año, avaluo_referencia: avaluo });
  }
  
  // Si no hay parámetros, devolver tabla completa
  const avaluos = {
    automovil: {
      2020: 8500000,
      2021: 9200000,
      2022: 10000000,
      2023: 11000000,
      2024: 12000000,
      2025: 13000000,
      2026: 14000000
    },
    camioneta: {
      2020: 12000000,
      2021: 13000000,
      2022: 14500000,
      2023: 16000000,
      2024: 17500000,
      2025: 19000000,
      2026: 21000000
    },
    moto: {
      2020: 2000000,
      2021: 2200000,
      2022: 2500000,
      2023: 2800000,
      2024: 3000000,
      2025: 3300000,
      2026: 3600000
    }
  };
  
  res.json(avaluos);
};

module.exports = {
  calcular,
  getTasas,
  getAvaluosReferencia
};