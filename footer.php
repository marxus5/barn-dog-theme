</main><!-- #main -->
</div><!-- #page -->

<!-- Features Strip -->
<div class="features-strip" aria-label="Why choose Barn Dog">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon" aria-hidden="true">🏠</div>
                <div class="feature-title">Lifetime Warranty</div>
                <div class="feature-desc">Every Barn Dog comes guaranteed for life</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon" aria-hidden="true">🚚</div>
                <div class="feature-title">Ships to Your Door</div>
                <div class="feature-desc">Delivered anywhere in the continental US</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon" aria-hidden="true">🕊️</div>
                <div class="feature-title">Every Sale Gives Back</div>
                <div class="feature-desc">Supporting trafficking survivors &amp; orphans in India</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon" aria-hidden="true">👨‍👩‍👧‍👦</div>
                <div class="feature-title">Family Built Since 1963</div>
                <div class="feature-desc">Three generations of craftsmanship</div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="site-footer" id="contact" role="contentinfo">
    <div class="container">
        <div class="footer-grid">

            <!-- Brand -->
            <div class="footer-brand">
                <div class="footer-logo">
                    <?php
                    $logo_id = get_theme_mod( 'custom_logo' );
                    if ( $logo_id ) :
                        echo wp_get_attachment_image( $logo_id, [ 40, 40 ], false, [ 'alt' => get_bloginfo( 'name' ) ] );
                    else : ?>
                        <svg width="40" height="40" viewBox="0 0 44 44" fill="none" aria-hidden="true">
                            <rect width="44" height="44" rx="4" fill="#8B2020"/>
                            <path d="M8 24L22 12L36 24V38H28V30H16V38H8V24Z" fill="white"/>
                            <path d="M16 12H28V18L22 12L16 18V12Z" fill="#C8922A"/>
                        </svg>
                    <?php endif; ?>
                    <span><?php bloginfo( 'name' ); ?></span>
                </div>
                <p><?php bloginfo( 'description' ); ?></p>
                <p>Barn Dog is committed to providing the highest quality lifetime dog houses with excellent customer service. Family-owned and operated since 1963.</p>
                <div class="footer-social">
                    <a href="https://www.facebook.com/john.hargeriii/photos" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="Follow us on Instagram">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <?php if ( barn_dog_woo_active() ) : ?>
                        <li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Shop</a></li>
                        <li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>">Cart</a></li>
                    <?php endif; ?>
                    <?php
                    $mission_page = get_page_by_path( 'our-mission' );
                    if ( $mission_page ) : ?>
                        <li><a href="<?php echo esc_url( get_permalink( $mission_page ) ); ?>">Our Mission</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo esc_url( home_url( '/#gallery' ) ); ?>">Gallery</a></li>
                </ul>
            </div>

            <!-- Customer Care -->
            <div class="footer-col">
                <h4>Customer Care</h4>
                <ul>
                    <?php if ( barn_dog_woo_active() ) : ?>
                        <li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">My Account</a></li>
                        <li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) . 'orders/' ); ?>">Order Tracking</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo esc_url( home_url( '/warranty' ) ); ?>">Warranty Info</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/shipping-returns' ) ); ?>">Shipping &amp; Returns</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact Us</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/faq' ) ); ?>">FAQ</a></li>
                </ul>
            </div>

            <!-- Contact & Newsletter -->
            <div class="footer-col footer-newsletter">
                <h4>Get In Touch</h4>
                <p style="font-size:0.9rem;margin-bottom:12px;">For custom orders and shipping quotes, contact a Barn Dog representative.</p>
                <p style="font-size:0.9rem;margin-bottom:20px;">
                    📧 <a href="mailto:barndoghouse@gmail.com" style="color:rgba(255,255,255,0.65);">barndoghouse@gmail.com</a>
                </p>
                <h4 style="margin-top:8px;">Stay Updated</h4>
                <?php if ( function_exists( 'mc4wp_form' ) ) : ?>
                    <?php mc4wp_form(); ?>
                <?php else : ?>
                    <form action="#" method="post" aria-label="Newsletter signup">
                        <label for="footer-email" class="sr-only">Email address</label>
                        <input type="email" id="footer-email" name="email" placeholder="Your email address" autocomplete="email" required>
                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:4px;">
                            Subscribe
                        </button>
                    </form>
                <?php endif; ?>
            </div>

        </div><!-- .footer-grid -->

        <div class="footer-bottom">
            <p>© <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
            <p>
                <a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">Privacy Policy</a> &nbsp;·&nbsp;
                <a href="<?php echo esc_url( home_url( '/terms' ) ); ?>">Terms of Service</a> &nbsp;·&nbsp;
                <a href="<?php echo esc_url( home_url( '/shipping-returns' ) ); ?>">Shipping &amp; Returns</a>
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>