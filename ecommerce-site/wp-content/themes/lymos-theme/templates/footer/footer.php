<?php 
$copy = get_theme_mod( 'lymos_footer_copyright_text', 'Copyright - Lymos Theme' );
$this->widget_class->widgetInit();
$custom_footer = [];
?>
<footer class="los-footer">
	<div class="los-page-content container">
		<div class="footer-widgets">
			<?php
				if($custom_footer){
			?>
				custom footer widget
			<?php
				}else{
					dynamic_sidebar('footer-1');
				//	dynamic_sidebar('footer-2');
				//	dynamic_sidebar('footer-3');
				//	dynamic_sidebar('footer-4');
					dynamic_sidebar('mytest-1');
				}
			?>
		</div>
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer menu', 'lymos-theme' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'los-footer-menu',
					)
				);
				?>
			</nav>
		<?php endif; ?>
		<div class="los-copyright">
			<?php echo wp_kses_post( $copy ); ?>
		</div>
	</div>
</footer>
