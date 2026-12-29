<?php
/**
 * Front-end markup of the "Brimly" block.
 *
 * @package Brimly
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo wp_kses(
	brimly_widget_html(
		isset( $attributes['studio'] ) ? $attributes['studio'] : '',
		isset( $attributes['type'] ) ? $attributes['type'] : 'planning',
		get_block_wrapper_attributes( array( 'class' => 'brimly-widget' ) )
	),
	brimly_allowed_html()
);
