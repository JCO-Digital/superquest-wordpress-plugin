<?php
/**
 * Loads the SuperQuest loader script and the hints that speed it up.
 *
 * @package SuperQuest
 */

namespace SuperQuest;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The one external script every quest on the page runs on.
 */
final class Loader {

	/**
	 * Script handle.
	 */
	public const HANDLE = 'superquest-loader';

	/**
	 * The SuperQuest build the loader fetches. Set on `window.__JQUEST_VERSION`
	 * before the loader runs and written to every quest element.
	 */
	public const SCRIPT_VERSION = 'v2';

	/**
	 * Origin the loader and bundle are served from.
	 */
	public const CDN_ORIGIN = 'https://files.jquest.fi';

	/**
	 * The loader script. It picks the build named by `window.__JQUEST_VERSION`.
	 */
	public const LOADER_URL = self::CDN_ORIGIN . '/jquest/jquest-loader.js';

	/**
	 * Directory holding the build's manifest.json.
	 */
	public const BUNDLE_BASE_URL = self::CDN_ORIGIN . '/jquest/' . self::SCRIPT_VERSION;

	/**
	 * Whether to open the CDN connection and fetch the manifest early, i.e. a
	 * quest is known to be on the page.
	 *
	 * @var bool
	 */
	private static bool $preload = false;

	/**
	 * Hooks registration, conditional enqueue, tag attributes and hints.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'register_script' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'maybe_enqueue' ) );
		add_filter( 'wp_script_attributes', array( self::class, 'script_attributes' ) );
		add_filter( 'wp_inline_script_attributes', array( self::class, 'inline_script_attributes' ) );
		add_filter( 'wp_resource_hints', array( self::class, 'resource_hints' ), 10, 2 );
		add_filter( 'wp_preload_resources', array( self::class, 'preload_resources' ) );
	}

	/**
	 * Registers the loader with its version global, so every later enqueue,
	 * including the footer fallback from a block render, prints both.
	 *
	 * The loader is a classic IIFE that waits for DOMContentLoaded, so it goes
	 * out async: it never blocks parsing and runs as soon as it arrives.
	 *
	 * @return void
	 */
	public static function register_script(): void {
		wp_register_script(
			self::HANDLE,
			self::LOADER_URL,
			array(),
			null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- the vendor's loader is unversioned by design.
			array(
				'strategy'  => 'async',
				'in_footer' => false,
			)
		);

		// A `before` inline script is a plain blocking tag printed right ahead
		// of the async one, and an async script cannot run before the parser
		// has reached its own tag, so the global is always set first.
		wp_add_inline_script(
			self::HANDLE,
			sprintf( 'window.__JQUEST_VERSION = %s;', wp_json_encode( self::SCRIPT_VERSION ) ),
			'before'
		);
	}

	/**
	 * Enqueues the loader on pages that need it: a quest block in the queried
	 * post, an active popup quest, or the always-load setting.
	 *
	 * @return void
	 */
	public static function maybe_enqueue(): void {
		// Elementor shows a placeholder in its editor rather than the quest,
		// so nothing there needs the loader. Without this the bundle would be
		// fetched into the editor iframe on every reload, for a quest that is
		// deliberately not being rendered.
		if ( Elementor\Integration::is_editing() ) {
			return;
		}

		$has_embed = Embed::in_post( get_post() );
		$has_popup = array() !== Popup::active_ids();

		if ( ! $has_embed && ! $has_popup && ! Options::always_load() ) {
			return;
		}

		// Only add the early hints when a quest is known to be on the page. With
		// the always-load setting alone, the loader may have nothing to fetch.
		self::enqueue( $has_embed || $has_popup );
	}

	/**
	 * Enqueues the loader. Safe to call more than once.
	 *
	 * @param bool $preload Whether to also hint the CDN connection and manifest.
	 *
	 * @return void
	 */
	public static function enqueue( bool $preload = false ): void {
		wp_enqueue_script( self::HANDLE );

		if ( $preload ) {
			self::$preload = true;
		}
	}

	/**
	 * Adds the CORS and consent attributes to the loader tag.
	 *
	 * @param array<string, mixed> $attributes Tag attributes.
	 *
	 * @return array<string, mixed>
	 */
	public static function script_attributes( array $attributes ): array {
		if ( self::HANDLE . '-js' !== ( $attributes['id'] ?? '' ) ) {
			return $attributes;
		}

		return array_merge( $attributes, array( 'crossorigin' => 'anonymous' ), self::consent_attributes() );
	}

	/**
	 * Adds the consent attributes to the inline version tag as well, so a
	 * consent manager that blocks one does not leave the other dangling.
	 *
	 * @param array<string, mixed> $attributes Tag attributes.
	 *
	 * @return array<string, mixed>
	 */
	public static function inline_script_attributes( array $attributes ): array {
		if ( self::HANDLE . '-js-before' !== ( $attributes['id'] ?? '' ) ) {
			return $attributes;
		}

		return array_merge( $attributes, self::consent_attributes() );
	}

	/**
	 * Attributes telling Cookiebot, OneTrust and CookieYes not to gate the
	 * loader. Off unless the site owner opts in.
	 *
	 * @return array<string, string|bool>
	 */
	private static function consent_attributes(): array {
		$attributes = array();

		if ( Options::consent_bypass() ) {
			$attributes = array(
				'data-cookieconsent' => 'ignore',
				'data-ot-ignore'     => true,
				'data-cookieyes'     => 'ignore',
			);
		}

		/**
		 * Filters the extra attributes printed on the SuperQuest loader tags.
		 *
		 * @param array<string, string|bool> $attributes Attribute map. A `true` value prints a bare attribute.
		 */
		return (array) apply_filters( 'superquest_loader_attributes', $attributes );
	}

	/**
	 * Opens the CDN connection early. Every request after the loader itself is
	 * anonymous CORS, hence the crossorigin hint.
	 *
	 * @param array<int, string|array<string, string>> $urls          Hints.
	 * @param string                                   $relation_type Hint type.
	 *
	 * @return array<int, string|array<string, string>>
	 */
	public static function resource_hints( array $urls, string $relation_type ): array {
		if ( 'preconnect' === $relation_type && self::$preload ) {
			$urls[] = array(
				'href'        => self::CDN_ORIGIN,
				'crossorigin' => 'anonymous',
			);
		}

		return $urls;
	}

	/**
	 * Preloads the manifest the loader fetches first.
	 *
	 * The bundle itself is deliberately not preloaded: it is far larger, and a
	 * preload fetches it at high priority, where it competes with the host
	 * page's main image. When to fetch it is up to the loader.
	 *
	 * @param array<int, array<string, string>> $resources Preload resources.
	 *
	 * @return array<int, array<string, string>>
	 */
	public static function preload_resources( array $resources ): array {
		if ( self::$preload ) {
			$resources[] = array(
				'href'        => self::BUNDLE_BASE_URL . '/manifest.json',
				'as'          => 'fetch',
				'crossorigin' => 'anonymous',
			);
		}

		return $resources;
	}
}
