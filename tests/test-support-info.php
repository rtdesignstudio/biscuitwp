<?php
/**
 * The "Informații pentru suport" text on the Ghid screen (CMP_Support_Info):
 * six lines built from versions and settings, never the site address.
 */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
if ( ! function_exists( '__' ) ) {
	function __( $t, $d = null ) {
		return $t;
	}
}
require_once __DIR__ . '/../includes/admin/class-support-info.php';

$si_base = array(
	'version'     => '1.2.1',
	'channel'     => 'stable',
	'wp'          => '6.8',
	'php'         => '8.2',
	'theme'       => array( 'name' => 'Astra', 'version' => '4.6' ),
	'parent'      => null,
	'multisite'   => false,
	'locale'      => 'ro_RO',
	'mode'        => 'pro',
	'style'       => 'brand',
	'measurement' => 'strict',
	'maps'        => false,
	'fonts'       => true,
	'gpc'         => true,
	'known'       => array( 'WooCommerce', 'Site Kit by Google' ),
	'active'      => array( 'litespeed-cache/litespeed-cache.php', 'akismet/akismet.php', 'sitepress-multilingual-cms/sitepress.php' ),
);
$si_lines = explode( "\n", CMP_Support_Info::text( $si_base ) );

cmp_assert_eq( count( $si_lines ), 6, 'support info: six lines' );
cmp_assert_eq( $si_lines[0], 'BiscuitWP 1.2.1 (stable) · WordPress 6.8 · PHP 8.2', 'support info: versions line' );
cmp_assert_eq( $si_lines[1], 'Tema: Astra 4.6 · Multisite: nu · Limba site-ului: ro_RO', 'support info: theme line' );
cmp_assert_eq( $si_lines[2], 'Banner: Pro, stil Brand · Măsurare: Strict', 'support info: banner line (Pro)' );
cmp_assert_eq( $si_lines[3], 'Harta Google: se încarcă înainte de acord · Fonturi locale: da · GPC: da', 'support info: settings line' );
cmp_assert_eq( $si_lines[4], 'Recunoscute: WooCommerce, Site Kit by Google', 'support info: recognised plugins' );
cmp_assert_eq( $si_lines[5], 'Cache și multilingv: LiteSpeed Cache, WPML', 'support info: cache and multilingual' );

// Beta, multisite, Advanced, friendly, maps held, no local fonts, no GPC.
$si = explode( "\n", CMP_Support_Info::text( array_merge( $si_base, array( 'channel' => 'beta', 'multisite' => true, 'measurement' => 'advanced', 'style' => 'friendly', 'maps' => true, 'fonts' => false, 'gpc' => false ) ) ) );
cmp_assert_eq( $si[0], 'BiscuitWP 1.2.1 (beta) · WordPress 6.8 · PHP 8.2', 'support info: beta channel' );
cmp_assert_eq( $si[1], 'Tema: Astra 4.6 · Multisite: da · Limba site-ului: ro_RO', 'support info: multisite yes' );
cmp_assert_eq( $si[2], 'Banner: Pro, stil Prietenos · Măsurare: Advanced', 'support info: Advanced, Prietenos' );
cmp_assert_eq( $si[3], 'Harta Google: ținută până la acord · Fonturi locale: nu · GPC: nu', 'support info: maps held, fonts and GPC off' );

// Light: no style, no measurement.
$si = explode( "\n", CMP_Support_Info::text( array_merge( $si_base, array( 'mode' => 'light', 'style' => 'minimal', 'measurement' => 'advanced' ) ) ) );
cmp_assert_eq( $si[2], 'Banner: Light', 'support info: Light line has no style and no measurement' );

// Child theme; a theme without a version; a child whose parent has no version.
$si = explode( "\n", CMP_Support_Info::text( array_merge( $si_base, array( 'theme' => array( 'name' => 'Copil', 'version' => '1.0' ), 'parent' => array( 'name' => 'Astra', 'version' => '4.6' ) ) ) ) );
cmp_assert_eq( $si[1], 'Tema: Copil 1.0 (părinte Astra 4.6) · Multisite: nu · Limba site-ului: ro_RO', 'support info: child theme with parent' );
$si = explode( "\n", CMP_Support_Info::text( array_merge( $si_base, array( 'theme' => array( 'name' => 'Astra', 'version' => '' ) ) ) ) );
cmp_assert_eq( $si[1], 'Tema: Astra · Multisite: nu · Limba site-ului: ro_RO', 'support info: theme without a version' );
$si = explode( "\n", CMP_Support_Info::text( array_merge( $si_base, array( 'theme' => array( 'name' => 'Copil', 'version' => '' ), 'parent' => array( 'name' => 'Astra', 'version' => '' ) ) ) ) );
cmp_assert_eq( $si[1], 'Tema: Copil (părinte Astra) · Multisite: nu · Limba site-ului: ro_RO', 'support info: child and parent without versions' );
$si = explode( "\n", CMP_Support_Info::text( array_merge( $si_base, array( 'parent' => array( 'name' => '', 'version' => '' ) ) ) ) );
cmp_assert_eq( $si[1], 'Tema: Astra 4.6 · Multisite: nu · Limba site-ului: ro_RO', 'support info: a missing parent leaves no empty brackets' );

