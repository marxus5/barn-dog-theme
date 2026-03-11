<?php
/**
 * Template Name: Privacy Policy
 */
get_header();
?>

<div class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
            <span aria-hidden="true">›</span>
            <span>Privacy Policy</span>
        </nav>
        <h1>Privacy Policy</h1>
        <p>Last updated: <?php echo date('F j, Y'); ?></p>
    </div>
</div>

<div class="policy-wrap">
    <div class="container policy-container policy-prose">

        <p class="policy-intro">Barn Dog ("we," "us," or "our") operates barndoghouse.com (the "Site"). This Privacy Policy explains how we collect, use, disclose, and safeguard your personal information when you visit our Site or make a purchase. Please read it carefully.</p>

        <h2>1. Information We Collect</h2>
        <h3>Information You Provide</h3>
        <p>When you place an order, create an account, or contact us, we may collect:</p>
        <ul>
            <li>Name, email address, phone number, and mailing/shipping address</li>
            <li>Payment information (processed securely by our payment processor — we do not store full card numbers)</li>
            <li>Order history and preferences</li>
            <li>Messages and correspondence you send us</li>
        </ul>

        <h3>Information Collected Automatically</h3>
        <p>When you visit our Site, we may automatically collect:</p>
        <ul>
            <li>IP address and browser type</li>
            <li>Pages visited and time spent on the Site</li>
            <li>Referring URLs and search terms</li>
            <li>Device type and operating system</li>
        </ul>
        <p>This data is collected using cookies and similar tracking technologies. See Section 5 for more on cookies.</p>

        <h2>2. How We Use Your Information</h2>
        <p>We use the information we collect to:</p>
        <ul>
            <li>Process and fulfill your orders, including shipping and delivery</li>
            <li>Send order confirmations, shipping notifications, and receipts</li>
            <li>Respond to your inquiries and provide customer support</li>
            <li>Process warranty claims</li>
            <li>Send occasional marketing emails (you may opt out at any time)</li>
            <li>Improve our Site, products, and services</li>
            <li>Comply with legal obligations</li>
        </ul>

        <h2>3. Sharing Your Information</h2>
        <p>We do not sell your personal information. We may share it with:</p>
        <ul>
            <li><strong>Shipping carriers</strong> (e.g., freight companies) solely to deliver your order</li>
            <li><strong>Payment processors</strong> to securely handle transactions</li>
            <li><strong>Email service providers</strong> for order communications and newsletters</li>
            <li><strong>Legal authorities</strong> if required by law or to protect our rights</li>
        </ul>
        <p>All third-party service providers are required to handle your data in accordance with applicable privacy laws and our instructions.</p>

        <h2>4. Data Retention</h2>
        <p>We retain your personal information for as long as necessary to fulfill the purposes outlined in this policy, including order records (typically 7 years for tax and legal compliance) and warranty records (for the lifetime of the warranty). You may request deletion of your data subject to these legal obligations.</p>

        <h2>5. Cookies</h2>
        <p>Our Site uses cookies — small text files stored on your device — to:</p>
        <ul>
            <li>Keep items in your shopping cart between sessions</li>
            <li>Remember your login status</li>
            <li>Analyze Site traffic via analytics tools</li>
        </ul>
        <p>You can control cookies through your browser settings. Disabling cookies may affect the functionality of the shopping cart and checkout process.</p>

        <h2>6. Your Rights</h2>
        <p>Depending on your location, you may have the right to:</p>
        <ul>
            <li>Access the personal information we hold about you</li>
            <li>Request correction of inaccurate information</li>
            <li>Request deletion of your personal information</li>
            <li>Opt out of marketing communications at any time</li>
            <li>Lodge a complaint with your local data protection authority</li>
        </ul>
        <p>To exercise any of these rights, contact us at <a href="mailto:support@thebarndog.org">support@thebarndog.org</a>.</p>

        <h2>7. Security</h2>
        <p>We implement reasonable technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the Internet is 100% secure and we cannot guarantee absolute security.</p>

        <h2>8. Children's Privacy</h2>
        <p>Our Site is not directed to children under 13, and we do not knowingly collect personal information from children under 13. If you believe we have inadvertently collected such information, please contact us immediately.</p>

        <h2>9. Changes to This Policy</h2>
        <p>We may update this Privacy Policy from time to time. Changes will be posted on this page with an updated date. We encourage you to review it periodically.</p>

        <h2>10. Contact Us</h2>
        <p>If you have questions about this Privacy Policy or how we handle your data, please contact us:</p>
        <div class="policy-contact-block">
            <strong>Barn Dog</strong><br>
            📧 <a href="mailto:support@thebarndog.org">support@thebarndog.org</a><br>
            Or use our <a href="<?php echo esc_url( home_url('/contact') ); ?>">Contact Page</a>
        </div>

    </div>
</div>

<?php get_footer(); ?>