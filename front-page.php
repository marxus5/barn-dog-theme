<?php
/**
 * Front Page Template
 * Template Name: Home
 */
get_header();
?>

<!-- ============================================================
     HERO
     ============================================================ -->
<section class="hero" aria-label="Hero">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="hero-content">
        <span class="hero-eyebrow">Est. 1963 · Family Built · Purpose Driven</span>
        <!-- <h1 class="hero-title">
            Barn <span>Dog</span><br>Houses
        </h1> -->
        <div class="hero-logo">
            <?php
            $logo_id = get_theme_mod( 'custom_logo' ); 
            if ( $logo_id ) :
                echo wp_get_attachment_image( $logo_id, 'full', false, [ 'alt' => get_bloginfo( 'name' ) ] );
            ?>
                
            <?php endif; ?>
            </div>
        <p class="hero-subtitle">Creators of the Lifetime Mini Pole Barn Dog House.<br>Built with craftsmanship. Sold with purpose.</p>
        <div class="hero-actions">
            <?php if ( barn_dog_woo_active() ) : ?>
                <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-primary">
                    Shop Now
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            <?php endif; ?>
            <a href="#about" class="btn btn-outline">Our Story</a>
        </div>
    </div>
</section>


<!-- ============================================================
     ABOUT / MISSION
     ============================================================ -->
<section class="mission-section section-pad" id="about" aria-labelledby="about-title">
    <div class="container">
        <div class="mission-grid">
            <div>
                <span class="section-eyebrow">Our Story</span>
                <h2 class="section-title" id="about-title">Built on Sixty Years of Craftsmanship — and a Bigger Purpose</h2>
                <div class="section-line"></div>
                <blockquote class="mission-quote">
                    "Since 1963, our family has built Lifetime post frame buildings. We are now offering Lifetime Mini Pole Barn Dog houses. Pick your colors, pick your size and we'll ship it right to your front door. Each Barn Dog house comes with a lifetime warranty. God's speed!"
                    <cite class="mission-attribution">— John Harger III, Owner</cite>
                </blockquote>
                
                
            </div>
            <div class="mission-stats" role="list">
                <div class="stat-card" role="listitem">
                    <div class="stat-number">60+</div>
                    <div class="stat-label">Years of Craftsmanship</div>
                </div>
                <div class="stat-card" role="listitem">
                    <div class="stat-number">∞</div>
                    <div class="stat-label">Year Warranty</div>
                </div>
                <div class="stat-card" role="listitem">
                    <div class="stat-number">2</div>
                    <div class="stat-label">Causes We Support</div>
                </div>
                <div class="stat-card" role="listitem">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Family Owned</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     GIVING MISSION BANNER
     ============================================================ -->
<section class="giving-section section-pad" aria-labelledby="giving-title">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow" style="color:var(--bd-tan);">Every Purchase Gives Back</span>
            <h2 class="section-title" id="giving-title" style="color:#fff;">More Than a Dog House</h2>
            <div class="section-line"></div>
            <p class="section-sub" style="color:rgba(255,255,255,0.7);max-width:640px;margin:0 auto 52px;">
                We believe a business should be a force for good. A portion of every Barn Dog sale is directed toward two missions that matter deeply to our family.
            </p>
        </div>
        <div class="giving-grid">
            <div class="giving-card">
                <div class="giving-card__icon" aria-hidden="true">🕊️</div>
                <h3>Fighting Human Trafficking</h3>
                <p>A share of every sale supports organizations working on the front lines to rescue, rehabilitate, and restore the lives of human sex trafficking survivors. These are some of the most vulnerable people on earth — and they deserve to be fought for.</p>
            </div>
            <div class="giving-card">
                <div class="giving-card__icon" aria-hidden="true">🏡</div>
                <h3>Orphanages in India</h3>
                <p>We fund orphanages in India that provide shelter, food, education, and love to abandoned children. Every child deserves a safe place to call home — and your purchase helps make that possible for kids who have nothing.</p>
            </div>
        </div>
        <p class="giving-footer-note">
            Your dog gets a lifetime home. A child gets hope. That's the Barn Dog mission.
        </p>
        <div class="text-center">

            <?php
            $mission_page = get_page_by_path( 'our-mission' );
            if ( $mission_page ) : ?>
                <a href="<?php echo esc_url( get_permalink( $mission_page ) ); ?>" class="btn btn-dark">
                    Read Our Full Mission
                </a>
                <?php endif; ?>
            </div>
    </div>
   
