<?php
/**
 * Ajustes del plugin (WooCommerce → Carrito moderno).
 */

defined( 'ABSPATH' ) || exit;

class FCM_Settings {

	const OPTION = 'plmc_settings';

	/** @var array|null */
	private static $cache = null;

	public static function defaults() {
		return array(
			'drawer'            => 1,
			'drawer_auto_open'  => 1,
			'stay_on_page'      => 1,
			'hide_added_notice' => 1,
			'cart_selector'     => 'a.header_cart, a.cart-contents, .site-header a[href$="/carrito/"], header a[href$="/carrito/"]',
			'floating_button'   => 0,
			'shipping_bar'      => 1,
			'shipping_min'      => '',
			'upsells'           => 1,
			'upsells_max'       => 3,
			'upsells_related'   => 1,
			'cart_style'        => 1,
			'checkout_style'    => 1,
			'steps'             => 1,
			'theme_strings'     => 1,
			'elementor_cart'    => 'all',
			'accent'            => '#111111',
			'clean_checkout'    => 0,
			'clean_logo'        => 0,
			'clean_whatsapp'    => 1,
			'whatsapp_number'   => '',
			'loop_swatches'       => 0,
			'loop_swatches_attr'  => 'pa_color',
			'loop_swatches_stock' => 1,
			'loop_swatches_max'   => 6,
		);
	}

