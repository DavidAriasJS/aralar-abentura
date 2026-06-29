export type Lang = 'es' | 'eu' | 'en'
export type ActivityId = 'beigorri' | 'plazaola' | 'larraun'

export const ACTIVITY_ORDER: ActivityId[] = ['beigorri', 'plazaola', 'larraun']

export const ACTIVITY_META = {
  beigorri: {
    accent: '#2c6c4a',
    hero: '/img/beigorri-02.jpg',
    gallery: ['/img/beigorri-01.jpg', '/img/beigorri-03.jpg', '/img/beigorri-04.jpg', '/img/beigorri-02.jpg'],
  },
  plazaola: {
    accent: '#cf762b',
    hero: '/img/plazaola-02.jpg',
    gallery: ['/img/plazaola-01.jpg', '/img/plazaola-04.jpg', '/img/plazaola-05.jpg', '/img/plazaola-03.jpg'],
  },
  larraun: {
    accent: '#1d5470',
    hero: '/img/plazaola-03.jpg',
    gallery: [] as string[],
  },
} as const

export const WA_MESSAGES: Record<ActivityId, Record<Lang, string>> = {
  beigorri: {
    es: 'Hola, me interesa el parque de aventura Beigorri. ¿Me dais más información?',
    eu: 'Kaixo, Beigorri abentura parkea interesatzen zait. Informazio gehiago emango didazue?',
    en: 'Hi, I am interested in the Beigorri adventure park. Could you send me more info?',
  },
  plazaola: {
    es: 'Hola, me interesa el alquiler de bicis de Plazaola Biziz Bizi. ¿Me dais más información?',
    eu: 'Kaixo, Plazaola Biziz Biziren bizikleta-alokairua interesatzen zait. Informazio gehiago emango didazue?',
    en: 'Hi, I am interested in the Plazaola Biziz Bizi bike rental. Could you send me more info?',
  },
  larraun: {
    es: 'Hola, me interesa la actividad de kayak en el río Larraun. ¿Me dais más información?',
    eu: 'Kaixo, Larraun ibaiko kayak jarduera interesatzen zait. Informazio gehiago emango didazue?',
    en: 'Hi, I am interested in the Larraun river kayaking activity. Could you send me more info?',
  },
}

export const UI_STRINGS: Record<Lang, {
  navHome: string; navActivities: string; navAbout: string; navContact: string
  book: string; ctaWhatsapp: string; ctaCall: string
  galleryLabel: string; nextLabel: string
  contactKicker: string; contactTitle: string; contactBody: string
  season: string; seasonDetail: string
  contactTitleShort: string; footerTagline: string; legalNote: string
}> = {
  es: {
    navHome: 'Inicio', navActivities: 'Aventuras', navAbout: 'Quiénes somos', navContact: 'Contacto',
    book: 'Reservar', ctaWhatsapp: 'Reserva por WhatsApp', ctaCall: 'Llamar',
    galleryLabel: 'Galería', nextLabel: 'Siguiente aventura',
    contactKicker: 'Reservas', contactTitle: '¿Listos para la aventura?',
    contactBody: 'Escríbenos o llámanos y te ayudamos a organizar tu día en Aralar. Reservas para grupos de 10 personas o más cualquier día del año.',
    season: 'Temporada 2026', seasonDetail: 'Del 28 de marzo al 1 de noviembre · Mañanas y tardes',
    contactTitleShort: 'Contacto', footerTagline: 'Turismo activo en la Sierra de Aralar, Navarra.',
    legalNote: 'Aralar Abentura es una marca de ED+ Zerbitzuak · Aldatz – Larraun, Nafarroa.',
  },
  eu: {
    navHome: 'Hasiera', navActivities: 'Abenturak', navAbout: 'Nor gara', navContact: 'Kontaktua',
    book: 'Erreserbatu', ctaWhatsapp: 'Erreserbatu WhatsApp bidez', ctaCall: 'Deitu',
    galleryLabel: 'Galeria', nextLabel: 'Hurrengo abentura',
    contactKicker: 'Erreserbak', contactTitle: 'Prest abenturarako?',
    contactBody: 'Idatzi edo deitu eta Aralarreko zure eguna antolatzen lagunduko dizugu. 10 lagun edo gehiagoko taldeentzako erreserbak urteko edozein egunetan.',
    season: '2026ko denboraldia', seasonDetail: 'Martxoaren 28tik azaroaren 1era · Goizez eta arratsaldez',
    contactTitleShort: 'Kontaktua', footerTagline: 'Turismo aktiboa Aralarren, Nafarroan.',
    legalNote: 'Aralar Abentura ED+ Zerbitzuaken marka da · Aldatz – Larraun, Nafarroa.',
  },
  en: {
    navHome: 'Home', navActivities: 'Adventures', navAbout: 'About us', navContact: 'Contact',
    book: 'Book', ctaWhatsapp: 'Book on WhatsApp', ctaCall: 'Call',
    galleryLabel: 'Gallery', nextLabel: 'Next adventure',
    contactKicker: 'Bookings', contactTitle: 'Ready for the adventure?',
    contactBody: 'Message or call us and we will help you plan your day in Aralar. Bookings for groups of 10 or more any day of the year.',
    season: '2026 season', seasonDetail: 'From 28 March to 1 November · Mornings and afternoons',
    contactTitleShort: 'Contact', footerTagline: 'Active tourism in the Aralar mountains, Navarre.',
    legalNote: 'Aralar Abentura is a brand of ED+ Zerbitzuak · Aldatz – Larraun, Navarre.',
  },
}

