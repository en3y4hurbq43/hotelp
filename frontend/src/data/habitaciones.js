/* Catálogo público de habitaciones del Hotel Las Palmas.
   El campo `numero` enlaza con la habitación real de la base de datos,
   para que el calendario consulte su disponibilidad (endpoint /sitio).
   Fotos: Pexels/Unsplash (uso libre). Se cargan desde internet. */

export const habitaciones = [
  {
    numero: '101', slug: 'sencilla-jardin', tipo: 'Sencilla', nombre: 'Sencilla Jardín',
    precio: 850, mts: 18, personas: 1, camas: '1 matrimonial',
    resumen: 'Ideal para viaje de negocios o estancias breves, con vista al jardín de palmas.',
    descripcion: 'Un espacio acogedor y luminoso, pensado para quien viaja solo y busca descansar bien. Cama matrimonial, escritorio de trabajo y una ventana que da al jardín interior de palmas. Ambiente 100% libre de humo.',
    foto: 'https://images.pexels.com/photos/271624/pexels-photo-271624.jpeg?auto=compress&cs=tinysrgb&w=1200',
    galeria: [
      'https://images.pexels.com/photos/271624/pexels-photo-271624.jpeg?auto=compress&cs=tinysrgb&w=800',
      'https://images.pexels.com/photos/271643/pexels-photo-271643.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    amenidades: ['WiFi de cortesía', 'Pantalla con cable', 'Aire acondicionado', 'Baño con regadera', 'Caja de seguridad', 'Cafetera']
  },
  {
    numero: '102', slug: 'sencilla-ejecutiva', tipo: 'Sencilla', nombre: 'Sencilla Ejecutiva',
    precio: 900, mts: 20, personas: 1, camas: '1 matrimonial',
    resumen: 'Con escritorio amplio y silla ergonómica para trabajar cómodo.',
    descripcion: 'Pensada para el viajero de negocios: escritorio amplio, silla ergonómica, buena iluminación y conexión rápida a internet. A pasos del centro histórico.',
    foto: 'https://images.pexels.com/photos/164595/pexels-photo-164595.jpeg?auto=compress&cs=tinysrgb&w=1200',
    galeria: [
      'https://images.pexels.com/photos/164595/pexels-photo-164595.jpeg?auto=compress&cs=tinysrgb&w=800',
      'https://images.pexels.com/photos/271816/pexels-photo-271816.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    amenidades: ['WiFi de alta velocidad', 'Escritorio ejecutivo', 'Pantalla con cable', 'Aire acondicionado', 'Cafetera', 'Amenidades de baño']
  },
  {
    numero: '103', slug: 'doble-familiar', tipo: 'Doble', nombre: 'Doble Familiar',
    precio: 1250, mts: 26, personas: 4, camas: '2 matrimoniales',
    resumen: 'Dos camas matrimoniales, perfecta para familia o para compartir con amigos.',
    descripcion: 'Comodidad para compartir: dos camas matrimoniales, espacio de sobra y detalles clásicos que te harán sentir como en casa. Ideal para una escapada en familia.',
    foto: 'https://images.pexels.com/photos/1743229/pexels-photo-1743229.jpeg?auto=compress&cs=tinysrgb&w=1200',
    galeria: [
      'https://images.pexels.com/photos/1743229/pexels-photo-1743229.jpeg?auto=compress&cs=tinysrgb&w=800',
      'https://images.pexels.com/photos/6585757/pexels-photo-6585757.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    amenidades: ['WiFi de cortesía', 'Pantalla con cable', 'Aire acondicionado', 'Baño con regadera', 'Caja de seguridad', 'Cafetera']
  },
  {
    numero: '104', slug: 'doble-superior', tipo: 'Doble', nombre: 'Doble Superior',
    precio: 1350, mts: 28, personas: 4, camas: '2 matrimoniales',
    resumen: 'Versión más amplia de la doble, con sala de estar y vista a la calle Madero.',
    descripcion: 'Una doble con más espacio: pequeña sala de estar, dos camas matrimoniales y vista a la tradicional calle Madero. Perfecta para estancias más largas en familia.',
    foto: 'https://images.pexels.com/photos/261102/pexels-photo-261102.jpeg?auto=compress&cs=tinysrgb&w=1200',
    galeria: [
      'https://images.pexels.com/photos/261102/pexels-photo-261102.jpeg?auto=compress&cs=tinysrgb&w=800',
      'https://images.pexels.com/photos/271897/pexels-photo-271897.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    amenidades: ['WiFi de cortesía', 'Sala de estar', 'Pantalla con cable', 'Aire acondicionado', 'Baño con regadera', 'Cafetera']
  },
  {
    numero: '201', slug: 'doble-vista', tipo: 'Doble', nombre: 'Doble Vista Plaza',
    precio: 1400, mts: 28, personas: 3, camas: '1 King + 1 individual',
    resumen: 'Con vista a la plaza y una combinación de cama King e individual.',
    descripcion: 'Habitación luminosa con vista a la plaza principal. Combina una cama King con una individual, ideal para parejas que viajan con un niño o un acompañante.',
    foto: 'https://images.pexels.com/photos/237371/pexels-photo-237371.jpeg?auto=compress&cs=tinysrgb&w=1200',
    galeria: [
      'https://images.pexels.com/photos/237371/pexels-photo-237371.jpeg?auto=compress&cs=tinysrgb&w=800',
      'https://images.pexels.com/photos/271639/pexels-photo-271639.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    amenidades: ['WiFi de cortesía', 'Vista a la plaza', 'Pantalla con cable', 'Aire acondicionado', 'Baño con regadera', 'Caja de seguridad']
  },
  {
    numero: '203', slug: 'junior-suite', tipo: 'Suite', nombre: 'Junior Suite',
    precio: 2400, mts: 40, personas: 3, camas: '1 King Size',
    resumen: 'Amplia y elegante, con cama King, tina y sala integrada.',
    descripcion: 'Nuestra Junior Suite ofrece una cama King Size, baño con tina y una sala integrada con sillones. Su atmósfera clásica invita al descanso tras un día de trabajo o paseo.',
    foto: 'https://images.pexels.com/photos/262048/pexels-photo-262048.jpeg?auto=compress&cs=tinysrgb&w=1200',
    galeria: [
      'https://images.pexels.com/photos/262048/pexels-photo-262048.jpeg?auto=compress&cs=tinysrgb&w=800',
      'https://images.pexels.com/photos/1454806/pexels-photo-1454806.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    amenidades: ['WiFi de cortesía', 'Baño con tina', 'Sala integrada', 'Pantalla con cable', 'Aire acondicionado', 'Cafetera', 'Caja de seguridad']
  },
  {
    numero: '204', slug: 'suite-terraza', tipo: 'Suite', nombre: 'Suite Terraza',
    precio: 2600, mts: 44, personas: 3, camas: '1 King Size',
    resumen: 'Suite con terraza privada y vista al jardín de palmas.',
    descripcion: 'Una suite con terraza privada donde tomar el café por la mañana con vista al jardín de palmas. Cama King, baño con tina y una sala cómoda para relajarte.',
    foto: 'https://images.pexels.com/photos/1579253/pexels-photo-1579253.jpeg?auto=compress&cs=tinysrgb&w=1200',
    galeria: [
      'https://images.pexels.com/photos/1579253/pexels-photo-1579253.jpeg?auto=compress&cs=tinysrgb&w=800',
      'https://images.pexels.com/photos/6438752/pexels-photo-6438752.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    amenidades: ['WiFi de cortesía', 'Terraza privada', 'Baño con tina', 'Sala de estar', 'Aire acondicionado', 'Cafetera', 'Amenidades premium']
  },
  {
    numero: '301', slug: 'master-suite', tipo: 'Suite', nombre: 'Suite Palma Real',
    precio: 2900, mts: 55, personas: 3, camas: '1 King Size',
    resumen: 'La joya del hotel: sala independiente, terraza y las mejores vistas.',
    descripcion: 'La habitación más exclusiva del Hotel Las Palmas. Sala independiente, terraza privada con las mejores vistas del centro y una atmósfera que equilibra lo clásico con el confort moderno. Una experiencia superior.',
    foto: 'https://images.pexels.com/photos/271639/pexels-photo-271639.jpeg?auto=compress&cs=tinysrgb&w=1200',
    galeria: [
      'https://images.pexels.com/photos/271639/pexels-photo-271639.jpeg?auto=compress&cs=tinysrgb&w=800',
      'https://images.pexels.com/photos/210265/pexels-photo-210265.jpeg?auto=compress&cs=tinysrgb&w=800',
      'https://images.pexels.com/photos/1743231/pexels-photo-1743231.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    amenidades: ['WiFi de cortesía', 'Sala independiente', 'Terraza privada', 'Baño con tina', 'Pantalla con cable', 'Aire acondicionado', 'Caja de seguridad', 'Amenidades premium']
  },
  {
    numero: '302', slug: 'sencilla-economica', tipo: 'Sencilla', nombre: 'Sencilla Económica',
    precio: 800, mts: 16, personas: 1, camas: '1 matrimonial',
    resumen: 'La opción más accesible, cómoda y funcional para una noche.',
    descripcion: 'Nuestra tarifa más accesible sin sacrificar comodidad: cama matrimonial, WiFi de cortesía y todo lo esencial para una buena noche de descanso en pleno centro.',
    foto: 'https://images.pexels.com/photos/271672/pexels-photo-271672.jpeg?auto=compress&cs=tinysrgb&w=1200',
    galeria: [
      'https://images.pexels.com/photos/271672/pexels-photo-271672.jpeg?auto=compress&cs=tinysrgb&w=800',
      'https://images.pexels.com/photos/1329711/pexels-photo-1329711.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    amenidades: ['WiFi de cortesía', 'Pantalla con cable', 'Aire acondicionado', 'Baño con regadera', 'Cafetera']
  }
]

export const pesos = (n) => n.toLocaleString('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 })

export function buscarPorSlug(slug) {
  return habitaciones.find(h => h.slug === slug)
}
