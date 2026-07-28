export const promociones = [
  {
    slug: 'escapada-fin-semana', titulo: 'Escapada de fin de semana', off: '-20%', ventana: 'Viernes a domingo',
    foto: 'https://images.pexels.com/photos/338504/pexels-photo-338504.jpeg?auto=compress&cs=tinysrgb&w=1200',
    resumen: 'Dos noches con desayuno para dos en La Palapa.',
    descripcion: 'Regálate una pausa sin salir de la ciudad. Incluye dos noches en habitación doble, desayuno para dos personas en el restaurante La Palapa y late check-out el domingo hasta las 2:00 pm.',
    incluye: ['2 noches en habitación doble', 'Desayuno para 2 en La Palapa', 'Late check-out dominical (2:00 pm)', 'WiFi de cortesía'],
    condiciones: ['Reservar con al menos 3 días de anticipación.', 'Sujeto a disponibilidad.', 'No acumulable con otras promociones.', 'Aplica solo viernes, sábado y domingo.']
  },
  {
    slug: 'quedate-3-paga-2', titulo: 'Quédate 3, paga 2', off: '3x2', ventana: 'Domingo a jueves',
    foto: 'https://images.pexels.com/photos/271643/pexels-photo-271643.jpeg?auto=compress&cs=tinysrgb&w=1200',
    resumen: 'La tercera noche corre por nuestra cuenta.',
    descripcion: 'En estancias de tres noches o más entre semana, la tercera noche es cortesía del hotel, en cualquier tipo de habitación. Ideal para estancias largas de trabajo o para conocer la ciudad con calma.',
    incluye: ['3ª noche gratis', 'Aplica a cualquier habitación', 'WiFi de cortesía', 'Estacionamiento sin costo'],
    condiciones: ['Aplica de domingo a jueves.', 'La noche gratis es la de menor tarifa.', 'No acumulable con otras promociones.', 'Sujeto a disponibilidad.']
  },
  {
    slug: 'tarifa-ejecutiva', titulo: 'Tarifa ejecutiva', off: '-15%', ventana: 'Lunes a jueves',
    foto: 'https://images.pexels.com/photos/164595/pexels-photo-164595.jpeg?auto=compress&cs=tinysrgb&w=1200',
    resumen: 'Descuento entre semana y late check-out para viajes de negocios.',
    descripcion: 'Pensada para el viajero de negocios: 15% de descuento de lunes a jueves, late check-out a las 2:00 pm y café ilimitado en el restaurante durante tu estancia.',
    incluye: ['15% de descuento entre semana', 'Late check-out (2:00 pm)', 'Café ilimitado en La Palapa', 'Escritorio ejecutivo'],
    condiciones: ['Presentar identificación de empresa al registrarte.', 'Aplica de lunes a jueves.', 'Sujeto a disponibilidad.']
  },
  {
    slug: 'luna-de-miel', titulo: 'Luna de miel', off: 'REGALO', ventana: 'Todo el año',
    foto: 'https://images.pexels.com/photos/1579253/pexels-photo-1579253.jpeg?auto=compress&cs=tinysrgb&w=1200',
    resumen: 'Suite con terraza, botella de vino y decoración especial.',
    descripcion: 'Celebra tu momento especial en nuestra Suite Terraza: decoración romántica a la llegada, botella de vino de cortesía y desayuno servido en la habitación la primera mañana.',
    incluye: ['2 noches en Suite Terraza', 'Decoración romántica', 'Botella de vino de cortesía', 'Desayuno en la habitación'],
    condiciones: ['Reservar con 5 días de anticipación.', 'Sujeto a disponibilidad de la suite.', 'No acumulable con otras promociones.']
  }
]

export function promoPorSlug(slug) {
  return promociones.find(p => p.slug === slug)
}
