<?php
get_header();

if ( ! function_exists( 'lymos_get_sidebar' ) ) {
	function lymos_get_sidebar() {
		return apply_filters( 'lymos_get_sidebar', 'woo_sidebar' );
	}
}

if ( ! function_exists( 'lyhme_get_sidebar' ) ) {
	function lyhme_get_sidebar() {
		return lymos_get_sidebar();
	}
}

$sidebar_id = lymos_get_sidebar();

$sidebar_context_enabled = function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() );
$sidebar_context_enabled = (bool) apply_filters( 'lymos_sidebar_context_enabled', $sidebar_context_enabled, $sidebar_id );

$use_sidebar_layout = $sidebar_context_enabled && ! empty( $sidebar_id ) && is_active_sidebar( $sidebar_id );
$use_sidebar_layout = (bool) apply_filters( 'lymos_use_sidebar_layout', $use_sidebar_layout, $sidebar_id );

$sidebar_position = apply_filters( 'lymos_sidebar_position', 'left', $sidebar_id );
$sidebar_position = in_array( $sidebar_position, array( 'left', 'right' ), true ) ? $sidebar_position : 'left';

$main_classes = array( 'site-main' );
$main_classes[] = $use_sidebar_layout ? 'los-site-main--with-sidebar' : 'los-site-main--full';
$main_classes[] = 'los-site-main--sidebar-' . $sidebar_position;
?>
<div id="content" class="site-content" tabindex="-1">
	<div class="site-inner">
		<div id="primary" class="content-area">
			<main id="main" class="<?php echo esc_attr( implode( ' ', $main_classes ) ); ?>" role="main">
				<?php if ( $use_sidebar_layout && 'left' === $sidebar_position ) : ?>
					<?php do_action( 'lymos_before_page_sidebar', $sidebar_id ); ?>
					<div class="los-page-left">
						<?php get_sidebar(); ?>
					</div>
					<?php do_action( 'lymos_after_page_sidebar', $sidebar_id ); ?>
				<?php endif; ?>
				<div class="los-page-right <?php echo $use_sidebar_layout ? '' : 'los-page-right--full'; ?>">
				<?php
					do_action( 'lymos_before_page_content' );

					while ( have_posts() ) :
						the_post();
						do_action( 'los_page_before' );
						get_template_part( 'templates/content', 'page' );
						do_action( 'los_page_after' );
					endwhile;

					do_action( 'lymos_after_page_content' );
				?>
				</div>
				<?php if ( $use_sidebar_layout && 'right' === $sidebar_position ) : ?>
					<?php do_action( 'lymos_before_page_sidebar', $sidebar_id ); ?>
					<div class="los-page-left">
						<?php get_sidebar(); ?>
					</div>
					<?php do_action( 'lymos_after_page_sidebar', $sidebar_id ); ?>
				<?php endif; ?>
			</main>
		</div>
	</div>
</div>
<?php
do_action( 'storefront_sidebar' );
get_footer();
