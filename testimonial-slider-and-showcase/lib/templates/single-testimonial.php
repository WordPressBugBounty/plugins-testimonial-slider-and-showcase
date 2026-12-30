<?php
/**
 * Single Page Layout.
 *
 * @package RT_TSS
 */

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

get_header();

global $post;
$settings = get_option( TSSPro()->options['settings'] );
$field    = ( ! empty( $settings['field'] ) ? array_map( 'sanitize_text_field', $settings['field'] ) : [] );

while ( have_posts() ) :
	the_post();

	// Core only hides the content behind the post password, not the title,
	// image, meta fields or share links, so print nothing but the form.
	if ( post_password_required() ) :
		?>
	<div id="content" class="rt-container rt-testimonial-detail-wrapper">
		<?php echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
		<?php
		continue;
	endif;

	$designation = get_post_meta( get_the_ID(), 'tss_designation', true );
	$company     = get_post_meta( get_the_ID(), 'tss_company', true );
	$location    = get_post_meta( get_the_ID(), 'tss_location', true );
	$rating      = get_post_meta( get_the_ID(), 'tss_rating', true );
	$video_url   = get_post_meta( get_the_ID(), 'tss_video', true );
	$level       = [];
    if( $designation || $company || $location ) {
        if( $designation ) {
            $level[] = "<span class='author-designation'>" . TSSPro()->tssEscField( $designation ) . '</span>';
        }
        if( $company ) {
            $level[]     = "<span class='item-company'>" . TSSPro()->tssEscField( $company ) . '</span>';
        }
        if( $location ) {
            $level[] = "<span class='author-location'>" . TSSPro()->tssEscField( $location ) . '</span>';
        }
    }
	?>
	<div id="content" class="rt-container rt-testimonial-detail-wrapper">
		<div class="rt-row">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'rt-single-testimonial-detail clearfix' ); ?>>
				<div class="rt-col-md-4 rt-col-sm-12 rt-col-xs-12 ">
					<div class="testi-meta">
						<div class="profile-img"><?php the_post_thumbnail( 'large' ); ?></div>
						<h2><?php echo wp_kses( get_the_title(), TSSPro()->allowedHtml() ); ?></h2>
						<?php
						$html = '';
                        if ( is_array( $settings['field'] ) && ! empty( $settings['field'] ) && in_array( 'rating', $settings['field'], true ) ) {
							$html .= '<div class="rating-wrapper">';
							for ( $i = 1; $i <= 5; $i++ ) {
								$starClass = 'filled';
								if ( $i > $rating ) {
									$starClass = 'empty';
								}
								$html .= "<span data-star='$i' class='star-$i dashicons dashicons-star-{$starClass}' aria-hidden='true'></span>";
							}
							$html .= '</div>';
						}
						TSSPro()->printHtml( $html );
						if ( ! empty( $level ) ) {
							$level     = array_filter( $level );
							$levelList = implode( ', ', $level );
							echo '<h4 class="author-bio">' . wp_kses_post( $levelList ) . '</span></h4>';

						}
                        $social_media = get_post_meta( $post->ID, 'tss_social_media', true );
                        if ( is_array( $settings['field'] ) && in_array( 'social_media', $settings['field'], true ) && ! empty( $social_media ) ) :	?>
                            <div class='author-social'>
                                <?php foreach ( $social_media as $sid => $url ) :
                                    ?>
                                    <a href='<?php echo esc_url( $url ); ?>'><span class='dashicons dashicons-<?php echo esc_attr( $sid ); ?>'></span></a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
					</div>
				</div>
				<div class="rt-col-md-8 rt-col-sm-12 rt-col-xs-12">
					<div class="testimonial">
						<?php the_content(); ?>
					</div>
                    <?php
                    if ( !empty( $video_url ) && isset($settings['field']) && in_array('video', $settings['field'])) {
                         $video = wp_kses_post( TSSPro()->tssVideoEmbed( $video_url ) );
                         if ( false !== strpos( $video, '<iframe' ) ) {
                             $video = '<div class="video-testimonial-wrap">' . $video . '</div>'; // Keeps the player responsive.
                         }
                         echo wp_kses_post( $video );
                    } ?>
					<?php
                        if ( is_array( $settings['field'] ) && ! empty( $settings['field'] ) && in_array( 'social_share', $settings['field'], true ) ) {
                            TSSPro()->printHtml( TSSPro()->rtShare( $post->ID, $settings ) );
                        }
					?>
				</div>
			</article>
		</div>
	</div>
	<?php
endwhile;

get_footer();
