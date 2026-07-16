import { MetadataRoute } from 'next'

const BASE = 'https://www.aralarabentura.eus'

export default function sitemap(): MetadataRoute.Sitemap {
  return [
    { url: BASE, lastModified: new Date(), changeFrequency: 'monthly', priority: 1 },
    { url: `${BASE}/aventura/beigorri`, lastModified: new Date(), changeFrequency: 'monthly', priority: 0.9 },
    { url: `${BASE}/aventura/plazaola`, lastModified: new Date(), changeFrequency: 'monthly', priority: 0.9 },
    { url: `${BASE}/aventura/larraun`, lastModified: new Date(), changeFrequency: 'monthly', priority: 0.9 },
  ]
}
