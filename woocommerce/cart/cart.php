<?php
/**
 * Cart Page
 * Overrides: woocommerce/cart/cart.php
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>

<?php barn_dog_page_hero( 'Your Cart', 'Review your items before checkout' ); ?>

<div class="cart-wrap">
    <div class="container">

        <?php wc_print_notices(); ?>

        <?php do_action( 'woocommerce_before_cart' ); ?>

        <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">

            <?php do_action( 'woocommerce_before_cart_table' ); ?>

            <?php if ( WC()->cart->is_empty() ) : ?>
                <div class="text-center" style="padding:80px 0;">
                    <div style="font-size:4rem;margin-bottom:20px;" aria-hidden="true">🏠</div>
                    <h2 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px;">Your cart is empty</h2>
                    <p style="color:var(--bd-steel);margin-bottom:32px;">Looks like you haven't added any Barn Dog houses yet.</p>
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-primary">
                        Shop Barn Dog Houses
                    </a>
                </div>
            <?php else : ?>

                <div class="cart-layout">
                    <!-- Cart Items -->
                    <div>
                        <table class="cart-table" aria-label="Shopping cart items">
                            <thead>
                                <tr>
                                    <th class="product-remove"><span class="sr-only">Remove</span></th>
                                    <th class="product-thumbnail"><span class="sr-only">Image</span></th>
                                    <th class="product-name">Product</th>
                                    <th class="product-price">Price</th>
                                    <th class="product-quantity">Quantity</th>
                                    <th class="product-subtotal">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php do_action( 'woocommerce_before_cart_contents' ); ?>
                                <?php
                                foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                                    $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                                    $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

                                    if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) :
                                        $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                                ?>
                                <tr class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
                                    <!-- Remove -->
                                    <td class="product-remove">
                                        <?php echo apply_filters( 'woocommerce_cart_item_remove_link', sprintf(
                                            '<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">✕</a>',
                                            esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                                            esc_attr( sprintf( __( 'Remove %s from cart', 'barn-dog' ), $_product->get_name() ) ),
                                            esc_attr( $product_id ),
                                            esc_attr( $_product->get_sku() )
                                        ), $cart_item_key ); ?>
                                    </td>

                                    <!-- Image -->
                                    <td class="product-thumbnail">
                                        <?php
                                        $thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'barn-dog-card' ), $cart_item, $cart_item_key );
                                        if ( $product_permalink ) {
                                            echo '<a href="' . esc_url( $product_permalink ) . '">' . $thumbnail . '</a>';
                                        } else {
                                            echo $thumbnail;
                                        }
                                        ?>
                                    </td>

                                    <!-- Name -->
                                    <td class="product-name" data-title="<?php esc_attr_e( 'Product', 'barn-dog' ); ?>">
                                        <?php
                                        if ( $product_permalink ) :
                                            echo '<a href="' . esc_url( $product_permalink ) . '">' . wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) ) . '</a>';
                                        else :
                                            echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) );
                                        endif;
                                        do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );
                                        echo wc_get_formatted_cart_item_data( $cart_item );
                                        ?>
                                    </td>

                                    <!-- Price -->
                                    <td class="product-price" data-title="<?php esc_attr_e( 'Price', 'barn-dog' ); ?>">
                                        <?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); ?>
                                    </td>

                                    <!-- Quantity -->
                                    <td class="product-quantity" data-title="<?php esc_attr_e( 'Quantity', 'barn-dog' ); ?>">
                                        <?php
                                        if ( $_product->is_sold_individually() ) {
                                            echo apply_filters( 'woocommerce_widget_cart_item_quantity', '<span class="product-quantity">1 </span>', $cart_item, $cart_item_key );
                                        } else {
                                            woocommerce_quantity_input( [
                                                'min_value'   => apply_filters( 'woocommerce_quantity_input_min', $_product->get_min_purchase_quantity(), $_product ),
                                                'max_value'   => apply_filters( 'woocommerce_quantity_input_max', $_product->get_max_purchase_quantity(), $_product ),
                                                'input_value' => isset( $cart_item['quantity'] ) ? $cart_item['quantity'] : $_product->get_min_purchase_quantity(),
                                            ], $_product );
                                        }
                                        ?>
                                    </td>

                                    <!-- Subtotal -->
                                    <td class="product-subtotal" data-title="<?php esc_attr_e( 'Subtotal', 'barn-dog' ); ?>">
                                        <?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); ?>
                                    </td>
                                </tr>
                                <?php endif; ?>
                                <?php endforeach; ?>
                                <?php do_action( 'woocommerce_after_cart_contents' ); ?>
                            </tbody>
                        </table>

                        <!-- Cart Actions -->
                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;margin-top:20px;">
                            <?php if ( wc_coupons_enabled() ) : ?>
                                <div style="display:flex;gap:12px;align-items:center;">
                                    <label for="coupon_code" class="sr-only"><?php esc_html_e( 'Coupon code', 'barn-dog' ); ?></label>
                                    <input type="text" name="coupon_code" class="input-text" id="coupon_code" placeholder="<?php esc_attr_e( 'Coupon code', 'barn-dog' ); ?>"
                                        style="padding:10px 16px;border:2px solid var(--bd-tan-lt);border-radius:var(--radius);font-family:var(--font-body);font-size:0.95rem;">
                                    <button type="submit" class="btn btn-dark" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'barn-dog' ); ?>">
                                        <?php esc_html_e( 'Apply', 'barn-dog' ); ?>
                                    </button>
                                </div>
                            <?php endif; ?>
                            <button type="submit" class="btn btn-outline" style="border-color:var(--bd-charcoal);color:var(--bd-charcoal);" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'barn-dog' ); ?>">
                                <?php esc_html_e( 'Update Cart', 'barn-dog' ); ?>
                            </button>
                        </div>
                        <?php do_action( 'woocommerce_cart_contents' ); ?>
                        <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
                    </div>

                    <!-- Cart Totals -->
                    <div class="cart-summary" aria-label="Order summary">
                        <h3>Order Summary</h3>
                        <?php woocommerce_cart_totals(); ?>
                        <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn-primary" style="width:100%;justify-content:center;font-size:1rem;padding:16px;">
                            Proceed to Checkout
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                        <p style="text-align:center;font-size:0.82rem;color:var(--bd-steel);margin-top:16px;">
                            🔒 Secure checkout powered by WooCommerce
                        </p>
                    </div>
                </div>

            <?php endif; ?>

            <?php do_action( 'woocommerce_after_cart_table' ); ?>
        </form>

        <?php do_action( 'woocommerce_after_cart' ); ?>

    </div>
</div>

<?php get_footer(); ?>
