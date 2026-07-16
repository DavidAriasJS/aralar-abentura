import type { Metadata } from 'next'
import { Suspense } from 'react'
import ActivityClient from '@/components/ActivityClient'
import { ACTIVITY_DETAIL, type ActivityId } from '@/lib/content'

const BASE = 'https://www.aralarabentura.eus'

const ACTIVITY_SEO: Record<ActivityId, {
  title: string
  description: string
  image: string
  schemaName: string
  schemaDescription: string
  price: string
  faq: { q: string; a: string }[]
}> = {
  beigorri: {
    title: 'Beigorri Abentura Parkea — Parque de aventura en Lekunberri',
    description: 'El primer parque de aventura de la Península Ibérica, en el robledal de Aritzalde. 4 circuitos con tirolinas desde 12 €/persona. Sierra de Aralar, Lekunberri (Navarra).',
    image: `${BASE}/img/beigorri/portada.jpg`,
    schemaName: 'Beigorri Abentura Parkea',
    schemaDescription: 'Parque de aventura en el robledal de Aritzalde, Lekunberri. 4 circuitos con tirolinas a distintas alturas para todas las edades desde 2001.',
    price: '12',
    faq: [
      {
        q: '¿Cuánto cuesta Beigorri Abentura Parkea?',
        a: 'Todos los circuitos (2 horas): 22 € tarifa general / 20 € tarifa reducida. Un único circuito (~20 min): 14 € tarifa general / 12 € tarifa reducida. Precios por persona con IVA incluido. La tarifa reducida aplica a empadronados en Lekunberri y a grupos de 20 o más personas.',
      },
      {
        q: '¿Cuántos circuitos tiene el parque Beigorri?',
        a: 'Beigorri tiene 4 circuitos: Galtzagorri (~60 m, apto para todas las edades), Jentila (~100 m, altura mínima 1,40 m), Sorgina (~140 m, altura mínima 1,40 m) y Ortzi (~160 m, altura mínima 1,40 m). Cada uno lleva el nombre de un ser de la mitología vasca.',
      },
      {
        q: '¿Cuándo abre Beigorri en verano?',
        a: 'En julio y agosto Beigorri abre de miércoles a domingo (lunes y martes cerrado), en horario de mañanas de 10:00 a 13:00 y tardes de 16:00 a 19:00. En abril, mayo, junio, septiembre y octubre abre fines de semana y festivos.',
      },
      {
        q: '¿Hay límite de altura o edad en Beigorri?',
        a: 'Los circuitos Jentila, Sorgina y Ortzi requieren una altura mínima de 1,40 m. El circuito Galtzagorri es apto para todas las edades. Quienes no alcancen 1,40 m pueden acceder a los circuitos de altura acompañados de una persona más alta y responsable (1 adulto por cada 2 personas).',
      },
    ],
  },
  plazaola: {
    title: 'Plazaola Biziz Bizi — Alquiler de bicis en la Vía Verde del Plazaola',
    description: 'Recorre la Vía Verde del Plazaola en bici de montaña o eléctrica. 78 km de túneles y bosque desde 23 €/media jornada. Centro cicloturista en Lekunberri, Navarra.',
    image: `${BASE}/img/plazaola-02.jpg`,
    schemaName: 'Plazaola Biziz Bizi',
    schemaDescription: 'Alquiler de bicicletas de montaña y eléctricas para recorrer la Vía Verde del Plazaola. 78 km de ruta entre Lekunberri y Donostia por túneles y bosques.',
    price: '23',
    faq: [
      {
        q: '¿Cuánto cuesta alquilar una bicicleta en Plazaola Biziz Bizi?',
        a: 'El alquiler de bicicletas en Plazaola Biziz Bizi empieza desde 23 € la media jornada. Consulta las tarifas completas según tipo de bicicleta (montaña, eléctrica, adaptada o handbike) y duración en nuestra página.',
      },
      {
        q: '¿Qué tipos de bicicleta tienen disponibles?',
        a: 'Plazaola Biziz Bizi dispone de bicicletas de montaña, bicicletas eléctricas, bicis adaptadas y handbikes para personas con movilidad reducida. También tienen duchas en el local.',
      },
      {
        q: '¿Cuántos kilómetros tiene la Vía Verde del Plazaola?',
        a: 'La Vía Verde del Plazaola tiene 78 km en total, desde Lekunberri (Navarra) hasta Donostia / San Sebastián (Gipuzkoa), atravesando túneles históricos y bosques de gran belleza.',
      },
      {
        q: '¿Se necesita experiencia previa para hacer la Vía Verde del Plazaola en bici?',
        a: 'No se necesita experiencia previa. La Vía Verde del Plazaola es una ruta sin tráfico, sobre antiguo trazado ferroviario, apta para todas las edades y niveles. Es una de las rutas cicloturistas más populares del País Vasco y Navarra.',
      },
    ],
  },
  larraun: {
    title: 'Larraun Kayak — Kayak en el río Larraun, Navarra',
    description: 'Navegación en kayak por aguas tranquilas del río Larraun entre bosques. Desde 20 €/persona, hasta la cascada de Ixkier. Ideal para familias. Lekunberri, Navarra.',
    image: `${BASE}/img/larraun/portada.jpg`,
    schemaName: 'Larraun Kayak',
    schemaDescription: 'Actividad de kayak en aguas tranquilas del río Larraun entre hayedos y robledales. Ruta hasta la cascada de Ixkier, apta para todas las edades.',
    price: '20',
    faq: [
      {
        q: '¿Cuánto cuesta el kayak en el río Larraun?',
        a: 'El kayak en el río Larraun cuesta desde 20 € por persona, con el equipo incluido (kayak, paddle y chaleco salvavidas).',
      },
      {
        q: '¿Es apto para principiantes y niños el kayak en el Larraun?',
        a: 'Sí, el río Larraun tiene aguas tranquilas y es perfectamente apto para principiantes, familias y niños. No se necesita experiencia previa en kayak.',
      },
      {
        q: '¿Dónde va la ruta de kayak del río Larraun?',
        a: 'La ruta de kayak navega desde Lekunberri a lo largo del río Larraun entre hayedos y robledales, hasta llegar a la cascada de Ixkier. Es un recorrido de gran belleza natural en plena Sierra de Aralar.',
      },
      {
        q: '¿Qué equipo hay que llevar para el kayak en Larraun?',
        a: 'Larraun Kayak proporciona kayak, paddle y chaleco salvavidas. Se recomienda llevar ropa que se pueda mojar, calzado que se sujete al pie (no chanclas), protector solar, gorra y agua.',
      },
    ],
  },
}

