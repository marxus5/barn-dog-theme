<?php
/**
 * Product loop card
 * Overrides: woocommerce/content-product.php
 */
defined( 'ABSPATH' ) || exit;

global $product;
if ( empty( $product ) || ! $product->is_visible() ) return;
?>



<li <?php wc_product_class( 'product', $product ); ?>>

    <div class="product-img-wrap">
        <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
            <?php
            if ( has_post_thumbnail() ) {
                the_post_thumbnail( 'barn-dog-card', [ 'loading' => 'lazy', 'alt' => get_the_title() ] );
            } else {
                echo '<div style="width:100%;height:260px;background:linear-gradient(135deg,var(--bd-tan-lt),var(--bd-tan));display:flex;align-items:center;justify-content:center;">
                    <svg width="60" height="60" viewBox="0 0 44 44" fill="none" opacity="0.5" aria-hidden="true">
                        <path d="M4 24L22 8L40 24V42H30V32H14V42H4V24Z" fill="#7A5C3A"/>
                        <path d="M14 8H30V18L22 8L14 18V8Z" fill="#C8922A"/>
                    </svg>
                </div>';
            }
            ?>
        </a>
        <?php if ( $product->is_featured() ) : ?>
            <span class="product-badge">Featured</span>
        <?php elseif ( $product->is_on_sale() ) : ?>
            <span class="product-badge">Sale</span>
        <?php endif; ?>
    </div>

    <div class="product-body">
        <a href="<?php the_permalink(); ?>">
            <h3 class="woocommerce-loop-product__title"><?php the_title(); ?></h3>
        </a>

        <?php echo $product->get_price_html(); ?>

        <div class="product-meta">
            <?php
            $warranty = get_post_meta( $product->get_id(), '_barn_dog_warranty', true );
            echo esc_html( $warranty ?: 'Lifetime Warranty Included' );
            ?>
        </div>

        <?php woocommerce_template_loop_add_to_cart(); ?>
    </div>

</li>
