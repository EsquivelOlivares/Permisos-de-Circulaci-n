// Simulación de tasas municipales por comuna
const TASAS_MUNICIPALES = {
  'Santiago': 0.025,      // 2.5% del avalúo
  'Providencia': 0.027,   // 2.7%
  'Las Condes': 0.026,    // 2.6%
  'Ñuñoa': 0.024,         // 2.4%
  'Maipú': 0.023,         // 2.3%
  'La Florida': 0.022,    // 2.2%
  'Puente Alto': 0.021,   // 2.1%
  'default': 0.025        // 2.5% por defecto
};

// Simulación de SII (valores de ejemplo)
const SII_AVALUOS = {
  // Por tipo de vehículo y año (simplificado)
  'automovil': {
    2020: 8500000,
    2021: 9200000,
    2022: 10000000,
    2023: 11000000,
    2024: 12000000,
    2025: 13000000,
    2026: 14000000
  },
  'camioneta': {
    2020: 12000000,
    2021: 13000000,
    2022: 14500000,
    2023: 16000000,
    2024: 17500000,
    2025: 19000000,
    2026: 21000000
  },
  'moto': {
    2020: 2000000,
    2021: 2200000,
    2022: 2500000,
    2023: 2800000,
    2024: 3000000,
    2025: 3300000,
    2026: 3600000
  }
};

// Calcular avalúo fiscal (simulado)
const obtenerAvaluoFiscal = (tipo, año) => {
  // Si existe en nuestra tabla, lo devolvemos
  if (SII_AVALUOS[tipo] && SII_AVALUOS[tipo][año]) {
    return SII_AVALUOS[tipo][año];
  }
  
  // Si no, calculamos uno aproximado
  const base = tipo === 'automovil' ? 8000000 :
               tipo === 'camioneta' ? 11000000 :
               tipo === 'moto' ? 1800000 : 5000000;
  
  const añosTranscurridos = 2026 - año;
  const depreciacion = Math.max(0.3, 1 - (añosTranscurridos * 0.05));
  
  return Math.round(base * depreciacion / 1000) * 1000;
};

// Calcular valor del permiso
const calcularPermiso = (tipo, añoPermiso, comuna, avaluoCustom = null) => {
  // Si viene avaluoCustom (del vehículo), NO lo usamos para el cálculo del permiso
  // Solo lo mostramos como referencia, pero el permiso se calcula con el avalúo del año correspondiente
  
  // Obtener avalúo fiscal SEGÚN EL AÑO DEL PERMISO
  const avaluoParaCalculo = obtenerAvaluoFiscal(tipo, añoPermiso);
  
  // Obtener tasa municipal
  const tasa = TASAS_MUNICIPALES[comuna] || TASAS_MUNICIPALES['default'];
  
  // Cálculo del permiso usando el avalúo del año correspondiente
  let valorPermiso = avaluoParaCalculo * tasa;
  
  // Redondear a múltiplo de 100
  valorPermiso = Math.ceil(valorPermiso / 100) * 100;
  
  // Cálculo de la parte que va al SII
  const parteSII = Math.round(valorPermiso * 0.65);
  
  // Parte municipal
  const parteMunicipal = valorPermiso - parteSII;
  
  return {
    avaluo_fiscal_referencia: avaluoCustom || avaluoParaCalculo, // El avalúo del vehículo (si existe)
    avaluo_fiscal_calculo: avaluoParaCalculo, // El avalúo usado para el cálculo
    valor_permiso: valorPermiso,
    detalle: {
      parte_sii: parteSII,
      parte_municipal: parteMunicipal,
      tasa_aplicada: (tasa * 100).toFixed(1) + '%'
    },
    fecha_calculo: new Date().toISOString()
  };
};

// Calcular fecha de vencimiento (31 marzo del año siguiente)
const calcularVencimiento = (año) => {
  return `${año + 1}-03-31`;
};

module.exports = {
  calcularPermiso,
  obtenerAvaluoFiscal,
  calcularVencimiento
};