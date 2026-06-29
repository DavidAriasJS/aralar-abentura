'use client'

import type { Lang } from '@/lib/content'

interface HeaderProps {
  lang: Lang
  setLang: (l: Lang) => void
  scrolled: boolean
  waHref: string
  bookLabel: string
  navLinks: { href: string; label: string }[]
}

export default function Header({ lang, setLang, scrolled, waHref, bookLabel, navLinks }: HeaderProps) {
  const onDark = !scrolled

  const headerStyle: React.CSSProperties = {
    position: 'fixed', top: 0, left: 0, right: 0, zIndex: 50,
    transition: 'background .35s ease, box-shadow .35s ease, border-color .35s ease',
    background: scrolled ? 'rgba(244,239,228,0.92)' : 'transparent',
    backdropFilter: scrolled ? 'blur(10px)' : 'none',
    borderBottom: scrolled ? '1px solid #e0d8c6' : '1px solid transparent',
    boxShadow: scrolled ? '0 6px 24px -18px rgba(17,35,26,0.5)' : 'none',
  }

  const brandColor = onDark ? '#f7f3ea' : '#11231a'
  const linkColor = onDark ? 'rgba(247,243,234,0.92)' : 'rgba(22,32,26,0.86)'
  const chromeBorder = onDark ? 'rgba(247,243,234,0.3)' : 'rgba(22,32,26,0.18)'

  const langBtn = (code: Lang): React.CSSProperties => {
    const active = lang === code
    return {
      cursor: 'pointer', border: 'none', borderRadius: '999px',
      padding: '0.34rem 0.6rem',
      fontFamily: 'var(--font-outfit), sans-serif',
      fontSize: '0.74rem', fontWeight: 700, letterSpacing: '0.04em', lineHeight: 1,
      background: active ? (onDark ? '#f7f3ea' : '#11231a') : 'transparent',
      color: active ? (onDark ? '#11231a' : '#f7f3ea') : (onDark ? 'rgba(247,243,234,0.8)' : 'rgba(22,32,26,0.7)'),
      transition: 'background .25s ease, color .25s ease',
    }
  }

  return (
    <header style={headerStyle}>
      <div style={{
        maxWidth: 1280, margin: '0 auto',
        padding: '0 clamp(1.25rem, 4vw, 3rem)',
        height: 76, display: 'flex', alignItems: 'center',
        justifyContent: 'space-between', gap: '1rem',
        overflow: 'hidden',
      }}>
        <a href="/" style={{ display: 'flex', flexDirection: 'column', gap: 1, textDecoration: 'none', color: brandColor, transition: 'color .35s ease', flexShrink: 0 }}>
          <span style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 600, fontSize: '1.32rem', letterSpacing: '-0.01em', lineHeight: 1 }}>Aralar</span>
          <span style={{ fontWeight: 600, fontSize: '0.62rem', letterSpacing: '0.32em', textTransform: 'uppercase', opacity: 0.72 }}>Abentura</span>
        </a>

        {/* nav: flexWrap nowrap — el CSS oculta elementos en breakpoints bajos */}
        <nav style={{ display: 'flex', alignItems: 'center', gap: 'clamp(0.75rem, 2vw, 2rem)', flexWrap: 'nowrap', justifyContent: 'flex-end' }}>

          {/* Oculto en tablet (<900px) via .nav-text-link CSS */}
          {navLinks.map(({ href, label }) => (
            <a key={href} href={href} className="nav-text-link"
              style={{ fontWeight: 500, fontSize: '0.94rem', textDecoration: 'none', color: linkColor, transition: 'color .35s ease', whiteSpace: 'nowrap' }}>
              {label}
            </a>
          ))}

          <div style={{ display: 'inline-flex', alignItems: 'center', gap: 2, padding: 3, borderRadius: '999px', border: `1px solid ${chromeBorder}`, flexShrink: 0 }}>
            <button type="button" onClick={() => setLang('es')} style={langBtn('es')}>ES</button>
            <button type="button" onClick={() => setLang('eu')} style={langBtn('eu')}>EU</button>
            <button type="button" onClick={() => setLang('en')} style={langBtn('en')}>EN</button>
          </div>

          {/* Oculto en móvil (<640px) via .nav-cta CSS — el FAB de WhatsApp lo suple */}
          <a href={waHref} target="_blank" rel="noopener noreferrer"
            className="nav-cta"
            style={{
              display: 'inline-flex', alignItems: 'center', gap: '0.5rem',
              fontWeight: 600, fontSize: '0.9rem', color: '#ffffff',
              background: '#e08a3c', padding: '0.6rem 1.1rem',
              borderRadius: '999px', whiteSpace: 'nowrap', flexShrink: 0,
            }}>
            {bookLabel}
          </a>
        </nav>
      </div>
    </header>
  )
}
