<?php
/**
 * Dependency-free test runner for Acme Fix Images.
 *
 * @package Acme_Fix_Images
 */

error_reporting( E_ALL );
date_default_timezone_set( 'UTC' );
set_error_handler(
	function ( $severity, $message, $file, $line ) {
		throw new ErrorException( $message, 0, $severity, $file, $line );
	}
);

define( 'ABSPATH', '/tmp/opencode/afi-tests/' );
define( 'WPINC', 'wp-includes' );

$root = dirname( __DIR__ );
if ( ! is_dir( '/tmp/opencode/afi-tests-img' ) ) {
	mkdir( '/tmp/opencode/afi-tests-img', 0777, true );
}
file_put_contents( '/tmp/opencode/afi-tests-img/large.jpg', 'fake-jpeg' );

$GLOBALS['hooks']              = array();
$GLOBALS['options_store']      = array(
	'thumbnail_size_w'  => '150',
	'thumbnail_size_h'  => '150',
	'thumbnail_crop'    => '1',
	'medium_size_w'     => '300',
	'medium_size_h'     => '300',
	'medium_crop'       => '',
	'medium_large_size_w' => '768',
	// medium_large_size_h intentionally missing (false from get_option).
	'large_size_w'      => '1024',
	'large_size_h'      => '1024',
);
$GLOBALS['query_ids']          = array();
$GLOBALS['query_found']        = 0;
$GLOBALS['made_sizes']         = array();
$GLOBALS['updated_metadata']   = array();
$GLOBALS['deleted_files']      = array();
$GLOBALS['textdomain_loads']   = array();
$GLOBALS['localize_data']      = null;
$GLOBALS['current_screen_base'] = 'appearance_page_acme-fix-images';
$GLOBALS['_wp_additional_image_sizes'] = array(
	'afi_custom' => array( 'width' => 300, 'height' => 300, 'crop' => array( 0, 0 ) ),
);
$GLOBALS['attachment_meta_fixture'] = array();

class WP_Error {
	private $code;
	private $message;
	private $data;
	public function __construct( $code = '', $message = '', $data = '' ) {
		$this->code    = $code;
		$this->message = $message;
		$this->data    = $data;
	}
	public function get_error_code() {
		return $this->code;
	}
	public function get_error_data() {
		return $this->data;
	}
	public function get_error_message() {
		return $this->message;
	}
}
class WP_Rest_Controller {
	protected $rest_base;
}
class WP_REST_Server {
	const READABLE = 'GET';
	const EDITABLE = 'POST, PUT, PATCH';
}
class WP_REST_Request {
	private $body_params = array();
	private $method = 'GET';
	public function __construct( $method = '', $route = '', $attributes = array(), $params = array() ) {
		if ( $method ) {
			$this->set_method( $method );
		}
	}
	public function set_method( $m ) {
		$this->method = strtoupper( $m );
	}
	public function set_body_params( $p ) {
		$this->body_params = $p;
	}
	public function get_params() {
		return $this->body_params;
	}
	public function get_param( $k ) {
		return $this->body_params[ $k ] ?? null;
	}
}
class WP_REST_Response {
	private $data;
	private $headers = array();
	public function __construct( $data = null ) {
		$this->data = $data;
	}
	public function get_data() {
		return $this->data;
	}
	public function header( $k, $v ) {
		$this->headers[ $k ] = $v;
	}
	public function get_headers() {
		return $this->headers;
	}
}
class WP_Query {
	private $ids;
	private $idx = 0;
	public function __construct( $args ) {
		$this->ids = $GLOBALS['query_ids'];
		$this->found_posts = $GLOBALS['query_found'] ?? count( $this->ids );
	}
	public function have_posts() {
		return $this->idx < count( $this->ids );
	}
	public function the_post() {
		$GLOBALS['current_id'] = $this->ids[ $this->idx++ ];
	}
	public $found_posts;
}
$GLOBALS['current_id'] = 0;

