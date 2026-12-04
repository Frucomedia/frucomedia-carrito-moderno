# Checkout limpio — plan de implementación

> Ejecución: nativa (Claude en esta sesión), revisión final del conjunto.

**Goal:** Opción «Checkout sin distracciones»: en checkout y order-pay, plantilla propia con cabecera y footer mínimos.
**Architecture:** Clase nueva `FCM_Clean_Checkout` (filtro `template_include`, menú, CSS) + plantilla `templates/checkout-clean.php` + CSS `assets/fcm-clean.css`. Ajustes en `FCM_Settings`.
**Tech Stack:** PHP 7.4+, WordPress 6+, WooCommerce 7+. Sin dependencias nuevas.
**Spec:** docs/superpowers/specs/2026-12-04-checkout-limpio-design.md

## Global Constraints
- Versión 1.5.0 (cabecera `Version`, `FCM_VERSION`, CHANGELOG).
- Opción nueva desactivada por defecto (`clean_checkout` = 0).
- Solo checkout y order-pay; nunca order-received, carrito ni Mi cuenta.
- Todo texto con dominio `frucomedia-carrito-moderno`, traducido es_ES y ca.
- Responsive al 100 %: sin scroll horizontal de 320 px a 1920 px; cabecera en una fila en móvil (flecha + logo + candado).
- Salida escapada; ajustes saneados (`absint`, bool).

## Review Focus
- Logo muy ancho o muy alto (SVG/PNG grande): limitado por alto/ancho máx., sin desbordar en 320 px.
- Nombre del sitio largo sin logo: se recorta con elipsis, no empuja los enlaces.
- Menú del footer con muchos enlaces: hace salto de línea centrado.
- Página de checkout hecha con Elementor (Ciclofactoría): el contenido se pinta con `the_content()` y conserva su ancho.
- Tema sin soporte `title-tag`: la plantilla imprime `<title>`.

---

### Task 1: Ajustes + menú
**Files:** Modify `includes/class-fcm-settings.php`
- [ ] Defaults `clean_checkout => 0`, `clean_logo => 0`; sanitize: bool y `absint`.
- [ ] Fila «Checkout sin distracciones» con casilla + selector de logo (ID de imagen, campo numérico con vista previa mediante `wp_get_attachment_image`).
- [ ] Verificar: `php -l`.

### Task 2: Clase y plantilla
**Files:** Create `includes/class-fcm-clean-checkout.php`, `templates/checkout-clean.php`, `assets/fcm-clean.css`; Modify `frucomedia-carrito-moderno.php`
**Interfaces:** `FCM_Clean_Checkout::init()`, `::is_active_here(): bool`, `::logo_html(): string`, `::footer_links_html(): string`, `::back_link(): array{url,label}`. Ubicación de menú `fcm_checkout_footer`.
- [ ] `template_include` prioridad 999 → plantilla si `is_active_here()`.
- [ ] CSS encolado solo ahí; clase body `fcm-clean-checkout`; oculta Popup Maker / WPFront.
- [ ] Verificar: `php -l` y vista previa estática a 320/375/768/1280/1920 con Playwright (sin scroll horizontal).

### Task 3: Textos, versión, changelog, ZIP
- [ ] Traducciones es_ES y ca (.po/.mo/.l10n.php), versión 1.5.0, CHANGELOG, README.
- [ ] Verificar: `bin/build-zip.sh` genera ZIP con `templates/`.
