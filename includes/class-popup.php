<?php
/**
 * Site-wide popup quests inserted above the footer.
 *
 * @package SuperQuest
 */

namespace SuperQuest;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the configured popup quests on every page but the excluded ones.
 */
final class Popup {

	/**
	 * Hooks the footer output.
	 *
	 * @return void
	 */
	public static function register(): void {
		// Priority 0: the quest elements go out ahead of everything else
		// hooked to the footer.
		add_action( 'wp_footer', array( self::class, 'render' ), 0 );
	}

	/**
	 * The quest IDs to insert on the page being rendered.
	 *
	 * @return string[]
	 */
	public static function active_ids(): array {
		if ( self::is_excluded() ) {
			return array();
		}

		$ids = array();
		foreach ( Options::popup_quests() as $quest ) {
			if ( $quest['enabled'] ) {
				$ids[] = $quest['quest_id'];
			}
		}

		return $ids;
	}

	/**
	 * Whether the queried post is on the exclusion list.
	 *
	 * @return bool
	 */
	public static function is_excluded(): bool {
		$excluded = Options::popup_excluded_ids();
		if ( array() === $excluded ) {
			return false;
		}

		$current = (int) get_queried_object_id();

		return $current > 0 && in_array( $current, $excluded, true );
	}

	/**
	 * The language slug handed to the loader.
	 *
	 * Kept as a way in for anything that already called it; the work itself
	 * now lives in Embed, alongside the rest of the element's contract.
	 *
	 * @return string
	 */
	public static function locale(): string {
		return Embed::locale();
	}

	/**
	 * Prints one quest element per active popup quest.
	 *
	 * `data-jq-load="eager"` marks these as popups: they sit at the bottom of
	 * the document but render floating, so they must never wait for the visitor
	 * to scroll down. The current loader ignores the value, but nothing else in
	 * the page's HTML tells a popup quest from an inline one, so keep it.
	 *
	 * @return void
	 */
	public static function render(): void {
		$quest_ids = self::active_ids();
		if ( array() === $quest_ids ) {
			return;
		}

		$locale = Embed::locale();

		foreach ( $quest_ids as $quest_id ) {
			Embed::render(
				$quest_id,
				array(
					'locale' => $locale,
					'load'   => 'eager',
				)
			);

			echo "\n";
		}
	}
}
