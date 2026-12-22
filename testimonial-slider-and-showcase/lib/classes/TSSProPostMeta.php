<?php
/**
 * Post Meta Class.
 *
 * @package RT_TSS
 */

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

if ( ! class_exists( 'TSSProPostMeta' ) ) :
	/**
	 * Post Meta Class.
	 */
	class TSSProPostMeta {
		/**
		 * Class construct
		 */
		public function __construct() {
			add_action( 'add_meta_boxes', [ $this, 'add_testimonial_meta_box' ] );
			add_action( 'save_post', [ $this, 'save_testimonial_meta_data' ], 10, 2 );
		}

		/**
		 * Meta box.
		 *
		 * @return void
		 */
		public function add_testimonial_meta_box() {
			add_meta_box( 'tss_meta_information', esc_html__( 'Testimonial\'s Information', 'testimonial-slider-showcase' ), [ $this, 'tss_meta_information' ], TSSPro()->post_type, 'normal', 'high' );
		}

		/**
		 * Meta fields
		 *
		 * @return void
		 */
		public function tss_meta_information() {
			wp_nonce_field( TSSPro()->nonceText(), TSSPro()->nonceId() );

			echo '<div class="tss-meta-wrapper">';
			echo wp_kses( stripslashes_deep( TSSPro()->rtFieldGenerator( TSSPro()->singleTestimonialFields() ) ), $this->allowed_field_html() );
			echo '</div>';
		}

		/**
		 * Markup the testimonial fields may print: post markup plus form controls
		 * and the video player.
		 *
		 * @return array
		 */
		private function allowed_field_html() {
			$control = array_fill_keys(
				[ 'type', 'name', 'value', 'id', 'class', 'style', 'title', 'placeholder', 'checked', 'selected', 'disabled', 'readonly', 'required', 'multiple', 'min', 'max', 'step', 'size', 'maxlength', 'pattern', 'rows', 'cols', 'autocomplete', 'data-*', 'aria-*' ],
				true
			);

			$html = wp_kses_allowed_html( 'post' );

			foreach ( [ 'input', 'select', 'option', 'optgroup', 'textarea' ] as $tag ) {
				$html[ $tag ] = $control;
			}

			$html['optgroup']['label'] = true;
			$html['source']            = [
				'type' => true,
				'src'  => true,
			];
			$html['iframe']            = array_fill_keys( [ 'src', 'width', 'height', 'title', 'class', 'id', 'style', 'frameborder', 'allow', 'allowfullscreen', 'referrerpolicy', 'loading', 'sandbox', 'data-*' ], true );

			return $html;
		}

		/**
		 * Save meta box.
		 *
		 * @param int    $post_id ID.
		 * @param object $post Post object.
		 * @return void
		 */
		public function save_testimonial_meta_data( $post_id, $post ) {
			if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
				return;
			}
			if ( ! wp_verify_nonce(TSSPro()->getNonce(),TSSPro()->nonceText()) || ! current_user_can( 'edit_page', $post_id )) {
				return $post_id;
			}
			if ( TSSPro()->post_type != $post->post_type ) {
				return $post_id;
			}

			$mates = TSSPro()->tssTestimonialAllMetaFields();

			foreach ( $mates as $metaKey => $field ) {
                $rawValue       = isset( $_REQUEST[ $metaKey ] ) ?  wp_unslash( $_REQUEST[ $metaKey ] ) : null; //phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				$sanitizedValue = TSSPro()->sanitize( $field, $rawValue );
				if ( empty( $field['multiple'] ) ) {
					update_post_meta( $post_id, $metaKey, $sanitizedValue );
				} else {
					delete_post_meta( $post_id, $metaKey );

					if ( is_array( $sanitizedValue ) && ! empty( $sanitizedValue ) ) {
						foreach ( $sanitizedValue as $item ) {
							add_post_meta( $post_id, $metaKey, $item );
						}
					}
				}
			}
		}
	}
endif;