class Fake_Filesystem {
	public function exists( $file ) {
		return file_exists( $file );
	}
	public function delete( $file ) {
		$GLOBALS['deleted_files'][] = $file;
		return @unlink( $file );
	}
}
$GLOBALS['wp_filesystem'] = new Fake_Filesystem();

function add_action( $hook, $cb, $prio = 10, $args = 1 ) {
	$GLOBALS['hooks'][ $hook ][] = array( 'type' => 'action', 'cb' => $cb, 'priority' => $prio );
	return true;
}
function add_filter( $hook, $cb, $prio = 10, $args = 1 ) {
	$GLOBALS['hooks'][ $hook ][] = array( 'type' => 'filter', 'cb' => $cb, 'priority' => $prio );
	return true;
}
function has_hook_type( $hook, $type ) {
	foreach ( $GLOBALS['hooks'][ $hook ] ?? array() as $h ) {
		if ( $h['type'] === $type ) {
			return $h;
		}
	}
	return null;
}
function __( $s, $d = null ) {
	return $s;
}
function _e( $s, $d = null ) {
	echo $s;
}
function esc_html__( $s, $d = null ) {
	return $s;
}
function esc_html_e( $s, $d = null ) {
	echo $s;
}
function esc_attr( $s ) {
	return htmlspecialchars( is_scalar( $s ) ? (string) $s : '', ENT_QUOTES, 'UTF-8' );
}
function esc_html( $s ) {
	return htmlspecialchars( is_scalar( $s ) ? (string) $s : '', ENT_QUOTES, 'UTF-8' );
}
function esc_url( $s ) {
	return trim( (string) $s );
}
function sanitize_text_field( $s ) {
	return is_scalar( $s ) ? trim( preg_replace( '/[\r\n\t]+/', ' ', strip_tags( (string) $s ) ) ) : '';
}
function sanitize_key( $k ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $k ) );
}
function absint( $i ) {
	return abs( (int) $i );
}
function wp_unslash( $v ) {
	return $v;
}
function wp_basename( $path, $suffix = '' ) {
	return basename( $path, $suffix );
}
function trailingslashit( $s ) {
	return rtrim( $s, '/' ) . '/';
}
function apply_filters( $tag, $value = null ) {
	return $value;
}
function get_option( $key, $default = false ) {
	return array_key_exists( $key, $GLOBALS['options_store'] ) ? $GLOBALS['options_store'][ $key ] : $default;
}
function get_intermediate_image_sizes() {
	return array( 'thumbnail', 'medium', 'medium_large', 'large', '1536x1536', '2048x2048', 'afi_custom' );
}
function rest_sanitize_boolean( $bool ) {
	if ( is_bool( $bool ) ) {
		return $bool;
	}
	if ( is_numeric( $bool ) ) {
		return 0 != $bool;
	}
	if ( is_string( $bool ) ) {
		$lower = strtolower( $bool );
		return in_array( $lower, array( '1', 'true' ), true );
	}
	return (bool) $bool;
}
function rest_sanitize_value_from_schema( $value, $schema ) {
	if ( ! isset( $schema['type'] ) ) {
		return $value;
	}
	if ( 'array' === $schema['type'] ) {
		if ( ! is_array( $value ) ) {
			return new WP_Error( 'rest_invalid_type' );
		}
		$out = array();
		foreach ( $value as $item ) {
			if ( ! is_scalar( $item ) ) {
				continue;
			}
			$out[] = isset( $schema['items'] ) ? sanitize_text_field( (string) $item ) : $item;
		}
		return $out;
	}
	if ( 'object' === $schema['type'] ) {
		if ( ! is_array( $value ) ) {
			return new WP_Error( 'rest_invalid_type' );
		}
		$out = array();
		$props = $schema['properties'] ?? array();
		foreach ( $value as $k => $v ) {
			if ( ! isset( $props[ $k ] ) ) {
				continue;
			}
			$prop = $props[ $k ];
			if ( 'object' === ( $prop['type'] ?? '' ) ) {
				$sub = rest_sanitize_value_from_schema( $v, $prop );
				if ( is_wp_error( $sub ) ) {
					return $sub;
				}
				$out[ $k ] = $sub;
			} elseif ( 'boolean' === ( $prop['type'] ?? '' ) ) {
				$out[ $k ] = rest_sanitize_boolean( $v );
			} elseif ( 'integer' === ( $prop['type'] ?? '' ) ) {
				$out[ $k ] = is_scalar( $v ) ? (int) $v : 0;
			} elseif ( 'array' === ( $prop['type'] ?? '' ) ) {
				$sub = rest_sanitize_value_from_schema( $v, $prop );
				if ( is_wp_error( $sub ) ) {
					return $sub;
				}
				$out[ $k ] = $sub;
			} else {
				$out[ $k ] = is_scalar( $v ) ? sanitize_text_field( (string) $v ) : $v;
			}
		}
		return $out;
	}
	return $value;
}
function rest_ensure_response( $data ) {
	return new WP_REST_Response( $data );
}
function is_wp_error( $t ) {
	return $t instanceof WP_Error;
}
function register_rest_route( $ns, $route, $args ) {
	return true;
}
function register_activation_hook( $f, $cb ) {
	return true;
}
function register_deactivation_hook( $f, $cb ) {
	return true;
}
function plugin_dir_path( $file ) {
	global $root;
	return $root . '/';
}
function plugin_dir_url( $file ) {
	return 'https://example.test/wp-content/plugins/acme-fix-images/';
}
function plugin_basename( $file ) {
	global $root;
	return str_replace( $root . '/', '', $file );
}
function load_plugin_textdomain( $domain, $deprecated = false, $path = false ) {
	$GLOBALS['textdomain_loads'][] = array( $domain, $path );
	return true;
}
function wp_generate_password( $l = 12 ) {
	return 'testnonce';
}
function wp_create_nonce( $a ) {
	return 'testnonce';
}
function get_rest_url() {
	return 'https://example.test/wp-json/';
}
function menu_page_url( $slug, $echo = true ) {
	return 'https://example.test/wp-admin/themes.php?page=' . $slug;
}
function wp_enqueue_script( $h, $src = '', $deps = array(), $ver = false, $footer = false ) {
	return true;
}
function wp_enqueue_style( $h, $src = '', $deps = array(), $ver = false ) {
	return true;
}
function wp_register_style( $h, $src = '', $deps = array(), $ver = false ) {
	return true;
}
function wp_style_add_data( $h, $k, $v ) {
	return true;
}
function wp_set_script_translations( $h, $d ) {
	return true;
}
function wp_localize_script( $h, $name, $data = array() ) {
	$GLOBALS['localize_data'] = $data;
	return true;
}
function get_current_screen() {
	return (object) array( 'base' => $GLOBALS['current_screen_base'] );
}
function add_submenu_page( $parent, $title, $menu, $cap, $slug, $cb, $pos ) {
	return 'appearance_page_' . $slug;
}
function get_post_thumbnail_id( $id ) {
	return (int) $id;
}
function get_the_ID() {
	return $GLOBALS['current_id'];
}
function wp_reset_postdata() {
	return true;
}
function get_post( $id ) {
	$map = array(
		5 => (object) array( 'ID' => 5, 'post_title' => 'Test large', 'post_mime_type' => 'image/jpeg' ),
		6 => (object) array( 'ID' => 6, 'post_title' => 'Test small', 'post_mime_type' => 'image/jpeg' ),
		9 => (object) array( 'ID' => 9, 'post_title' => 'Text file', 'post_mime_type' => 'text/plain' ),
	);
	return $map[ $id ] ?? null;
}
function get_post_mime_type( $post ) {
	if ( is_object( $post ) ) {
		return $post->post_mime_type ?? false;
	}
	$p = get_post( (int) $post );
	return $p ? $p->post_mime_type : false;
}
function file_is_displayable_image( $path ) {
	return (bool) preg_match( '/\.(jpe?g|png|gif)$/i', (string) $path );
}
function wp_getimagesize( $file ) {
	return array( 2400, 1800, 'image/jpeg' );
}
function wp_constrain_dimensions( $w, $h, $mw, $mh ) {
	return array( 128, 96 );
}
function _wp_relative_upload_path( $file ) {
	return basename( $file );
}
function image_get_intermediate_size( $id, $size ) {
	return false;
}
function image_make_intermediate_size( $file, $width, $height, $crop = false ) {
	$GLOBALS['made_sizes'][ basename( $file ) ][] = array( 'file' => $file, 'width' => $width, 'height' => $height, 'crop' => $crop );
	if ( ! $width && ! $height ) {
		return false;
	}
	return array( 'file' => 'made-' . $width . 'x' . $height . '.jpg', 'width' => $width, 'height' => $height );
}
function wp_read_image_metadata( $file ) {
	return array();
}
function wp_get_attachment_metadata( $id ) {
	return $GLOBALS['attachment_meta_fixture'] ?? array();
}
function get_attached_file( $id ) {
	$map = array(
		5 => '/tmp/opencode/afi-tests-img/large.jpg',
		6 => '/tmp/opencode/afi-tests-img/small.jpg',
	);
	return $map[ $id ] ?? false;
}
function wp_update_attachment_metadata( $id, $meta ) {
	$GLOBALS['updated_metadata'][ $id ] = $meta;
	return true;
}
function _doing_it_wrong() {
	return null;
}
function WP_Filesystem() {
	$GLOBALS['wp_filesystem'] = new Fake_Filesystem();
	return true;
}

