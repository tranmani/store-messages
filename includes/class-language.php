<?php
/**
 * The visitor's language, and sending an email in a subscriber's language.
 *
 * Works on its own (WordPress locale) and uses Overlay Multilingual when it is
 * active: its language codes, its locale per language and its dictionary for
 * the finished email.
 *
 * @package StoreMessages
 */

namespace StoreMessages;

defined( 'ABSPATH' ) || exit;

class Language {

	/** Language of the current request, as a short code ("en", "fr"). */
	public static function current() {
		$lang = function_exists( 'ovml_lang' ) ? (string) ovml_lang() : substr( determine_locale(), 0, 2 );
		return (string) apply_filters( 'stms_current_language', sanitize_key( $lang ) );
	}

	/** Languages the store offers: [code => code]. */
	public static function all() {
		$codes = function_exists( 'ovml_languages' ) ? array_keys( (array) ovml_languages() ) : [ substr( get_locale(), 0, 2 ) ];
		return array_combine( $codes, $codes );
	}

	/**
	 * Language the customer ordered in, from Overlay Multilingual or WPML order data
	 * ("" = the store's default). Other plugins: filter stms_order_language.
	 */
	public static function for_order( $order ) {
		$lang = '';
		if ( $order instanceof \WC_Order ) {
			$lang = (string) ( $order->get_meta( '_ovml_lang' ) ?: $order->get_meta( 'wpml_language' ) );
		}
		$lang = (string) apply_filters( 'stms_order_language', sanitize_key( $lang ), $order );
		return isset( self::all()[ $lang ] ) ? $lang : '';
	}

	/**
	 * Language for an email about an account: the language of the page the
	 * customer is on (registering, asking for a new password), else the
	 * language of their latest order, else their profile language.
	 */
	public static function for_user( $user ) {
		$lang = '';
		if ( ( ! is_admin() || wp_doing_ajax() ) && ! wp_doing_cron() && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			$lang = self::current();
		}
		if ( ( '' === $lang || ! isset( self::all()[ $lang ] ) ) && $user instanceof \WP_User ) {
			$orders = function_exists( 'wc_get_orders' ) ? wc_get_orders( [ 'customer_id' => $user->ID, 'limit' => 1, 'orderby' => 'date', 'order' => 'DESC', 'type' => 'shop_order' ] ) : [];
			$lang   = $orders ? self::for_order( $orders[0] ) : '';
			if ( '' === $lang && $user->locale ) {
				$lang = substr( (string) $user->locale, 0, 2 );
			}
		}
		$lang = (string) apply_filters( 'stms_user_language', sanitize_key( $lang ), $user );
		return isset( self::all()[ $lang ] ) ? $lang : '';
	}

	/** A template's one-line texts through the dictionary (built-in texts are already translated by run()). */
	public static function translate_template( array $tpl, $lang ) {
		foreach ( [ 'subject', 'heading', 'preheader' ] as $key ) {
			$tpl[ $key ] = self::translate_text( (string) ( $tpl[ $key ] ?? '' ), $lang );
		}
		// The body too, before placeholders are filled: a dictionary entry such as
		// "Hi {first_name}," then matches every recipient, not just one rendered name.
		if ( isset( $tpl['body'] ) && is_string( $tpl['body'] ) ) {
			$tpl['body'] = self::translate_html( $tpl['body'], $lang );
		}
		return $tpl;
	}

	public static function is_default( $lang ) {
		return '' === (string) $lang || ( function_exists( 'ovml_is_default' ) ? ovml_is_default( $lang ) : substr( get_locale(), 0, 2 ) === $lang );
	}

	/** Run $fn with $lang as the language for translations; returns what $fn returns. */
	public static function run( $lang, callable $fn ) {
		if ( self::is_default( $lang ) || ! function_exists( 'ovml_locale' ) || ! isset( self::all()[ $lang ] ) ) {
			return $fn();
		}
		$previous              = $GLOBALS['ovml_tlang'] ?? null;
		$GLOBALS['ovml_tlang'] = $lang;
		$switched              = switch_to_locale( ovml_locale( $lang ) );
		add_filter( 'woocommerce_date_format', [ __CLASS__, 'date_format' ], 99 );
		try {
			return $fn();
		} finally {
			remove_filter( 'woocommerce_date_format', [ __CLASS__, 'date_format' ], 99 );
			if ( $switched ) {
				restore_previous_locale();
			}
			if ( null === $previous ) {
				unset( $GLOBALS['ovml_tlang'] );
			} else {
				$GLOBALS['ovml_tlang'] = $previous;
			}
		}
	}

	/** Translate a finished email's text with Overlay Multilingual's dictionary. */
	public static function translate_html( $html, $lang ) {
		if ( ! self::is_default( $lang ) && class_exists( '\OverlayML\Dictionary' ) ) {
			$html = \OverlayML\Dictionary::translate_html( $html, $lang );
		}
		return $html;
	}

	/**
	 * Date format in the language being rendered: the site format is a dictionary
	 * phrase too, so "F j, Y" can become "j F Y" in French ("2 décembre 2027").
	 */
	public static function date_format( $format ) {
		return function_exists( 'ovml_t' ) ? ovml_t( (string) $format ) : $format;
	}

	public static function translate_text( $text, $lang ) {
		return ! self::is_default( $lang ) && function_exists( 'ovml_t' ) ? ovml_t( $text, $lang ) : $text;
	}
}
