import type { Metadata } from 'next'
import HomeClient from '@/components/HomeClient'

export const metadata: Metadata = {
  title: 'Aralar Abentura — Turismo activo en la Sierra de Aralar, Navarra',
  description: 'Parque de aventura, alquiler de bicis y kayak en Lekunberri (Navarra). Beigorri, Plazaola Biziz Bizi y Larraun Kayak: tres experiencias únicas en la Sierra de Aralar.',
  alternates: {
    canonical: 'https://www.aralarabentura.eus',
    languages: {
      'es': 'https://www.aralarabentura.eus',
      'eu': 'https://www.aralarabentura.eus/?lang=eu',
      'en': 'https://www.aralarabentura.eus/?lang=en',
      'x-default': 'https://www.aralarabentura.eus',
    },
  },
  openGraph: {
    title: 'Aralar Abentura — Turismo activo en la Sierra de Aralar',
    description: 'Parque de aventura, alquiler de bicis y kayak en Lekunberri. Beigorri, Plazaola Biziz Bizi y Larraun Kayak.',
    url: 'https://www.aralarabentura.eus',
    images: [{ url: '/og-image.jpg', width: 1200, height: 630, alt: 'Hayedo de la Sierra de Aralar — Aralar Abentura' }],
  },
}

const jsonLd = {
  '@context': 'https://schema.org',
  '@graph': [
    {
      '@type': ['LocalBusiness', 'TouristAttraction'],
      '@id': 'https://www.aralarabentura.eus/#organization',
      'name': 'Aralar Abentura',
      'description': 'Turismo activo en la Sierra de Aralar, Navarra. Parque de aventura Beigorri, alquiler de bicis Plazaola Biziz Bizi y kayak en el río Larraun.',
      'url': 'https://www.aralarabentura.eus',
      'image': 'https://www.aralarabentura.eus/img/beigorri-01.jpg',
      'telephone': '+34689222475',
      'email': 'info@aralarabentura.eus',
      'address': {
        '@type': 'PostalAddress',
        'addressLocality': 'Lekunberri',
        'addressRegion': 'Navarra',
        'postalCode': '31870',
        'addressCountry': 'ES',
      },
      'geo': {
        '@type': 'GeoCoordinates',
        'latitude': 43.0012,
        'longitude': -1.8838,
      },
      'openingHoursSpecification': {
        '@type': 'OpeningHoursSpecification',
        'validFrom': '2026-03-28',
        'validThrough': '2026-11-01',
        'opens': '10:00',
        'closes': '19:00',
      },
      'priceRange': '€€',
      'currenciesAccepted': 'EUR',
      'inLanguage': ['es', 'eu', 'en'],
      'touristType': ['Familias', 'Grupos de amigos', 'Escolares', 'Empresas'],
    },
    {
      '@type': 'WebSite',
      '@id': 'https://www.aralarabentura.eus/#website',
      'url': 'https://www.aralarabentura.eus',
      'name': 'Aralar Abentura',
      'description': 'Turismo activo en la Sierra de Aralar, Navarra',
      'publisher': { '@id': 'https://www.aralarabentura.eus/#organization' },
      'inLanguage': ['es', 'eu', 'en'],
    },
    {
      '@type': 'FAQPage',
      'mainEntity': [
        {
          '@type': 'Question',
          'name': '¿Qué actividades ofrece Aralar Abentura?',
          'acceptedAnswer': {
            '@type': 'Answer',
            'text': 'Aralar Abentura ofrece tres actividades de turismo activo en Lekunberri (Navarra): Beigorri Abentura Parkea, el primer parque de aventura de la Península Ibérica con 4 circuitos de tirolinas; Plazaola Biziz Bizi, alquiler de bicicletas de montaña y eléctricas para recorrer los 78 km de la Vía Verde del Plazaola; y Larraun Kayak, navegación en kayak por las aguas tranquilas del río Larraun hasta la cascada de Ixkier.',
          },
        },
        {
          '@type': 'Question',
          'name': '¿Dónde está Aralar Abentura?',
          'acceptedAnswer': {
            '@type': 'Answer',
            'text': 'Aralar Abentura está en Lekunberri, en la Sierra de Aralar (Navarra), a 40 km de Pamplona y a 50 km de San Sebastián / Donostia.',
          },
        },
        {
          '@type': 'Question',
          'name': '¿Cuándo está abierto Aralar Abentura?',
          'acceptedAnswer': {
            '@type': 'Answer',
            'text': 'Las actividades de Aralar Abentura abren de marzo a noviembre. En temporada alta (julio y agosto) Beigorri abre de miércoles a domingo. En primavera y otoño abre fines de semana y festivos. Los grupos de más de 10 personas pueden reservar cualquier día del año con reserva previa.',
          },
        },
        {
          '@type': 'Question',
          'name': '¿Cómo se puede reservar en Aralar Abentura?',
          'acceptedAnswer': {
            '@type': 'Answer',
            'text': 'Se puede reservar por WhatsApp o teléfono al 689 222 475 o al 621 283 429, o enviando un email a info@aralarabentura.eus.',
          },
        },
      ],
    },
  ],
}

export default function HomePage() {
  return (
    <>
      <script
        type="application/ld+json"
        dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }}
      />
      <HomeClient />
    </>
  )
}