require $root . '/acme-fix-images.php';

$failures = array();
$checks   = 0;
function check( $cond, $label ) {
	global $failures, $checks;
	$checks++;
	if ( ! $cond ) {
		$failures[] = $label;
		echo "FAIL: $label\n";
	}
}
function run_case( $label, $fn ) {
	try {
		$fn();
	} catch ( Throwable $e ) {
		check( false, "$label threw " . get_class( $e ) . ': ' . $e->getMessage() . ' @' . basename( $e->getFile() ) . ':' . $e->getLine() );
	}
}
function afi_req( $params ) {
	$r = new WP_REST_Request();
	$r->set_method( 'POST' );
	$r->set_body_params( $params );
	return $r;
}

// --- Hooks ---
run_case(
	'hooks',
	function () {
		check( null !== has_hook_type( 'admin_menu', 'action' ), 'hooks: admin_menu' );
		check( null !== has_hook_type( 'admin_enqueue_scripts', 'action' ), 'hooks: enqueue' );
		check( null !== has_hook_type( 'init', 'action' ), 'hooks: init register styles' );
		check( null !== has_hook_type( 'attachment_fields_to_edit', 'filter' ), 'hooks: attachment fields filter' );
		check( null !== has_hook_type( 'rest_api_init', 'action' ), 'hooks: rest_api_init (settings controller self-registers)' );
		check( null !== has_hook_type( 'plugins_loaded', 'action' ), 'hooks: i18n on plugins_loaded' );
	}
);

