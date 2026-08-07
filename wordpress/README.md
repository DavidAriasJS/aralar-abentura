# Tema WordPress — Aralar Abentura

Tema clásico a medida que replica el diseño desarrollado en Next.js 15 de este mismo
repositorio. Verificado sobre **WordPress 7.0.2 / PHP 8.3**.

Carpeta del tema: `aralar-abentura/` → se instala en `wp-content/themes/aralar-abentura/`.

## Qué incluye

- **Portada** (`front-page.php`) — hero, quiénes somos, las tres aventuras, público y contacto.
- **Tres páginas de actividad** en `/aventura/beigorri`, `/aventura/plazaola` y
  `/aventura/larraun`, con las mismas URLs que la versión Next.js.
- **Trilingüe** (castellano, euskera, inglés) con todo el contenido de `lib/content.ts` portado.
- **SEO/GEO**: title, meta description, canonical, hreflang, Open Graph, Twitter Card,
  JSON-LD (LocalBusiness, WebSite, TouristAttraction, BreadcrumbList, FAQPage) y las tres
  URLs de actividad añadidas a `wp-sitemap.xml`.
- **Animaciones**: GSAP 3.15 + ScrollTrigger y scroll suave con Lenis 1.3.25, vendorizados
  en `assets/js/vendor/` (sin CDN), respetando `prefers-reduced-motion`.

## Instalación

1. **Escritorio → Apariencia → Temas → Añadir tema → Subir tema** y sube el `.zip`.
   (O copia la carpeta `aralar-abentura/` a `wp-content/themes/`.)
2. Actívalo.
3. **Ajustes → Enlaces permanentes**: elige cualquier estructura distinta de «Simple»
   (p. ej. *Nombre de la entrada*) y guarda. Las rutas `/aventura/...` necesitan
   enlaces permanentes «bonitos». El tema refresca las reglas al activarse, pero guardar
   aquí lo garantiza.
4. **Ajustes → Lectura**: la portada puede quedarse en «Tus últimas entradas»; el tema usa
   `front-page.php` en cualquier caso. Si prefieres una página estática, también funciona.

Nada más. El contenido no se administra desde el escritorio: va en `inc/content.php`
(ver «Editar contenido»).

## Estructura

```
aralar-abentura/
├── style.css                  Cabecera del tema + TODA la hoja de estilos
├── screenshot.jpg             Miniatura del escritorio (1200×900, la portada)
├── tools/build-webp.sh        Regenera las variantes WebP de las imágenes
├── functions.php              Arranque: assets, rewrite de /aventura/{id}, routing
├── index.php                  Plantilla de reserva (404 y contenido añadido después)
├── header.php · footer.php    Header fijo, footer y FAB de WhatsApp
├── front-page.php             Portada
├── template-parts/
│   └── activity.php           Página de actividad
├── inc/
│   ├── content.php            Todo el contenido, en los tres idiomas
│   ├── helpers.php            Idioma activo, URLs, enlaces de WhatsApp
│   └── seo.php                Metadatos, JSON-LD, hreflang, sitemap
└── assets/
    ├── img/                   Las 20 imágenes del proyecto
    ├── og-image.jpg · icon.svg
    └── js/
        ├── app.js             Header, Lenis y revelados GSAP
        └── vendor/            gsap.min.js · ScrollTrigger.min.js · lenis.min.js
```

## Editar contenido

Todo el texto vive en `inc/content.php`, en arrays paralelos a los del proyecto Next.js:

| Función | Contenido |
| --- | --- |
| `ab_home_content()` | Portada completa, por idioma |
| `ab_activity_detail()` | Páginas de actividad (secciones, tablas, notas), por idioma |
| `ab_activity_meta()` | Color de acento e imágenes de cada actividad |
| `ab_ui_strings()` | Cadenas de interfaz |
| `ab_contact()` | Teléfonos, email y número de WhatsApp |
| `ab_seo_activity_data()` | Títulos, descripciones y FAQ para SEO |

Cada una pasa por un filtro homónimo, así que se puede sobreescribir desde un plugin o
child theme sin editar el tema:

```php
add_filter( 'ab_contact', function ( $c ) {
    $c['phone1'] = '600 000 000';
    return $c;
} );
```

## Forma de las URLs

Las páginas de actividad son `/aventura/beigorri/` **con barra final**, que es la forma
que el sitio ya tiene indexada. Las versiones sin barra devuelven un **301** a la
canónica, preservando el idioma (`/aventura/beigorri?lang=eu` → `/aventura/beigorri/?lang=eu`).
Así hay una sola URL válida por página y activar este tema no cambia ninguna URL respecto
al tema que había en producción.

