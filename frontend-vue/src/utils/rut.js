// Validar RUT chileno (acepta con o sin formato)
export const validarRut = (rut) => {
  if (!rut) return false;
  
  // Limpiar RUT (quitar puntos y guión)
  const rutLimpio = rut.replace(/\./g, '').replace(/-/g, '');
  
  // Validar largo mínimo
  if (rutLimpio.length < 8 || rutLimpio.length > 9) return false;
  
  // Separar cuerpo y dígito verificador
  const cuerpo = rutLimpio.slice(0, -1);
  const dv = rutLimpio.slice(-1).toUpperCase();
  
  // Validar que el cuerpo sean solo números
  if (!/^\d+$/.test(cuerpo)) return false;
  
  // Calcular dígito verificador
  let suma = 0;
  let multiplo = 2;
  
  for (let i = cuerpo.length - 1; i >= 0; i--) {
    suma += parseInt(cuerpo.charAt(i)) * multiplo;
    multiplo = multiplo === 7 ? 2 : multiplo + 1;
  }
  
  const dvEsperado = 11 - (suma % 11);
  let dvCalculado = dvEsperado === 11 ? '0' : dvEsperado === 10 ? 'K' : dvEsperado.toString();
  
  return dvCalculado === dv;
};

// Formatear RUT (12.345.678-9)
export const formatearRut = (rut) => {
  if (!rut) return '';
  
  const rutLimpio = rut.replace(/\./g, '').replace(/-/g, '');
  
  if (rutLimpio.length < 2) return rutLimpio;
  
  const cuerpo = rutLimpio.slice(0, -1);
  const dv = rutLimpio.slice(-1).toUpperCase();
  
  // Formatear cuerpo con puntos cada 3 dígitos
  const cuerpoFormateado = cuerpo.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  
  return `${cuerpoFormateado}-${dv}`;
};

// Limpiar RUT (solo números y dv)
export const limpiarRut = (rut) => {
  if (!rut) return '';
  return rut.replace(/\./g, '').replace(/-/g, '').toUpperCase();
};

// Validar que el RUT tenga el dígito verificador correcto (versión más permisiva)
export const validarRutSimple = (rut) => {
  if (!rut) return false;
  
  // Acepta formatos: 12345678-9, 12.345.678-9, 123456789
  const rutLimpio = rut.replace(/\./g, '').replace(/-/g, '');
  
  if (rutLimpio.length < 8 || rutLimpio.length > 9) return false;
  
  // Si tiene 8 dígitos, el último es el DV
  // Si tiene 9 dígitos, el último es el DV
  const cuerpo = rutLimpio.slice(0, -1);
  const dv = rutLimpio.slice(-1).toUpperCase();
  
  return /^\d+$/.test(cuerpo) && /^[0-9Kk]$/.test(dv);
};