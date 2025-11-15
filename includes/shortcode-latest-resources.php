<?php
/**
 * [latest_resources] shortcode.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode: [latest_resources limit="5"]
 */
function rcp_latest_resources_shortcode( $atts ) {

	$atts = shortcode_atts(
		array(
			'limit' => 5,
		),
		$atts,
		'latest_resources'
	);

	$limit = max( 1, (int) $atts['limit'] );

	$query = new WP_Query(
		array(
			'post_type'      => 'resource',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'no_found_rows'  => true,
		)
	);

	if ( ! $query->have_posts() ) {
		return '';
	}

	ob_start();
	?>
	<div class="rcp-latest-resources">
		<?php
		while ( $query->have_posts() ) :
			$query->the_post();

			$post_id   = get_the_ID();
			$title     = get_the_title( $post_id );
			$permalink = get_permalink( $post_id );
			$excerpt   = get_the_excerpt( $post_id );
			?>
			<article class="rcp-resource-item">
				<?php if ( has_post_thumbnail( $post_id ) ) : ?>
					<div class="rcp-resource-thumb">
						<?php echo get_the_post_thumbnail( $post_id, 'medium' ); ?>
					</div>
				<?php endif; ?>

				<h3 class="rcp-resource-title">
					<a href="<?php echo esc_url( $permalink ); ?>">
						<?php echo esc_html( $title ); ?>
					</a>
				</h3>

				<?php if ( ! empty( $excerpt ) ) : ?>
					<div class="rcp-resource-excerpt">
						<?php echo wp_kses_post( wpautop( $excerpt ) ); ?>
					</div>
				<?php endif; ?>

				<div class="rcp-resource-link">
					<a href="<?php echo esc_url( $permalink ); ?>">
						<?php esc_html_e( 'View Resource', 'resources-cpt' ); ?>
					</a>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
	<?php
	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'latest_resources', 'rcp_latest_resources_shortcode' );