</section>


<!-- ============================================================
     FEATURED PRODUCTS
     ============================================================ -->
<?php if ( barn_dog_woo_active() ) : ?>
<section class="products-section section-pad" aria-labelledby="products-title">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">Barn Dog Collection</span>
            <h2 class="section-title" id="products-title">Pre-Made Barn Dog Houses</h2>
            <div class="section-line"></div>
            <p class="section-sub">Each house ships assembled and ready for your pup. Available in three sizes with multiple color combinations.</p>
        </div>

        <?php
        $featured = new WP_Query( [
            'post_type'      => 'product',
            'posts_per_page' => 3,
            'meta_query'     => [ [
                'key'     => '_featured',
                'value'   => 'yes',
            ] ],
        ] );

        // Fallback to latest products if no featured
        if ( ! $featured->have_posts() ) {
            $featured = new WP_Query( [
                'post_type'      => 'product',
                'posts_per_page' => 3,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ] );
        }

        if ( $featured->have_posts() ) :
            woocommerce_product_loop_start();
            while ( $featured->have_posts() ) :
                $featured->the_post();
                wc_get_template_part( 'content', 'product' );
            endwhile;
            woocommerce_product_loop_end();
            wp_reset_postdata();
        else : ?>
            <!-- Placeholder cards when no products exist yet -->
            <ul class="products">
                <?php
                $placeholder_products = [
                    [ 'name' => 'Red & White Barn Dog', 'sizes' => 'S / M / L', 'price' => '350' ],
                    [ 'name' => 'White & Black Barn Dog', 'sizes' => 'S / M / L', 'price' => '350' ],
                    [ 'name' => 'Brown & Black Barn Dog', 'sizes' => 'S / M / L', 'price' => '350' ],
                ];
                foreach ( $placeholder_products as $p ) : ?>
                <li class="product">
                    <div class="product-img-wrap">
                        <div style="width:100%;height:260px;background:linear-gradient(135deg,#c4a882,#7a5c3a);display:flex;align-items:center;justify-content:center;">
                            <svg width="80" height="80" viewBox="0 0 44 44" fill="none" opacity="0.5" aria-hidden="true">
                                <path d="M4 24L22 8L40 24V42H30V32H14V42H4V24Z" fill="white"/>
                                <path d="M14 8H30V18L22 8L14 18V8Z" fill="#C8922A"/>
                            </svg>
                        </div>
                        <span class="product-badge">New</span>
                    </div>
                    <div class="product-body">
                        <div class="woocommerce-loop-product__title"><?php echo esc_html( $p['name'] ); ?></div>
                        <div class="price">From $<?php echo esc_html( $p['price'] ); ?></div>
                        <div class="product-meta">Available in: <?php echo esc_html( $p['sizes'] ); ?> · Lifetime Warranty</div>
                        <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="button">View Product</a>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <div class="text-center" style="margin-top:48px;">
            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-primary">
                View All Products
            </a>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- ============================================================
     CTA — CUSTOM ORDERS
     ============================================================ -->
<section class="cta-section section-pad" aria-labelledby="cta-title">
    <div class="container">
        <div class="cta-content">
            <span class="section-eyebrow" style="color:rgba(255,255,255,0.7);">Custom Orders</span>
            <h2 class="section-title" id="cta-title" style="color:#fff;">Need Something Custom?</h2>
            <div class="section-line" style="background:rgba(255,255,255,0.4)"></div>
            <p class="section-sub" style="color:rgba(255,255,255,0.85);margin-bottom:36px;">
                Want a specific color combo, size, or configuration? Contact a Barn Dog representative for a custom quote and shipping estimate.
            </p>
            <div class="hero-actions">
            <a href="<?php echo esc_url( get_page_link( get_page_by_path( 'contact-us' )->ID ) ); ?>" class="btn btn-outline">                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    Email Us for a Quote
                </a>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     GALLERY
     ============================================================ -->
