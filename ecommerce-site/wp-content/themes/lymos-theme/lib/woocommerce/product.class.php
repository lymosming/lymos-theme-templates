<?php
class lymosProduct{

	public function __construct(){
		$this->_init();
	}

	private function _init(){
		$this->_addHooks();
	}

	private function _addHooks(){
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
		add_action('los_product_gallery', [$this, 'genGallery']);
		add_action('los_product_thumbs', [$this, 'genThumbs']);
		add_action( 'woocommerce_widget_product_item_end', [$this, 'addProductsWidgetCartButton'], 10, 1 );
	}

	public function addProductsWidgetCartButton( $args ) {
		if ( ! is_array( $args ) || empty( $args['widget_id'] ) || 'wp-widget-woocommerce_products' !== $args['widget_id'] ) {
			return;
		}

		woocommerce_template_loop_add_to_cart();
	}

	public function genGallery(){
		get_template_part('templates/woocommerce/gallery');
	}

	public function genThumbs(){
		get_template_part('templates/woocommerce/thumbs');
	}
}
