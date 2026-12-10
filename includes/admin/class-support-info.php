<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "Informații pentru suport" on the Ghid screen: six lines with the versions
 * and the BiscuitWP settings that explain most support questions, for the
 * site owner to paste into a GitHub issue or an email. The text goes public
 * often, so it never carries the site address, emails, server paths or the
 * full plugin list.
 */
class CMP_Support_Info {

	/** Cache and multilingual plugins worth naming: plugin file => name. */
	const EXTRAS = array(
		'litespeed-cache/litespeed-cache.php'           => 'LiteSpeed Cache',
		'wp-rocket/wp-rocket.php'                       => 'WP Rocket',
		'w3-total-cache/w3-total-cache.php'             => 'W3 Total Cache',
		'wp-super-cache/wp-cache.php'                   => 'WP Super Cache',
		'wp-fastest-cache/wpFastestCache.php'           => 'WP Fastest Cache',
		'autoptimize/autoptimize.php'                   => 'Autoptimize',
		'sg-cachepress/sg-cachepress.php'               => 'SiteGround Optimizer',
		'hummingbird-performance/wp-hummingbird.php'    => 'Hummingbird',
		'breeze/breeze.php'                             => 'Breeze',
		'sitepress-multilingual-cms/sitepress.php'      => 'WPML',
		'polylang/polylang.php'                         => 'Polylang',
		'polylang-pro/polylang.php'                     => 'Polylang',
		'translatepress-multilingual/index.php'         => 'TranslatePress',
		'weglot/weglot.php'                             => 'Weglot',
	);

	/**
	 * Pure: the names from EXTRAS for the active plugin files, each once, in
	 * the order of EXTRAS.
	 *
	 * @param array $active Active plugin files (site and network).
	 * @return string[]
	 */
	public static function extras( array $active ) {
		$on  = array_flip( array_filter( $active, 'is_string' ) );
		$out = array();
		foreach ( self::EXTRAS as $file => $name ) {
			if ( isset( $on[ $file ] ) && ! in_array( $name, $out, true ) ) {
				$out[] = $name;
			}
		}
		return $out;
	}

	/**
	 * Pure: the six lines, joined with "\n". Missing keys take the plugin's
	 * defaults (Pro, Brand, Strict, GPC on, maps and local fonts off).
	 *
	 * @param array $info See collect().
	 * @return string
	 */
	public static function text( array $info ) {
		$get = function ( $key, $default ) use ( $info ) {
			return array_key_exists( $key, $info ) && null !== $info[ $key ] ? $info[ $key ] : $default;
		};
		$yes = __( 'da', 'biscuitwp' );
		$no  = __( 'nu', 'biscuitwp' );
		$sep = ' · ';

		$lines   = array();
		$lines[] = sprintf(
			/* translators: 1: BiscuitWP version, 2: update channel (stable or beta), 3: WordPress version, 4: PHP version */
			__( 'BiscuitWP %1$s (%2$s) · WordPress %3$s · PHP %4$s', 'biscuitwp' ),
			(string) $get( 'version', '' ),
			'beta' === $get( 'channel', 'stable' ) ? 'beta' : 'stable',
			(string) $get( 'wp', '' ),
			(string) $get( 'php', '' )
		);

		$theme  = self::theme_label( $get( 'theme', array() ) );
		$parent = self::theme_label( $get( 'parent', array() ) );
		if ( '' !== $parent ) {
			/* translators: 1: child theme name and version, 2: parent theme name and version */
			$theme = sprintf( __( '%1$s (părinte %2$s)', 'biscuitwp' ), $theme, $parent );
		}
		$lines[] = implode(
			$sep,
			array(
				/* translators: %s: theme name and version */
				sprintf( __( 'Tema: %s', 'biscuitwp' ), $theme ),
				/* translators: %s: yes or no */
				sprintf( __( 'Multisite: %s', 'biscuitwp' ), $get( 'multisite', false ) ? $yes : $no ),
				/* translators: %s: site locale, e.g. ro_RO */
				sprintf( __( 'Limba site-ului: %s', 'biscuitwp' ), (string) $get( 'locale', '' ) ),
			)
		);

		if ( 'light' === $get( 'mode', 'pro' ) ) {
			$lines[] = __( 'Banner: Light', 'biscuitwp' );
		} else {
			$styles  = array(
				'minimal'  => __( 'Minimal', 'biscuitwp' ),
				'brand'    => __( 'Brand', 'biscuitwp' ),
				'friendly' => __( 'Prietenos', 'biscuitwp' ),
			);
			$style   = (string) $get( 'style', 'brand' );
			$lines[] = implode(
				$sep,
				array(
					/* translators: %s: banner style name */
					sprintf( __( 'Banner: Pro, stil %s', 'biscuitwp' ), isset( $styles[ $style ] ) ? $styles[ $style ] : $styles['brand'] ),
					/* translators: %s: Strict or Advanced */
					sprintf( __( 'Măsurare: %s', 'biscuitwp' ), 'advanced' === $get( 'measurement', 'strict' ) ? 'Advanced' : 'Strict' ),
				)
			);
		}

		/* translators: %s: whether the Google map waits for consent */
		$facts = array( sprintf( __( 'Harta Google: %s', 'biscuitwp' ), $get( 'maps', false ) ? __( 'ținută până la acord', 'biscuitwp' ) : __( 'se încarcă înainte de acord', 'biscuitwp' ) ) );
		if ( 'light' !== $get( 'mode', 'pro' ) ) {
			// Local fonts and GPC act only in Pro: in Light they would describe settings that do nothing.
			/* translators: %s: yes or no */
			$facts[] = sprintf( __( 'Fonturi locale: %s', 'biscuitwp' ), $get( 'fonts', false ) ? $yes : $no );
			/* translators: %s: yes or no */
			$facts[] = sprintf( __( 'GPC: %s', 'biscuitwp' ), $get( 'gpc', true ) ? $yes : $no );
		}
		$lines[] = implode( $sep, $facts );

		$none    = __( 'niciunul', 'biscuitwp' );
		$known   = array_values( array_filter( (array) $get( 'known', array() ), 'is_string' ) );
		$extras  = self::extras( (array) $get( 'active', array() ) );
		/* translators: %s: comma-separated plugin names, or "niciunul" */
		$lines[] = sprintf( __( 'Recunoscute: %s', 'biscuitwp' ), $known ? implode( ', ', $known ) : $none );
		/* translators: %s: comma-separated plugin names, or "niciunul" */
		$lines[] = sprintf( __( 'Cache și multilingv: %s', 'biscuitwp' ), $extras ? implode( ', ', $extras ) : $none );

		return implode( "\n", $lines );
	}

