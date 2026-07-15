import { MetadataRoute } from 'next'

export default function manifest(): MetadataRoute.Manifest {
  return {
    name: 'Aralar Abentura',
    short_name: 'Aralar',
    description: 'Turismo activo en la Sierra de Aralar, Navarra',
    start_url: '/',
    display: 'standalone',
    background_color: '#11231a',
    theme_color: '#11231a',
    icons: [
      { src: '/icon.svg', sizes: 'any', type: 'image/svg+xml' },
    ],
  }
}
