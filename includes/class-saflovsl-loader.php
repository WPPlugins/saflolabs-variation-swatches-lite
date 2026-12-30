<?php
/**
 * Registers WordPress actions and filters centrally.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Loader' ) ) {
	/**
	 * Collects hooks during boot and registers them on run().
	 */
	class Loader {

		/**
		 * @var array<int, array<string, mixed>>
		 */
		private array $actions = array();

		/**
		 * @var array<int, array<string, mixed>>
		 */
		private array $filters = array();

		public function add_action( string $hook, object|string $component, string $callback, int $priority = 10, int $accepted_args = 1 ): void {
			$this->actions[] = compact( 'hook', 'component', 'callback', 'priority', 'accepted_args' );
		}

		public function add_filter( string $hook, object|string $component, string $callback, int $priority = 10, int $accepted_args = 1 ): void {
			$this->filters[] = compact( 'hook', 'component', 'callback', 'priority', 'accepted_args' );
		}

		public function run(): void {
			foreach ( $this->filters as $hook ) {
				add_filter( $hook['hook'], array( $hook['component'], $hook['callback'] ), $hook['priority'], $hook['accepted_args'] );
			}

			foreach ( $this->actions as $hook ) {
				add_action( $hook['hook'], array( $hook['component'], $hook['callback'] ), $hook['priority'], $hook['accepted_args'] );
			}
		}
	}
}