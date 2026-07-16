import type { Metadata } from 'next'
import { Fraunces, Outfit } from 'next/font/google'
import SmoothScroll from '@/components/SmoothScroll'
import './globals.css'

const fraunces = Fraunces({
  subsets: ['latin'],
  weight: ['400', '500', '600'],
  style: ['normal', 'italic'],
  display: 'swap',
  variable: '--font-fraunces',
})

const outfit = Outfit({
  subsets: ['latin'],
  weight: ['400', '500', '600', '700'],
  display: 'swap',
  variable: '--font-outfit',
})

// Mientras el dominio definitivo no esté activo, las URLs absolutas (og:image)
// se resuelven contra el dominio de producción de Vercel; al conectar
// www.aralarabentura.eus en Vercel pasarán a usarlo automáticamente.
const SITE_URL = process.env.VERCEL_PROJECT_PRODUCTION_URL
  ? `https://${process.env.VERCEL_PROJECT_PRODUCTION_URL}`
  : 'https://www.aralarabentura.eus'

export const metadata: Metadata = {
  metadataBase: new URL(SITE_URL),
  title: {
    default: 'Aralar Abentura — Turismo activo en la Sierra de Aralar, Navarra',
    template: '%s | Aralar Abentura',
  },
  description: 'Parque de aventura, alquiler de bicis y kayak en Lekunberri (Navarra). Beigorri, Plazaola Biziz Bizi y Larraun Kayak: tres experiencias únicas en la Sierra de Aralar.',
  keywords: ['turismo activo Navarra', 'parque aventura Lekunberri', 'kayak río Larraun', 'alquiler bicis Vía Verde Plazaola', 'Beigorri Abentura', 'Sierra de Aralar', 'actividades familia Navarra'],
  robots: { index: true, follow: true },
  openGraph: {
    siteName: 'Aralar Abentura',
    type: 'website',
    locale: 'es_ES',
    alternateLocale: ['eu_EU', 'en_GB'],
    images: [{ url: '/og-image.jpg', width: 1200, height: 630, alt: 'Hayedo de la Sierra de Aralar — Aralar Abentura' }],
  },
  twitter: {
    card: 'summary_large_image',
    images: ['/og-image.jpg'],
  },
  icons: {
    icon: '/icon.svg',
    shortcut: '/icon.svg',
    apple: '/icon.svg',
  },
}

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="es" className={`${fraunces.variable} ${outfit.variable}`}>
      <body><SmoothScroll>{children}</SmoothScroll></body>
    </html>
  )
}
