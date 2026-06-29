'use client'

import { useState, useEffect } from 'react'
import { gsap } from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'
import Header from '@/components/Header'
import Footer from '@/components/Footer'
import WhatsAppFab from '@/components/WhatsAppFab'
import { HOME_CONTENT, CONTACT, type Lang } from '@/lib/content'

const ACCENT_COLORS = ['#2c6c4a', '#cf762b', '#1d5470'] as const

export default function HomePage() {
  const [lang, setLang] = useState<Lang>('es')
  const [scrolled, setScrolled] = useState(false)

  // Header scroll state
  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 64)
    window.addEventListener('scroll', onScroll, { passive: true })
    return () => window.removeEventListener('scroll', onScroll)
  }, [])

  // GSAP scroll animations (hero handled by CSS — no JS dependency)
  useEffect(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

    gsap.registerPlugin(ScrollTrigger)

    const ctx = gsap.context(() => {
      // ── Generic scroll-reveal (fromTo: valores explícitos) ────────────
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

      // ── Actividades: slide lateral alternado ──────────────────────────
      gsap.utils.toArray<Element>('.anim-slide-left').forEach((el) => {
        gsap.fromTo(
          el,
          { opacity: 0, x: -60 },
          { opacity: 1, x: 0, duration: 0.9, ease: 'power2.out',
            scrollTrigger: { trigger: el, start: 'top 86%', toggleActions: 'play none none none' } }
        )
      })
      gsap.utils.toArray<Element>('.anim-slide-right').forEach((el) => {
        gsap.fromTo(
          el,
          { opacity: 0, x: 60 },
          { opacity: 1, x: 0, duration: 0.9, ease: 'power2.out',
            scrollTrigger: { trigger: el, start: 'top 86%', toggleActions: 'play none none none' } }
        )
      })

      // ── Chips audiencia: stagger back-out ────────────────────────────
      gsap.fromTo(
        '.anim-chip',
        { opacity: 0, y: 20, scale: 0.86 },
        {
          opacity: 1, y: 0, scale: 1,
          duration: 0.45, ease: 'back.out(1.7)',
          stagger: { each: 0.07 },
          scrollTrigger: { trigger: '.anim-chips', start: 'top 88%', toggleActions: 'play none none none' },
        }
      )
    })

    return () => ctx.revert()
  }, [])

  const t = HOME_CONTENT[lang]
  const waHero = CONTACT.wa(t.hero.waMessage)
  const waContact = CONTACT.wa(t.contact.waMessage)

  const navLinks = [
    { href: '/#aventuras', label: t.nav.activities },
    { href: '/#nosotros', label: t.nav.about },
    { href: '/#contacto', label: t.nav.contact },
  ]

  return (
    <div style={{ fontFamily: 'var(--font-outfit), system-ui, sans-serif', color: '#16201a', background: '#f4efe4' }}>
      <Header lang={lang} setLang={setLang} scrolled={scrolled} waHref={waHero} bookLabel={t.hero.ctaPrimary} navLinks={navLinks} />

      {/* HERO */}
      <section id="top" style={{ position: 'relative', minHeight: 'min(100vh, 880px)', display: 'flex', alignItems: 'flex-end', overflow: 'hidden', color: '#f7f3ea' }}>
        <img
          src="/img/beigorri-01.jpg"
          alt="Hayedo de la Sierra de Aralar"
          style={{ position: 'absolute', inset: 0, width: '100%', height: '100%', objectFit: 'cover', zIndex: 0, animation: 'ab-kenburns 14s ease-out forwards' }}
        />
        <div style={{ position: 'absolute', inset: 0, zIndex: 1, background: 'linear-gradient(180deg, rgba(17,35,26,0.62) 0%, rgba(17,35,26,0.18) 32%, rgba(17,35,26,0.40) 64%, rgba(13,28,20,0.92) 100%)' }} />

        <div style={{ position: 'relative', zIndex: 2, width: '100%', maxWidth: 1280, margin: '0 auto', padding: 'clamp(7rem, 16vh, 10rem) clamp(1.25rem, 4vw, 3rem) clamp(3rem, 7vh, 5rem)' }}>
          {/* className="hero-text" → GSAP stagger on mount */}
          <p className="hero-text" style={{ fontSize: '0.8rem', fontWeight: 600, letterSpacing: '0.3em', textTransform: 'uppercase', color: '#c9e3d2', margin: '0 0 1.6rem' }}>
            {t.hero.kicker}
          </p>
          <h1 className="hero-text" style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 500, fontSize: 'clamp(3rem, 1.2rem + 8vw, 8rem)', lineHeight: 0.94, letterSpacing: '-0.025em', margin: 0, maxWidth: '16ch' }}>
            {t.hero.titlePre}
            <em style={{ fontStyle: 'italic', color: '#f0a85a' }}>{t.hero.titleHighlight}</em>
            {t.hero.titlePost}
          </h1>
          <p className="hero-text" style={{ margin: '1.8rem 0 0', fontSize: 'clamp(1.05rem, 0.95rem + 0.5vw, 1.4rem)', maxWidth: '44ch', lineHeight: 1.5, color: 'rgba(247,243,234,0.9)' }}>
            {t.hero.subtitle}
          </p>

          <div className="hero-text" style={{ marginTop: '2.4rem', display: 'flex', flexWrap: 'wrap', gap: '0.9rem' }}>
            <a href={waHero} target="_blank" rel="noopener noreferrer" style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', fontWeight: 600, fontSize: '1rem', color: '#ffffff', background: '#e08a3c', padding: '0.95rem 1.7rem', borderRadius: '999px' }}>
              {t.hero.ctaPrimary}
            </a>
            <a href="#aventuras" style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', fontWeight: 600, fontSize: '1rem', color: '#f7f3ea', background: 'rgba(247,243,234,0.08)', border: '1.5px solid rgba(247,243,234,0.5)', padding: '0.95rem 1.7rem', borderRadius: '999px', backdropFilter: 'blur(4px)' }}>
              {t.hero.ctaSecondary} →
            </a>
          </div>

          {/* index strip */}
          <div className="hero-text" style={{ marginTop: 'clamp(3rem, 8vh, 5.5rem)', borderTop: '1px solid rgba(247,243,234,0.25)', paddingTop: '1.4rem', display: 'flex', flexWrap: 'wrap', gap: 'clamp(1.5rem, 5vw, 4rem)' }}>
            {['Beigorri Abentura Parkea', 'Plazaola Biziz Bizi', 'Larraun Kayak'].map((name, i) => (
              <div key={name} style={{ display: 'flex', alignItems: 'baseline', gap: '0.7rem' }}>
                <span style={{ fontFamily: 'var(--font-fraunces), serif', fontSize: '0.9rem', color: '#f0a85a' }}>0{i + 1}</span>
                <span style={{ fontSize: '0.92rem', letterSpacing: '0.02em', color: 'rgba(247,243,234,0.85)' }}>{name}</span>
              </div>
            ))}
          </div>
        </div>

        {/* scroll indicator */}
        <a className="hero-text" href="#nosotros" aria-hidden="true" style={{ position: 'absolute', left: '50%', bottom: '1.5rem', zIndex: 2, transform: 'translateX(-50%)', width: 24, height: 38, border: '2px solid rgba(247,243,234,0.45)', borderRadius: '999px' }}>
          <span style={{ position: 'absolute', top: 7, left: '50%', width: 4, height: 7, background: '#f7f3ea', borderRadius: '999px', animation: 'ab-scrolldot 1.6s ease-in-out infinite' }} />
        </a>
      </section>

      {/* INTRO */}
      <section id="nosotros" style={{ background: '#f4efe4', padding: 'clamp(4.5rem, 10vw, 8rem) 0' }}>
        <div style={{ maxWidth: 1280, margin: '0 auto', padding: '0 clamp(1.25rem, 4vw, 3rem)', display: 'grid', gap: 'clamp(2.5rem, 6vw, 5rem)', gridTemplateColumns: 'repeat(auto-fit, minmax(320px, 1fr))', alignItems: 'start' }}>
          <div data-reveal="">
            <p style={{ fontSize: '0.76rem', fontWeight: 600, letterSpacing: '0.24em', textTransform: 'uppercase', color: '#2c6c4a', margin: '0 0 1.2rem' }}>{t.intro.kicker}</p>
            <h2 style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 500, fontSize: 'clamp(2rem, 1.3rem + 2.6vw, 3.4rem)', lineHeight: 1.05, letterSpacing: '-0.02em', margin: 0, maxWidth: '18ch' }}>{t.intro.title}</h2>
            <p style={{ margin: '1.5rem 0 0', fontSize: 'clamp(1.05rem, 1rem + 0.4vw, 1.25rem)', lineHeight: 1.6, color: '#46554c', maxWidth: '50ch' }}>{t.intro.body}</p>
          </div>
          <div style={{ display: 'grid', gap: 0 }}>
            {t.intro.points.map((p, i) => (
              <div key={i} data-reveal="" style={{ display: 'flex', gap: '1.3rem', alignItems: 'flex-start', padding: '1.5rem 0', borderTop: '1px solid #e0d8c6' }}>
                <span style={{ fontFamily: 'var(--font-fraunces), serif', fontSize: '1.05rem', color: '#e08a3c', flexShrink: 0, paddingTop: '0.15rem' }}>0{i + 1}</span>
                <div>
                  <h3 style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 600, fontSize: '1.25rem', margin: '0 0 0.35rem' }}>{p.title}</h3>
                  <p style={{ margin: 0, color: '#46554c', lineHeight: 1.55 }}>{p.text}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ACTIVITIES */}
      <section id="aventuras" style={{ background: '#ebe3d2', padding: 'clamp(4.5rem, 10vw, 8rem) 0' }}>
        <div style={{ maxWidth: 1280, margin: '0 auto', padding: '0 clamp(1.25rem, 4vw, 3rem)' }}>
          <header data-reveal="" style={{ maxWidth: '60ch', marginBottom: 'clamp(3rem, 7vw, 5rem)' }}>
            <p style={{ fontSize: '0.76rem', fontWeight: 600, letterSpacing: '0.24em', textTransform: 'uppercase', color: '#2c6c4a', margin: '0 0 1.2rem' }}>{t.activities.kicker}</p>
            <h2 style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 500, fontSize: 'clamp(2.1rem, 1.3rem + 3vw, 3.8rem)', lineHeight: 1.03, letterSpacing: '-0.02em', margin: 0 }}>{t.activities.title}</h2>
            <p style={{ margin: '1.2rem 0 0', fontSize: '1.15rem', color: '#46554c' }}>{t.activities.intro}</p>
          </header>

          <div style={{ display: 'grid', gap: 'clamp(3.5rem, 8vw, 6.5rem)' }}>
            {t.activities.items.map((item, i) => {
              const accent = ACCENT_COLORS[i]
              const imgSrc = i === 0 ? '/img/beigorri-03.jpg' : i === 1 ? '/img/plazaola-01.jpg' : null
              const isReversed = i === 1
              const detailHref = `/aventura/${['beigorri', 'plazaola', 'larraun'][i]}?lang=${lang}`
              // alternate slide direction: left/right/left
              const slideClass = i === 1 ? 'anim-slide-right' : 'anim-slide-left'

              return (
                <article key={i} id={['beigorri', 'plazaola', 'larraun'][i]} className={slideClass} style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: 'clamp(2rem, 5vw, 4.5rem)', alignItems: 'center' }}>
                  {/* image / placeholder */}
                  <div className="act-img" style={{ order: isReversed ? 2 : undefined, position: 'relative', borderRadius: 4, overflow: 'hidden', aspectRatio: '4 / 3.2', ...(imgSrc ? {} : { background: `${accent}`, backgroundImage: 'repeating-linear-gradient(135deg, rgba(255,255,255,0.06) 0 14px, transparent 14px 28px)' }) }}>
                    {imgSrc ? (
                      <img src={imgSrc} alt={item.name} style={{ position: 'absolute', inset: 0, width: '100%', height: '100%', objectFit: 'cover' }} />
                    ) : (
                      <div style={{ position: 'absolute', inset: 0, display: 'flex', flexDirection: 'column', alignItems: 'center', justifyContent: 'center', gap: '0.5rem', textAlign: 'center', padding: '1.5rem' }}>
                        <span style={{ fontFamily: 'ui-monospace, SFMono-Regular, Menlo, monospace', fontSize: '0.78rem', letterSpacing: '0.08em', color: 'rgba(247,243,234,0.92)' }}>[ FOTO PENDIENTE ]</span>
                        <span style={{ fontFamily: 'ui-monospace, SFMono-Regular, Menlo, monospace', fontSize: '0.72rem', letterSpacing: '0.04em', color: 'rgba(247,243,234,0.7)', maxWidth: '24ch' }}>kayak en el río Larraun · cascada de Ixkier</span>
                      </div>
                    )}
                    <span style={{ position: 'absolute', top: '1.1rem', left: '1.1rem', fontFamily: 'var(--font-fraunces), serif', fontSize: '2.6rem', lineHeight: 1, color: '#f7f3ea', textShadow: '0 2px 14px rgba(0,0,0,0.4)' }}>0{i + 1}</span>
                  </div>

                  {/* text */}
                  <div className="act-text" style={{ order: isReversed ? 1 : undefined }}>
                    <p style={{ fontSize: '0.72rem', fontWeight: 700, letterSpacing: '0.14em', textTransform: 'uppercase', color: accent, margin: '0 0 0.7rem' }}>{item.kicker}</p>
                    <h3 style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 500, fontSize: 'clamp(1.7rem, 1.2rem + 1.6vw, 2.6rem)', lineHeight: 1.05, letterSpacing: '-0.015em', margin: 0 }}>{item.name}</h3>
                    <p style={{ fontFamily: 'var(--font-fraunces), serif', fontStyle: 'italic', fontSize: '1.2rem', color: accent, margin: '0.5rem 0 0' }}>{item.tagline}</p>
                    <p style={{ margin: '1.2rem 0 0', color: '#46554c', lineHeight: 1.6, maxWidth: '52ch' }}>{item.desc}</p>

                    <dl style={{ margin: '1.6rem 0 0', borderTop: '1px solid #d8cfba' }}>
                      {item.facts.map((f) => (
                        <div key={f.label} style={{ display: 'flex', justifyContent: 'space-between', gap: '1rem', padding: '0.7rem 0', borderBottom: '1px solid #d8cfba', fontSize: '0.95rem' }}>
                          <dt style={{ color: '#6a7a6f' }}>{f.label}</dt>
                          <dd style={{ margin: 0, fontWeight: 600, textAlign: 'right' }}>{f.value}</dd>
                        </div>
                      ))}
                    </dl>

                    <div style={{ marginTop: '1.7rem', display: 'flex', alignItems: 'center', gap: '1.4rem', flexWrap: 'wrap' }}>
                      <p style={{ margin: 0, display: 'flex', alignItems: 'baseline', gap: '0.4rem' }}>
                        <span style={{ fontSize: '0.8rem', color: '#6a7a6f' }}>{t.activities.fromLabel}</span>
                        <span style={{ fontFamily: 'var(--font-fraunces), serif', fontSize: '1.9rem', fontWeight: 600, color: '#11231a' }}>{item.priceFrom}</span>
                        <span style={{ fontSize: '0.8rem', color: '#6a7a6f' }}>{item.priceUnit}</span>
                      </p>
                      <a href={detailHref} style={{ display: 'inline-flex', alignItems: 'center', gap: '0.45rem', fontWeight: 600, color: '#ffffff', background: accent, padding: '0.75rem 1.3rem', borderRadius: '999px' }}>
                        {item.cta} →
                      </a>
                    </div>
                  </div>
                </article>
              )
            })}
          </div>
        </div>
      </section>

      {/* AUDIENCE */}
      <section style={{ background: '#11231a', color: '#f7f3ea', padding: 'clamp(4rem, 9vw, 7rem) 0' }}>
        <div data-reveal="" style={{ maxWidth: 1280, margin: '0 auto', padding: '0 clamp(1.25rem, 4vw, 3rem)', display: 'grid', gap: 'clamp(2rem, 5vw, 4rem)', gridTemplateColumns: 'repeat(auto-fit, minmax(280px, 1fr))', alignItems: 'center' }}>
          <div>
            <p style={{ fontSize: '0.76rem', fontWeight: 600, letterSpacing: '0.24em', textTransform: 'uppercase', color: '#8fc7a6', margin: '0 0 1.2rem' }}>{t.audience.kicker}</p>
            <h2 style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 500, fontSize: 'clamp(1.9rem, 1.3rem + 2.4vw, 3.2rem)', lineHeight: 1.05, letterSpacing: '-0.02em', margin: 0 }}>{t.audience.title}</h2>
          </div>
          <ul className="anim-chips" style={{ display: 'flex', flexWrap: 'wrap', gap: '0.7rem', margin: 0, padding: 0, listStyle: 'none' }}>
            {t.audience.items.map((item) => (
              <li key={item} className="anim-chip" style={{ fontFamily: 'var(--font-fraunces), serif', fontSize: 'clamp(1.05rem, 0.95rem + 0.5vw, 1.3rem)', fontWeight: 500, color: '#f7f3ea', border: '1px solid rgba(143,199,166,0.4)', borderRadius: '999px', padding: '0.55rem 1.3rem' }}>
                {item}
              </li>
            ))}
          </ul>
        </div>
      </section>

      {/* CONTACT */}
      <section id="contacto" style={{ position: 'relative', overflow: 'hidden', color: '#f7f3ea', padding: 'clamp(5rem, 12vw, 9rem) 0' }}>
        <img src="/img/plazaola-03.jpg" alt="" aria-hidden="true" style={{ position: 'absolute', inset: 0, width: '100%', height: '100%', objectFit: 'cover', zIndex: 0 }} />
        <div style={{ position: 'absolute', inset: 0, zIndex: 1, background: 'linear-gradient(120deg, rgba(17,35,26,0.92) 0%, rgba(17,35,26,0.78) 45%, rgba(29,84,112,0.62) 100%)' }} />
        <div data-reveal="" style={{ position: 'relative', zIndex: 2, maxWidth: 1280, margin: '0 auto', padding: '0 clamp(1.25rem, 4vw, 3rem)' }}>
          <p style={{ fontSize: '0.76rem', fontWeight: 600, letterSpacing: '0.24em', textTransform: 'uppercase', color: '#8fc7a6', margin: '0 0 1.2rem' }}>{t.contact.kicker}</p>
          <h2 style={{ fontFamily: 'var(--font-fraunces), serif', fontWeight: 500, fontSize: 'clamp(2.2rem, 1.4rem + 3.4vw, 4.4rem)', lineHeight: 1.0, letterSpacing: '-0.02em', margin: 0, maxWidth: '14ch' }}>{t.contact.title}</h2>
          <p style={{ margin: '1.4rem 0 0', maxWidth: '52ch', fontSize: '1.15rem', lineHeight: 1.55, color: 'rgba(247,243,234,0.88)' }}>{t.contact.body}</p>
          <div style={{ marginTop: '2.2rem', display: 'flex', flexWrap: 'wrap', gap: '0.9rem' }}>
            <a href={waContact} target="_blank" rel="noopener noreferrer" style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', fontWeight: 600, fontSize: '1rem', color: '#ffffff', background: '#e08a3c', padding: '0.95rem 1.7rem', borderRadius: '999px' }}>
              {t.contact.ctaWhatsapp}
            </a>
            <a href={CONTACT.tel1} style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', fontWeight: 600, fontSize: '1rem', color: '#f7f3ea', background: 'rgba(247,243,234,0.06)', border: '1.5px solid rgba(247,243,234,0.5)', padding: '0.95rem 1.7rem', borderRadius: '999px' }}>
              {t.contact.ctaCall} · {CONTACT.phone1}
            </a>
          </div>
          <p style={{ margin: '2rem 0 0', fontSize: '0.98rem', color: 'rgba(247,243,234,0.82)' }}>
            <strong style={{ color: '#f0a85a' }}>{t.contact.season}.</strong> {t.contact.seasonDetail}
          </p>
        </div>
      </section>

      <Footer lang={lang} />
      <WhatsAppFab href={waContact} />
    </div>
  )
}