## Imágenes

Las fotos se sirven en **WebP con `srcset`**, en cuatro anchos (640, 1024, 1440 y 2000 px),
envueltas en `<picture>` con el JPEG original como reserva para navegadores sin soporte de
WebP. Cada visitante descarga **una sola** variante, la que corresponde a su pantalla.

Al añadir o cambiar una foto hay que regenerar las variantes:

```bash
bash tools/build-webp.sh      # requiere: brew install webp
```

En las plantillas no se escriben etiquetas `<img>` a mano: se usa el helper

```php
echo ab_picture( 'img/beigorri-01.jpg', 'Texto alternativo', array(
    'sizes' => '(min-width: 900px) 600px, 100vw',
) );
```

El parámetro `sizes` es importante: le dice al navegador **qué ancho ocupará la imagen** para
que elija bien la variante. Si se añade una imagen en un contexto nuevo, hay que calcularlo
según el contenedor. Las imágenes prioritarias (los *hero*, que son el LCP) llevan
`'fetchpriority' => 'high'` y no se difieren.

> El tema pesa 28 MB en disco porque guarda los JPEG originales **y** las 65 variantes. Es
> el precio de que cada visita descargue lo mínimo; el zip resultante ronda los 29 MB, así
> que si el hosting limita la subida por el escritorio, hay que subirlo por SFTP.

## Idiomas

El idioma se resuelve **en servidor** con `?lang=eu` / `?lang=en` (castellano sin
parámetro). Cada URL entrega el HTML ya traducido, con su `<html lang>` y sus `hreflang`
correctos.

> Si el hosting tiene caché de página, hay que asegurarse de que **varía por query
> string**; si la ignora, servirá el castellano cacheado a todos los idiomas.

## Correcciones respecto a la versión Next.js

Al portar aparecieron tres cosas que estaban mal en el original y se han corregido:

1. **hreflang inservible.** En la portada, los cuatro `hreflang` apuntaban a la misma URL
   (Next descartaba el query string) y, además, `?lang=eu` no cambiaba nada porque
   `HomeClient` fijaba el idioma en `useState('es')`. Ahora cada URL alternativa sirve
   realmente ese idioma.
2. **`<html lang>` siempre `"es"`**, incluso mostrando euskera o inglés. Ahora acompaña al
   idioma servido.
3. **Horario del JSON-LD falso.** Había un único `openingHoursSpecification` de 10:00 a
   19:00 sin días, cuando cierra de 13:00 a 16:00 y solo abre ciertos días. Ahora son
   cuatro tramos con `dayOfWeek`, según el propio apartado de horarios de Beigorri.

Además, dos detalles menores: el indicador de scroll del hero estaba desplazado 12 px a la
derecha (la animación `transform` anulaba su centrado) y ahora queda centrado; y ese mismo
indicador, marcado `aria-hidden`, ya no es enfocable con el tabulador.

## Pendiente / decisiones que requieren tu criterio

- **Coordenadas sin verificar.** `43.0012, -1.8838` viene heredado del proyecto Next.js y
  no está comprobado sobre mapa. Además se reutiliza igual para las tres actividades,
  cuando Beigorri está en el robledal de Aritzalde y el kayak sale de la presa de Alli.
  Se corrigen con el filtro `ab_geo` (recibe el slug de la actividad).
- **`sameAs` vacío — pendiente para cuando haya redes.** A julio de 2026 el negocio no
  tiene perfiles sociales; confirmado con el cliente. Cuando los tenga, se añaden en el
  array de `ab_same_as()`, en `inc/seo.php` (está comentado y señalizado ahí mismo);
  no hace falta tocar nada más. Alternativa sin editar el tema:
  `add_filter( 'ab_same_as', fn() => [ 'https://instagram.com/...' ] );`
- **Meta de eu/en.** Los títulos y descripciones curados existen solo en castellano; para
  euskera e inglés se usa el propio contenido traducido de la página (título y subtítulo
  del hero). Funciona, pero mejoraría con textos SEO escritos a propósito.
- **FAQ solo en castellano.** El `FAQPage` únicamente se emite en la versión castellana,
  que es el idioma en que están escritas las preguntas.
- **Fuentes desde Google Fonts.** Fraunces y Outfit se cargan desde la CDN. Autoalojarlas
  en `assets/fonts/` quitaría la dependencia externa y la consideración de RGPD.