// --- Image sizes normalization ---
run_case(
	'image-sizes',
	function () {
		$sizes = acme_fix_images_get_image_sizes();
		check( 150 === $sizes['thumbnail']['width'] && true === $sizes['thumbnail']['crop'], 'sizes: thumbnail dims int, crop bool' );
		check( 0 === $sizes['medium_large']['height'], 'sizes: missing option height normalized to 0 (not false)' );
		check( array( 0, 0 ) === $sizes['afi_custom']['crop'], 'sizes: array crop preserved as ints' );
		$defaults = acme_fix_images_default_options();
		check( 'all' === $defaults['imgType'] && 1 === $defaults['paged'] && true === $defaults['resizeImg']['thumbnail']['on'], 'defaults: shape intact' );
		check( null === acme_fix_images_get_white_label( 'no-such-key' ), 'white-label: bogus key -> null without warning' );
		check( is_array( acme_fix_images_get_white_label( 'dashboard' ) ), 'white-label: dashboard key exists' );
	}
);

// --- Metadata generation: crop fallback + missing attachment ---
run_case(
	'generate-metadata',
	function () {
		$GLOBALS['made_sizes'] = array();
		$res = acme_fix_images_wp_generate_attachment_metadata(
			5,
			'/tmp/opencode/afi-tests-img/large.jpg',
			array( 'thumbnail', 'afi_custom' ),
			array( 'thumbnail' => array( 'on' => true, 'crop' => true ) )
		);
		$calls = $GLOBALS['made_sizes']['large.jpg'] ?? array();
		check( 2 === count( $calls ), 'gen: two sizes attempted' );
		check( true === ( $calls[0]['crop'] ?? null ), 'gen: thumbnail uses provided crop' );
		check( array( 0, 0 ) === ( $calls[1]['crop'] ?? null ), 'gen: afi_custom falls back to size crop (array preserved, no warning)' );
		check( isset( $res['metadata']['sizes']['thumbnail'] ), 'gen: metadata sizes recorded' );

		$res = acme_fix_images_wp_generate_attachment_metadata( 9999, '/tmp/opencode/afi-tests-img/large.jpg' );
		check( empty( $res['metadata'] ) && false !== strpos( implode( ' ', $res['msg'] ), 'should be an image' ), 'gen: missing attachment -> error msg, empty metadata, no warnings' );
	}
);

