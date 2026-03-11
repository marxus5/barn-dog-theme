<?php
/**
 * Template Name: Terms of Service
 */
get_header();
?>

<div class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
            <span aria-hidden="true">›</span>
            <span>Terms of Service</span>
        </nav>
        <h1>Terms of Service</h1>
        <p>Last updated: <?php echo date('F j, Y'); ?></p>
    </div>
</div>

<div class="policy-wrap">
    <div class="container policy-container policy-prose">

        <p class="policy-intro">These Terms of Service ("Terms") govern your use of barndoghouse.com (the "Site") and the purchase of products from Barn Dog ("we," "us," or "our"). By accessing the Site or placing an order, you agree to these Terms. Please read them carefully.</p>

        <h2>1. Use of the Site</h2>
        <p>You must be at least 18 years old to make a purchase on this Site. You agree to use the Site only for lawful purposes and in a manner that does not infringe the rights of others or restrict their use of the Site. Unauthorized use of this Site may give rise to a claim for damages and/or be a criminal offense.</p>

        <h2>2. Products & Pricing</h2>
        <p>All product descriptions, images, and pricing are subject to change without notice. We reserve the right to limit quantities and to discontinue any product at any time. Prices are listed in US dollars. We make every effort to display product colors accurately; however, actual colors may vary slightly due to monitor settings and photography.</p>
        <p>In the event of a pricing error on the Site, we reserve the right to cancel any orders placed at the incorrect price, with a full refund issued to the customer.</p>

        <h2>3. Orders & Payment</h2>
        <p>By placing an order, you represent that the information provided is accurate and complete. We reserve the right to refuse or cancel any order at our discretion, including but not limited to cases of suspected fraud or pricing errors.</p>
        <p>Payment is due in full at the time of purchase. We accept major credit cards and PayPal. Your payment information is processed securely by our payment processor and is never stored on our servers.</p>

        <h2>4. Shipping</h2>
        <p>Shipping costs and estimated delivery times will be provided at checkout or upon request via email. Due to the size and weight of our products, shipping is via freight carrier. Delivery times are estimates and are not guaranteed. We are not responsible for delays caused by the carrier, weather, or other circumstances beyond our control.</p>
        <p>Risk of loss and title for products pass to you upon delivery to the freight carrier. Please inspect your shipment upon arrival. Damage claims must be reported within 48 hours of delivery.</p>

        <h2>5. Returns & Refunds</h2>
        <p>Due to the size and custom nature of our products, all sales are generally final. Exceptions are made for:</p>
        <ul>
            <li>Products that arrive damaged or defective (covered under warranty)</li>
            <li>Orders that do not match what was confirmed at purchase</li>
        </ul>
        <p>Return requests must be submitted within 7 days of delivery. Approved returns are subject to a restocking fee and the customer is responsible for return freight costs unless the return is due to our error. See our <a href="<?php echo esc_url( home_url('/shipping-returns') ); ?>">Shipping &amp; Returns Policy</a> for full details.</p>

        <h2>6. Warranty</h2>
        <p>Barn Dog products are covered by our Lifetime Warranty as described on our <a href="<?php echo esc_url( home_url('/warranty') ); ?>">Warranty Info page</a>. The warranty is non-transferable and applies to the original purchaser only.</p>

        <h2>7. Intellectual Property</h2>
        <p>All content on this Site — including text, images, logos, graphics, and design — is the property of Barn Dog and is protected by copyright law. You may not reproduce, distribute, or create derivative works without our express written permission.</p>

        <h2>8. Limitation of Liability</h2>
        <p>To the maximum extent permitted by law, Barn Dog shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising from your use of our products or this Site. Our total liability for any claim shall not exceed the amount you paid for the product giving rise to the claim.</p>
        <p>Products are intended for animal shelter use only. Barn Dog assumes no liability for any injury to persons or animals, or damage to property, arising from use or misuse of our products.</p>

        <h2>9. Indemnification</h2>
        <p>You agree to indemnify and hold harmless Barn Dog and its owners, employees, and agents from any claims, damages, losses, or expenses (including legal fees) arising from your violation of these Terms or your use of our products.</p>

        <h2>10. Governing Law</h2>
        <p>These Terms shall be governed by and construed in accordance with the laws of the State of Indiana, without regard to its conflict of law provisions. Any disputes shall be resolved in the courts of Indiana.</p>

        <h2>11. Changes to These Terms</h2>
        <p>We reserve the right to update these Terms at any time. Updated Terms will be posted on this page with a revised date. Continued use of the Site after changes constitutes acceptance of the new Terms.</p>

        <h2>12. Contact Us</h2>
        <p>Questions about these Terms? Contact us:</p>
        <div class="policy-contact-block">
            <strong>Barn Dog</strong><br>
            📧 <a href="mailto:support@thebarndog.org">support@thebarndog.org</a><br>
            Or use our <a href="<?php echo esc_url( home_url('/contact') ); ?>">Contact Page</a>
        </div>

    </div>
</div>

<?php get_footer(); ?>