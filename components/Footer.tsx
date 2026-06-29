'use client'

import type { Lang } from '@/lib/content'
import { HOME_CONTENT, CONTACT } from '@/lib/content'

export default function Footer({ lang }: { lang: Lang }) {
  const t = HOME_CONTENT[lang].footer
  const nav = HOME_CONTENT[lang].nav

  return (
    <footer style={{ background: '#0d1c14', color: 'rgba(247,243,234,0.82)', padding: 'clamp(3rem, 7vw, 5rem) 0 2.5rem' }}>
      <div style={{
        maxWidth: 1280, margin: '0 auto',
        padding: '0 clamp(1.25rem, 4vw, 3rem)',
        display: 'grid', gap: 'clamp(2rem, 5vw, 4rem)',
        gridTemplateColumns: 'repeat(auto-fit, minmax(240px, 1fr))',
      }}>
        <div>
          <a href="/" style={{ display: 'flex', flexDirection: 'column', gap: 2, color: '#f7f3ea', textDecoration: 'none' }}>
            <span style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 600, fontSize: '1.5rem', letterSpacing: '-0.01em', lineHeight: 1 }}>Aralar</span>
            <span style={{ fontWeight: 600, fontSize: '0.62rem', letterSpacing: '0.32em', textTransform: 'uppercase', opacity: 0.72 }}>Abentura</span>
          </a>
          <p style={{ margin: '1.1rem 0 0', maxWidth: '34ch', lineHeight: 1.55 }}>{t.tagline}</p>
        </div>

        <div>
          <p style={{ fontWeight: 600, color: '#f7f3ea', margin: '0 0 0.9rem', textTransform: 'uppercase', letterSpacing: '0.12em', fontSize: '0.74rem' }}>{t.contactTitle}</p>
          <p style={{ margin: '0 0 0.4rem' }}>
            <a href={CONTACT.tel1} style={{ color: 'inherit' }}>{CONTACT.phone1}</a>
            {' · '}
            <a href={CONTACT.tel2} style={{ color: 'inherit' }}>{CONTACT.phone2}</a>
          </p>
          <p style={{ margin: '0 0 0.4rem' }}>
            <a href={`mailto:${CONTACT.email}`} style={{ color: 'inherit' }}>{CONTACT.email}</a>
          </p>
          <p style={{ margin: 0 }}>{CONTACT.area}</p>
        </div>

        <div>
          <p style={{ fontWeight: 600, color: '#f7f3ea', margin: '0 0 0.9rem', textTransform: 'uppercase', letterSpacing: '0.12em', fontSize: '0.74rem' }}>{nav.activities}</p>
          <p style={{ margin: '0 0 0.4rem' }}><a href="/aventura/beigorri" style={{ color: 'inherit' }}>Beigorri Abentura Parkea</a></p>
          <p style={{ margin: '0 0 0.4rem' }}><a href="/aventura/plazaola" style={{ color: 'inherit' }}>Plazaola Biziz Bizi</a></p>
          <p style={{ margin: 0 }}><a href="/aventura/larraun" style={{ color: 'inherit' }}>Larraun Kayak</a></p>
        </div>
      </div>

      <div style={{
        maxWidth: 1280, margin: 'clamp(2.5rem, 5vw, 3.5rem) auto 0',
        padding: '1.5rem clamp(1.25rem, 4vw, 3rem) 0',
        borderTop: '1px solid rgba(247,243,234,0.14)',
        fontSize: '0.82rem', color: 'rgba(247,243,234,0.6)',
        display: 'flex', flexWrap: 'wrap', gap: '0.5rem 1.5rem', justifyContent: 'space-between',
      }}>
        <span>{t.legalNote}</span>
        <span>© 2026 ED+ Zerbitzuak · {t.rights}</span>
      </div>
    </footer>
  )
}