// --- Delete old thumbnails ---
run_case(
	'delete-old',
	function () {
		if ( ! is_dir( '/tmp/opencode/afi-tests-img' ) ) {
			mkdir( '/tmp/opencode/afi-tests-img', 0777, true );
		}
		file_put_contents( '/tmp/opencode/afi-tests-img/large-150x150.jpg', 'x' );
		file_put_contents( '/tmp/opencode/afi-tests-img/large.jpg', 'orig' );
		$GLOBALS['deleted_files'] = array();
		$GLOBALS['attachment_meta_fixture'] = array(
			'file'  => 'large.jpg',
			'sizes' => array(
				'thumbnail' => array( 'file' => 'large-150x150.jpg', 'width' => 150, 'height' => 150 ),
				'broken'    => array( 'file' => 'large-300x300.jpg' ),
			),
		);
		$msg = acme_fix_images_delete_old( 5, '/tmp/opencode/afi-tests-img/large.jpg' );
		check( ! file_exists( '/tmp/opencode/afi-tests-img/large-150x150.jpg' ), 'delete-old: existing thumb deleted' );
		check( file_exists( '/tmp/opencode/afi-tests-img/large.jpg' ), 'delete-old: original preserved' );
		$joined = implode( ' ', $msg );
		check( false !== strpos( $joined, 'Deleted: 150x150' ), 'delete-old: deleted msg formatted' );
		check( false !== strpos( $joined, 'Not exists: 0x0' ), 'delete-old: missing-dims entry formatted 0x0 without warnings' );
	}
);

// --- REST pre_regen ---
run_case(
	'rest-pre',
	function () {
		$api = acme_fix_images_api_settings();

		$GLOBALS['query_ids'] = array( 7, 6, 5 );
		$GLOBALS['query_found'] = 3;
		$resp = $api->pre_regen( afi_req( array( 'action' => 'pre', 'imgType' => 'all', 'paged' => 1 ) ) );
		check( array( 7, 6, 5 ) === $resp->get_data() && 3 === $resp->get_headers()['X-WP-Total'], 'pre: all returns ids + total header' );

		$resp = $api->pre_regen( afi_req( array() ) );
		check( array( 7, 6, 5 ) === $resp->get_data(), 'pre: empty params fall back to defaults (all/paged=1), no warnings' );

		$resp = $api->pre_regen( afi_req( array( 'imgType' => 'bogus' ) ) );
		check( array( 7, 6, 5 ) === $resp->get_data(), 'pre: bogus imgType falls back to all' );

		$GLOBALS['query_ids'] = array();
		$GLOBALS['query_found'] = 0;
		$resp = $api->pre_regen( afi_req( array( 'imgType' => 'all', 'paged' => 1 ) ) );
		check( array() === $resp->get_data() && 0 === $resp->get_headers()['X-WP-Total'], 'pre: no posts -> empty array + zero headers (initialized $items)' );

		$GLOBALS['query_ids'] = array( 5 );
		$GLOBALS['query_found'] = 1;
		$resp = $api->pre_regen( afi_req( array( 'imgType' => 'featured', 'postTypes' => array( 'post' ), 'paged' => 1 ) ) );
		check( array( 5 ) === $resp->get_data(), 'pre: featured returns thumbnail ids' );
	}
);

