# Checkout limpio (sin distracciones) — diseño

Fecha: 2026-12-04 · Plugin: Frucomedia Carrito Moderno (siguiente versión: 1.5.0)

## Intención
Que el cliente que ya está pagando no se escape: en el checkout desaparecen menú, buscador, barras de avisos, popups y el footer completo, y queda solo lo esencial, al estilo Shopify (referencia: checkout de nencinisport).
Webs: pataliebres.com (Bridge) y ciclofactoria.com (Hello Elementor + Elementor Pro, checkout con el widget de Elementor).

## Alcance
- Sí: página de checkout (`is_checkout()`) y pago de pedido pendiente (`order-pay`).
- No: carrito (decisión del usuario: «solo checkout, como Shopify») ni «pedido recibido» (ahí vuelve la cabecera normal para seguir navegando). No afecta a «Mi cuenta».
- Funciona tanto si el checkout lleva el rediseño del plugin (Pataliebres) como si es el widget de Elementor (Ciclofactoría): es independiente de `checkout_style`.

## Enfoque elegido: B — plantilla propia mínima
El usuario eligió B frente a A (ocultar cabecera/footer del tema con CSS y pintar los nuestros encima, frágil en Bridge por márgenes negativos y cabecera fija).
En el checkout, `template_include` (prioridad alta) devuelve una plantilla del plugin que pinta:
`<!doctype>` + `wp_head()` + `wp_body_open()` → cabecera mínima → contenido de la página (`the_content()` en el loop, así salen el shortcode de WooCommerce o el contenido de Elementor) → footer mínimo → `wp_footer()`.
Los CSS/JS del tema, Elementor y plugins se siguen cargando; también seguimiento (Analytics, píxel) y banner de cookies.

## Contenido (decisiones de Claude, corregibles)
- **Cabecera:** logo del sitio centrado (logo personalizado de WordPress; si no hay, nombre del sitio) enlazado a la portada; a la izquierda «‹ Volver al carrito»; a la derecha candado + «Pago seguro». En móvil: flecha + logo.
- **Footer:** una línea con enlaces legales y © año + nombre del sitio. Los enlaces salen de una ubicación de menú nueva «Checkout limpio: footer» (Apariencia → Menús) para elegirlos en cada web; si está vacía, Condiciones (página de términos de WooCommerce) y Privacidad (página de privacidad de WordPress).
- **Ruido que se oculta aparte (CSS solo en esta página):** popups de Popup Maker, barra de avisos WPFront, carrito lateral/botón flotante del propio plugin. El banner de cookies y el botón de WhatsApp se mantienen (legal / ayuda).
- Los pasos actuales del plugin (Carrito → Envío y pago → Confirmación) se mantienen bajo la cabecera.

## Ajustes
WooCommerce → Carrito moderno → nueva fila «Checkout sin distracciones»: casilla para activarlo (por defecto desactivada en actualizaciones, para no cambiar webs sin querer). Opción de logo: ID de imagen opcional (si el logo del tema no es el «logo personalizado» de WordPress, p. ej. Bridge).

## Seguridad
Sin entradas nuevas del usuario salvo los ajustes (casilla e ID de imagen, saneados con `absint`), salida escapada, nada de SQL propio. La plantilla solo se usa si `is_checkout()` y el plugin está activo.

## Riesgos / a verificar en las dos webs
- Que Elementor pinte bien el widget de checkout fuera de su plantilla (Hello usa `the_content()`; Elementor carga su CSS por `wp_head`).
- Bridge: que su JS no falle sin cabecera (jQuery sin elementos suele no hacer nada); que los estilos de formulario no dependan de `.content`/`.container`.
- Cachés: excluir no hace falta (checkout ya no se cachea), pero vaciar caché tras activarlo.

## Queda al constructor
Detalles de CSS (ancho máx. ~1200 px, espaciados), textos y traducciones es/ca.
