<?php
/**
 * Brimly widgets: the "Brimly" block and the [brimly] shortcode.
 *
 * Both print the placeholder read by Brimly's embed script
 * (https://brimly.fr/embed.js), which turns it into the studio's widget:
 * an iframe served by Brimly, sized to its content.
 *
 * @package Brimly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Address of the Brimly service. Filterable to test against another
 * Brimly server (staging, local development).
 *
 * @return string Origin without trailing slash.
 */
function brimly_origin() {
	$origin = apply_filters( 'brimly_origin', 'https://brimly.fr' );
	return untrailingslashit( esc_url_raw( $origin ) );
}

/**
 * Widget kinds and the attribute embed.js looks for.
 *
 * @return array<string,string>
 */
function brimly_widget_types() {
	return array(
		'planning' => 'data-brimly',
		'rdv'      => 'data-brimly-rdv',
		'espace'   => 'data-brimly-espace',
		'contact'  => 'data-brimly-form',
	);
}

/**
 * Studio identifier from what the user typed: the identifier itself
 * ("studio-lumen"), the booking page (brimly.fr/s/studio-lumen) or the
 * widget preview (brimly.fr/widget/studio-lumen).
 *
 * @param mixed $value Raw value.
 * @return string Identifier, or '' when invalid.
 */
function brimly_sanitize_studio( $value ) {
	$value = strtolower( trim( (string) $value ) );
	if ( preg_match( '#/(?:s|widget)/([a-z0-9-]+)#', $value, $matches ) ) {
		$value = $matches[1];
	}
	return preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value ) ? $value : '';
}

/**
 * Studio set in Settings → Brimly.
 *
 * @return string
 */
function brimly_default_studio() {
	return brimly_sanitize_studio( get_option( 'brimly_studio', '' ) );
}

/**
 * Register the embed script; it is enqueued only on pages showing a widget.
 */
function brimly_register_script() {
	wp_register_script(
		'brimly-embed',
		brimly_origin() . '/embed.js',
		array(),
		BRIMLY_VERSION,
		array(
			'strategy'  => 'async',
			'in_footer' => true,
		)
	);
}
add_action( 'init', 'brimly_register_script' );

/**
 * Markup of a widget.
 *
 * @param string $studio  Studio identifier ('' = the one in Settings → Brimly).
 * @param string $type    planning, rdv, espace or contact.
 * @param string $wrapper Attributes of the wrapping element, already escaped.
 * @return string HTML.
 */
function brimly_widget_html( $studio, $type, $wrapper ) {
	$studio = brimly_sanitize_studio( $studio );
	if ( '' === $studio ) {
		$studio = brimly_default_studio();
	}
	if ( '' === $studio ) {
		// Only people who can fix it see why nothing shows.
		if ( ! current_user_can( 'edit_posts' ) ) {
			return '';
		}
		return sprintf(
			'<p %s>%s</p>',
			$wrapper,
			esc_html__( 'Brimly: add your studio address in Settings → Brimly to show your widget here.', 'brimly' )
		);
	}

	$types     = brimly_widget_types();
	$attribute = isset( $types[ $type ] ) ? $types[ $type ] : $types['planning'];
	wp_enqueue_script( 'brimly-embed' );

	$html = sprintf( '<div %s><div %s="%s"></div>', $wrapper, $attribute, esc_attr( $studio ) );
	// Credit link: opt-in only (Settings → Brimly), never by default.
	if ( get_option( 'brimly_credit' ) ) {
		$html .= sprintf(
			'<p class="brimly-credit" style="margin:8px 0 0;font-size:13px;opacity:.75">%s</p>',
			sprintf(
				/* translators: %s: link to brimly.fr, labelled "Brimly". */
				esc_html__( 'Bookings with %s', 'brimly' ),
				'<a href="' . esc_url( 'https://brimly.fr' ) . '">Brimly</a>'
			)
		);
	}
	return $html . '</div>';
}

/**
 * Tags and attributes a widget may print (everything else is stripped).
 *
 * @return array
 */
function brimly_allowed_html() {
	$div = array(
		'class' => true,
		'id'    => true,
		'style' => true,
	);
	foreach ( brimly_widget_types() as $attribute ) {
		$div[ $attribute ] = true;
	}
	return array(
		'div' => $div,
		'p'   => array(
			'class' => true,
			'id'    => true,
			'style' => true,
		),
		'a'   => array( 'href' => true ),
	);
}

/**
 * [brimly] shortcode.
 *
 * [brimly] shows the class schedule of the studio set in Settings → Brimly.
 * Options: type="planning|rdv|espace|contact", studio="studio-identifier".
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function brimly_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'studio' => '',
			'type'   => 'planning',
		),
		$atts,
		'brimly'
	);
	return wp_kses( brimly_widget_html( $atts['studio'], $atts['type'], 'class="brimly-widget"' ), brimly_allowed_html() );
}
add_shortcode( 'brimly', 'brimly_shortcode' );

/**
 * "Brimly" block (block/block.json, rendered by block/render.php).
 */
function brimly_register_block() {
	register_block_type( BRIMLY_DIR . '/block' );
}
add_action( 'init', 'brimly_register_block' );

/**
 * Data and translations for the block editor.
 */
function brimly_block_editor_assets() {
	$handle = generate_block_asset_handle( 'brimly/widget', 'editorScript' );
	$data   = array(
		'studio'      => brimly_default_studio(),
		'origin'      => brimly_origin(),
		'settingsUrl' => admin_url( 'options-general.php?page=brimly' ),
	);
	wp_add_inline_script( $handle, 'window.brimlyBlock = ' . wp_json_encode( $data ) . ';', 'before' );
	wp_set_script_translations( $handle, 'brimly' );
}
add_action( 'enqueue_block_editor_assets', 'brimly_block_editor_assets' );
