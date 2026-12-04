<?php
/**
 * Plantilla del checkout sin distracciones (Frucomedia Carrito Moderno).
 * Sustituye la cabecera y el footer del tema; el contenido de la página (shortcode de WooCommerce,
 * Elementor, WPBakery…) se pinta igual que siempre con the_content().
 */

defined( 'ABSPATH' ) || exit;

$fcm_back = FCM_Clean_Checkout::back_link();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<?php if ( ! current_theme_supports( 'title-tag' ) ) : ?>
<title><?php echo esc_html( wp_get_document_title() ); ?></title>
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="fcm-clean-skip screen-reader-text" href="#fcm-clean-main"><?php esc_html_e( 'Skip to content', 'frucomedia-carrito-moderno' ); ?></a>

<div class="fcm-clean-header" role="banner">
	<div class="fcm-clean-header__inner">
		<a class="fcm-clean-back" href="<?php echo esc_url( $fcm_back['url'] ); ?>">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 18l-6-6 6-6"/></svg>
			<span class="fcm-clean-back__label"><?php echo esc_html( $fcm_back['label'] ); ?></span>
		</a>
		<div class="fcm-clean-header__logo">
			<?php echo FCM_Clean_Checkout::logo_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado al construirlo. ?>
		</div>
		<div class="fcm-clean-secure">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
			<span class="fcm-clean-secure__label"><?php esc_html_e( 'Secure payment', 'frucomedia-carrito-moderno' ); ?></span>
		</div>
	</div>
</div>

<main id="fcm-clean-main" class="fcm-clean-main" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<div class="fcm-clean-content">
			<?php the_content(); ?>
		</div>
		<?php
	endwhile;
	?>
</main>

<div class="fcm-clean-footer" role="contentinfo">
	<div class="fcm-clean-footer__inner">
		<?php echo FCM_Clean_Checkout::whatsapp_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado al construirlo. ?>
		<?php echo FCM_Clean_Checkout::footer_links_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- menú de WordPress / escapado al construirlo. ?>
		<p class="fcm-clean-copy">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