- **Peso del JavaScript.** Este tema replica el original con GSAP + ScrollTrigger + Lenis:
  **136 KB** de librerías. El tema que había en producción conseguía revelados muy
  parecidos con IntersectionObserver y transiciones CSS en **1,7 KB**, aunque sin el
  scroll suave de Lenis. Se ha mantenido GSAP por fidelidad al diseño original; si en
  algún momento pesa más la velocidad que el scroll suave, la vía es sustituir
  `assets/js/app.js` por un IntersectionObserver y quitar los tres `wp_enqueue_script`
  de `vendor/` en `functions.php`.

## Verificación realizada

Comparación automatizada contra el proyecto Next.js (`next dev`), con
`prefers-reduced-motion` forzado en ambos para que ninguno anime y el diff sea
determinista, en 1440×900 y 390×844:

| Página | Alto Next | Alto WP | Píxeles distintos (desktop / móvil) |
| --- | --- | --- | --- |
| Portada | 4966 | 4966 | 0,06 % / 0,15 % |
| Beigorri | 6560 | 6560 | 0,03 % / 0,09 % |
| Plazaola | 5328 | 5328 | 0,04 % / 0,09 % |
| Larraun | 5618 | 5618 | 0,04 % / 0,12 % |

Alturas idénticas al píxel, sección por sección. El residuo, inspeccionado recortando las
bandas que difieren, es: el indicador de scroll recentrado (12 px), el badge de desarrollo
que Next inyecta en `next dev` (no existe en producción) y diferencias de antialiasing en
los títulos Fraunces por servirse desde CDN en vez de autoalojados.

Comprobado también: `/aventura/inventada` devuelve 404, las URLs sin barra final devuelven
301 a la canónica preservando el idioma, los tres idiomas sirven HTML traducido, el JSON-LD
parsea y `wp-sitemap.xml` incluye las tres actividades. Sin avisos ni errores en
`debug.log` con `WP_DEBUG` activado.

El contenido se verificó volcando los arrays de `inc/content.php` a JSON y comparándolos
con `lib/content.ts` hoja por hoja: **807 hojas, 0 valores distintos**. Las únicas
diferencias son 9 `waMessage` duplicados dentro de `home.activities.items[]` que el
original tampoco usaba, y 9 cadenas añadidas para el 404 y el selector de idioma.

### Cambios de la 1.0.5

Optimización de imágenes (PERF-02 de la auditoría) y arreglos de SEO detectados en ella:

- **WebP con `srcset`** en cuatro anchos, con `<picture>` y JPEG de reserva. Medido contra
  producción, con todas las imágenes diferidas forzadas a cargar:

  | Página | Antes | Ahora | Ahorro |
  | --- | --- | --- | --- |
  | Portada (escritorio) | 4222 KB | 1020 KB | 76 % |
  | Portada (móvil) | 4222 KB | 583 KB | 86 % |
  | Beigorri (escritorio) | 4638 KB | 2057 KB | 56 % |
  | Plazaola (móvil) | 3491 KB | 358 KB | 90 % |

  Alturas idénticas al píxel en las 8 combinaciones. La diferencia de píxeles que queda
  (0,7–6,7 %) es reescalado: antes el navegador reducía un JPEG de 2000 px, ahora recibe la
  variante del tamaño justo. Comprobado por recorte que la composición es la misma.
- **Sin metadatos ni JSON-LD fuera de las vistas del tema.** Una entrada o un archivo de
  autor heredaban el `<title>`, la canónica y el `FAQPage` de la portada; se declaraba así
  una FAQ sobre contenido que no la contiene, lo que puede invalidar el resultado
  enriquecido de todo el dominio. Ahora esas páginas salen con `noindex, follow` y su
  propio título.
- **Archivos de autor y taxonomías fuera del sitemap**: `/author/admin/` ya no se anuncia.
- **Título de Plazaola** recortado de 86 a 73 caracteres, que era donde se cortaba.

### Cambios de la 1.0.2

Incorporadas las aportaciones útiles del documento `aralar-abentura-seo-fixes.md`:

- `brand` → ED+ Zerbitzuak en la organización (la empresa detrás de la marca).
- `areaServed` → «Sierra de Aralar, Lekunberri, Larraun (Nafarroa)».
- `makesOffer` en la portada, con las tres ofertas, sus precios, URLs y descripción.
- `publicAccess: true` e `isAccessibleForFree: false` en las tres actividades.
- `touristType` propio de cada actividad (antes solo a nivel de organización).
- `offers.description` con el texto real de tarifas, no solo el precio numérico.
- `isPartOf` además de `provider`, ambos apuntando a `#organization`.
- Meta description de Beigorri recortada de 168 a 159 caracteres.

