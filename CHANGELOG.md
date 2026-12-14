# Cambios

## 1.7.0
- **Colores en el listado** (opción, desactivada por defecto; WooCommerce → Carrito moderno): debajo de cada producto variable de la tienda, categorías, búsquedas y widgets de productos de Elementor salen los colores disponibles como cuadritos (imagen o color del término, compatible con Variation Swatches) con su nombre al pasar el ratón.
  - Cada color enlaza a la ficha con ese color ya elegido.
  - En ordenador, al pasar el ratón por un color se ve la foto de esa variación; en móvil el toque va directo a la ficha.
  - Opciones: atributo (por defecto «Color»), solo colores con stock, máximo visible (+N para el resto).
  - Shortcode `[fcm_colores]` para plantillas Loop de Elementor.
  - Caché por producto que se borra sola al guardar el producto, sus variaciones o el stock, y al cambiar los términos o los ajustes.

## 1.6.1
- WhatsApp del footer: el mensaje de Click to Chat conserva los saltos de línea (se perdían al escapar el enlace).
- Actualizador: si una web comprobaba justo cuando la release aún no tenía el ZIP adjunto, no veía la versión nueva durante 1 hora; ahora vuelve a mirar a los 10 minutos.

## 1.6.0
- Checkout sin distracciones: **en móvil, el WhatsApp pasa al footer** como enlace «¿Dudas con tu pedido? Escríbenos», encima del menú, y desaparece la burbuja flotante. En escritorio la burbuja sigue igual. El número y el mensaje salen de Click to Chat; si no está instalado, de un número nuevo en los ajustes. Se puede desactivar.
- Carrito en móvil: la burbuja de WhatsApp (Click to Chat) pasa a la izquierda y por encima de la barra fija, para no tapar «Finalizar compra» ni el total; cuando la barra se esconde, baja a su sitio.

## 1.5.1
- Checkout sin distracciones, ajustes tras probarlo en Bridge:
  - Sin scroll horizontal en móvil (los selectores de país/provincia de select2 se salían del ancho).
  - La barra de administración (solo la ven los administradores) ya no tapa la cabecera en Bridge, ni en escritorio ni en móvil.
  - En móvil, el © del footer deja sitio a los botones flotantes (WhatsApp, reCAPTCHA).

## 1.5.0
- **Checkout sin distracciones** (opción, desactivada por defecto): en el checkout y en el pago de pedidos pendientes se sustituyen la cabecera y el footer del tema por unos mínimos, como en Shopify: «‹ Volver al carrito», logo centrado y «Pago seguro»; abajo, enlaces legales y ©. El carrito y «Pedido recibido» no cambian.
- Funciona con el checkout rediseñado del plugin y con el widget «Finalizar compra» de Elementor Pro.
- Logo configurable (por defecto, el logo del sitio). Enlaces del footer desde la ubicación de menú «Checkout sin distracciones: footer» (si no hay menú: condiciones y privacidad).
- En esa página no se cargan los popups de Popup Maker y se ocultan la barra de avisos (WPFront) y el botón flotante del carrito. Se mantienen el banner de cookies y el botón de WhatsApp.
- Responsive revisado de 320 px a 1920 px: en móvil la cabecera queda en una sola fila (flecha, logo, candado).

## 1.4.0
- Nuevo nombre: **Frucomedia Carrito Moderno** (sustituye a «Pataliebres Modern Cart»; al activarlo se desactiva el antiguo y se conservan los ajustes).
- Actualizaciones desde GitHub: aviso de nueva versión en Plugins y actualización con un clic.
- Elementor «Carrito del menú»: al pulsar el icono se abre este carrito lateral en vez del de Elementor (lateral o desplegable, configurable).
- Si el carrito o el checkout están hechos con los widgets «Carrito» / «Finalizar compra» de Elementor Pro, no se aplica el rediseño (mantienen su diseño de Elementor).

## 1.3.0
- Traducciones incluidas (español y catalán) y textos estándar con las traducciones de WooCommerce.
- Textos del tema sin traducir en carrito/checkout → traducción de WooCommerce.
- Ocultar textos de lector de pantalla en temas que no los ocultan.
- Fila del carrito adaptable al ancho real; atributos en una línea («Talla: M»).

## 1.2.1
- Aviso de tarjeta regalo recogido también en el carrito.
- Opciones del JS normalizadas.

## 1.2.0
- Precios en oferta al tamaño normal, papelera centrada, Apple/Google Pay con packs.

## 1.1.0
- Ajustes para el tema Bridge.

## 1.0.0
- Primera versión.