// --- REST update_item contract ---
run_case(
	'rest-update',
	function () {
		$api = acme_fix_images_api_settings();
		$file = '/tmp/opencode/afi-tests-img/large.jpg';
		if ( ! file_exists( $file ) ) {
			file_put_contents( $file, 'fake-jpeg' );
		}

		$r = $api->update_item( afi_req( array() ) );
		check( $r instanceof WP_Error && 400 === $r->get_error_data()['status'], 'update: missing action -> 400 WP_Error' );

		$r = $api->update_item( afi_req( array( 'action' => array( 'x' ) ) ) );
		check( $r instanceof WP_Error && 400 === $r->get_error_data()['status'], 'update: array action -> 400 (no TypeError)' );

		$r = $api->update_item( afi_req( array( 'action' => 'bogus' ) ) );
		check( $r instanceof WP_Error, 'update: unknown action -> WP_Error' );

		$r = $api->update_item( afi_req( array( 'action' => 'regen', 'id' => 5, 'thumbnails' => 'thumbnail' ) ) );
		check( $r instanceof WP_Error && 'rest_invalid_param' === $r->get_error_code(), 'update: string thumbnails -> 400 rest_invalid_param (no TypeError)' );

		$r = $api->update_item( afi_req( array( 'action' => 'regen', 'id' => 5, 'thumbnails' => array( 'thumbnail' ), 'resizeImg' => 'nope' ) ) );
		check( $r instanceof WP_Error && 'rest_invalid_param' === $r->get_error_code(), 'update: string resizeImg -> 400' );

		$r = $api->update_item( afi_req( array( 'action' => 'regen', 'id' => 9999, 'thumbnails' => array( 'thumbnail' ) ) ) );
		check( $r instanceof WP_Error && 'rest_invalid_param' === $r->get_error_code(), 'update: unknown id -> 400 (not null 200)' );

		$r = $api->update_item( afi_req( array( 'action' => 'regen', 'thumbnails' => array( 'thumbnail' ) ) ) );
		check( $r instanceof WP_Error, 'update: missing id -> WP_Error' );

		$GLOBALS['made_sizes'] = array();
		$r = $api->update_item( afi_req( array( 'action' => 'regen', 'id' => 5, 'thumbnails' => array( 'thumbnail', array( 'junk' ), 'afi_custom' ), 'resizeImg' => array( 'thumbnail' => array( 'on' => true, 'crop' => true ) ) ) ) );
		check( $r instanceof WP_REST_Response, 'update: valid regen returns response (non-scalar thumbnail element dropped)' );
		$data = $r ? $r->get_data() : array();
		check( 5 === ( $data['attachment']->ID ?? null ), 'update: response carries attachment' );
		check( isset( $GLOBALS['updated_metadata'][5]['sizes']['thumbnail'] ), 'update: attachment metadata written' );

		$r = $api->update_item( afi_req( array( 'action' => 'pre', 'imgType' => 'all', 'paged' => 1 ) ) );
		check( $r instanceof WP_REST_Response, 'update: action=pre routes to pre_regen response' );
	}
);

