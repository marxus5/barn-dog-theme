<?php
/**
 * WooCommerce Archive / Shop page
 * Overrides: woocommerce/archive-product.php
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>

<!-- Shop Page Hero -->
<div class="shop-header-bar">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
            <span aria-hidden="true">›</span>
            <span><?php woocommerce_page_title(); ?></span>
        </nav>
        <h1 style="color:#fff;font-size:clamp(2rem,4vw,3rem);margin-bottom:8px;"><?php woocommerce_page_title(); ?></h1>
        <p style="color:rgba(255,255,255,0.65);">Lifetime Mini Pole Barn Dog Houses — Built to last a lifetime.</p>
    </div>
</div>

<div class="container">
    <div class="shop-layout">

        <!-- Sidebar — hardcoded Barn Dog content, no WP default widgets -->
        <aside class="shop-sidebar" aria-label="Shop filters">
            <div class="sidebar-widget">
                <h3>Browse by Size</h3>
                <ul class="widget-category-list">
                    <li><a href="?size=small">Small (2ft × 3ft) <span class="count">S</span></a></li>
                    <li><a href="?size=medium">Medium (3ft × 3ft) <span class="count">M</span></a></li>
                    <li><a href="?size=large">Large (4ft × 4ft) <span class="count">L</span></a></li>
                </ul>
            </div>
            <div class="sidebar-widget">
                <h3>Why Barn Dog?</h3>
                <ul style="list-style:none;font-size:0.88rem;color:var(--bd-steel);line-height:2;">
                    <li>✅ Lifetime warranty</li>
                    <li>✅ Shipped assembled</li>
                    <li>✅ Custom colors available</li>
                    <li>✅ Family-built since 1963</li>
                </ul>
            </div>
            <div class="sidebar-widget" style="background:var(--bd-barn-red);border-radius:var(--radius);">
                <h3 style="color:#fff;border-color:rgba(255,255,255,0.3);">Custom Order?</h3>
                <p style="font-size:0.88rem;color:rgba(255,255,255,0.85);margin-bottom:16px;">Need a specific color or size? We do custom builds!</p>
                <div class="hero-actions">
                <a href="<?php echo esc_url( get_page_link( get_page_by_path( 'contact-us' )->ID ) ); ?>" class="btn btn-outline">                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        Get a Quote
                </a>
            </div>
            </div>
        </aside>

        <!-- Product Grid -->
        <div class="shop-main">
            <?php if ( woocommerce_product_loop() ) : ?>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:12px;">
                    <?php woocommerce_result_count(); ?>
                    <?php woocommerce_catalog_ordering(); ?>
                </div>

                <?php woocommerce_product_loop_start(); ?>

                <?php if ( wc_get_loop_prop( 'total' ) ) : ?>
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php wc_get_template_part( 'content', 'product' ); ?>
                    <?php endwhile; ?>
                <?php endif; ?>

                <?php woocommerce_product_loop_end(); ?>
                <?php woocommerce_pagination(); ?>

            <?php else : ?>
                <?php do_action( 'woocommerce_no_products_found' ); ?>
            <?php endif; ?>

            
        </div>

    </div>
</div>

<?php get_footer(); ?>