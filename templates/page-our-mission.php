<?php
/**
 * Template Name: Our Mission
 */
get_header();
?>

<!-- Mission Page Hero -->
<div class="mission-page-hero">
    <div class="container text-center" style="position:relative;z-index:1;">
        <span class="section-eyebrow" style="color:var(--bd-tan);">Family · Craftsmanship · Community</span>
        <h1 style="color:#fff;font-size:clamp(2.5rem,5vw,4.5rem);margin-bottom:20px;">Our Mission</h1>
        <p style="color:rgba(255,255,255,0.75);font-size:1.2rem;max-width:600px;margin:0 auto;">
            Building lifetime quality, delivering lasting happiness — for your dog and your family.
        </p>
    </div>
</div>

<!-- Mission Statement -->
<section class="section-pad" style="background:var(--bd-cream);">
    <div class="container">
        <div style="max-width:800px;margin:0 auto;text-align:center;">
            <span class="section-eyebrow">From the Owner</span>
            <h2 class="section-title">A Message from John Harger III</h2>
            <div class="section-line"></div>
            <blockquote style="font-family:var(--font-display);font-size:clamp(1.2rem,2.5vw,1.7rem);font-style:italic;line-height:1.8;color:var(--bd-charcoal);margin:40px 0;padding:0 32px;border-left:4px solid var(--bd-barn-red);">
                "Since 1963, our family has built Lifetime post frame buildings. We are now offering Lifetime Mini Pole Barn Dog houses. Pick your colors, pick your size and we'll ship it right to your front door. Each Barn Dog house comes with a lifetime warranty. Follow us on Facebook. God's speed!"
            </blockquote>
            <div style="display:flex;align-items:center;justify-content:center;gap:16px;margin-top:24px;">
                <div style="width:56px;height:56px;border-radius:50%;background:var(--bd-barn-red);display:flex;align-items:center;justify-content:center;color:#fff;font-family:var(--font-display);font-size:1.4rem;font-weight:700;" aria-hidden="true">J</div>
                <div style="text-align:left;">
                    <strong style="display:block;font-size:1rem;">John Harger III</strong>
                    <span style="font-size:0.85rem;color:var(--bd-steel);">Owner & Third-Generation Builder</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="section-pad">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">What We Stand For</span>
            <h2 class="section-title">Our Core Values</h2>
            <div class="section-line"></div>
        </div>
        <div class="mission-values">
            <div class="value-card fade-up">
                <div class="value-icon" aria-hidden="true">🏠</div>
                <div class="value-title">Built to Last</div>
                <p class="value-desc">Every Barn Dog house is constructed with the same post-frame building techniques we've used for over 60 years. When we say lifetime, we mean it — backed by our written lifetime warranty.</p>
            </div>
            <div class="value-card fade-up" style="transition-delay:0.15s;">
                <div class="value-icon" aria-hidden="true">❤️</div>
                <div class="value-title">Family First</div>
                <p class="value-desc">We are a family business in every sense of the word. Three generations of Hargers have poured their hearts into building structures that stand the test of time, and Barn Dog is our latest labor of love.</p>
            </div>
            <div class="value-card fade-up" style="transition-delay:0.3s;">
                <div class="value-icon" aria-hidden="true">🐕</div>
                <div class="value-title">Dogs Deserve Better</div>
                <p class="value-desc">Your dog is family. They deserve a home that's more than a plastic box — a real, beautiful, weather-resistant structure they'll love and that you'll be proud to have in your yard.</p>
            </div>
        </div>
    </div>
</section>

<!-- Timeline -->
<section class="section-pad" style="background:var(--bd-charcoal);color:#fff;">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow" style="color:var(--bd-tan);">Our History</span>
            <h2 class="section-title" style="color:#fff;">Six Decades of Building</h2>
            <div class="section-line"></div>
        </div>
        <div style="max-width:700px;margin:0 auto;">
            <?php
            $timeline = [
                [ '1963', 'The Harger family begins building lifetime post-frame structures, establishing a reputation for quality and durability across the Midwest.' ],
                [ '1980s', 'Second generation takes the reins, expanding operations and perfecting construction techniques handed down from the founders.' ],
                [ '2000s', 'Third generation joins the business. John Harger III begins exploring ways to bring the same lifetime quality to everyday pet owners.' ],
                [ 'Today', 'Barn Dog is born — bringing 60+ years of post-frame expertise to a new product: the Lifetime Mini Pole Barn Dog House.' ],
            ];
            foreach ( $timeline as $i => $item ) : ?>
            <div style="display:flex;gap:28px;margin-bottom:36px;align-items:flex-start;" class="fade-up">
                <div style="flex-shrink:0;width:80px;text-align:right;">
                    <span style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;color:var(--bd-barn-red);"><?php echo esc_html( $item[0] ); ?></span>
                </div>
                <div style="width:2px;background:var(--bd-barn-red);flex-shrink:0;min-height:40px;margin-top:4px;"></div>
                <div>
                    <p style="color:rgba(255,255,255,0.8);margin:0;line-height:1.7;"><?php echo esc_html( $item[1] ); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section section-pad">
    <div class="container">
        <div class="cta-content">
            <h2 class="section-title" style="color:#fff;">Ready to Give Your Dog a Lifetime Home?</h2>
            <div class="section-line" style="background:rgba(255,255,255,0.4);"></div>
            <p class="section-sub" style="color:rgba(255,255,255,0.85);margin-bottom:36px;">
                Browse our collection of pre-made Barn Dog houses or reach out for a custom order.
            </p>
            <div class="hero-actions">
                <?php if ( barn_dog_woo_active() ) : ?>
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-outline">Shop Now</a>
                <?php endif; ?>
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