// --- Admin guards ---
run_case(
	'admin-guards',
	function () {
		$fresh = new Acme_Fix_Images_Admin();
		$links = $fresh->add_plugin_links( array(), 'acme-fix-images/acme-fix-images.php', array(), 'all' );
		check( isset( $links[0] ) && false !== strpos( $links[0], 'page=acme-fix-images' ), 'admin: plugin links use fallback slug when menu_info unset (no warning)' );

		$fresh->add_admin_menu();
		$links = $fresh->add_plugin_links( array(), 'acme-fix-images/acme-fix-images.php', array(), 'all' );
		check( isset( $links[0] ), 'admin: plugin links after menu set' );

		$post = (object) array( 'ID' => 5 );
		$fields = $fresh->fix_image_single( array(), $post );
		check( isset( $fields['acme-fix-images']['html'] ), 'admin: single-image field html present' );
		check( false !== strpos( $fields['acme-fix-images']['html'], 'result.attachment' ), 'admin: media JS checks result.attachment before Done' );
		check( false === strpos( $fields['acme-fix-images']['html'], "'-1'" ), 'admin: obsolete -1 success test removed' );
	}
);

// --- Metadata sync ---
run_case(
	'metadata',
	function () use ( $root ) {
		$main   = file_get_contents( $root . '/acme-fix-images.php' );
		$readme = file_get_contents( $root . '/readme.txt' );
		$pkg    = json_decode( file_get_contents( $root . '/package.json' ), true );
		$header = preg_match( '/^ \* Version:\s+(\S+)/m', $main, $m ) ? $m[1] : '';
		$stable = preg_match( '/^Stable tag: (.+)$/m', $readme, $m ) ? trim( $m[1] ) : '';
		$section = substr( $readme, strpos( $readme, '== Changelog ==' ) );
		$latest  = preg_match( '/^= ([0-9]+\.[0-9]+\.[0-9]+)[^\n]*=$/m', $section, $m ) ? $m[1] : '';
		check( '2.0.6' === $header, "metadata: header 2.0.6 (got $header)" );
		check( defined( 'ACME_FIX_IMAGES_VERSION' ) && '2.0.6' === ACME_FIX_IMAGES_VERSION, 'metadata: version constant matches header' );
		check( $stable === $header, 'metadata: Stable tag matches header' );
		check( $latest === $header, 'metadata: newest changelog entry matches header' );
		check( ( $pkg['version'] ?? '' ) === $header, 'metadata: package.json version matches header' );
		check( preg_match( '/^Requires PHP: 7\.2$/m', $readme ) === 1, 'metadata: readme Requires PHP 7.2' );
		check( preg_match( '/^Requires at least: 6\.5$/m', $readme ) === 1, 'metadata: readme Requires at least 6.5' );
		check( preg_match( '/^Tested up to: 7\.2$/m', $readme ) === 1, 'metadata: readme Tested up to 7.2' );
		check( preg_match( '/^ \* Requires PHP:\s+7\.2$/m', $main ) === 1, 'metadata: header Requires PHP 7.2' );
		check( file_exists( $root . '/LICENSE' ) && false !== strpos( file_get_contents( $root . '/LICENSE' ), 'Version 2, June 1991' ), 'metadata: GPLv2 LICENSE present' );
		foreach ( array( 'admin/class-admin.php', 'includes/functions.php', 'includes/api/class-api.php' ) as $inc ) {
			check( false !== strpos( file_get_contents( $root . '/' . $inc ), "defined( 'ABSPATH' )" ), "guards: $inc has ABSPATH guard" );
		}
		$pot = file_exists( $root . '/languages/acme-fix-images.pot' ) ? file_get_contents( $root . '/languages/acme-fix-images.pot' ) : '';
		check( false !== strpos( $pot, 'Project-Id-Version: Acme Fix Images - Regenerate Thumbnails 2.0.6' ), 'metadata: POT regenerated for 2.0.6' );
		foreach ( array( 'dashboard.asset.php', 'dashboard.css', 'dashboard.css.map', 'dashboard.js', 'dashboard.js.map' ) as $dash ) {
			check( file_exists( $root . '/build/public/' . $dash ), "metadata: preserved legacy build/public/$dash present" );
		}
	}
);

echo "\n$checks checks, " . count( $failures ) . " failures\n";
if ( $failures ) {
	echo "FAILED:\n - " . implode( "\n - ", $failures ) . "\n";
	exit( 1 );
}
echo "ALL TESTS PASSED\n";
