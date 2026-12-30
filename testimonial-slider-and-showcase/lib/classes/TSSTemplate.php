<?php
/**
 * Template Class.
 *
 * @package RT_TSS
 */

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

if ( ! class_exists( 'TSSTemplate' ) ) :
	/**
	 * Template Class.
	 */
	class TSSTemplate {
		/**
		 * Class constructor
		 */
		public function __construct() {
			add_action( 'wp_enqueue_scripts', [ $this, 'loadTemplateScript' ] );
			add_filter( 'the_title', [ $this, 'hideProtectedTitle' ], 10, 2 );
			add_filter( 'single_post_title', [ $this, 'hideProtectedTitle' ], 10, 2 );
		}

		/**
		 * Hide the name of a password protected testimonial until it is unlocked.
		 *
		 * Core prints the title of a protected post. Here the title is the
		 * person's name, and it reaches the browser title, oEmbed and any theme
		 * that uses its own single template.
		 *
		 * @param string      $title Post title.
		 * @param int|WP_Post $post  Post ID or object.
		 * @return string
		 */
		public function hideProtectedTitle( $title, $post = 0 ) {
			if ( is_admin() || ! $post || TSSPro()->post_type !== get_post_type( $post ) || ! post_password_required( $post ) ) {
				return $title;
			}

			return esc_html__( 'Protected testimonial', 'testimonial-slider-showcase' );
		}

		/**
		 * Scripts.
		 *
		 * @return void
		 */
		public function loadTemplateScript() {
			if ( get_post_type() == TSSPro()->post_type || is_post_type_archive( TSSPro()->post_type ) ) {
				wp_enqueue_style(
					[
						'tss-popup',
						'tss-fontello',
						'tlp-owl-carousel-css',
						'tlp-owl-carousel-theme-css',
						'rt-tpg-css',
					]
				);
				wp_enqueue_script(
					[
						'jquery',
						'tlp-bootstrap-js',
						'tlp-image-load-js',
						'tlp-owl-carousel-js',
						'tlp-team-js',
					]
				);
			}
		}
	}
endif;
