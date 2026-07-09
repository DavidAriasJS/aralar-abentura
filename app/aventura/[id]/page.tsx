'use client'

import { useState, useEffect, useCallback } from 'react'
import { useParams, useRouter, useSearchParams } from 'next/navigation'
import { Suspense } from 'react'
import { gsap } from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'
import Header from '@/components/Header'
import Footer from '@/components/Footer'
import WhatsAppFab from '@/components/WhatsAppFab'
import {
  ACTIVITY_META, ACTIVITY_DETAIL, ACTIVITY_ORDER, UI_STRINGS, WA_MESSAGES, CONTACT,
  type Lang, type ActivityId,
} from '@/lib/content'

function ActivityContent() {
  const params = useParams()
  const router = useRouter()
  const searchParams = useSearchParams()

  const rawId = params?.id as string
  const id: ActivityId = ACTIVITY_ORDER.includes(rawId as ActivityId) ? (rawId as ActivityId) : 'beigorri'
  const rawLang = searchParams?.get('lang') ?? 'es'
  const initLang: Lang = (['es', 'eu', 'en'] as Lang[]).includes(rawLang as Lang) ? (rawLang as Lang) : 'es'

  const [lang, setLangState] = useState<Lang>(initLang)
  const [scrolled, setScrolled] = useState(false)

  const setLang = useCallback((l: Lang) => {
    setLangState(l)
    try {
      const u = new URL(window.location.href)
      u.searchParams.set('lang', l)
      router.replace(u.pathname + u.search, { scroll: false })
    } catch {}
  }, [router])

  // Header scroll state
  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 64)
    window.addEventListener('scroll', onScroll, { passive: true })
    return () => window.removeEventListener('scroll', onScroll)
  }, [])

  // GSAP animations
  useEffect(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

    gsap.registerPlugin(ScrollTrigger)

    const ctx = gsap.context(() => {
      // ── Generic scroll-reveal (fromTo: valores explícitos) ───────────
      gsap.utils.toArray<Element>('[data-reveal]').forEach((el) => {
        gsap.fromTo(
          el,
          { opacity: 0, y: 32 },
          {
            opacity: 1, y: 0,
            duration: 0.65, ease: 'power2.out',
            scrollTrigger: {
              trigger: el, start: 'top 88%',
              toggleActions: 'play none none none',
            },
          }
        )
      })

      // ── Facts band: stagger up ────────────────────────────────────────
      gsap.fromTo(
        '.anim-fact',
        { opacity: 0, y: 28 },
        {
          opacity: 1, y: 0,
          duration: 0.55, ease: 'power2.out',
          stagger: { each: 0.1 },
          scrollTrigger: { trigger: '.anim-facts', start: 'top 90%', toggleActions: 'play none none none' },
        }
      )

      // ── Gallery: scale-in stagger ─────────────────────────────────────
      gsap.fromTo(
        '.anim-gallery-item',
        { opacity: 0, scale: 0.93 },
        {
          opacity: 1, scale: 1,
          duration: 0.5, ease: 'power2.out',
          stagger: { each: 0.07 },
          scrollTrigger: { trigger: '.anim-gallery', start: 'top 88%', toggleActions: 'play none none none' },
        }
      )

      // ── Siguiente aventura: fade + slide ─────────────────────────────
      gsap.fromTo(
        '.anim-next',
        { opacity: 0, x: -30 },
        {
          opacity: 1, x: 0,
          duration: 0.7, ease: 'power2.out',
          scrollTrigger: { trigger: '.anim-next', start: 'top 88%', toggleActions: 'play none none none' },
        }
      )
    })

    return () => ctx.revert()
  }, [id])

  const meta = ACTIVITY_META[id]
  const page = ACTIVITY_DETAIL[id][lang]
  const ui = UI_STRINGS[lang]
  const accent = meta.accent
  const waHref = CONTACT.wa(WA_MESSAGES[id][lang])

  const idx = ACTIVITY_ORDER.indexOf(id)
  const nextId = ACTIVITY_ORDER[(idx + 1) % ACTIVITY_ORDER.length]
  const nextName = ACTIVITY_DETAIL[nextId][lang].hero.title
  const nextHref = `/aventura/${nextId}?lang=${lang}`

  const navLinks = [
    { href: `/#aventuras`, label: ui.navActivities },
    { href: `/#nosotros`, label: ui.navAbout },
    { href: `/#contacto`, label: ui.navContact },
  ]

  const waContact = CONTACT.wa(
    lang === 'es' ? '¿Listos para la aventura? Me gustaría reservar en Aralar Abentura.' :
    lang === 'eu' ? 'Prest abenturarako? Aralar Abenturan erreserbatu nahi nuke.' :
    'Ready for the adventure? I would like to book at Aralar Abentura.'
  )

  return (
    <div style={{ fontFamily: 'var(--font-outfit), system-ui, sans-serif', color: '#16201a', background: '#f4efe4', ['--accent' as string]: accent }}>
      <Header lang={lang} setLang={setLang} scrolled={scrolled} waHref={waHref} bookLabel={ui.book} navLinks={navLinks} />

      {/* PAGE HERO */}
      <section style={{ position: 'relative', minHeight: 'min(78vh, 660px)', display: 'flex', alignItems: 'flex-end', overflow: 'hidden', color: '#f7f3ea' }}>
        <img
          src={meta.hero}
          alt={page.hero.title}
          style={{ position: 'absolute', inset: 0, width: '100%', height: '100%', objectFit: 'cover', zIndex: 0, animation: 'ab-kenburns 14s ease-out forwards' }}
        />
        <div style={{ position: 'absolute', inset: 0, zIndex: 1, background: 'linear-gradient(175deg, rgba(17,35,26,0.55) 0%, rgba(17,35,26,0.15) 34%, rgba(13,28,20,0.55) 70%, rgba(13,28,20,0.94) 100%)' }} />
        <div style={{ position: 'relative', zIndex: 2, width: '100%', maxWidth: 1280, margin: '0 auto', padding: 'clamp(7rem, 15vh, 9.5rem) clamp(1.25rem, 4vw, 3rem) clamp(2.5rem, 6vh, 4rem)' }}>
          {/* className="hero-text" → GSAP stagger on mount */}
          <nav className="hero-text" style={{ display: 'flex', alignItems: 'center', gap: '0.55rem', fontSize: '0.85rem', color: 'rgba(247,243,234,0.82)', marginBottom: '1.4rem' }}>
            <a href="/" style={{ color: 'inherit', textDecoration: 'none' }}>{ui.navHome}</a>
            <span>›</span>
            <span style={{ color: '#f0a85a' }}>{page.hero.title}</span>
          </nav>
          <p className="hero-text" style={{ fontSize: '0.8rem', fontWeight: 600, letterSpacing: '0.26em', textTransform: 'uppercase', color: '#c9e3d2', margin: '0 0 1rem' }}>{page.hero.kicker}</p>
          <h1 className="hero-text" style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 500, fontSize: 'clamp(2.4rem, 1.4rem + 4.5vw, 5rem)', lineHeight: 0.98, letterSpacing: '-0.02em', margin: 0, maxWidth: '16ch' }}>
            {page.hero.title}
          </h1>
          <p className="hero-text" style={{ margin: '1.3rem 0 0', fontSize: 'clamp(1.05rem, 1rem + 0.5vw, 1.35rem)', maxWidth: '44ch', lineHeight: 1.5, color: 'rgba(247,243,234,0.9)' }}>{page.hero.subtitle}</p>
          <div className="hero-text" style={{ marginTop: '2rem', display: 'flex', flexWrap: 'wrap', gap: '0.9rem' }}>
            <a href={waHref} target="_blank" rel="noopener noreferrer" style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', fontWeight: 600, fontSize: '1rem', color: '#ffffff', background: '#e08a3c', padding: '0.9rem 1.6rem', borderRadius: '999px' }}>
              {ui.ctaWhatsapp}
            </a>
            <a href={CONTACT.tel1} style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', fontWeight: 600, fontSize: '1rem', color: '#f7f3ea', background: 'rgba(247,243,234,0.08)', border: '1.5px solid rgba(247,243,234,0.5)', padding: '0.9rem 1.6rem', borderRadius: '999px', backdropFilter: 'blur(4px)' }}>
              {ui.ctaCall} · {CONTACT.phone1}
            </a>
          </div>
        </div>
      </section>

      {/* FACTS BAND */}
      <section style={{ background: '#11231a', color: '#f7f3ea' }}>
        <div className="anim-facts" style={{ maxWidth: 1280, margin: '0 auto', padding: '0 clamp(1.25rem, 4vw, 3rem)', display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(150px, 1fr))' }}>
          {page.facts.map((f) => (
            <div key={f.label} className="anim-fact" style={{ display: 'flex', flexDirection: 'column', gap: '0.35rem', padding: 'clamp(1.4rem, 3vw, 2.2rem) 1rem', textAlign: 'center', borderLeft: '1px solid rgba(247,243,234,0.12)' }}>
              <span style={{ fontFamily: 'var(--font-fraunces), serif', fontSize: 'clamp(1.3rem, 1rem + 1vw, 1.85rem)', fontWeight: 600, lineHeight: 1.05 }}>{f.value}</span>
              <span style={{ fontSize: '0.72rem', letterSpacing: '0.14em', textTransform: 'uppercase', color: '#8fc7a6' }}>{f.label}</span>
            </div>
          ))}
        </div>
      </section>

      {/* CONTENT */}
      <section style={{ background: '#f4efe4', padding: 'clamp(3.5rem, 8vw, 6rem) 0' }}>
        <div style={{ maxWidth: 880, margin: '0 auto', padding: '0 clamp(1.25rem, 4vw, 3rem)' }}>
          <p data-reveal="" style={{ fontFamily: 'var(--font-fraunces), serif', fontSize: 'clamp(1.3rem, 1.1rem + 0.9vw, 1.85rem)', lineHeight: 1.5, letterSpacing: '-0.01em', color: '#1d2a21', margin: `0 0 ${meta.introImage ? 'clamp(2rem, 5vw, 3rem)' : 'clamp(2.5rem, 6vw, 4rem)'}` }}>
            {page.intro}
          </p>

          {meta.introImage && (
            <div data-reveal="" style={{ margin: '0 0 clamp(2.5rem, 6vw, 4rem)', borderRadius: 6, overflow: 'hidden', aspectRatio: '16 / 9', boxShadow: '0 30px 60px -34px rgba(17,35,26,0.5)' }}>
              <img src={meta.introImage} alt={page.hero.title} loading="lazy" style={{ width: '100%', height: '100%', objectFit: 'cover', display: 'block' }} />
            </div>
          )}

          {page.sections.map((s, i) => (
            <div key={i} data-reveal="" style={{ marginBottom: 'clamp(2.5rem, 6vw, 3.75rem)' }}>
              <div style={{ display: 'flex', alignItems: 'baseline', gap: '0.9rem', marginBottom: '1.1rem' }}>
                <span style={{ fontFamily: 'var(--font-fraunces), serif', fontSize: '1.05rem', color: accent, flexShrink: 0 }}>0{i + 1}</span>
                <h2 style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 500, fontSize: 'clamp(1.5rem, 1.2rem + 1.3vw, 2.1rem)', lineHeight: 1.1, letterSpacing: '-0.015em', margin: 0, paddingLeft: '0.9rem', borderLeft: `3px solid ${accent}` }}>
                  {s.title}
                </h2>
              </div>

              {meta.sectionImages?.[i] && (
                <div style={{ margin: '0 0 1.4rem', borderRadius: 6, overflow: 'hidden', aspectRatio: '16 / 9', boxShadow: '0 24px 48px -30px rgba(17,35,26,0.45)' }}>
                  <img src={meta.sectionImages[i]} alt={s.title} loading="lazy" style={{ width: '100%', height: '100%', objectFit: 'cover', display: 'block' }} />
                </div>
              )}

              {s.text && (
                <p style={{ margin: '0 0 1.2rem', color: '#46554c', lineHeight: 1.65, fontSize: '1.06rem', maxWidth: '64ch' }}>{s.text}</p>
              )}

              {s.bullets && s.bullets.length > 0 && (
                <ul style={{ display: 'grid', gap: '0.7rem', margin: '0 0 0.4rem', padding: 0, listStyle: 'none' }}>
                  {s.bullets.map((b, j) => (
                    <li key={j} style={{ position: 'relative', paddingLeft: '1.6rem', color: '#46554c', lineHeight: 1.55, maxWidth: '64ch' }}>
                      <span style={{ position: 'absolute', left: 0, top: '0.62em', width: 8, height: 8, borderRadius: '50%', background: accent }} />
                      {b}
                    </li>
                  ))}
                </ul>
              )}

              {s.rows && s.rows.length > 0 && (
                <dl style={{ margin: '0.4rem 0 0', borderTop: '1px solid #ddd4c1' }}>
                  {s.rows.map((r, j) => (
                    <div key={j} style={{ display: 'grid', gridTemplateColumns: 'minmax(0, 0.9fr) minmax(0, 1.3fr)', gap: '1.2rem', padding: '0.85rem 0', borderBottom: '1px solid #ddd4c1', alignItems: 'baseline' }}>
                      <dt style={{ fontWeight: 600, color: '#1d2a21' }}>{r.label}</dt>
                      <dd style={{ margin: 0, color: '#46554c', lineHeight: 1.5 }}>{r.value}</dd>
                    </div>
                  ))}
                </dl>
              )}

              {s.priceTable && (
                <div style={{ margin: '0.4rem 0 0', overflowX: 'auto' }}>
                  <table style={{ width: '100%', borderCollapse: 'collapse' }}>
                    <thead>
                      <tr>
                        <th style={{ textAlign: 'left', fontSize: '0.72rem', letterSpacing: '0.1em', textTransform: 'uppercase', color: '#6a7a6f', fontWeight: 600, padding: '0 0.9rem 0.65rem 0', borderBottom: '2px solid #d8cfba' }}>{s.priceTable.headConcept}</th>
                        <th style={{ textAlign: 'right', fontSize: '0.72rem', letterSpacing: '0.1em', textTransform: 'uppercase', color: '#6a7a6f', fontWeight: 600, padding: '0 0.9rem 0.65rem', borderBottom: '2px solid #d8cfba', whiteSpace: 'nowrap' }}>{s.priceTable.headGeneral}</th>
                        <th style={{ textAlign: 'right', fontSize: '0.72rem', letterSpacing: '0.1em', textTransform: 'uppercase', color: accent, fontWeight: 700, padding: '0 0 0.65rem 0.9rem', borderBottom: `2px solid ${accent}`, whiteSpace: 'nowrap' }}>{s.priceTable.headReduced}</th>
                      </tr>
                    </thead>
                    <tbody>
                      {s.priceTable.rows.map((r, j) => (
                        <tr key={j}>
                          <td style={{ padding: '0.8rem 0.9rem 0.8rem 0', borderBottom: '1px solid #ddd4c1', color: '#1d2a21', fontWeight: 500 }}>{r.concept}</td>
                          <td style={{ padding: '0.8rem 0.9rem', borderBottom: '1px solid #ddd4c1', color: '#46554c', textAlign: 'right', whiteSpace: 'nowrap' }}>{r.general}</td>
                          <td style={{ padding: '0.8rem 0 0.8rem 0.9rem', borderBottom: '1px solid #ddd4c1', color: accent, fontWeight: 700, textAlign: 'right', whiteSpace: 'nowrap' }}>{r.reduced}</td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              )}

              {s.note && (
                <p style={{ margin: '1.2rem 0 0', padding: '0.95rem 1.2rem', background: '#ece4d3', borderLeft: `4px solid ${accent}`, borderRadius: '0 8px 8px 0', fontSize: '0.92rem', color: '#46554c', lineHeight: 1.55 }}>
                  {s.note}
                </p>
              )}
            </div>
          ))}
        </div>
      </section>

      {/* GALLERY */}
      {meta.gallery.length > 0 && (
        <section style={{ background: '#ebe3d2', padding: 'clamp(3rem, 7vw, 5rem) 0' }}>
          <div style={{ maxWidth: 1280, margin: '0 auto', padding: '0 clamp(1.25rem, 4vw, 3rem)' }}>
            <p data-reveal="" style={{ fontSize: '0.76rem', fontWeight: 600, letterSpacing: '0.24em', textTransform: 'uppercase', color: accent, margin: '0 0 1.5rem' }}>{ui.galleryLabel}</p>
            <div className="anim-gallery gallery-grid" style={{ display: 'grid', gap: '0.9rem', gridTemplateColumns: 'repeat(auto-fit, minmax(240px, 1fr))' }}>
              {meta.gallery.map((src, i) => (
                <div key={i} className="anim-gallery-item" style={{ position: 'relative', overflow: 'hidden', borderRadius: 4, aspectRatio: '4 / 3' }}>
                  <img src={src} alt={page.hero.title} loading="lazy" style={{ position: 'absolute', inset: 0, width: '100%', height: '100%', objectFit: 'cover' }} />
                </div>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* CLOSING IMAGE */}
      {meta.closingImage && (
        <section data-reveal="" style={{ background: '#f4efe4', padding: '0 0 clamp(3rem, 7vw, 5rem)' }}>
          <div style={{ maxWidth: 1280, margin: '0 auto', padding: '0 clamp(1.25rem, 4vw, 3rem)' }}>
            <div style={{ borderRadius: 6, overflow: 'hidden', aspectRatio: '21 / 9', boxShadow: '0 34px 66px -34px rgba(17,35,26,0.5)' }}>
              <img src={meta.closingImage} alt={page.hero.title} loading="lazy" style={{ width: '100%', height: '100%', objectFit: 'cover', display: 'block' }} />
            </div>
          </div>
        </section>
      )}

      {/* NEXT ADVENTURE */}
      <section style={{ background: '#f4efe4', padding: 'clamp(3rem, 7vw, 5rem) 0', borderTop: '1px solid #e0d8c6' }}>
        <div style={{ maxWidth: 1280, margin: '0 auto', padding: '0 clamp(1.25rem, 4vw, 3rem)' }}>
          <a href={nextHref} className="anim-next" style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', gap: '1.5rem', flexWrap: 'wrap', textDecoration: 'none', color: 'inherit' }}>
            <div>
              <span style={{ fontSize: '0.76rem', fontWeight: 600, letterSpacing: '0.2em', textTransform: 'uppercase', color: '#6a7a6f' }}>{ui.nextLabel}</span>
              <p style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 500, fontSize: 'clamp(1.6rem, 1.2rem + 1.6vw, 2.6rem)', lineHeight: 1.05, letterSpacing: '-0.015em', margin: '0.3rem 0 0' }}>{nextName}</p>
            </div>
            <span style={{ fontFamily: 'var(--font-fraunces), serif', fontSize: 'clamp(2rem, 3vw, 3rem)', color: accent }}>→</span>
          </a>
        </div>
      </section>

      {/* CONTACT */}
      <section id="contacto" style={{ position: 'relative', overflow: 'hidden', color: '#f7f3ea', padding: 'clamp(4.5rem, 11vw, 8rem) 0' }}>
        <img src="/img/plazaola-03.jpg" alt="" aria-hidden="true" style={{ position: 'absolute', inset: 0, width: '100%', height: '100%', objectFit: 'cover', zIndex: 0 }} />
        <div style={{ position: 'absolute', inset: 0, zIndex: 1, background: 'linear-gradient(120deg, rgba(17,35,26,0.92) 0%, rgba(17,35,26,0.78) 45%, rgba(29,84,112,0.62) 100%)' }} />
        <div data-reveal="" style={{ position: 'relative', zIndex: 2, maxWidth: 1280, margin: '0 auto', padding: '0 clamp(1.25rem, 4vw, 3rem)' }}>
          <p style={{ fontSize: '0.76rem', fontWeight: 600, letterSpacing: '0.24em', textTransform: 'uppercase', color: '#8fc7a6', margin: '0 0 1.2rem' }}>{ui.contactKicker}</p>
          <h2 style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 500, fontSize: 'clamp(2rem, 1.4rem + 3vw, 3.8rem)', lineHeight: 1.0, letterSpacing: '-0.02em', margin: 0, maxWidth: '14ch' }}>{ui.contactTitle}</h2>
          <p style={{ margin: '1.3rem 0 0', maxWidth: '52ch', fontSize: '1.12rem', lineHeight: 1.55, color: 'rgba(247,243,234,0.88)' }}>{ui.contactBody}</p>
          <div style={{ marginTop: '2rem', display: 'flex', flexWrap: 'wrap', gap: '0.9rem' }}>
            <a href={waHref} target="_blank" rel="noopener noreferrer" style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', fontWeight: 600, fontSize: '1rem', color: '#ffffff', background: '#e08a3c', padding: '0.9rem 1.6rem', borderRadius: '999px' }}>
              {ui.ctaWhatsapp}
            </a>
            <a href={CONTACT.tel1} style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', fontWeight: 600, fontSize: '1rem', color: '#f7f3ea', background: 'rgba(247,243,234,0.06)', border: '1.5px solid rgba(247,243,234,0.5)', padding: '0.9rem 1.6rem', borderRadius: '999px' }}>
              {ui.ctaCall} · {CONTACT.phone1}
            </a>
          </div>
          <p style={{ margin: '1.9rem 0 0', fontSize: '0.98rem', color: 'rgba(247,243,234,0.82)' }}>
            <strong style={{ color: '#f0a85a' }}>{ui.season}.</strong> {ui.seasonDetail}
          </p>
        </div>
      </section>

      <Footer lang={lang} />
      <WhatsAppFab href={waHref} />
    </div>
  )
}

export default function AventuraPage() {
  return (
    <Suspense fallback={<div style={{ minHeight: '100vh', background: '#11231a' }} />}>
      <ActivityContent />
    </Suspense>
  )
}