export const HOME_CONTENT: Record<Lang, {
  nav: { home: string; about: string; activities: string; contact: string }
  hero: { kicker: string; titlePre: string; titleHighlight: string; titlePost: string; subtitle: string; ctaPrimary: string; ctaSecondary: string; waMessage: string }
  intro: { kicker: string; title: string; body: string; points: { title: string; text: string }[] }
  activities: {
    kicker: string; title: string; intro: string; fromLabel: string
    items: { kicker: string; name: string; tagline: string; desc: string; facts: { label: string; value: string }[]; priceFrom: string; priceUnit: string; cta: string; waMessage: string }[]
  }
  audience: { kicker: string; title: string; items: string[] }
  contact: { kicker: string; title: string; body: string; ctaWhatsapp: string; ctaCall: string; season: string; seasonDetail: string; waMessage: string }
  footer: { tagline: string; contactTitle: string; legalNote: string; rights: string }
}> = {
  es: {
    nav: { home: 'Inicio', about: 'Quiénes somos', activities: 'Aventuras', contact: 'Contacto' },
    hero: {
      kicker: 'Sierra de Aralar · Navarra',
      titlePre: 'La aventura en el corazón de ',
      titleHighlight: 'Aralar',
      titlePost: '',
      subtitle: 'Tres formas de vivir la montaña: por las copas de los árboles, sobre dos ruedas y a ras del agua.',
      ctaPrimary: 'Reserva por WhatsApp',
      ctaSecondary: 'Descubre las aventuras',
      waMessage: 'Hola, me gustaría reservar una actividad de Aralar Abentura.',
    },
    intro: {
      kicker: 'Quiénes somos',
      title: 'Naturaleza viva, a medio camino entre Pamplona y San Sebastián',
      body: 'En Lekunberri, en pleno valle de Larraun, te esperan tres aventuras para todas las edades entre hayedos, ríos y los túneles del viejo tren del Plazaola.',
      points: [
        { title: 'Para toda la familia', text: 'Actividades pensadas para peques, grupos, escolares y empresas.' },
        { title: 'Equipo y seguros incluidos', text: 'Material homologado y personal especializado en cada actividad.' },
        { title: 'En plena naturaleza', text: 'Hayedos, río Larraun y la histórica Vía Verde del Plazaola.' },
      ],
    },
    activities: {
      kicker: 'Tres aventuras',
      title: 'Elige cómo quieres vivir Aralar',
      intro: 'Ven a por una o encadénalas en un mismo día.',
      fromLabel: 'Desde',
      items: [
        {
          kicker: 'Parque de aventura', name: 'Beigorri Abentura Parkea',
          tagline: 'Tirolinas y juegos entre robles centenarios',
          desc: 'El primer parque de aventura de la península, en el robledal de Aritzalde. 4 circuitos a distintas alturas con tirolinas y juegos que llevan nombres de la mitología vasca: Galtzagorri, Jentila, Sorgina y Ortzi.',
          facts: [{ label: 'Duración', value: '2 h' }, { label: 'Circuitos', value: '4 recorridos' }, { label: 'Edad', value: 'Desde peques' }],
          priceFrom: '22 €', priceUnit: '/ persona', cta: 'Más información',
          waMessage: 'Hola, me interesa el parque de aventura Beigorri. ¿Me dais más información?',
        },
        {
          kicker: 'Alquiler de bicis · Vía Verde', name: 'Plazaola Biziz Bizi',
          tagline: 'La primera vía verde de España, sobre dos ruedas',
          desc: 'Recorre la Vía Verde del Plazaola en bici de montaña o eléctrica: 78 km de túneles, puentes y bosque por el trazado del antiguo «tren txiki» que unía Pamplona y San Sebastián.',
          facts: [{ label: 'Bicis', value: 'MTB y E-MTB' }, { label: 'Vía Verde', value: '78 km · Iruñea–Andoain' }, { label: 'Incluye', value: 'Seguro y asistencia' }],
          priceFrom: '23 €', priceUnit: '/ medio día', cta: 'Más información',
          waMessage: 'Hola, me interesa el alquiler de bicis de Plazaola Biziz Bizi. ¿Me dais más información?',
        },
        {
          kicker: 'Kayak en el río', name: 'Larraun Kayak',
          tagline: 'Un descenso tranquilo hasta la cascada de Ixkier',
          desc: 'Navega por las aguas tranquilas del río Larraun, desde la presa de Alli hasta el azud de Mugiro. Al terminar, un corto paseo te lleva a la espectacular cascada de Ixkier.',
          facts: [{ label: 'Duración', value: '3 h' }, { label: 'Recorrido', value: 'Alli → Mugiro' }, { label: 'Apto', value: 'Todas las edades*' }],
          priceFrom: '20 €', priceUnit: '/ persona', cta: 'Más información',
          waMessage: 'Hola, me interesa la actividad de kayak en el río Larraun. ¿Me dais más información?',
        },
      ],
    },
    audience: { kicker: 'Para quién', title: 'Una aventura para cada grupo', items: ['Familias', 'Grupos de amigos', 'Escolares', 'Empresas y despedidas'] },
    contact: {
      kicker: 'Reservas', title: '¿Listos para la aventura?',
      body: 'Escríbenos o llámanos y te ayudamos a organizar tu día en Aralar. Reservas para grupos de 10 personas o más cualquier día del año.',
      ctaWhatsapp: 'Escríbenos por WhatsApp', ctaCall: 'Llamar ahora',
      season: 'Temporada 2026', seasonDetail: 'Del 28 de marzo al 1 de noviembre · Mañanas y tardes',
      waMessage: 'Hola, me gustaría reservar una actividad de Aralar Abentura.',
    },
    footer: {
      tagline: 'Turismo activo en la Sierra de Aralar, Navarra.',
      contactTitle: 'Contacto',
      legalNote: 'Aralar Abentura es una marca de ED+ Zerbitzuak · Aldatz – Larraun, Nafarroa.',
      rights: 'Todos los derechos reservados.',
    },
  },
  eu: {
    nav: { home: 'Hasiera', about: 'Nor gara', activities: 'Abenturak', contact: 'Kontaktua' },
    hero: {
      kicker: 'Aralar · Nafarroa',
      titlePre: 'Abentura ',
      titleHighlight: 'Aralarren',
      titlePost: ' bihotzean',
      subtitle: 'Mendia bizitzeko hiru modu: zuhaitzen artean, bi gurpilen gainean eta uretan.',
      ctaPrimary: 'Erreserbatu WhatsApp bidez',
      ctaSecondary: 'Ezagutu abenturak',
      waMessage: 'Kaixo, Aralar Abenturako jarduera bat erreserbatu nahiko nuke.',
    },
    intro: {
      kicker: 'Nor gara',
      title: 'Natura bizia, Iruñea eta Donostia erdibidean',
      body: 'Lekunberrin, Larraungo bailaran, adin guztietarako hiru abentura dituzu zain: pagadien, ibaien eta Plazaolako tren zaharraren tunelen artean.',
      points: [
        { title: 'Familia osoarentzat', text: 'Txikientzat, taldeentzat, eskolentzat eta enpresentzat pentsatutako jarduerak.' },
        { title: 'Ekipoa eta aseguruak barne', text: 'Material homologatua eta langile espezializatuak jarduera bakoitzean.' },
        { title: 'Natura erdian', text: 'Pagadiak, Larraun ibaia eta Plazaolako Bide Berde historikoa.' },
      ],
    },
    activities: {
      kicker: 'Hiru abentura', title: 'Aukeratu nola bizi Aralar',
      intro: 'Etorri bat egitera edo lotu denak egun berean.', fromLabel: 'Hemendik',
      items: [
        {
          kicker: 'Abentura parkea', name: 'Beigorri Abentura Parkea',
          tagline: 'Tirolinak eta jolasak haritz handien artean',
          desc: 'Penintsulako lehen abentura parkea, Aritzaldeko hariztian. 4 ibilbide altuera desberdinetan, tirolinekin eta euskal mitologiako izenak dituzten jolasekin: Galtzagorri, Jentila, Sorgina eta Ortzi.',
          facts: [{ label: 'Iraupena', value: '2 ordu' }, { label: 'Ibilbideak', value: '4 ibilbide' }, { label: 'Adina', value: 'Txikietatik' }],
          priceFrom: '22 €', priceUnit: '/ pertsona', cta: 'Informazio gehiago',
          waMessage: 'Kaixo, Beigorri abentura parkea interesatzen zait. Informazio gehiago emango didazue?',
        },
        {
          kicker: 'Bizikleta-alokairua · Bide Berdea', name: 'Plazaola Biziz Bizi',
          tagline: 'Espainiako lehen bide berdea, bi gurpilen gainean',
          desc: 'Egin Plazaolako Bide Berdea mendiko edo bizikleta elektrikoan: 78 km tunel, zubi eta baso, Iruñea eta Donostia lotzen zituen «tren txikiaren» ibilbidean.',
          facts: [{ label: 'Bizikletak', value: 'MTB eta E-MTB' }, { label: 'Bide Berdea', value: '78 km · Iruñea–Andoain' }, { label: 'Barne', value: 'Asegurua' }],
          priceFrom: '23 €', priceUnit: '/ lanaldi-erdia', cta: 'Informazio gehiago',
          waMessage: 'Kaixo, Plazaola Biziz Biziren bizikleta-alokairua interesatzen zait. Informazio gehiago emango didazue?',
        },
        {
          kicker: 'Kayak ibaian', name: 'Larraun Kayak',
          tagline: 'Jaitsiera lasaia Ixkierko ur-jauziraino',
          desc: 'Nabigatu Larraun ibaiaren ur lasaietan, Alliko presatik Mugiroko zubiraino. Amaitzean, ibilaldi labur batek Ixkierko ur-jauzi ikusgarrira eramango zaitu.',
          facts: [{ label: 'Iraupena', value: '3 ordu' }, { label: 'Ibilbidea', value: 'Alli → Mugiro' }, { label: 'Egokia', value: 'Adin guztietarako*' }],
          priceFrom: '20 €', priceUnit: '/ pertsona', cta: 'Informazio gehiago',
          waMessage: 'Kaixo, Larraun ibaiko kayak jarduera interesatzen zait. Informazio gehiago emango didazue?',
        },
      ],
    },
    audience: { kicker: 'Norentzat', title: 'Talde bakoitzarentzat abentura bat', items: ['Familiak', 'Lagun-taldeak', 'Eskolak', 'Enpresak eta despedidak'] },
    contact: {
      kicker: 'Erreserbak', title: 'Prest abenturarako?',
      body: 'Idatzi edo deitu eta Aralarreko zure eguna antolatzen lagunduko dizugu. 10 lagun edo gehiagoko taldeentzako erreserbak urteko edozein egunetan.',
      ctaWhatsapp: 'Idatzi WhatsApp bidez', ctaCall: 'Deitu orain',
      season: '2026ko denboraldia', seasonDetail: 'Martxoaren 28tik azaroaren 1era · Goizez eta arratsaldez',
      waMessage: 'Kaixo, Aralar Abenturako jarduera bat erreserbatu nahiko nuke.',
    },
    footer: {
      tagline: 'Turismo aktiboa Aralarren, Nafarroan.',
      contactTitle: 'Kontaktua',
      legalNote: 'Aralar Abentura ED+ Zerbitzuaken marka da · Aldatz – Larraun, Nafarroa.',
      rights: 'Eskubide guztiak erreserbatuta.',
    },
  },
  en: {
    nav: { home: 'Home', about: 'About us', activities: 'Adventures', contact: 'Contact' },
    hero: {
      kicker: 'Aralar mountains · Navarre',
      titlePre: 'Adventure in the heart of ',
      titleHighlight: 'Aralar',
      titlePost: '',
      subtitle: 'Three ways to live the mountains: through the treetops, on two wheels and on the water.',
      ctaPrimary: 'Book on WhatsApp',
      ctaSecondary: 'Discover the adventures',
      waMessage: 'Hi, I would like to book an Aralar Abentura activity.',
    },
    intro: {
      kicker: 'About us',
      title: 'Living nature, halfway between Pamplona and San Sebastián',
      body: 'In Lekunberri, in the heart of the Larraun valley, three adventures for all ages await you among beech forests, rivers and the tunnels of the old Plazaola train.',
      points: [
        { title: 'For the whole family', text: 'Activities designed for kids, groups, schools and companies.' },
        { title: 'Gear and insurance included', text: 'Certified equipment and specialised staff on every activity.' },
        { title: 'Deep in nature', text: 'Beech forests, the river Larraun and the historic Plazaola Greenway.' },
      ],
    },
    activities: {
      kicker: 'Three adventures', title: 'Choose how to live Aralar',
      intro: 'Come for one, or string them together in a single day.', fromLabel: 'From',
      items: [
        {
          kicker: 'Adventure park', name: 'Beigorri Abentura Parkea',
          tagline: 'Ziplines and games among century-old oaks',
          desc: 'The first adventure park on the Iberian Peninsula, set in the Aritzalde oak forest. 4 courses at different heights with ziplines and games named after Basque mythology: Galtzagorri, Jentila, Sorgina and Ortzi.',
          facts: [{ label: 'Duration', value: '2 h' }, { label: 'Courses', value: '4 routes' }, { label: 'Age', value: 'From little ones' }],
          priceFrom: '€22', priceUnit: '/ person', cta: 'More info',
          waMessage: 'Hi, I am interested in the Beigorri adventure park. Could you send me more info?',
        },
        {
          kicker: 'Bike rental · Greenway', name: 'Plazaola Biziz Bizi',
          tagline: "Spain's first greenway, on two wheels",
          desc: 'Ride the Plazaola Greenway on a mountain or electric bike: 78 km of tunnels, bridges and forest along the route of the old "little train" that linked Pamplona and San Sebastián.',
          facts: [{ label: 'Bikes', value: 'MTB and E-MTB' }, { label: 'Greenway', value: '78 km · Pamplona–Andoain' }, { label: 'Includes', value: 'Insurance' }],
          priceFrom: '€23', priceUnit: '/ half day', cta: 'More info',
          waMessage: 'Hi, I am interested in the Plazaola Biziz Bizi bike rental. Could you send me more info?',
        },
        {
          kicker: 'River kayaking', name: 'Larraun Kayak',
          tagline: 'A calm descent to the Ixkier waterfall',
          desc: 'Paddle the calm waters of the river Larraun, from the Alli weir to the Mugiro dam. At the end, a short walk takes you to the spectacular Ixkier waterfall.',
          facts: [{ label: 'Duration', value: '3 h' }, { label: 'Route', value: 'Alli → Mugiro' }, { label: 'Suitable for', value: 'All ages*' }],
          priceFrom: '€20', priceUnit: '/ person', cta: 'More info',
          waMessage: 'Hi, I am interested in the Larraun river kayaking activity. Could you send me more info?',
        },
      ],
    },
    audience: { kicker: 'Who for', title: 'An adventure for every group', items: ['Families', 'Groups of friends', 'Schools', 'Companies & celebrations'] },
    contact: {
      kicker: 'Bookings', title: 'Ready for the adventure?',
      body: 'Message or call us and we will help you plan your day in Aralar. Bookings for groups of 10 or more any day of the year.',
      ctaWhatsapp: 'Message us on WhatsApp', ctaCall: 'Call now',
      season: '2026 season', seasonDetail: 'From 28 March to 1 November · Mornings and afternoons',
      waMessage: 'Hi, I would like to book an Aralar Abentura activity.',
    },
    footer: {
      tagline: 'Active tourism in the Aralar mountains, Navarre.',
      contactTitle: 'Contact',
      legalNote: 'Aralar Abentura is a brand of ED+ Zerbitzuak · Aldatz – Larraun, Navarre.',
      rights: 'All rights reserved.',
    },
  },
}

