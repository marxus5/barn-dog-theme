<?php
/**
 * Template Name: Contact Us
 */
get_header();
?>

<div class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
            <span aria-hidden="true">›</span>
            <span>Contact Us</span>
        </nav>
        <h1>Get In Touch</h1>
        <p>Questions, custom orders, or shipping quotes — we'd love to hear from you.</p>
    </div>
</div>

<div class="policy-wrap">
    <div class="container">

        <div class="contact-grid">

            <!-- Contact form -->
            <div class="contact-form-wrap">
                <h2 class="policy-section-title" style="margin-top:0;">Send Us a Message</h2>

                <?php
                // Show success message if form was submitted
                if ( isset($_GET['sent']) && $_GET['sent'] === '1' ) : ?>
                    <div class="woocommerce-message" role="alert">
                        ✅ Thanks for reaching out! We'll get back to you within 1–2 business days.
                    </div>
                <?php endif; ?>

                <?php if ( function_exists('wpcf7_contact_form') ) : ?>
                    <?php echo do_shortcode('[contact-form-7 id="contact-form" title="Contact Form"]'); ?>
                <?php else : ?>
                    <!-- Native fallback form — works with WP mail or any SMTP plugin -->
                    <form class="bd-contact-form" method="post" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" novalidate>
                        <?php wp_nonce_field('bd_contact_submit', 'bd_contact_nonce'); ?>
                        <input type="hidden" name="action" value="bd_contact">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact-fname">First Name <span class="required" aria-hidden="true">*</span></label>
                                <input type="text" id="contact-fname" name="first_name" autocomplete="given-name" required>
                            </div>
                            <div class="form-group">
                                <label for="contact-lname">Last Name <span class="required" aria-hidden="true">*</span></label>
                                <input type="text" id="contact-lname" name="last_name" autocomplete="family-name" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contact-email">Email Address <span class="required" aria-hidden="true">*</span></label>
                            <input type="email" id="contact-email" name="email" autocomplete="email" required>
                        </div>

                        <div class="form-group">
                            <label for="contact-phone">Phone Number <span style="font-weight:400;color:var(--bd-steel);font-size:0.85rem;">(optional)</span></label>
                            <input type="tel" id="contact-phone" name="phone" autocomplete="tel">
                        </div>

                        <div class="form-group">
                            <label for="contact-subject">Subject <span class="required" aria-hidden="true">*</span></label>
                            <select id="contact-subject" name="subject" required>
                                <option value="">Select a subject…</option>
                                <option value="custom-order">Custom Order Quote</option>
                                <option value="shipping">Shipping Quote</option>
                                <option value="warranty">Warranty Claim</option>
                                <option value="order-status">Order Status</option>
                                <option value="general">General Question</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="contact-message">Message <span class="required" aria-hidden="true">*</span></label>
                            <textarea id="contact-message" name="message" rows="6" placeholder="Tell us what you need. For custom orders, include your desired size, color combination, and delivery zip code." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:1rem;padding:15px;">
                            Send Message
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <line x1="22" y1="2" x2="11" y2="13"/>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Contact info sidebar -->
            <div class="contact-sidebar">

                <div class="contact-info-card">
                    <h3>Contact Information</h3>
                    <ul class="contact-info-list">
                        <li>
                            <span class="contact-info-icon" aria-hidden="true">📧</span>
                            <div>
                                <strong>Email</strong>
                                <a href="mailto:support@thebarndog.org">support@thebarndog.org</a>
                            </div>
                        </li>
                        <li>
                            <span class="contact-info-icon" aria-hidden="true">📘</span>
                            <div>
                                <strong>Facebook</strong>
                                <a href="https://www.facebook.com/john.hargeriii/photos" target="_blank" rel="noopener noreferrer">Follow us on Facebook</a>
                            </div>
                        </li>
                        <li>
                            <span class="contact-info-icon" aria-hidden="true">⏰</span>
                            <div>
                                <strong>Response Time</strong>
                                <span>Typically within 1–2 business days</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="contact-info-card">
                    <h3>Common Questions</h3>
                    <ul class="contact-quick-links">
                        <li><a href="<?php echo esc_url( home_url('/faq') ); ?>">→ Browse our FAQ</a></li>
                        <li><a href="<?php echo esc_url( home_url('/warranty') ); ?>">→ Warranty information</a></li>
                        <li><a href="<?php echo esc_url( home_url('/shipping-returns') ); ?>">→ Shipping &amp; returns</a></li>
                        <?php if ( barn_dog_woo_active() ) : ?>
                            <li><a href="<?php echo esc_url( wc_get_page_permalink('shop') ); ?>">→ Shop all products</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="contact-info-card" style="background:var(--bd-barn-red);border-color:var(--bd-barn-red);">
                    <h3 style="color:#fff;border-color:rgba(255,255,255,0.3);">Custom Orders</h3>
                    <p style="color:rgba(255,255,255,0.9);font-size:0.92rem;margin-bottom:0;">Want a specific color combo or size not listed in our shop? We build custom Barn Dog houses — just reach out with your vision and we'll provide a quote.</p>
                </div>

            </div>

        </div>
    </div>
</div>

<?php
// Handle form submission
add_action('admin_post_bd_contact',        'barn_dog_handle_contact');
add_action('admin_post_nopriv_bd_contact', 'barn_dog_handle_contact');
function barn_dog_handle_contact() {
    if ( ! isset($_POST['bd_contact_nonce']) || ! wp_verify_nonce($_POST['bd_contact_nonce'], 'bd_contact_submit') ) {
        wp_die('Security check failed.');
    }
    $name    = sanitize_text_field( $_POST['first_name'] ?? '' ) . ' ' . sanitize_text_field( $_POST['last_name'] ?? '' );
    $email   = sanitize_email( $_POST['email'] ?? '' );
    $subject = sanitize_text_field( $_POST['subject'] ?? 'General Inquiry' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );
    $phone   = sanitize_text_field( $_POST['phone'] ?? '' );

    $body = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nSubject: {$subject}\n\nMessage:\n{$message}";
    wp_mail( get_option('admin_email'), "Barn Dog Contact: {$subject}", $body, ["Reply-To: {$email}"] );

    wp_redirect( add_query_arg('sent', '1', get_permalink()) );
    exit;
}
?>

<?php get_footer(); ?>