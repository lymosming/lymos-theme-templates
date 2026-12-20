<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package WordPress theme
 */
?>

<?php do_action( 'lyhme_before_sidebar' ); ?>

<aside id="right-sidebar" class="sidebar-container widget-area sidebar-primary" role="complementary" aria-label="<?php esc_attr_e( 'Primary Sidebar', 'lyhme-theme' ); ?>">

	<?php do_action( 'lyhme_before_sidebar_inner' ); ?>

	<div id="right-sidebar-inner" class="clr">

		<?php
		if(function_exists('lyhme_get_sidebar')) {
		    $sidebar = lyhme_get_sidebar();
			if ( $sidebar ) {
				dynamic_sidebar( $sidebar );
			}
		}
		?>

	</div><!-- #sidebar-inner -->

	<?php do_action( 'lyhme_after_sidebar_inner' ); ?>

</aside><!-- #right-sidebar -->

<?php do_action( 'lyhme_after_sidebar' ); ?>