export const ACTIVITY_DETAIL: Record<ActivityId, Record<Lang, {
  hero: { kicker: string; title: string; subtitle: string }
  facts: { label: string; value: string }[]
  intro: string
  sections: { title: string; text?: string; bullets?: string[]; rows?: { label: string; value: string }[]; note?: string }[]
}>> = {
  beigorri: {
    es: {
      hero: { kicker: 'Parque de aventura · Lekunberri', title: 'Beigorri Abentura Parkea', subtitle: 'Tirolinas y juegos en altura entre los robles del hayedo de Aritzalde.' },
      facts: [{ label: 'Duración', value: '2 h' }, { label: 'Circuitos', value: '4' }, { label: 'Desde', value: '22 € / persona' }, { label: 'Temporada', value: '28 mar – 1 nov' }],
      intro: 'En el robledal de Aritzalde de Lekunberri, a medio camino entre Pamplona y San Sebastián, se encuentra Beigorri: el primer parque de aventura construido en la península ibérica (2001). En 2019 se renovaron todos los recorridos y se actualizó el sistema de seguridad con línea de vida continua en cada circuito. Hoy ofrece 4 circuitos a distintas alturas entre robles, con tirolinas y juegos que ponen a prueba la escalada, el equilibrio, la coordinación, la agilidad, la precisión y el agarre.',
      sections: [
        {
          title: 'Los 4 circuitos',
          text: 'Cada recorrido lleva el nombre de un ser de la mitología vasca.',
          rows: [
            { label: 'Galtzagorri', value: '~60 m · 1–1,20 m de altura · varios juegos y 1 tirolina. Apto para todas las edades.' },
            { label: 'Jentila', value: '~100 m · 5–6 m de altura · varios juegos y 3 tirolinas. Altura mínima 1,40 m.' },
            { label: 'Sorgina', value: '~140 m · 5–6 m · rocódromo, juegos y 3 tirolinas. Altura mínima 1,40 m.' },
            { label: 'Ortzi', value: '~160 m · 5–6 m · rocódromo y 7 tirolinas. Altura mínima 1,40 m.' },
          ],
          note: 'En los circuitos de altura, quienes no alcanzan 1,40 m pueden acceder acompañados de una persona más alta y responsable (1 responsable – 2 personas).',
        },
        {
          title: 'Tarifas',
          rows: [{ label: 'Todos los circuitos (2 h)', value: '22,00 € / persona' }, { label: 'Un único circuito (~20 min)', value: '14,00 € / persona' }],
          note: 'IVA (21 %) incluido. Empadronados/as en Lekunberri: 2 € de descuento. Grupos de 20+: 2 € de descuento por persona.',
        },
        {
          title: 'Temporada y horario 2026',
          bullets: ['Temporada: del 28 de marzo al 1 de noviembre de 2026.', 'Abril, mayo, junio, julio, septiembre y octubre: fines de semana y festivos.', 'Agosto: todos los días.', 'Grupos de más de 10 personas: cualquier día del año con reserva.', 'Horario: mañanas de 10:00 a 13:00 · tardes de 16:00 a 19:00.'],
        },
        {
          title: 'Información y reservas',
          bullets: ['Teléfono: 689 222 475 / 621 283 429', 'Email: info@edplusservicios.com / beigorrilekunberri@gmail.com'],
        },
      ],
    },
    eu: {
      hero: { kicker: 'Abentura parkea · Lekunberri', title: 'Beigorri Abentura Parkea', subtitle: 'Tirolinak eta jolasak altueran, Aritzaldeko hariztiko haritzen artean.' },
      facts: [{ label: 'Iraupena', value: '2 ordu' }, { label: 'Ibilbideak', value: '4' }, { label: 'Hemendik', value: '22 € / pertsona' }, { label: 'Denboraldia', value: 'Mar. 28 – Aza. 1' }],
      intro: 'Lekunberriko Aritzaldeko hariztian, Iruñea eta Donostia erdibidean, Beigorri dago: iberiar penintsulan eraikitako lehen abentura parkea (2001). 2019an ibilbide guztiak berritu ziren eta segurtasun-sistema eguneratu zen. Gaur egun 4 ibilbide ditu altuera desberdinetan, tirolinekin eta hainbat trebetasun eskatzen dituzten jolasekin.',
      sections: [
        {
          title: 'Lau ibilbideak',
          text: 'Ibilbide bakoitzak euskal mitologiako izen bat darama.',
          rows: [
            { label: 'Galtzagorri', value: '~60 m · 1–1,20 m · hainbat jolas eta tirolina 1. Adin guztietarako.' },
            { label: 'Jentila', value: '~100 m · 5–6 m · hainbat jolas eta 3 tirolina. Gutxieneko altuera: 1,40 m.' },
            { label: 'Sorgina', value: '~140 m · 5–6 m · rokodromoa eta 3 tirolina. Gutxieneko altuera: 1,40 m.' },
            { label: 'Ortzi', value: '~160 m · 5–6 m · rokodromoa eta 7 tirolina. Gutxieneko altuera: 1,40 m.' },
          ],
          note: 'Altuerako ibilbideetan, 1,40 m-ra iristen ez direnak pertsona altuago eta arduratsu batekin lagunduta joan daitezke.',
        },
        {
          title: 'Tarifak',
          rows: [{ label: 'Ibilbide guztiak (2 ordu)', value: '22,00 € / pertsona' }, { label: 'Ibilbide bakarra (~20 min)', value: '14,00 € / pertsona' }],
          note: 'BEZa (% 21) barne. Lekunberrin erroldatuak: 2 €-ko deskontua. 20 lagun edo gehiagoko taldeak: 2 €-ko deskontua pertsonako.',
        },
        {
          title: '2026ko denboraldia eta ordutegia',
          bullets: ['Denboraldia: 2026ko martxoaren 28tik azaroaren 1era.', 'Apirila, maiatza, ekaina, uztaila, iraila eta urria: asteburuetan eta jaiegunetan.', 'Abuztua: egunero.', '10 lagunetik gorako taldeak: urteko edozein egunetan, erreserbarekin.', 'Ordutegia: goizez 10:00–13:00 · arratsaldez 16:00–19:00.'],
        },
        {
          title: 'Informazioa eta erreserbak',
          bullets: ['Telefonoa: 689 222 475 / 621 283 429', 'Emaila: info@edplusservicios.com / beigorrilekunberri@gmail.com'],
        },
      ],
    },
    en: {
      hero: { kicker: 'Adventure park · Lekunberri', title: 'Beigorri Abentura Parkea', subtitle: 'Ziplines and high-ropes games among the oaks of the Aritzalde forest.' },
      facts: [{ label: 'Duration', value: '2 h' }, { label: 'Courses', value: '4' }, { label: 'From', value: '€22 / person' }, { label: 'Season', value: '28 Mar – 1 Nov' }],
      intro: 'In the Aritzalde oak forest of Lekunberri, halfway between Pamplona and San Sebastián, you will find Beigorri: the first adventure park built on the Iberian Peninsula (2001). In 2019 every course was renewed and the safety system upgraded with a continuous lifeline on each route. Today it offers 4 courses at different heights among the oaks, with ziplines and games that test climbing, balance, coordination, agility, precision and grip.',
      sections: [
        {
          title: 'The four courses',
          text: 'Each route is named after a being from Basque mythology.',
          rows: [
            { label: 'Galtzagorri', value: '~60 m · 1–1.20 m high · several games and 1 zipline. For all ages.' },
            { label: 'Jentila', value: '~100 m · 5–6 m high · several games and 3 ziplines. Minimum height 1.40 m.' },
            { label: 'Sorgina', value: '~140 m · 5–6 m · climbing wall, games and 3 ziplines. Minimum height 1.40 m.' },
            { label: 'Ortzi', value: '~160 m · 5–6 m · climbing wall and 7 ziplines. Minimum height 1.40 m.' },
          ],
          note: 'On the high courses, anyone under 1.40 m may take part accompanied by a taller, responsible person (1 adult – 2 people).',
        },
        {
          title: 'Prices',
          rows: [{ label: 'All courses (2 h)', value: '€22.00 / person' }, { label: 'A single course (~20 min)', value: '€14.00 / person' }],
          note: 'VAT (21%) included. Lekunberri residents: €2 discount. Groups of 20+: €2 discount per person.',
        },
        {
          title: '2026 season & opening hours',
          bullets: ['Season: from 28 March to 1 November 2026.', 'April, May, June, July, September and October: weekends and public holidays.', 'August: every day.', 'Groups of 10+ people: any day of the year by reservation.', 'Hours: mornings 10:00–13:00 · afternoons 16:00–19:00.'],
        },
        {
          title: 'Information & bookings',
          bullets: ['Phone: +34 689 222 475 / +34 621 283 429', 'Email: info@edplusservicios.com / beigorrilekunberri@gmail.com'],
        },
      ],
    },
  },
  plazaola: {
    es: {
      hero: { kicker: 'Alquiler de bicis · Vía Verde', title: 'Plazaola Biziz Bizi', subtitle: 'Recorre en bici la primera vía verde de España: 78 km de túneles, puentes y bosque.' },
      facts: [{ label: 'Bicis', value: 'MTB y E-MTB' }, { label: 'Vía Verde', value: '78 km' }, { label: 'Desde', value: '23 € / media jornada' }, { label: 'Incluye', value: 'Seguro y kit' }],
      intro: 'Plazaola Biziz Bizi nace para poner en valor la bicicleta como medio de transporte sostenible y una forma más tranquila de descubrir el territorio: su patrimonio, cultura, paisajes y gentes. Nuestra sede está en el robledal de Aritzalde de Lekunberri, junto al Parque de Aventura Beigorri y a un vagón habilitado junto a la antigua estación del Plazaola.',
      sections: [
        { title: 'Nuestros servicios', bullets: ['Alquiler de bicicletas (convencionales y eléctricas) y de complementos.', 'Transporte de personas y bicicletas.', 'Taller para pequeñas averías y reposición de material.', 'Limpieza y guardado de bicicletas.', 'Rutas guiadas, tracks y viajes en bicicleta.', 'Asesoramiento, formación, talleres y eventos.'] },
        {
          title: 'Tarifas de alquiler · verano 2026',
          rows: [{ label: 'Convencional (MTB) · media jornada (máx. 3 h)', value: '23,00 €' }, { label: 'Convencional (MTB) · jornada completa (máx. 7 h)', value: '33,00 €' }, { label: 'Eléctrica (E-MTB) · media jornada (máx. 3 h)', value: '33,00 €' }, { label: 'Eléctrica (E-MTB) · jornada completa (máx. 7 h)', value: '53,00 €' }],
          note: 'Incluye: bicicleta revisada y limpia, kit para pinchazos y seguro de accidentes. Casco obligatorio. Horario: 10:00–13:00 y 16:00–19:00.',
        },
        { title: 'Complementos', rows: [{ label: 'Casco (obligatorio)', value: '2,00 €' }, { label: 'Luces para los túneles', value: '3,00 €' }, { label: 'Bidón de agua', value: '1,00 €' }, { label: 'Silla porta-niños/as', value: '8,00 €' }, { label: 'Parrilla porta-equipajes', value: '8,00 €' }] },
        { title: 'Transporte de personas y bicis', text: 'Te llevamos al punto de inicio para que disfrutes del recorrido y vuelvas sin complicaciones (hasta 4 personas y 14 bicicletas):', rows: [{ label: 'Donostia – Lekunberri', value: '80 € + 5 €/bici' }, { label: 'Pamplona/Iruña – Lekunberri', value: '60 € + 5 €/bici' }, { label: 'Andoain – Lekunberri', value: '60 € + 5 €/bici' }, { label: 'Leitza / Irurtzun – Lekunberri', value: '30 € + 5 €/bici' }] },
        { title: 'La Vía Verde del Plazaola', text: 'Primera vía verde de España (1989), une Pamplona con Andoain a lo largo de 77,2 km entre Navarra y Gipuzkoa. Discurre por el trazado del antiguo «tren txiki» que llegó a unir Iruña y Donostia y funcionó hasta 1953.', bullets: ['78 km balizados, zona libre de tráfico, con tramos aptos para movilidad reducida.', '53 túneles (algunos sin iluminar): se recomienda llevar luz.', 'Lleva ropa de abrigo/agua para los túneles, sobre todo el de Uitzi (2,7 km).', 'Hay zonas sin cobertura móvil. Atención a la meteorología de montaña.'], note: 'Condiciones: se solicita tarjeta de crédito como fianza (400 €) y saber montar en bicicleta. Más información en plazaola.eus.' },
      ],
    },
    eu: {
      hero: { kicker: 'Bizikleta-alokairua · Bide Berdea', title: 'Plazaola Biziz Bizi', subtitle: 'Egin bizikletaz Espainiako lehen bide berdea: 78 km tunel, zubi eta baso.' },
      facts: [{ label: 'Bizikletak', value: 'MTB eta E-MTB' }, { label: 'Bide Berdea', value: '78 km' }, { label: 'Hemendik', value: '23 € / lanaldi-erdia' }, { label: 'Barne', value: 'Asegurua eta kita' }],
      intro: 'Plazaola Biziz Bizi bizikleta garraiobide jasangarri gisa balioan jartzeko sortu da, eta lurraldea modu lasaiago batean ezagutzeko. Gure egoitza Lekunberriko Aritzaldeko hariztian dago, Beigorri Abentura Parkearen ondoan eta Plazaolako geltoki zaharraren ondoko bagoi batean.',
      sections: [
        { title: 'Gure zerbitzuak', bullets: ['Bizikleten (arruntak eta elektrikoak) eta osagarrien alokairua.', 'Pertsonen eta bizikleten garraioa.', 'Tailerra matxura txikietarako eta materiala berritzeko.', 'Bizikleten garbiketa eta gordetzea.', 'Gidatutako ibilbideak, track-ak eta bizikleta-bidaiak.', 'Aholkularitza, prestakuntza, tailerrak eta ekitaldiak.'] },
        { title: 'Alokairu-tarifak · 2026ko uda', rows: [{ label: 'Arrunta (MTB) · lanaldi-erdia (geh. 3 ordu)', value: '23,00 €' }, { label: 'Arrunta (MTB) · lanaldi osoa (geh. 7 ordu)', value: '33,00 €' }, { label: 'Elektrikoa (E-MTB) · lanaldi-erdia (geh. 3 ordu)', value: '33,00 €' }, { label: 'Elektrikoa (E-MTB) · lanaldi osoa (geh. 7 ordu)', value: '53,00 €' }], note: 'Barne: bizikleta berrikusia eta garbia, ziztaden kita eta istripu-asegurua. Kaskoa derrigorrezkoa. Ordutegia: 10:00–13:00 eta 16:00–19:00.' },
        { title: 'Osagarriak', rows: [{ label: 'Kaskoa (derrigorrezkoa)', value: '2,00 €' }, { label: 'Argiak tuneletarako', value: '3,00 €' }, { label: 'Ur-bidoia', value: '1,00 €' }, { label: 'Haurrentzako eserlekua', value: '8,00 €' }, { label: 'Ekipaje-euskarria', value: '8,00 €' }] },
        { title: 'Pertsonen eta bizikleten garraioa', text: 'Abiapuntura eramaten zaitugu (gehienez 4 pertsona eta 14 bizikleta):', rows: [{ label: 'Donostia – Lekunberri', value: '80 € + 5 €/bizik.' }, { label: 'Iruñea – Lekunberri', value: '60 € + 5 €/bizik.' }, { label: 'Andoain – Lekunberri', value: '60 € + 5 €/bizik.' }, { label: 'Leitza / Irurtzun – Lekunberri', value: '30 € + 5 €/bizik.' }] },
        { title: 'Plazaolako Bide Berdea', text: 'Espainiako lehen bide berdea (1989), Iruñea eta Andoain lotzen ditu 77,2 km-tan zehar. «Tren txikiaren» ibilbidetik doa; Iruñea eta Donostia lotzera iritsi zen eta 1953ra arte funtzionatu zuen.', bullets: ['78 km balizatuta, trafikorik gabe, mugikortasun urriko tarteekin.', '53 tunel (batzuk argirik gabe): argia eramatea gomendatzen da.', 'Eraman arropa epela tuneletarako, batez ere Uitzikoa (2,7 km).', 'Estaldurarik gabeko guneak daude. Kontuz mendiko eguraldiarekin.'], note: 'Baldintzak: kreditu-txartela eskatzen da fidantza gisa (400 €) eta bizikletan ibiltzen jakitea. Informazio gehiago: plazaola.eus.' },
      ],
    },
    en: {
      hero: { kicker: 'Bike rental · Greenway', title: 'Plazaola Biziz Bizi', subtitle: "Ride Spain's first greenway by bike: 78 km of tunnels, bridges and forest." },
      facts: [{ label: 'Bikes', value: 'MTB & E-MTB' }, { label: 'Greenway', value: '78 km' }, { label: 'From', value: '€23 / half day' }, { label: 'Includes', value: 'Insurance & kit' }],
      intro: 'Plazaola Biziz Bizi was created to champion the bicycle as a sustainable means of transport and a calmer way to discover the area: its heritage, culture, landscapes and people. Our base is in the Aritzalde oak forest of Lekunberri, next to the Beigorri Adventure Park and a converted railway carriage beside the old Plazaola station.',
      sections: [
        { title: 'Our services', bullets: ['Bike rental (standard and electric) and accessories.', 'Transport of people and bikes.', 'Workshop for small repairs and spare parts.', 'Bike cleaning and storage.', 'Guided routes, GPS tracks and cycling trips.', 'Advice, training, workshops and events.'] },
        { title: 'Rental prices · summer 2026', rows: [{ label: 'Standard (MTB) · half day (max. 3 h)', value: '€23.00' }, { label: 'Standard (MTB) · full day (max. 7 h)', value: '€33.00' }, { label: 'Electric (E-MTB) · half day (max. 3 h)', value: '€33.00' }, { label: 'Electric (E-MTB) · full day (max. 7 h)', value: '€53.00' }], note: 'Includes: a serviced, clean bike, a puncture kit and accident insurance. Helmet mandatory. Hours: 10:00–13:00 and 16:00–19:00.' },
        { title: 'Accessories', rows: [{ label: 'Helmet (mandatory)', value: '€2.00' }, { label: 'Lights for the tunnels', value: '€3.00' }, { label: 'Water bottle', value: '€1.00' }, { label: 'Child seat', value: '€8.00' }, { label: 'Luggage rack', value: '€8.00' }] },
        { title: 'Transport for people & bikes', text: 'We take you to the starting point so you can enjoy the route and return hassle-free (up to 4 people and 14 bikes):', rows: [{ label: 'San Sebastián – Lekunberri', value: '€80 + €5/bike' }, { label: 'Pamplona – Lekunberri', value: '€60 + €5/bike' }, { label: 'Andoain – Lekunberri', value: '€60 + €5/bike' }, { label: 'Leitza / Irurtzun – Lekunberri', value: '€30 + €5/bike' }] },
        { title: 'The Plazaola Greenway', text: "Spain's first greenway (1989), it links Pamplona with Andoain over 77.2 km between Navarre and Gipuzkoa. It follows the route of the old \"little train\" that once linked Pamplona and San Sebastián and ran until 1953.", bullets: ['78 waymarked km, traffic-free, with sections suitable for reduced mobility.', '53 tunnels (some unlit): carrying a light is recommended.', 'Bring warm clothing for the tunnels, especially Uitzi (2.7 km).', 'There are spots with no mobile coverage. Mind the mountain weather.'], note: 'Conditions: a credit card is required as a deposit (€400) and you must know how to ride. More info at plazaola.eus.' },
      ],
    },
  },
  larraun: {
    es: {
      hero: { kicker: 'Kayak en el río · Larraun', title: 'Larraun Kayak', subtitle: 'Una travesía tranquila por el río Larraun, ideal para familias e iniciación.' },
      facts: [{ label: 'Duración', value: '3 h (ida y vuelta)' }, { label: 'Dificultad', value: 'Iniciación' }, { label: 'Distancia', value: '4 km aprox.' }, { label: 'Desde', value: '20 € / persona' }],
      intro: 'Una bonita travesía por el río Larraun que permite disfrutar de un paisaje de montaña desde el agua. La navegación se realiza por aguas tranquilas, entre bosques y campas, pasando junto a la Vía Verde del Plazaola. Comienza junto al molino de Alli y llega hasta el azud de Mugiro, muy cerca de la cascada de Ixkier, a la que podemos acercarnos en un corto paseo. Se realiza en kayaks dobles o triples, con guía o por cuenta propia.',
      sections: [
        { title: 'Información general', rows: [{ label: 'Duración', value: '3 horas (ida y vuelta)' }, { label: 'Dificultad', value: 'Iniciación' }, { label: 'Distancia', value: '4 km (+/-)' }, { label: 'Temporada', value: 'De mayo a octubre' }, { label: 'Recorrido', value: 'De la presa de Alli al azud de Mugiro' }, { label: 'Punto de encuentro', value: 'Parque de Aventura Beigorri (Lekunberri)' }] },
        { title: 'Tarifas', rows: [{ label: 'De 1 a 6 personas', value: '25,00 € / persona' }, { label: 'De 6 a 12 personas', value: '22,00 € / persona' }, { label: 'De 12 a 20 personas', value: '20,00 € / persona' }, { label: 'Grupos más grandes', value: 'Consultar' }], note: 'Las tarifas no incluyen guía acompañante (consultar). IVA y seguros incluidos.' },
        { title: 'A tener en cuenta', bullets: ['El recorrido es de ida y vuelta.', 'Es necesario saber nadar.', 'Edad mínima recomendable: 6 años (consultar para menores).', 'No se necesita experiencia previa.', 'Peligrosidad mínima: aguas tranquilas.', 'Consúltanos si alguna persona tiene necesidades especiales.'] },
        { title: 'Equipamiento y servicios', text: 'La actividad incluye alquiler de embarcaciones y material, guías especializados/as y seguro de RC y accidentes.', bullets: ['Incluido: kayak de 2 y 3 plazas, remo, chaleco salvavidas, neopreno y casco.', 'Obligatorio traer: traje de baño, calzado cerrado o sandalias de río, toalla y ropa de cambio.', 'Recomendable: crema solar, gorra, agua y comida, botiquín personal y móvil.', 'No incluido: guía, transporte durante la actividad, comida/agua y alojamiento.'] },
        { title: 'Información y reservas', bullets: ['Teléfono: 689 222 475', 'Email: info@edplusservicios.com'] },
      ],
    },
    eu: {
      hero: { kicker: 'Kayak ibaian · Larraun', title: 'Larraun Kayak', subtitle: 'Ibilbide lasaia Larraun ibaian, familientzat eta hasiberrientzat aproposa.' },
      facts: [{ label: 'Iraupena', value: '3 ordu (joan-etorria)' }, { label: 'Zailtasuna', value: 'Hasiera' }, { label: 'Distantzia', value: '4 km gutxi gorabehera' }, { label: 'Hemendik', value: '20 € / pertsona' }],
      intro: 'Ibilbide eder bat Larraun ibaian, mendiko paisaiaz uretatik gozatzeko. Nabigazioa ur lasaietan egiten da, baso eta larreen artean, Plazaolako Bide Berdearen ondotik. Alliko errotaren ondoan hasi eta Mugiroko zubiraino iristen da, Ixkierko ur-jauzitik oso gertu. Kayak bikoitz edo hirukoitzetan egiten da, gidariarekin edo nork bere kabuz.',
      sections: [
        { title: 'Informazio orokorra', rows: [{ label: 'Iraupena', value: '3 ordu (joan-etorria)' }, { label: 'Zailtasuna', value: 'Hasiera' }, { label: 'Distantzia', value: '4 km (+/-)' }, { label: 'Denboraldia', value: 'Maiatzetik urrira' }, { label: 'Ibilbidea', value: 'Alliko presatik Mugiroko zubiraino' }, { label: 'Topagunea', value: 'Beigorri Abentura Parkea (Lekunberri)' }] },
        { title: 'Tarifak', rows: [{ label: '1–6 pertsona', value: '25,00 € / pertsona' }, { label: '6–12 pertsona', value: '22,00 € / pertsona' }, { label: '12–20 pertsona', value: '20,00 € / pertsona' }, { label: 'Talde handiagoak', value: 'Galdetu' }], note: 'Tarifek ez dute gidari laguna barne hartzen (galdetu). BEZa eta aseguruak barne.' },
        { title: 'Kontuan hartzekoak', bullets: ['Ibilbidea joan-etorrikoa da.', 'Igeri egiten jakin behar da.', 'Gomendatutako gutxieneko adina: 6 urte (txikiagoentzat, galdetu).', 'Ez da aurretiazko esperientziarik behar.', 'Arrisku minimoa: ur lasaiak.', 'Galdetu behar bereziak dituen norbait badago.'] },
        { title: 'Ekipamendua eta zerbitzuak', text: 'Jarduerak ontzien eta materialaren alokairua, gidari espezializatuak eta asegurua barne hartzen ditu.', bullets: ['Barne: 2 eta 3 plazako kayaka, arrauna, salbamendu-txalekoa, neoprenoa eta kaskoa.', 'Derrigorrez ekarri: bainujantzia, oinetako itxiak, eskuoihala eta aldatzeko arropa.', 'Gomendagarria: eguzki-krema, txapela, ura eta janaria, botika-kutxa eta mugikorra.', 'Ez dago barne: gidaria, garraioa, janaria/ura eta ostatua.'] },
        { title: 'Informazioa eta erreserbak', bullets: ['Telefonoa: 689 222 475', 'Emaila: info@edplusservicios.com'] },
      ],
    },
    en: {
      hero: { kicker: 'River kayaking · Larraun', title: 'Larraun Kayak', subtitle: 'A calm trip on the river Larraun, ideal for families and beginners.' },
      facts: [{ label: 'Duration', value: '3 h (return)' }, { label: 'Difficulty', value: 'Beginner' }, { label: 'Distance', value: '4 km approx.' }, { label: 'From', value: '€20 / person' }],
      intro: 'A beautiful trip on the river Larraun that lets you enjoy a mountain landscape from the water. You paddle on calm waters between forests and meadows, passing right by the Plazaola Greenway. The route starts beside the Alli mill and reaches the Mugiro dam, very close to the Ixkier waterfall, which you can reach on a short walk. It runs in double or triple kayaks, with a guide or on your own.',
      sections: [
        { title: 'General information', rows: [{ label: 'Duration', value: '3 hours (return)' }, { label: 'Difficulty', value: 'Beginner' }, { label: 'Distance', value: '4 km (+/-)' }, { label: 'Season', value: 'May to October' }, { label: 'Route', value: 'From the Alli weir to the Mugiro dam' }, { label: 'Meeting point', value: 'Beigorri Adventure Park (Lekunberri)' }] },
        { title: 'Prices', rows: [{ label: '1 to 6 people', value: '€25.00 / person' }, { label: '6 to 12 people', value: '€22.00 / person' }, { label: '12 to 20 people', value: '€20.00 / person' }, { label: 'Larger groups', value: 'Ask us' }], note: 'Prices do not include an accompanying guide (ask us). VAT and insurance included.' },
        { title: 'Good to know', bullets: ['The route is there and back.', 'You need to know how to swim.', 'Recommended minimum age: 6 years (ask us about younger children).', 'No previous experience required.', 'Minimal risk: calm waters.', 'Ask us if anyone has special needs.'] },
        { title: 'Equipment & services', text: 'The activity includes boat and equipment rental, specialised guides and public-liability and accident insurance.', bullets: ['Included: 2- and 3-seat kayak, paddle, life jacket, wetsuit and helmet.', 'Must bring: swimsuit, closed shoes or river sandals, towel and a change of clothes.', 'Recommended: sunscreen, cap, water and food, personal first-aid kit and phone.', 'Not included: guide, transport during the activity, food/water and accommodation.'] },
        { title: 'Information & bookings', bullets: ['Phone: +34 689 222 475', 'Email: info@edplusservicios.com'] },
      ],
    },
  },
}

export const CONTACT = {
  phone1: '689 222 475',
  phone2: '621 283 429',
  tel1: 'tel:+34689222475',
  tel2: 'tel:+34621283429',
  email: 'info@edplusservicios.com',
  area: 'Lekunberri · Sierra de Aralar, Nafarroa',
  wa: (msg: string) => `https://wa.me/34689222475?text=${encodeURIComponent(msg)}`,
}