// None recognised, none from the fixed list.
$si = explode( "\n", CMP_Support_Info::text( array_merge( $si_base, array( 'known' => array(), 'active' => array( 'akismet/akismet.php' ) ) ) ) );
cmp_assert_eq( $si[4], 'Recunoscute: niciunul', 'support info: no recognised plugins' );
cmp_assert_eq( $si[5], 'Cache și multilingv: niciunul', 'support info: no cache or multilingual plugins' );

// extras(): order of the fixed list, one name once.
cmp_assert_eq( CMP_Support_Info::extras( array( 'polylang/polylang.php', 'polylang-pro/polylang.php' ) ), array( 'Polylang' ), 'support info: Polylang and Polylang Pro give one name' );
cmp_assert_eq( CMP_Support_Info::extras( array( 'weglot/weglot.php', 'wp-rocket/wp-rocket.php' ) ), array( 'WP Rocket', 'Weglot' ), 'support info: names in the order of the fixed list' );
cmp_assert_eq( CMP_Support_Info::extras( array() ), array(), 'support info: no active plugins, no names' );
cmp_assert_eq( CMP_Support_Info::extras( array( 'litespeed-cache/litespeed-cache.php', 7, null ) ), array( 'LiteSpeed Cache' ), 'support info: non-string entries are ignored' );

// Missing keys: the plugin's defaults, no notices.
$si_notice = false;
set_error_handler( function () use ( &$si_notice ) {
	$si_notice = true;
	return true;
} );
$si = explode( "\n", CMP_Support_Info::text( array() ) );
restore_error_handler();
cmp_assert( ! $si_notice, 'support info: an empty array raises no notice' );
cmp_assert_eq( count( $si ), 6, 'support info: six lines from an empty array' );
cmp_assert_eq( $si[2], 'Banner: Pro, stil Brand · Măsurare: Strict', 'support info: defaults Pro, Brand, Strict' );
cmp_assert_eq( $si[3], 'Harta Google: se încarcă înainte de acord · Fonturi locale: nu · GPC: da', 'support info: defaults maps off, fonts off, GPC on' );

// Never an address, an email or a path.
$si_all = CMP_Support_Info::text( $si_base );
foreach ( array( 'http', '@', '/wp-content', 'wp-content' ) as $si_bad ) {
	cmp_assert( false === strpos( $si_all, $si_bad ), "support info: the text has no {$si_bad}" );
}

// Final review: the facts in effect, not the stored values (as the rest of the plugin reads them).
require_once __DIR__ . '/../includes/class-services.php';
$si_f = CMP_Support_Info::settings( array( 'mode' => 'pro', 'block_scripts' => false, 'measurement' => 'advanced' ) );
cmp_assert_eq( $si_f['measurement'], 'strict', 'support info: Pro with blocking off and a stored Advanced reports Strict (measurement_active)' );
$si_f = CMP_Support_Info::settings( array( 'mode' => 'pro', 'block_scripts' => true, 'measurement' => 'advanced' ) );
cmp_assert_eq( $si_f['measurement'], 'advanced', 'support info: Pro with blocking on and Advanced reports Advanced' );
$si_f = CMP_Support_Info::settings( array( 'mode' => 'light', 'localize_fonts' => true, 'respect_gpc' => true ) );
cmp_assert_eq( array( $si_f['mode'], $si_f['fonts'] ), array( 'light', false ), 'support info: local fonts are off in Light (Pro only)' );
$si_f = CMP_Support_Info::settings( array() );
cmp_assert_eq( array( $si_f['mode'], $si_f['measurement'], $si_f['fonts'], $si_f['gpc'], $si_f['maps'] ), array( 'pro', 'strict', false, true, false ), 'support info: empty settings give the defaults' );
$si_f = CMP_Support_Info::settings( array( 'respect_gpc' => false, 'localize_fonts' => true, 'mode' => 'pro' ) );
cmp_assert_eq( array( $si_f['gpc'], $si_f['fonts'] ), array( false, true ), 'support info: GPC off and local fonts on in Pro' );
// Light: fonts and GPC do nothing there, so line 4 names only the map.
$si = explode( "\n", CMP_Support_Info::text( array_merge( $si_base, array( 'mode' => 'light', 'maps' => true ) ) ) );
cmp_assert_eq( $si[3], 'Harta Google: ținută până la acord', 'support info: Light line 4 has no fonts and no GPC' );
