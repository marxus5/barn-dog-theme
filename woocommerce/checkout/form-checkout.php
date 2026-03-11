<?php
/**
 * Checkout Page
 * Overrides: woocommerce/checkout/form-checkout.php
 */
defined( 'ABSPATH' ) || exit;

if ( WC()->cart->is_empty() ) {
    /* translators: %s: shop URL */
    wc_add_notice( sprintf( __( 'Your cart is empty. <a href="%s">Return to shop</a>.', 'barn-dog' ), esc_url( wc_get_page_permalink( 'shop' ) ) ), 'notice' );
}

get_header();
?>

<?php barn_dog_page_hero( 'Checkout', 'Complete your order below' ); ?>

<div class="checkout-wrap">
    <div class="container">
        <?php wc_print_notices(); ?>
        <?php do_action( 'woocommerce_before_checkout_form', $checkout ); ?>

        <form name="checkout" method="post" class="checkout woocommerce-checkout"
              action="<?php echo esc_url( wc_get_checkout_url() ); ?>"
              enctype="multipart/form-data" novalidate>

            <div class="checkout-layout">
                <!-- Billing & Shipping -->
                <div>
                    <?php if ( $checkout->get_checkout_fields() ) : ?>
                        <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

                        <div id="customer_details">
                            <div class="woocommerce-billing-fields">
                                <h2 class="section-label">Billing Details</h2>
                                <?php do_action( 'woocommerce_checkout_billing' ); ?>
                            </div>

                            <?php if ( ! wc_ship_to_billing_address_only() && WC()->cart->needs_shipping() ) : ?>
                                <div class="woocommerce-shipping-fields" style="margin-top:40px;">
                                    <h2 class="section-label">Shipping Details</h2>
                                    <?php do_action( 'woocommerce_checkout_shipping' ); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
                    <?php endif; ?>

                    <!-- Additional info -->
                    <?php if ( apply_filters( 'woocommerce_enable_order_notes_field', 'yes' === get_option( 'woocommerce_enable_order_comments', 'yes' ) ) ) : ?>
                        <div style="margin-top:32px;">
                            <h2 class="section-label">Additional Information</h2>
                            <div class="form-group">
                                <label for="order_comments">Order Notes <span style="font-weight:400;color:var(--bd-steel);font-size:0.85rem;">(optional)</span></label>
                                <textarea id="order_comments" name="order_comments" rows="4"
                                    placeholder="<?php esc_attr_e( 'Notes about your order, e.g. special requests for delivery or color preferences.', 'barn-dog' ); ?>"></textarea>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Order Review -->
                <div class="order-review-box" id="order_review">
                    <h2 class="section-label">Your Order</h2>
                    <?php do_action( 'woocommerce_checkout_order_review' ); ?>

                    <!-- Shipping note specific to Barn Dog -->
                    <div class="warranty-badge" style="margin-top:20px;background:var(--bd-cream);">
                        <div class="badge-icon" aria-hidden="true">🚚</div>
                        <div class="badge-text">
                            <strong>Shipping Quote</strong>
                            <span>Shipping rates are calculated based on your location and product size. A representative may contact you to confirm shipping costs.</span>
                        </div>
                    </div>

                    <p style="font-size:0.78rem;color:var(--bd-steel);text-align:center;margin-top:16px;">
                        🔒 Your payment info is encrypted and secure.
                    </p>
                </div>
            </div>

        </form>

        <?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
    </div>
</div>

<?php get_footer(); ?>
