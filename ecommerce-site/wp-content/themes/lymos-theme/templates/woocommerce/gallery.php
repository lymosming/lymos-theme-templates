<?php
defined( 'ABSPATH' ) || exit;

global $product;

$image_ids           = array();
$post_thumbnail_id  = $product->get_image_id();
$gallery_image_ids  = $product->get_gallery_image_ids();
$placeholder_src    = wc_placeholder_img_src( 'woocommerce_single' );

if ( $post_thumbnail_id ) {
	$image_ids[] = $post_thumbnail_id;
}

if ( ! empty( $gallery_image_ids ) ) {
	$image_ids = array_merge( $image_ids, $gallery_image_ids );
}

$image_ids = array_values( array_unique( array_filter( $image_ids ) ) );
?>
<div class="wpi-image-box" data-lymos-gallery>
	<div class="wpi-image-stage" data-lymos-gallery-stage>
		<?php if ( $product->is_on_sale() ) : ?>
			<span class="wpi-gallery-badge"><?php echo esc_html__( 'Sale', 'woocommerce' ); ?></span>
		<?php endif; ?>

		<button type="button" class="wpi-gallery-nav wpi-gallery-prev" data-lymos-gallery-prev aria-label="<?php echo esc_attr__( 'Previous image', 'lymos-theme' ); ?>">‹</button>
		<button type="button" class="wpi-gallery-nav wpi-gallery-next" data-lymos-gallery-next aria-label="<?php echo esc_attr__( 'Next image', 'lymos-theme' ); ?>">›</button>

		<div class="wpi-image-gallery" id="wpi-image-gallery">
			<?php if ( ! empty( $image_ids ) ) : ?>
				<?php foreach ( $image_ids as $index => $attachment_id ) : ?>
					<?php
					$image_src = wp_get_attachment_image_src( $attachment_id, 'woocommerce_single' );
					$large_src = wp_get_attachment_image_src( $attachment_id, 'full' );
					$alt_text  = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
					$single_src = $image_src ? $image_src[0] : $placeholder_src;
					$full_src   = $large_src ? $large_src[0] : $single_src;

					if ( empty( $alt_text ) ) {
						$alt_text = $product->get_name();
					}
					?>
					<figure class="wpi-gallery-slide<?php echo 0 === $index ? ' active' : ''; ?>" data-lymos-gallery-slide data-large-src="<?php echo esc_url( $full_src ); ?>">
						<img
							src="<?php echo esc_url( $single_src ); ?>"
							alt="<?php echo esc_attr( $alt_text ); ?>"
							loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>"
							decoding="async"
						/>
					</figure>
				<?php endforeach; ?>
			<?php else : ?>
				<figure class="wpi-gallery-slide active" data-lymos-gallery-slide data-large-src="<?php echo esc_url( $placeholder_src ); ?>">
					<img src="<?php echo esc_url( $placeholder_src ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="eager" decoding="async" />
				</figure>
			<?php endif; ?>
		</div>

		<button type="button" class="wpi-gallery-view-trigger" data-lymos-gallery-lightbox-open aria-label="<?php echo esc_attr__( 'Open product gallery', 'lymos-theme' ); ?>">
			<span aria-hidden="true">⌕</span>
		</button>
	</div>

	<div class="wpi-image-thumb" id="wpi-image-thumb" data-lymos-gallery-thumbs aria-label="<?php echo esc_attr__( 'Product image thumbnails', 'lymos-theme' ); ?>">
		<?php if ( ! empty( $image_ids ) ) : ?>
			<?php foreach ( $image_ids as $index => $attachment_id ) : ?>
				<?php
				$thumb_alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );

				if ( empty( $thumb_alt ) ) {
					$thumb_alt = sprintf(
						/* translators: %s: product name */
						__( '%s thumbnail', 'lymos-theme' ),
						$product->get_name()
					);
				}
				?>
				<button type="button" class="wpi-image-item<?php echo 0 === $index ? ' active' : ''; ?>" data-lymos-gallery-thumb data-index="<?php echo esc_attr( $index ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View image %d', 'lymos-theme' ), $index + 1 ) ); ?>">
					<?php
					echo wp_get_attachment_image(
						$attachment_id,
						'woocommerce_gallery_thumbnail',
						false,
						array(
							'alt'     => $thumb_alt,
							'loading' => 'lazy',
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</button>
			<?php endforeach; ?>
		<?php else : ?>
			<button type="button" class="wpi-image-item active" data-lymos-gallery-thumb data-index="0" aria-label="<?php echo esc_attr__( 'View product image', 'lymos-theme' ); ?>">
				<img src="<?php echo esc_url( $placeholder_src ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy" />
			</button>
		<?php endif; ?>
	</div>

	<div class="wpi-gallery-lightbox" data-lymos-gallery-lightbox aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr__( 'Product image gallery', 'lymos-theme' ); ?>">
		<button type="button" class="wpi-lightbox-close" data-lymos-gallery-lightbox-close aria-label="<?php echo esc_attr__( 'Close gallery', 'lymos-theme' ); ?>">×</button>
		<button type="button" class="wpi-lightbox-nav wpi-lightbox-prev" data-lymos-gallery-prev aria-label="<?php echo esc_attr__( 'Previous image', 'lymos-theme' ); ?>">‹</button>
		<img src="" alt="<?php echo esc_attr( $product->get_name() ); ?>" data-lymos-gallery-lightbox-image />
		<button type="button" class="wpi-lightbox-nav wpi-lightbox-next" data-lymos-gallery-next aria-label="<?php echo esc_attr__( 'Next image', 'lymos-theme' ); ?>">›</button>
	</div>
</div>