	public static function get( $key = null ) {
		if ( null === self::$cache ) {
			$saved       = get_option( self::OPTION, array() );
			self::$cache = wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
		}
		if ( null === $key ) {
			return self::$cache;
		}
		return isset( self::$cache[ $key ] ) ? self::$cache[ $key ] : null;
	}

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 60 );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
	}

	/** Selector de imágenes de WordPress solo en la página de ajustes del plugin. */
	public static function admin_assets( $hook ) {
		if ( false === strpos( (string) $hook, 'fcm-carrito-moderno' ) || ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		wp_enqueue_media();
		$js = "jQuery(function($){var f;$('#fcm-logo-pick').on('click',function(e){e.preventDefault();if(f){f.open();return;}f=wp.media({title:$(this).data('title'),library:{type:'image'},multiple:false});f.on('select',function(){var a=f.state().get('selection').first().toJSON(),u=(a.sizes&&a.sizes.medium?a.sizes.medium.url:a.url);$('#fcm-logo-id').val(a.id);$('#fcm-logo-preview').empty().append($('<img>',{src:u,alt:''}).css({maxHeight:'52px',width:'auto'}));$('#fcm-logo-clear').show();});f.open();});$('#fcm-logo-clear').on('click',function(e){e.preventDefault();$('#fcm-logo-id').val('0');$('#fcm-logo-preview').empty();$(this).hide();});});";
		wp_add_inline_script( 'media-editor', $js );
	}

	public static function menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Modern Cart', 'frucomedia-carrito-moderno' ),
			__( 'Modern Cart', 'frucomedia-carrito-moderno' ),
			'manage_woocommerce',
			'fcm-carrito-moderno',
			array( __CLASS__, 'render' )
		);
	}

	public static function register() {
		register_setting(
			'plmc_settings_group',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);
	}

	/**
	 * Limpia todo lo que llega del formulario. Solo se guardan claves conocidas.
	 */
	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$out   = array();
		$bools = array( 'drawer', 'drawer_auto_open', 'stay_on_page', 'hide_added_notice', 'floating_button', 'shipping_bar', 'upsells', 'upsells_related', 'cart_style', 'checkout_style', 'steps', 'theme_strings', 'clean_checkout', 'clean_whatsapp', 'loop_swatches', 'loop_swatches_stock' );

		foreach ( $bools as $b ) {
			$out[ $b ] = empty( $input[ $b ] ) ? 0 : 1;
		}

		// Selector CSS: solo caracteres válidos en selectores habituales.
		$selector             = isset( $input['cart_selector'] ) ? wp_unslash( (string) $input['cart_selector'] ) : '';
		$selector             = preg_replace( '/[^a-zA-Z0-9\s\-_.#,:>\[\]="\'$^*~()\/+]/', '', $selector );
		$out['cart_selector'] = substr( trim( $selector ), 0, 500 );

		$min = isset( $input['shipping_min'] ) ? trim( (string) $input['shipping_min'] ) : '';
		$min = str_replace( ',', '.', $min );
		$out['shipping_min'] = ( '' === $min || ! is_numeric( $min ) || (float) $min <= 0 ) ? '' : wc_format_decimal( $min, 2 );

		$max                = isset( $input['upsells_max'] ) ? absint( $input['upsells_max'] ) : 3;
		$out['upsells_max'] = max( 1, min( 8, $max ) );

		$accent        = isset( $input['accent'] ) ? sanitize_hex_color( $input['accent'] ) : '';
		$out['accent'] = $accent ? $accent : '#111111';

		$logo              = isset( $input['clean_logo'] ) ? absint( $input['clean_logo'] ) : 0;
		$out['clean_logo'] = ( $logo && wp_attachment_is_image( $logo ) ) ? $logo : 0;

		// Solo dígitos, con prefijo internacional (p. ej. 34600000000).
		$wa                     = isset( $input['whatsapp_number'] ) ? preg_replace( '/\D+/', '', (string) $input['whatsapp_number'] ) : '';
		$out['whatsapp_number'] = ( strlen( $wa ) >= 8 && strlen( $wa ) <= 15 ) ? $wa : '';

		$el                    = isset( $input['elementor_cart'] ) ? sanitize_key( $input['elementor_cart'] ) : 'all';
		$out['elementor_cart'] = in_array( $el, array( 'all', 'side', 'off' ), true ) ? $el : 'all';

		$attr    = isset( $input['loop_swatches_attr'] ) ? (string) wp_unslash( $input['loop_swatches_attr'] ) : 'pa_color';
		$allowed = array();
		foreach ( wc_get_attribute_taxonomies() as $tax ) {
			$allowed[] = wc_attribute_taxonomy_name( $tax->attribute_name );
		}
		$out['loop_swatches_attr'] = in_array( $attr, $allowed, true ) ? $attr : 'pa_color';
		$out['loop_swatches_max']  = isset( $input['loop_swatches_max'] ) ? max( 1, min( 20, absint( $input['loop_swatches_max'] ) ) ) : 6;

		self::$cache = null;
		return $out;
	}

	private static function checkbox( $key, $label, $help = '' ) {
		$v = self::get( $key );
		printf(
			'<label><input type="checkbox" name="%1$s[%2$s]" value="1" %3$s> %4$s</label>%5$s',
			esc_attr( self::OPTION ),
			esc_attr( $key ),
			checked( 1, (int) $v, false ),
			esc_html( $label ),
			$help ? '<p class="description">' . esc_html( $help ) . '</p>' : ''
		);
	}

	public static function render() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$o = self::OPTION;
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Modern Cart', 'frucomedia-carrito-moderno' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'plmc_settings_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Side cart', 'frucomedia-carrito-moderno' ); ?></th>
						<td>
							<?php self::checkbox( 'drawer', __( 'Enable the slide-out side cart', 'frucomedia-carrito-moderno' ) ); ?><br>
							<?php self::checkbox( 'drawer_auto_open', __( 'Open it automatically when a product is added', 'frucomedia-carrito-moderno' ) ); ?><br>
							<?php self::checkbox( 'stay_on_page', __( 'Stay on the product page after adding (instead of going to the cart page)', 'frucomedia-carrito-moderno' ), __( 'Overrides the WooCommerce setting “Redirect to the cart page after successful addition”.', 'frucomedia-carrito-moderno' ) ); ?><br>
							<?php self::checkbox( 'hide_added_notice', __( 'Hide the “… has been added to your cart” notice', 'frucomedia-carrito-moderno' ) ); ?><br>
							<?php self::checkbox( 'floating_button', __( 'Show a floating cart button (bottom right)', 'frucomedia-carrito-moderno' ), __( 'Useful if your header cart icon doesn\'t open the panel.', 'frucomedia-carrito-moderno' ) ); ?>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="plmc-selector"><?php esc_html_e( 'Header cart icon', 'frucomedia-carrito-moderno' ); ?></label></th>
						<td>
							<input type="text" class="large-text code" id="plmc-selector" name="<?php echo esc_attr( $o ); ?>[cart_selector]" value="<?php echo esc_attr( self::get( 'cart_selector' ) ); ?>">
							<p class="description"><?php esc_html_e( 'CSS selector of the links that open the side cart instead of going to the cart page. Separate several with commas.', 'frucomedia-carrito-moderno' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Free shipping', 'woocommerce' ); ?></th>
						<td>
							<?php self::checkbox( 'shipping_bar', __( 'Show the free shipping progress bar', 'frucomedia-carrito-moderno' ) ); ?>
							<p style="margin-top:10px">
								<label for="plmc-min"><?php esc_html_e( 'Minimum amount (optional):', 'frucomedia-carrito-moderno' ); ?></label>
								<input type="text" inputmode="decimal" id="plmc-min" class="small-text" name="<?php echo esc_attr( $o ); ?>[shipping_min]" value="<?php echo esc_attr( self::get( 'shipping_min' ) ); ?>"> <?php echo esc_html( get_woocommerce_currency_symbol() ); ?>
							</p>
							<p class="description"><?php esc_html_e( 'Leave it empty to use the minimum amount of the “Free shipping” method in your WooCommerce shipping zones.', 'frucomedia-carrito-moderno' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Recommendations', 'frucomedia-carrito-moderno' ); ?></th>
						<td>
							<?php self::checkbox( 'upsells', __( 'Show recommended products inside the side cart', 'frucomedia-carrito-moderno' ), __( 'Uses each product\'s “Cross-sells” (Product data → Linked products).', 'frucomedia-carrito-moderno' ) ); ?><br>
							<?php self::checkbox( 'upsells_related', __( 'If there are no cross-sells, show related products', 'frucomedia-carrito-moderno' ) ); ?>
							<p style="margin-top:10px">
								<label for="plmc-max"><?php esc_html_e( 'Maximum products:', 'frucomedia-carrito-moderno' ); ?></label>
								<input type="number" min="1" max="8" id="plmc-max" class="small-text" name="<?php echo esc_attr( $o ); ?>[upsells_max]" value="<?php echo esc_attr( self::get( 'upsells_max' ) ); ?>">
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Design', 'frucomedia-carrito-moderno' ); ?></th>
						<td>
							<?php self::checkbox( 'cart_style', __( 'Redesign the cart page', 'frucomedia-carrito-moderno' ) ); ?><br>
							<?php self::checkbox( 'checkout_style', __( 'Redesign the checkout page', 'frucomedia-carrito-moderno' ) ); ?><br>
							<?php self::checkbox( 'steps', __( 'Show the “Cart → Details → Payment” steps', 'frucomedia-carrito-moderno' ) ); ?>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Distraction-free checkout', 'frucomedia-carrito-moderno' ); ?></th>
						<td>
							<?php self::checkbox( 'clean_checkout', __( 'On the checkout, replace the theme header and footer with a minimal one (logo, back to cart and secure payment)', 'frucomedia-carrito-moderno' ), __( 'Like Shopify: fewer exits while paying. Only on the checkout and on the payment page of pending orders; the cart and “Order received” keep the normal header.', 'frucomedia-carrito-moderno' ) ); ?>
							<?php $logo = absint( self::get( 'clean_logo' ) ); ?>
							<p style="margin-top:12px"><strong><?php esc_html_e( 'Logo', 'frucomedia-carrito-moderno' ); ?></strong></p>
							<input type="hidden" id="fcm-logo-id" name="<?php echo esc_attr( self::OPTION ); ?>[clean_logo]" value="<?php echo esc_attr( $logo ); ?>">
							<span id="fcm-logo-preview" style="display:inline-block;vertical-align:middle;margin-right:8px"><?php echo $logo ? wp_get_attachment_image( $logo, 'medium', false, array( 'style' => 'max-height:52px;width:auto' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<button type="button" class="button" id="fcm-logo-pick" data-title="<?php esc_attr_e( 'Checkout logo', 'frucomedia-carrito-moderno' ); ?>"><?php esc_html_e( 'Choose image', 'frucomedia-carrito-moderno' ); ?></button>
							<button type="button" class="button-link" id="fcm-logo-clear" <?php echo $logo ? '' : 'style="display:none"'; ?>><?php esc_html_e( 'Remove', 'frucomedia-carrito-moderno' ); ?></button>
							<p class="description"><?php esc_html_e( 'Optional. If empty, the site logo (Appearance → Customize) is used, or the site name.', 'frucomedia-carrito-moderno' ); ?></p>
							<div style="margin-top:12px">
								<?php self::checkbox( 'clean_whatsapp', __( 'On mobile, show the WhatsApp link in the footer instead of the floating bubble', 'frucomedia-carrito-moderno' ), __( 'Uses the number from Click to Chat; if that plugin is not installed, the number below is used.', 'frucomedia-carrito-moderno' ) ); ?>
								<p><label><?php esc_html_e( 'WhatsApp number (with country code, digits only)', 'frucomedia-carrito-moderno' ); ?><br>
								<input type="text" inputmode="numeric" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[whatsapp_number]" value="<?php echo esc_attr( self::get( 'whatsapp_number' ) ); ?>" placeholder="34600000000"></label></p>
							</div>
							<p class="description">
								<?php
								printf(
									/* translators: %s: link to Appearance → Menus */
									esc_html__( 'Footer links: assign a menu to the “Distraction-free checkout: footer” location in %s. If none is assigned, the terms and privacy pages are shown.', 'frucomedia-carrito-moderno' ),
									'<a href="' . esc_url( admin_url( 'nav-menus.php?action=locations' ) ) . '">' . esc_html__( 'Appearance → Menus', 'frucomedia-carrito-moderno' ) . '</a>'
								);
								?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Colours in the product list', 'frucomedia-carrito-moderno' ); ?></th>
						<td>
							<?php self::checkbox( 'loop_swatches', __( 'Show the available colours under each variable product in the shop and categories', 'frucomedia-carrito-moderno' ), __( 'Each colour links to the product with that colour already chosen; on computers, hovering it shows the photo of that colour. In Elementor Loop templates use the [fcm_colores] shortcode.', 'frucomedia-carrito-moderno' ) ); ?><br>
							<?php self::checkbox( 'loop_swatches_stock', __( 'Only colours with stock', 'frucomedia-carrito-moderno' ) ); ?>
							<p style="margin-top:10px">
								<label for="fcm-sw-attr"><?php esc_html_e( 'Attribute:', 'frucomedia-carrito-moderno' ); ?></label>
								<select id="fcm-sw-attr" name="<?php echo esc_attr( $o ); ?>[loop_swatches_attr]">
									<?php foreach ( wc_get_attribute_taxonomies() as $tax ) : $slug = wc_attribute_taxonomy_name( $tax->attribute_name ); ?>
										<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( self::get( 'loop_swatches_attr' ), $slug ); ?>><?php echo esc_html( $tax->attribute_label ); ?></option>
									<?php endforeach; ?>
								</select>
								&nbsp; <label for="fcm-sw-max"><?php esc_html_e( 'Maximum shown:', 'frucomedia-carrito-moderno' ); ?></label>
								<input type="number" min="1" max="20" id="fcm-sw-max" class="small-text" name="<?php echo esc_attr( $o ); ?>[loop_swatches_max]" value="<?php echo esc_attr( self::get( 'loop_swatches_max' ) ); ?>">
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="fcm-elementor"><?php esc_html_e( 'Elementor “Menu Cart” widget', 'frucomedia-carrito-moderno' ); ?></label></th>
						<td>
							<?php $el = self::get( 'elementor_cart' ); ?>
							<select id="fcm-elementor" name="<?php echo esc_attr( self::OPTION ); ?>[elementor_cart]">
								<option value="all" <?php selected( $el, 'all' ); ?>><?php esc_html_e( 'Open this side cart instead of Elementor’s (side cart and dropdown)', 'frucomedia-carrito-moderno' ); ?></option>
								<option value="side" <?php selected( $el, 'side' ); ?>><?php esc_html_e( 'Replace only Elementor’s “Side cart” type', 'frucomedia-carrito-moderno' ); ?></option>
								<option value="off" <?php selected( $el, 'off' ); ?>><?php esc_html_e( 'Don’t touch Elementor’s cart', 'frucomedia-carrito-moderno' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Translations', 'frucomedia-carrito-moderno' ); ?></th>
						<td>
							<?php self::checkbox( 'theme_strings', __( 'Use WooCommerce translations for untranslated theme texts on the cart and checkout (e.g. “Cart totals”, “Coupon code”, form placeholders)', 'frucomedia-carrito-moderno' ) ); ?>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="plmc-accent"><?php esc_html_e( 'Main color', 'frucomedia-carrito-moderno' ); ?></label></th>
						<td>
							<input type="color" id="plmc-accent" name="<?php echo esc_attr( $o ); ?>[accent]" value="<?php echo esc_attr( self::get( 'accent' ) ); ?>">
							<p class="description"><?php esc_html_e( 'Buttons, progress bar and details.', 'frucomedia-carrito-moderno' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
			<p class="description"><?php esc_html_e( 'If you use WP Rocket or another cache, clear it after saving.', 'frucomedia-carrito-moderno' ); ?></p>
		</div>
		<?php
	}
}
