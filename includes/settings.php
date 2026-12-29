<?php
/**
 * Settings → Brimly: the studio to show, and the optional credit link.
 *
 * @package Brimly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Options of the plugin.
 */
function brimly_register_settings() {
	register_setting(
		'brimly',
		'brimly_studio',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'brimly_sanitize_studio_option',
			'default'           => '',
		)
	);
	register_setting(
		'brimly',
		'brimly_credit',
		array(
			'type'              => 'boolean',
			'sanitize_callback' => 'rest_sanitize_boolean',
			'default'           => false,
		)
	);
}
add_action( 'admin_init', 'brimly_register_settings' );

/**
 * Studio address saved from Settings → Brimly: an address that is not a
 * Brimly studio (a studio name typed in full, for example) is refused with
 * a message, and the previous value is kept.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function brimly_sanitize_studio_option( $value ) {
	$studio = brimly_sanitize_studio( $value );
	if ( '' === $studio && '' !== trim( (string) $value ) ) {
		add_settings_error(
			'brimly_studio',
			'brimly_studio_invalid',
			__( 'This is not a Brimly studio address. Paste your booking page address (for example https://brimly.fr/s/studio-lumen) or its last part (studio-lumen).', 'brimly' )
		);
		return brimly_default_studio();
	}
	return $studio;
}
add_action( 'rest_api_init', 'brimly_register_settings' );

/**
 * Settings → Brimly page.
 */
function brimly_admin_menu() {
	add_options_page(
		__( 'Brimly', 'brimly' ),
		__( 'Brimly', 'brimly' ),
		'manage_options',
		'brimly',
		'brimly_settings_page'
	);
}
add_action( 'admin_menu', 'brimly_admin_menu' );

/**
 * "Settings" link on the Plugins screen.
 *
 * @param array $links Action links.
 * @return array
 */
function brimly_action_links( $links ) {
	array_unshift(
		$links,
		sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'options-general.php?page=brimly' ) ), esc_html__( 'Settings', 'brimly' ) )
	);
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( BRIMLY_FILE ), 'brimly_action_links' );

/**
 * Render Settings → Brimly.
 */
function brimly_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$studio = brimly_default_studio();
	$origin = brimly_origin();
	$host   = wp_parse_url( home_url(), PHP_URL_HOST );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Brimly', 'brimly' ); ?></h1>
		<p>
			<?php esc_html_e( 'Show your Brimly class schedule on this site: members book, buy their passes and pay without leaving your pages.', 'brimly' ); ?>
		</p>

		<form method="post" action="options.php">
			<?php settings_fields( 'brimly' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="brimly_studio"><?php esc_html_e( 'Studio address', 'brimly' ); ?></label></th>
					<td>
						<input name="brimly_studio" id="brimly_studio" type="text" class="regular-text" value="<?php echo esc_attr( $studio ); ?>" placeholder="studio-lumen" autocapitalize="none" spellcheck="false" />
						<p class="description">
							<?php
							printf(
								/* translators: %s: example booking page address. */
								esc_html__( 'Your studio identifier, or the address of your Brimly booking page (for example %s). You can find it in Brimly: Settings → Public page.', 'brimly' ),
								'<code>' . esc_html( $origin ) . '/s/studio-lumen</code>'
							);
							?>
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Credit link', 'brimly' ); ?></th>
					<td>
						<label for="brimly_credit">
							<input name="brimly_credit" id="brimly_credit" type="checkbox" value="1" <?php checked( (bool) get_option( 'brimly_credit' ) ); ?> />
							<?php esc_html_e( 'Show “Bookings with Brimly” under each widget, with a link to brimly.fr', 'brimly' ); ?>
						</label>
						<p class="description"><?php esc_html_e( 'Optional and off by default. Thank you if you turn it on: it helps other studios find Brimly.', 'brimly' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( 'Add a widget to a page', 'brimly' ); ?></h2>
		<ul style="list-style:disc;padding-left:20px">
			<li><?php esc_html_e( 'In the block editor: add the “Brimly” block, then choose what it shows in the block settings: class schedule, appointments, member area or contact form.', 'brimly' ); ?></li>
			<li>
				<?php
				printf(
					/* translators: 1: shortcode example, 2: shortcode with options. */
					esc_html__( 'Anywhere else (classic editor, page builders, widgets): the shortcode %1$s, or %2$s.', 'brimly' ),
					'<code>[brimly]</code>',
					'<code>[brimly type="rdv"]</code>'
				);
				?>
				<?php esc_html_e( 'Types: planning, rdv (appointments), espace (member area), contact.', 'brimly' ); ?>
			</li>
		</ul>

		<h2><?php esc_html_e( 'Member area on this site', 'brimly' ); ?></h2>
		<p>
			<?php
			printf(
				/* translators: %s: this site's domain name. */
				esc_html__( 'For members to open their full area (bookings, passes, payments) inside the widget, add %s in Brimly: Settings → Public page → Member area in the widget → Your website address. Until then, it opens in a new tab.', 'brimly' ),
				'<code>' . esc_html( (string) $host ) . '</code>'
			);
			?>
		</p>

		<?php if ( '' === $studio ) : ?>
			<p>
				<?php esc_html_e( 'No Brimly account yet?', 'brimly' ); ?>
				<a href="<?php echo esc_url( $origin . '/essai' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Try Brimly free for a month', 'brimly' ); ?></a>
			</p>
		<?php endif; ?>
	</div>
	<?php
}
