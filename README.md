# Constructora RM · Sitio web

Sitio de Constructora RM (Aníbal Ramírez, familia y asociados): arquitectura, cálculo estructural y obra en Buenos Aires.

El repositorio tiene la misma web en dos formatos:

| Carpeta | Qué es | Para qué sirve |
|---|---|---|
| `/` (`index.html` + `assets/`) | Versión estática en HTML, CSS y JS, sin dependencias | Verla en el navegador, publicarla en GitHub Pages o tomarla de base |
| `wordpress/constructora-rm/` | Tema de WordPress (versión 2.1.0) | Instalarlo en el sitio de Hostinger |
| `docs/brief.md` | Brief del rediseño | Criterios de diseño y registro del material usado |

## Ver la versión estática

Abrí `index.html` en el navegador. Para que los videos carguen sin problemas, conviene servir la carpeta con un servidor local:

```bash
python3 -m http.server 8000
```

y entrar a `http://localhost:8000`.

Para publicarla con **GitHub Pages**: en el repositorio, entrá a Settings → Pages, elegí la rama `main` y la carpeta `/ (root)`.

## Instalar el tema en WordPress

1. Comprimí la carpeta `wordpress/constructora-rm` en un `.zip`, con la carpeta adentro.
2. En WordPress, andá a Apariencia → Temas → Añadir nuevo → Subir tema y elegí el zip.
3. Si ya está instalado, confirmá "Reemplazar el actual con el subido".
4. Vaciá la caché de LiteSpeed.

Si el zip supera el límite de subida del hosting, subí la carpeta `constructora-rm` a `wp-content/themes/` desde el Administrador de archivos.

La portada sale de `front-page.php` y las demás páginas usan `index.php`.

## Datos de contacto en el sitio

- WhatsApp principal: +54 9 11 2559-1891
- WhatsApp staff: +54 9 11 4058-5229
- Instagram: [@construcciones.rm_](https://www.instagram.com/construcciones.rm_/)

El formulario de contacto no envía datos a ningún servidor: arma el mensaje y abre WhatsApp. El número de destino se cambia en el atributo `data-whatsapp` del formulario.

## Estructura

```
index.html
assets/
  css/rm.css        estilos
  js/rm.js          interacción: portada, carrusel de obras, galería, cursor, dibujo de la casa
  fonts/            tipografías
  img/              logo y favicon
  media/f/          fotos (rm-XX.webp completa, -md 1400 px, -sm 900 px)
  media/v/          videos (.mp4) y su imagen de portada (.webp)
wordpress/constructora-rm/
  style.css · functions.php · front-page.php · index.php · screenshot.png · assets/
```

## Tipografías

- **Uncut Sans**: texto. Licencia SIL Open Font License.
- **Crimson Pro**: títulos. Licencia SIL Open Font License. Reemplaza a Louize (205TF), que es paga.
- **DM Mono**: datos técnicos. Licencia SIL Open Font License.

Si se compra la licencia web de Louize, subí `louize-regular.woff2` y `louize-italic.woff2` a `wordpress/constructora-rm/assets/fonts/`. El tema los detecta y los usa solo.

## Material visual

- **Fotos de obra:** son de Constructora RM. Se ampliaron con IA (Real-ESRGAN) y se les corrigió el color con un mismo criterio.
- **Videos de la portada "Tu casa" y "La obra":** se generaron a partir de fotos propias, con movimiento de cámara calculado sobre un mapa de profundidad (Depth Anything V2).
- **Videos de ambiente** (planos, maqueta, dibujo, ciudad y cielo): son de [Mixkit](https://mixkit.co/license/#videoFree), con licencia gratuita que permite el uso comercial.

## Créditos

Diseño y desarrollo web: [ALTO](https://altoagencia.com).
