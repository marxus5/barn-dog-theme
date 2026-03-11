<?php
/**
 * Order Received / Thank You Page
 * Overrides: woocommerce/checkout/thankyou.php
 */
defined( 'ABSPATH' ) || exit;
get_header();

$order = false;
if ( $order_id = absint( get_query_var('order-received') ) ) {
    $order = wc_get_order( $order_id );
    // Validate order key
    if ( $order && isset($_GET['key']) && ! hash_equals( $order->get_order_key(), wc_clean( wp_unslash( $_GET['key'] ) ) ) ) {
        $order = false;
    }
}
?>

<div class="thankyou-wrap">

    <!-- WooCommerce renders its own "Order received" page title above this via the_title() -->
    <!-- We just add our custom confirmation card inside the container -->

    <div class="container thankyou-container">

        <!-- ── Confirmation card ──────────────────────────── -->
        <div class="thankyou-confirm-card">
            <!-- Radial glow overlays matching the Our Mission hero -->
            <div class="thankyou-confirm-card__glow" aria-hidden="true"></div>

            <div class="thankyou-confirm-card__inner">
                <div class="thankyou-checkmark" aria-hidden="true">
                    <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="26" cy="26" r="25" stroke="white" stroke-width="2" fill="none" class="circle"/>
                        <path d="M14 26L22 34L38 18" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check"/>
                    </svg>
                </div>
                <div class="thankyou-confirm-card__text">
                    <h2>
                        <?php if ( $order ) : ?>
                            Thank you, <?php echo esc_html( $order->get_billing_first_name() ); ?>!
                        <?php else : ?>
                            Thank you for your order!
                        <?php endif; ?>
                    </h2>
                    <p>Your Barn Dog house is on its way to being built. We'll be in touch soon with updates.</p>
                </div>
            </div>
        </div>

        <!-- ── Email list nudge ───────────────────────────── -->
        <div class="thankyou-email-nudge">
            <div class="thankyou-email-nudge__icon" aria-hidden="true">📬</div>
            <div class="thankyou-email-nudge__body">
                <h2>Stay in the loop</h2>
                <p>Get updates on your order, plus exclusive discounts and promotions for Barn Dog owners.</p>
            </div>
            <?php if ( function_exists('mc4wp_form') ) : ?>
                <?php mc4wp_form(); ?>
            <?php else : ?>
                <form class="thankyou-email-form" action="#" method="post" aria-label="Email signup">
                    <?php wp_nonce_field('bd_newsletter_signup', 'bd_nl_nonce'); ?>
                    <div class="thankyou-email-form__row">
                        <label for="ty-email" class="sr-only">Email address</label>
                        <input
                            type="email"
                            id="ty-email"
                            name="email"
                            placeholder="<?php echo $order ? esc_attr( $order->get_billing_email() ) : 'Your email address'; ?>"
                            autocomplete="email"
                            value="<?php echo $order ? esc_attr( $order->get_billing_email() ) : ''; ?>"
                        >
                        <button type="submit" class="btn btn-primary">
                            Subscribe
                        </button>
                    </div>
                    <p class="thankyou-email-form__note">No spam, ever. Unsubscribe any time.</p>
                </form>
            <?php endif; ?>
        </div>

        <!-- ── Order details ─────────────────────────────── -->
        <?php if ( $order ) : ?>

            <!-- Order summary bar -->
            <div class="thankyou-order-bar">
                <div class="thankyou-order-bar__item">
                    <span class="label">Order Number</span>
                    <strong>#<?php echo esc_html( $order->get_order_number() ); ?></strong>
                </div>
                <div class="thankyou-order-bar__item">
                    <span class="label">Date</span>
                    <strong><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong>
                </div>
                <div class="thankyou-order-bar__item">
                    <span class="label">Total</span>
                    <strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
                </div>
                <div class="thankyou-order-bar__item">
                    <span class="label">Payment</span>
                    <strong><?php echo esc_html( $order->get_payment_method_title() ); ?></strong>
                </div>
            </div>

            <!-- Order items -->
            <div class="thankyou-section">
                <h3 class="thankyou-section__title">Your Order</h3>
                <div class="thankyou-items">
                    <?php foreach ( $order->get_items() as $item_id => $item ) :
                        $product   = $item->get_product();
                        $image_url = $product ? wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) : '';
                        $name      = $item->get_name();
                        $qty       = $item->get_quantity();
                        $total     = $order->get_formatted_line_subtotal( $item );
                    ?>
                        <div class="thankyou-item">
                            <div class="thankyou-item__img">
                                <?php if ( $image_url ) : ?>
                                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy">
                                <?php else : ?>
                                    <div class="thankyou-item__img-placeholder" aria-hidden="true">
                                        <svg width="28" height="28" viewBox="0 0 44 44" fill="none">
                                            <path d="M4 24L22 8L40 24V42H30V32H14V42H4V24Z" fill="var(--bd-tan)"/>
                                            <path d="M14 8H30V18L22 8L14 18V8Z" fill="var(--bd-gold)"/>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="thankyou-item__info">
                                <strong><?php echo esc_html($name); ?></strong>
                                <?php
                                // Show variation attributes
                                if ( $item->get_meta_data() ) :
                                    foreach ( $item->get_formatted_meta_data() as $meta ) :
                                        echo '<span class="thankyou-item__meta">' . esc_html( $meta->display_key ) . ': ' . wp_kses_post( $meta->display_value ) . '</span>';
                                    endforeach;
                                endif;
                                ?>
                            </div>
                            <div class="thankyou-item__qty">× <?php echo esc_html($qty); ?></div>
                            <div class="thankyou-item__total"><?php echo wp_kses_post($total); ?></div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Totals -->
                    <div class="thankyou-totals">
                        <?php if ( $order->get_subtotal() ) : ?>
                        <div class="thankyou-totals__row">
                            <span>Subtotal</span>
                            <span><?php echo wp_kses_post( wc_price( $order->get_subtotal() ) ); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ( $order->get_shipping_total() > 0 ) : ?>
                        <div class="thankyou-totals__row">
                            <span>Shipping</span>
                            <span><?php echo wp_kses_post( wc_price( $order->get_shipping_total() ) ); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php foreach ( $order->get_tax_totals() as $tax ) : ?>
                        <div class="thankyou-totals__row">
                            <span><?php echo esc_html( $tax->label ); ?></span>
                            <span><?php echo wp_kses_post( $tax->formatted_amount ); ?></span>
                        </div>
                        <?php endforeach; ?>
                        <div class="thankyou-totals__row thankyou-totals__row--total">
                            <span>Total</span>
                            <span><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping address -->
            <?php if ( $order->get_formatted_shipping_address() ) : ?>
            <div class="thankyou-section">
                <h3 class="thankyou-section__title">Shipping To</h3>
                <div class="thankyou-address">
                    <div class="thankyou-address__icon" aria-hidden="true">📦</div>
                    <address><?php echo wp_kses_post( $order->get_formatted_shipping_address() ); ?></address>
                </div>
            </div>
            <?php endif; ?>

        <?php else : ?>
            <!-- Fallback if no order found -->
            <div class="thankyou-section" style="text-align:center;padding:40px 0;">
                <p style="color:var(--bd-steel);font-size:1.05rem;">Your order has been received. Check your email for confirmation details.</p>
            </div>
        <?php endif; ?>

        <!-- ── What happens next ──────────────────────────── -->
        <div class="thankyou-section">
            <h3 class="thankyou-section__title">What Happens Next</h3>
            <div class="thankyou-next-steps">
                <div class="thankyou-step">
                    <div class="thankyou-step__num">1</div>
                    <div class="thankyou-step__body">
                        <strong>Order Confirmation</strong>
                        <span>You'll receive a confirmation email shortly with your order details.</span>
                    </div>
                </div>
                <div class="thankyou-step">
                    <div class="thankyou-step__num">2</div>
                    <div class="thankyou-step__body">
                        <strong>Shipping Quote</strong>
                        <span>A Barn Dog representative will reach out within 1–2 business days with your freight shipping quote and timeline.</span>
                    </div>
                </div>
                <div class="thankyou-step">
                    <div class="thankyou-step__num">3</div>
                    <div class="thankyou-step__body">
                        <strong>Production</strong>
                        <span>Your house is built by hand using our post-frame construction process. Production typically takes 1–2 weeks.</span>
                    </div>
                </div>
                <div class="thankyou-step">
                    <div class="thankyou-step__num">4</div>
                    <div class="thankyou-step__body">
                        <strong>Delivery</strong>
                        <span>Your Barn Dog house ships assembled on a pallet. The freight carrier will contact you to schedule delivery.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Bottom nav ─────────────────────────────────── -->
        <div class="thankyou-bottom-nav">
            <a href="<?php echo esc_url( home_url('/') ); ?>" class="thankyou-bottom-nav__btn thankyou-bottom-nav__btn--secondary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path d="M3 12L12 3L21 12"/><path d="M5 10V20H10V15H14V20H19V10"/>
                </svg>
                Back to Home
            </a>
            <?php if ( barn_dog_woo_active() ) : ?>
                <a href="<?php echo esc_url( wc_get_account_endpoint_url('orders') ); ?>" class="thankyou-bottom-nav__btn thankyou-bottom-nav__btn--primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                        <rect x="9" y="3" width="6" height="4" rx="1"/>
                        <path d="M9 12h6M9 16h4"/>
                    </svg>
                    Track My Order
                </a>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php get_footer(); ?>