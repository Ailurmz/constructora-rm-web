# Prompt · Rediseño web Constructora RM

Rediseñá la web one-page de Constructora RM (constructora de Buenos Aires, desde 2014: arquitectura, cálculo estructural y ejecución de obra) manteniendo su estructura de secciones y su logo actual sin modificaciones. El objetivo es que no se vea como "una constructora más", sino con el nivel editorial de un estudio de arquitectura, donde las protagonistas son las fotos y los videos de obra.

## Estructura (se mantiene, en este orden)
Portada → cinta de servicios → Nosotros + cifras → Servicios → Obras → Proceso → imagen a pantalla completa con frase → "Así se levanta una casa RM" (dibujo del plano que se arma con el scroll) → Backstage → Testimonios + valores → Preguntas frecuentes → Contacto → Pie.

## Dirección visual
- Fondos blancos como base. El beige deja de predominar; como mucho, un gris tiza muy claro (#f6f6f4) para alternar algunas secciones.
- Se eliminan los fondos de cuadrícula tipo plano. La única cuadrícula que queda es la de la lámina del dibujo de la casa.
- Colores tomados de productora-df.com.mx (blanco dominante, un solo color de acento, mucho aire), conservando el rojo de marca RM (#c8202a) como único acento, con texto en negro tinta (#161616) y grises neutros.
- Tipografía idéntica a la de dellekamp.com, el mismo sistema de tres fuentes:
  - Títulos y textos destacados: **Louize** (205TF), en peso regular, en tamaños grandes con interletrado levemente abierto y cursiva en rojo para destacar palabras.
  - Texto y navegación: **Uncut Sans** en pesos 300, 350, 400 y 600, en tamaños chicos (11 a 16 px). Rótulos en mayúscula a 600 con tracking.
  - Datos técnicos, cotas y numeración: **Basier Circle Mono** (Atipo).
  - Títulos en minúscula de oración, sin mayúsculas condensadas.
  - Louize y Basier Circle Mono son fuentes pagas: hay que comprar la licencia web antes de publicar. Uncut Sans es libre.
- La serif dialoga con el logo RM, que también es serif.
- Espacios "frescos" como en productora-df.com.mx: mucho blanco, márgenes amplios, columnas angostas de texto chico, imágenes que flotan en el blanco sin cajas ni bordes, composición asimétrica y menos elementos por pantalla.

## Dinámica (tomada de andresremy.com)
- Portada: imagen o video a pantalla completa, enmarcada con un borde blanco fino, con transición lenta entre obras, nombre y ubicación de cada obra y una barra de progreso por foto.
- Obras: carrusel a pantalla completa, una obra por vez, con el nombre centrado ("Residencia · Zona"), un botón "Ver obra" que abre la galería completa de esa obra, flechas, gesto de deslizar y un índice de obras abajo.
- Fotos que se descubren al hacer scroll, títulos que entran palabra por palabra, parallax suave en la imagen a pantalla completa y una barra de "avance de obra" ligada al scroll.

## Cursor de arquitectura (solo escritorio)
- El cursor se reemplaza por una mira de dibujo técnico, como el puntero de un programa CAD: dos líneas finas que cruzan la pantalla de lado a lado y un punto central.
- Junto al cursor aparecen sus coordenadas en metros en mono chica (por ejemplo, "X 12,40 · Y 3,85").
- Sobre fotos y obras, la mira se transforma en un círculo con el texto "Ver obra"; sobre links y botones, en una escuadra o un punto rojo.
- Se mueve con una inercia suave. Se desactiva en pantallas táctiles y con "reducir movimiento".

## Videos de ambiente (además del material del cliente)
- Planos: manos y personas revisando planos sobre una mesa o en obra, y arquitectos marcando con lápiz.
- Cielo y edificios: cielo con nubes en timelapse detrás de estructuras y fachadas, con contrapicados.
- Ciudad: vista aérea de Buenos Aires al atardecer y movimiento urbano suave.
- Campo: terreno abierto y lotes con verde, como el punto de partida de una obra.
- Uso de los videos:
  - Fondo de portada.
  - Franja a pantalla completa.
  - Proceso (planos → obra).
  - Mosaico de Backstage.
  - Transición entre secciones.
- Clips de 6 a 12 segundos, con un mismo tratamiento de color que las fotos, sin sonido, en loop y comprimidos.

## Se conserva de la versión anterior
- El dibujo de la casa que se construye por etapas con el scroll.
- El plano que se dibuja sobre la portada, las cotas sobre las fotos, los íconos de línea y la línea de casas del pie.

## Contacto
- WhatsApp +54 9 11 2559-1891 (wa.me/5491125591891).
- El mail se saca por ahora.
- El formulario (nombre, zona, tipo de obra, terreno, cuándo empezar y mensaje) arma el texto y lo abre directo en WhatsApp. Hay además un botón flotante de WhatsApp.

## Imágenes y video
- Seleccionar las mejores de cada obra y corregir el color con un criterio común: balance de blancos neutro, exposición pareja, cielos limpios, verdes naturales y sin sobresaturar, para que todas parezcan de una misma sesión.
- Exportar en WebP: 2400 px para pantalla completa y 1400 px para el resto.
- Videos cortos, sin sonido y en loop, en MP4 H.264 de menos de 6 MB, con imagen de portada.
- Si falta material para alguna sección, se pueden generar videos cortos a partir de fotos fijas (movimiento de cámara lento).

## Reglas
- Diseño original, sin recursos visuales genéricos ni estética de plantilla.
- Código limpio y sin comentarios.
- Accesible: contraste AA, navegable con teclado, respeta "reducir movimiento".
- Responsive desde 360 px, sin scroll horizontal.
- Liviano: fuentes y contenido alojados en el propio sitio, sin librerías externas.

## Inventario de material del cliente
| # | Contenido | Formato | Uso previsto | Tratamiento |
|---|---|---|---|---|
| 1 | Casa de una planta, frente blanco, en obra fina con escombro al frente | Horizontal 1280×575 | Obras, "antes" de una casa en curso; Backstage | Bajar la saturación del cielo, recortar el escombro de abajo, enderezar |
| 2 | Casa clásica de dos plantas, terminada, con piedra y balcones; el encargado con casco lee planos al frente | Vertical 960×1280 | Nosotros (foto vertical), proceso "planos → obra" | Corregir el cielo saturado, balance cálido; versión sin persona si hace falta recortar |
| 3 | Dos operarios sobre el encofrado de losa con fenólicos | Horizontal 1280×960 | Backstage, etapa "Estructura de hormigón" | Contraste suave, temperatura neutra |
| 4 | Equipo armando encofrado, muro de ladrillo, pila de fenólicos | Vertical 960×1280 | Backstage (mosaico vertical) | Bajar el azul del cielo, levantar sombras |
| 5 | Interior: apuntalamiento de madera bajo la losa | Vertical 960×1280 | Backstage, detalle de estructura | Bajar luces quemadas, cálido sutil |
| 6 | Frente de casa blanca en obra con operarios trabajando, vereda y cables | Horizontal 1280×575 | Backstage, obra en curso con equipo | Recortar cables y poste si es posible, enderezar verticales, bajar el azul del cielo |
| 7 | Losa con armadura de hierro y encofrado de borde, día nublado | Horizontal 1280×960 | "Así se levanta una casa RM", etapa de estructura de hormigón | Levantar exposición, contraste suave, cielo neutro |
| 8 | Armadura de viga sobre la losa, toma en perspectiva | Rotada 90°, en vertical 960×1280 | Backstage, detalle de hierro | Rotar 90° a horizontal y ajustar color |
| 9 | Malla de hierro de la losa completa con equipo, vista amplia | Rotada 90°, en vertical 960×1280 | Backstage o franja: escala de obra | Rotar 90° a horizontal y ajustar color |
| 10 | Equipo hormigonando escalera y losa con bomba, cielo azul | Horizontal 1280×719 | Backstage destacado o Proceso / "Ejecución" (foto con más vida) | Contraste suave, bajar el azul del cielo |
| 11 | Losa encofrada con fenólicos, árboles y cielo con nubes | Horizontal 1280×960 | "Así se levanta una casa RM" o franja de escala | Bajar las luces del cielo, contraste suave |
| 12 | Casa clásica de dos plantas, contrafrente terminado, techo de pizarra; el encargado con casco y planos en el parque | Vertical 960×1280 | Obras (galería) y Proceso / "Entrega" | Cielo muy saturado: bajarlo; recortar la persona si va como foto de obra |
| 13 | Equipo atando la armadura de la losa, día nublado y húmedo | Horizontal 1280×960 | Backstage (equipo trabajando) | Levantar exposición y calidez, quitar la dominante verde |
| 14 | El encargado con casco leyendo planos frente a la estructura con puntales | Vertical 960×1280 | Proceso / "Proyecto" (planos → obra); base para un video de planos | Recortar la sombra del fotógrafo abajo, bajar el cielo |
| 15 | Casa clásica francesa terminada al atardecer con palmeras: la mejor foto del material | Horizontal 1024×572 | Portada / Obras destacada | Ya retocada; tiene una marca de agua "✦" abajo a la derecha que hay que borrar; escalar con IA a 2400 px |
| 16 | Equipo numeroso sobre la malla de la losa, día nublado con pinos y palmeras | Horizontal 1280×960 | Backstage destacado (muestra al equipo completo) | Levantar exposición, calidez sutil, recuperar el cielo |
| 17 | Operario atando hierro de la losa, casa clásica de fondo | Vertical 960×1280 | Backstage (vertical) | Exposición y temperatura; recortar a la persona cortada del borde izquierdo |
| 18 | Dos operarios sobre fenólicos claros, cielo azul con nubes (misma obra que la 3) | Vertical 960×1280 | Backstage o "Así se levanta…"; casi duplicada de la 3, usar solo una | Bajar el azul del cielo |
| 19 | Interior: apuntalamiento de madera bajo la losa (misma obra que la 5) | Vertical 960×1280 | Backstage, detalle de estructura; casi duplicada de la 5, elegir la mejor | Contraste suave, cálido |
| 20 | Remodelación: cambio de techo en una casa de ladrillo, con escalera y andamio | Horizontal 1280×960 | Servicios / Ampliaciones y remodelaciones (es la única de remodelación) | Bajar el azul del cielo, enderezar |

### Videos del cliente
| # | Contenido | Formato | Uso previsto | Tratamiento |
|---|---|---|---|---|
| 21 | Hormigonado de losa con bomba: equipo, manguera y bomba hormigonera | Vertical 464×832, 12 s | Backstage (clip en loop), etapa "Estructura" | Estabilizar, color, recortar a 6–8 s |
| 22 | Recorrida de fundaciones: zanjas con film, armaduras de vigas de fundación y equipo trabajando | Vertical 464×832, 2 min 46 s | Recortar 3 o 4 clips de 5 s: zanja con hierro (muy buena), equipo atando | Estabilizar, color, recortes cortos |
| 23 | Paneo del terreno con fundaciones en curso, contraluz fuerte | Horizontal 816×464, 12 s | "Así se levanta…" / "Cimientos"; paneo lento | Corregir el contraluz (velo), bajar la velocidad |
| 24 | Paneo del terreno con vigas de fundación y equipo, cielo limpio | Horizontal 832×464, 12 s | Fondo de la etapa "Cimientos y platea" o franja | Color, cámara lenta, estabilizar |

Nota: los videos tienen calidad de WhatsApp (menos de 1 MP). Sirven para clips chicos en el mosaico o como fondos con desenfoque o grano suave, pero no a pantalla completa nítidos. Para la portada hay que usar los videos de ambiente generados o material original del celular.
