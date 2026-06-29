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

export const metadata: Metadata = {
  title: 'Aralar Abentura — Turismo activo en la Sierra de Aralar, Navarra',
  description: 'Parque de aventura, alquiler de bicis y kayak en Lekunberri. Tres experiencias únicas en plena naturaleza.',
}

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="es" className={`${fraunces.variable} ${outfit.variable}`}>
      <body><SmoothScroll>{children}</SmoothScroll></body>
    </html>
  )
}