export function generateStaticParams() {
  return [
    { id: 'beigorri' },
    { id: 'plazaola' },
    { id: 'larraun' },
  ]
}

export async function generateMetadata(
  { params }: { params: Promise<{ id: string }> }
): Promise<Metadata> {
  const { id } = await params
  const activityId = id as ActivityId
  const seo = ACTIVITY_SEO[activityId] ?? ACTIVITY_SEO.beigorri

  return {
    title: seo.title,
    description: seo.description,
    alternates: {
      canonical: `${BASE}/aventura/${activityId}`,
      languages: {
        'es': `${BASE}/aventura/${activityId}`,
        'eu': `${BASE}/aventura/${activityId}?lang=eu`,
        'en': `${BASE}/aventura/${activityId}?lang=en`,
        'x-default': `${BASE}/aventura/${activityId}`,
      },
    },
    openGraph: {
      title: seo.title,
      description: seo.description,
      url: `${BASE}/aventura/${activityId}`,
      images: [{ url: seo.image, width: 1200, height: 630, alt: seo.schemaName }],
    },
  }
}

function buildJsonLd(id: ActivityId) {
  const seo = ACTIVITY_SEO[id]
  return {
    '@context': 'https://schema.org',
    '@graph': [
      {
        '@type': 'TouristAttraction',
        '@id': `${BASE}/aventura/${id}#attraction`,
        'name': seo.schemaName,
        'description': seo.schemaDescription,
        'url': `${BASE}/aventura/${id}`,
        'image': seo.image,
        'address': {
          '@type': 'PostalAddress',
          'addressLocality': 'Lekunberri',
          'addressRegion': 'Navarra',
          'addressCountry': 'ES',
        },
        'geo': {
          '@type': 'GeoCoordinates',
          'latitude': 43.0012,
          'longitude': -1.8838,
        },
        'availableLanguage': ['Spanish', 'Basque', 'English'],
        'provider': { '@id': `${BASE}/#organization` },
        'offers': {
          '@type': 'Offer',
          'price': seo.price,
          'priceCurrency': 'EUR',
          'availability': 'https://schema.org/InStock',
          'url': `${BASE}/aventura/${id}`,
        },
      },
      {
        '@type': 'BreadcrumbList',
        'itemListElement': [
          { '@type': 'ListItem', 'position': 1, 'name': 'Inicio', 'item': BASE },
          { '@type': 'ListItem', 'position': 2, 'name': seo.schemaName, 'item': `${BASE}/aventura/${id}` },
        ],
      },
      {
        '@type': 'FAQPage',
        'mainEntity': seo.faq.map(({ q, a }) => ({
          '@type': 'Question',
          'name': q,
          'acceptedAnswer': { '@type': 'Answer', 'text': a },
        })),
      },
    ],
  }
}

export default async function AventuraPage(
  { params }: { params: Promise<{ id: string }> }
) {
  const { id } = await params
  const activityId = (id as ActivityId) in ACTIVITY_SEO ? (id as ActivityId) : 'beigorri'
  const jsonLd = buildJsonLd(activityId)

  return (
    <>
      <script
        type="application/ld+json"
        dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }}
      />
      <Suspense fallback={<div style={{ minHeight: '100vh', background: '#11231a' }} />}>
        <ActivityClient />
      </Suspense>
    </>
  )
}