No se aplicaron dos propuestas de ese documento, a propósito:

- **`SportsActivityLocation`** en vez de `LocalBusiness`: es un subtipo más específico y
  encaja bien, pero se mantiene `LocalBusiness` por ser la opción conservadora. Cambiarlo
  es una línea en `ab_schema_organization()`.
- **Acortar el title de la portada** quitando «, Navarra» (64 → 55 car.): se descarta.
  Google trunca el fragmento visualmente pero indexa el término, y la provincia es una
  palabra geográfica que conviene conservar.

Y hay que ignorar el resto de ese documento: usa el dominio sin `www`, el `@id`
`#business` (aquí es `#organization`, al que apuntan los `provider`) y rutas de imagen
`wp-content/themes/…` que no existen. Copiar y pegar de ahí rompería el grafo.

### Cambios de la 1.0.1

- URLs de actividad con barra final y 301 desde la versión sin barra, para no alterar
  ninguna URL ya indexada por el tema anterior.
- `og:image:alt` añadido (lo emitía el tema de producción y aquí faltaba).
- El año del pie se calcula, ya no está fijo en 2026.

## Despliegue a producción

Sube **`aralar-abentura-v2.zip`**, no `aralar-abentura.zip`.

El tema que hay en producción se llama igual y ocupa la carpeta `aralar-abentura`, así que
el paquete de despliegue usa carpeta `aralar-abentura-v2` y nombre «Aralar Abentura v2».
Con eso se instala **al lado** del actual sin sobrescribirlo, los dos se distinguen en
Apariencia → Temas, y volver atrás es un clic. Probado: instalado por zip sobre un
WordPress con el tema antiguo activo, sin conflicto.

> `aralar-abentura.zip` (carpeta y nombre limpios) queda para más adelante: cuando el
> tema viejo se borre y quieras dejar el nombre sin el «v2». Es renombrar la carpeta y
> la línea `Theme Name:` de `style.css`.

Pasos:

1. **Copia de seguridad** de archivos y base de datos.
2. Sube `aralar-abentura-v2.zip` en **Apariencia → Temas → Añadir → Subir tema**.
   - Pesa 14 MB (casi todo imágenes). Si el hosting rechaza la subida por tamaño, súbelo
     por SFTP descomprimido a `wp-content/themes/aralar-abentura-v2/`.
3. **Actívalo.**
4. **Ajustes → Enlaces permanentes → Guardar** (refresca las reglas de `/aventura/...`).
5. Comprueba, en este orden:
   - `/aventura/beigorri/`, `/plazaola/`, `/larraun/` → 200 y con su diseño.
   - `/aventura/beigorri` (sin barra) → 301 a la versión con barra.
   - `/?lang=eu` y `/?lang=en` → contenido traducido.
   - Una URL inventada → 404 (no la portada).
   - `wp-sitemap.xml` → aparece `wp-sitemap-aventuras-1.xml` con las tres URLs.
   - El JSON-LD en https://search.google.com/test/rich-results
   - El icono del sitio y el aviso de cookies/analítica, si hubiera plugins implicados.
6. Si algo va mal: **Apariencia → Temas → activar «Aralar Abentura»** (el antiguo, que
   sigue instalado) y guardar enlaces permanentes. No hay migración de datos, así que la
   vuelta atrás es limpia — probado en el entorno local: el tema anterior vuelve a servir
   portada y actividades sin tocar nada más.

> El tema no usa menús, widgets ni campos personalizados, y no toca la base de datos más
> allá de las reglas de reescritura. Nada de lo que haya en el gestor se pierde al cambiar.

## Entorno de pruebas local

> ⚠️ La carpeta del tema se monta **en solo lectura** (`:ro`) a propósito. Es un bind mount
> contra el código fuente real, así que un `wp theme delete aralar-abentura` ejecutado
> dentro del contenedor borraría los archivos del disco, no solo los del contenedor.
> Con `:ro` ese borrado falla en vez de destruir el fuente.


`docker-compose.yml` levanta WordPress 7.0.2 + MariaDB con el tema montado:

```bash
docker compose up -d
docker compose exec -T cli wp --path=/var/www/html core install \
  --url=http://localhost:8088 --title="Aralar Abentura" \
  --admin_user=admin --admin_password=admin123 \
  --admin_email=info@aralarabentura.eus --skip-email
docker compose exec -T cli wp --path=/var/www/html rewrite structure '/%postname%/'
docker compose exec -T cli wp --path=/var/www/html theme activate aralar-abentura
```

→ http://localhost:8088 (escritorio en `/wp-admin`, `admin` / `admin123`).