	/** Pure: "Name Version", "Name", or '' for a missing theme. */
	private static function theme_label( $theme ) {
		if ( ! is_array( $theme ) ) {
			return '';
		}
		$name    = isset( $theme['name'] ) ? trim( (string) $theme['name'] ) : '';
		$version = isset( $theme['version'] ) ? trim( (string) $theme['version'] ) : '';
		if ( '' === $name ) {
			return '';
		}
		return '' === $version ? $name : $name . ' ' . $version;
	}

	/**
	 * Pure: the BiscuitWP facts in effect, read from the stored settings the
	 * way the rest of the plugin reads them (Advanced needs Pro with blocking
	 * on, local fonts are Pro only, GPC is on unless turned off).
	 *
	 * @param array $s The cmp_settings option.
	 * @return array mode, measurement, fonts, gpc, maps
	 */
	public static function settings( array $s ) {
		$mode = isset( $s['mode'] ) && 'light' === $s['mode'] ? 'light' : 'pro';
		$adv  = class_exists( 'CMP_Services' ) ? CMP_Services::measurement_active( $s )
			: 'pro' === $mode && ! empty( $s['block_scripts'] ) && isset( $s['measurement'] ) && 'advanced' === $s['measurement'];
		return array(
			'mode'        => $mode,
			'measurement' => $adv ? 'advanced' : 'strict',
			'fonts'       => 'pro' === $mode && ! empty( $s['localize_fonts'] ),
			'gpc'         => ! array_key_exists( 'respect_gpc', $s ) || ! empty( $s['respect_gpc'] ),
			'maps'        => class_exists( 'CMP_Services' ) && CMP_Services::gate_on( $s ),
		);
	}

	/**
	 * WordPress wrapper: the facts for text(), read from this site. Reads only.
	 *
	 * @return array
	 */
	public static function collect() {
		$s     = class_exists( 'CMP_Consent' ) ? CMP_Consent::get_settings() : array();
		$s     = is_array( $s ) ? $s : array();
		$theme = wp_get_theme();
		$par   = $theme->parent();
		$site  = get_option( 'active_plugins', array() );
		$net   = is_multisite() ? get_site_option( 'active_sitewide_plugins', array() ) : array();
		$known = array();
		foreach ( class_exists( 'CMP_Known_Plugins' ) ? CMP_Known_Plugins::current() : array() as $row ) {
			if ( is_array( $row ) && ! empty( $row['name'] ) ) {
				$known[] = (string) $row['name'];
			}
		}
		$look = class_exists( 'CMP_Appearance' ) ? CMP_Appearance::from_settings( $s ) : array();

		return self::settings( $s ) + array(
			'version'     => defined( 'CMP_VERSION' ) ? CMP_VERSION : '',
			'channel'     => class_exists( 'CMP_Updater' ) ? CMP_Updater::channel() : 'stable',
			'wp'          => get_bloginfo( 'version' ),
			'php'         => PHP_VERSION,
			'theme'       => array( 'name' => $theme->get( 'Name' ), 'version' => $theme->get( 'Version' ) ),
			'parent'      => $par ? array( 'name' => $par->get( 'Name' ), 'version' => $par->get( 'Version' ) ) : null,
			'multisite'   => is_multisite(),
			'locale'      => get_locale(),
			'style'       => isset( $look['style'] ) ? (string) $look['style'] : 'brand',
			'known'       => array_values( array_unique( $known ) ),
			'active'      => array_merge( is_array( $site ) ? $site : array(), is_array( $net ) ? array_keys( $net ) : array() ),
		);
	}
}
