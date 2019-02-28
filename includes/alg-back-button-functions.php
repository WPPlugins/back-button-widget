<?php
/**
 * Back Button Widget - Functions.
 *
 * @version 1.0.1
 * @since   1.0.0
 * @author  Algoritmika Ltd.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! function_exists( 'alg_back_button' ) ) {
	/**
	 * alg_back_button.
	 *
	 * @version 1.0.1
	 * @since   1.0.0
	 * @todo    [dev] disable button on no history
	 * @todo    [dev] (maybe) option to output `<button>` (instead of `<input type="button">`)
	 * @todo    [dev] (maybe) color picker
	 * @todo    [feature] predefined CSS styles
	 * @todo    [feature] (maybe) option to enable/disable confirmation (and option for confirmation text)
	 */
	function alg_back_button( $label, $class = '', $style = '', $type = 'input' ) {
		if ( '' == $label ) {
			$label = __( 'Back', 'back-button-widget' );
		}
		switch ( $type ) {
			case 'simple':
				return sprintf( '<a href="javascript:history.back()" class="alg_back_button_simple %s" style="%s">%s</a>', $class, $style, $label );
			default: // 'input'
				return sprintf( '<input type="button" value="%s" class="alg_back_button_input %s" style="%s" onclick="window.history.back()" />', $label, $class, $style );
		}
	}
}

if ( ! function_exists( 'alg_back_button_shortcode' ) ) {
	/**
	 * alg_back_button_shortcode.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 */
	function alg_back_button_shortcode( $atts ) {
		$defaults = array(
			'label' => __( 'Back', 'back-button-widget' ),
			'class' => '',
			'style' => '',
			'type'  => 'input',
		);
		$atts = shortcode_atts( $defaults, $atts, 'alg_back_button' );
		return alg_back_button( $atts['label'], $atts['class'], $atts['style'], $atts['type'] );
	}
}
add_shortcode( 'alg_back_button', 'alg_back_button_shortcode' );