<section class="gallery-section section-pad" id="gallery" aria-labelledby="gallery-title">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow" style="color:var(--bd-tan);">Barn Dog in the Wild</span>
            <h2 class="section-title" id="gallery-title">Happy Barn Dog Owners</h2>
            <div class="section-line"></div>
            <p class="section-sub" style="color:rgba(255,255,255,0.65);">Become our next happy Barn Dog owner!</p>
        </div>

        <div class="gallery-grid" role="list">
            <?php
            /*
             * Gallery images are managed via:
             * WP Admin → Appearance → Customize → "Homepage Gallery"
             * You'll see 5 image slots. Image 1 is the large featured spot.
             * If nothing is set yet, placeholder tiles are shown instead.
             */
            $gallery_ids = [];
            for ( $i = 1; $i <= 5; $i++ ) {
                $id = absint( get_theme_mod( 'barn_dog_gallery_img_' . $i, 0 ) );
                if ( $id ) $gallery_ids[] = $id;
            }

            if ( ! empty( $gallery_ids ) ) :
                foreach ( $gallery_ids as $img_id ) :
                    $alt = get_post_meta( $img_id, '_wp_attachment_image_alt', true )
                           ?: get_the_title( $img_id );
                ?>
                    <div class="gallery-item" role="listitem">
                        <?php echo wp_get_attachment_image( $img_id, 'barn-dog-gallery', false, [
                            'alt'     => esc_attr( $alt ),
                            'loading' => 'lazy',
                        ] ); ?>
                        <div class="gallery-overlay" aria-hidden="true">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                <line x1="11" y1="8" x2="11" y2="14"/>
                                <line x1="8" y1="11" x2="14" y2="11"/>
                            </svg>
                        </div>
                    </div>
                <?php endforeach;

            else :
                // Placeholder tiles shown until real images are added in Customizer
                $placeholder_labels = [ 'Featured Build', 'Happy Customer', 'Red & White', 'Brown & Black', 'White & Black' ];
                $placeholder_colors = [
                    [ '#5C1515', '#8B2020' ],
                    [ '#7A5C3A', '#C4A882' ],
                    [ '#3a2a1a', '#7a5c3a' ],
                    [ '#4A4A4A', '#2E2E2E' ],
                    [ '#2E1515', '#5C1515' ],
                ];
                foreach ( $placeholder_labels as $i => $label ) : ?>
                    <div class="gallery-item" role="listitem">
                        <div style="width:100%;min-height:<?php echo $i === 0 ? '420' : '200'; ?>px;background:linear-gradient(135deg,<?php echo $placeholder_colors[$i][0]; ?>,<?php echo $placeholder_colors[$i][1]; ?>);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.5);font-size:0.8rem;text-transform:uppercase;letter-spacing:0.1em;">
                            <?php echo esc_html( $label ); ?>
                        </div>
                        <div class="gallery-overlay" aria-hidden="true">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                        </div>
                    </div>
                <?php endforeach;
            endif; ?>
        </div>
    </div>
</section>


<!-- ============================================================
     TESTIMONIALS
     ============================================================ -->
<section class="testimonials-section section-pad" aria-labelledby="testimonials-title">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">What Customers Say</span>
            <h2 class="section-title" id="testimonials-title">Happy Pups, Happy Owners</h2>
            <div class="section-line"></div>
        </div>
        <div class="testimonials-grid">
            <?php
            $testimonials = [
                [ 'text' => 'Absolutely love our Barn Dog house! It\'s built like a tank — beautifully made and our golden retriever moved right in the day it arrived.', 'name' => 'Sarah M.', 'loc' => 'Ohio', 'init' => 'S' ],
                [ 'text' => 'Ordered the large Red & White and it looks incredible in our backyard. Shipped faster than expected and the quality is outstanding.', 'name' => 'Dave R.', 'loc' => 'Indiana', 'init' => 'D' ],
                [ 'text' => 'The lifetime warranty alone sold me. Three years in and it still looks brand new. Best investment I\'ve made for my dogs.', 'name' => 'Karen T.', 'loc' => 'Michigan', 'init' => 'K' ],
            ];
            foreach ( $testimonials as $t ) : ?>
            <div class="testimonial-card">
                <div class="testimonial-stars" aria-label="5 stars">★★★★★</div>
                <p class="testimonial-text">"<?php echo esc_html( $t['text'] ); ?>"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar" aria-hidden="true"><?php echo esc_html( $t['init'] ); ?></div>
                    <div>
                        <div class="testimonial-name"><?php echo esc_html( $t['name'] ); ?></div>
                        <div class="testimonial-location"><?php echo esc_html( $t['loc'] ); ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>