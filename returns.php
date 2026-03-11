<?php
/**
 * Template Name: Shipping & Returns
 */
get_header();
?>

<div class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
            <span aria-hidden="true">›</span>
            <span>Shipping &amp; Returns</span>
        </nav>
        <h1>Shipping &amp; Returns</h1>
        <p>Everything you need to know about getting your Barn Dog house delivered.</p>
    </div>
</div>

<div class="policy-wrap">
    <div class="container policy-container">

        <!-- Shipping at a glance -->
        <div class="policy-highlights">
            <div class="policy-highlight-card">
                <div class="policy-highlight-icon" aria-hidden="true">🚚</div>
                <strong>Freight Delivery</strong>
                <span>Houses ship assembled via freight carrier</span>
            </div>
            <div class="policy-highlight-card">
                <div class="policy-highlight-icon" aria-hidden="true">📍</div>
                <strong>Continental US Only</strong>
                <span>We ship to all 48 contiguous states</span>
            </div>
            <div class="policy-highlight-card">
                <div class="policy-highlight-icon" aria-hidden="true">📅</div>
                <strong>2–4 Weeks</strong>
                <span>Typical production + delivery window</span>
            </div>
            <div class="policy-highlight-card">
                <div class="policy-highlight-icon" aria-hidden="true">💬</div>
                <strong>Quote Required</strong>
                <span>Contact us for a shipping cost to your zip code</span>
            </div>
        </div>

        <!-- Shipping details -->
        <h2 class="policy-section-title">Shipping Policy</h2>
        <div class="policy-prose">

            <h3>Shipping Method</h3>
            <p>Due to the size and weight of our fully assembled Barn Dog houses, all orders ship via freight carrier on a pallet. We work with regional and national freight companies to get your house delivered safely. Standard residential curbside delivery is included; the freight truck will deliver to the end of your driveway or nearest accessible point.</p>

            <h3>Shipping Costs</h3>
            <p>Shipping costs are calculated based on your delivery zip code and the size of the house ordered. Because freight rates vary significantly by location, shipping is <strong>not included in the listed product price</strong>. Before placing your order, we strongly encourage you to email us at <a href="mailto:support@thebarndog.org">support@thebarndog.org</a> with your zip code and desired product to receive an accurate shipping quote.</p>

            <h3>Processing & Lead Time</h3>
            <p>Orders are processed in the order they are received. Production typically takes 1–2 weeks. Combined with freight transit time, total delivery time is generally <strong>2–4 weeks</strong> from the date of order confirmation. During peak seasons this may be slightly longer — we'll communicate any delays promptly.</p>

            <h3>Delivery Requirements</h3>
            <ul>
                <li>Someone must be present to receive the delivery and sign for it</li>
                <li>The freight driver is responsible for delivery to the curb — not placement in your yard or backyard</li>
                <li>Please ensure there is adequate clearance for a freight truck to access your property</li>
                <li>You will need at least <strong>two people</strong> to safely move the house from the delivery point to its final location</li>
                <li>You will receive a call or email from the freight carrier to schedule a delivery window</li>
            </ul>

            <h3>Inspecting Your Delivery</h3>
            <p>Before signing for your delivery, please thoroughly inspect the house for any shipping damage. If you notice damage, <strong>note it on the delivery receipt</strong> and take photos immediately. Damage claims must be reported to us within <strong>48 hours of delivery</strong> by emailing <a href="mailto:support@thebarndog.org">support@thebarndog.org</a> with photos.</p>
            <p>If damage is severe, you have the right to refuse the delivery. Contact us immediately if you choose to do so.</p>

        </div>

        <!-- Returns -->
        <h2 class="policy-section-title" style="margin-top:56px;">Returns Policy</h2>
        <div class="policy-prose">

            <h3>General Policy</h3>
            <p>Due to the custom-built and oversized nature of our products, <strong>all sales are generally final</strong>. We put significant care into every house and stand behind our workmanship with a lifetime warranty. However, we will work with you in the following situations:</p>

            <div class="returns-grid">
                <div class="returns-card returns-card--accepted">
                    <h4>✅ We Will Accept Returns For:</h4>
                    <ul>
                        <li>Houses that arrive with significant shipping damage not noted at time of delivery</li>
                        <li>Manufacturing defects not covered by a simple warranty repair</li>
                        <li>Orders that materially differ from what was confirmed at purchase (wrong color, wrong size)</li>
                    </ul>
                </div>
                <div class="returns-card returns-card--declined">
                    <h4>❌ We Cannot Accept Returns For:</h4>
                    <ul>
                        <li>Change of mind or the house not fitting in the intended space</li>
                        <li>Normal weathering or cosmetic wear over time</li>
                        <li>Damage caused by improper handling after delivery</li>
                        <li>Custom-color orders once production has begun</li>
                    </ul>
                </div>
            </div>

            <h3>How to Request a Return</h3>
            <p>Contact us within <strong>7 days of delivery</strong> at <a href="mailto:support@thebarndog.org">support@thebarndog.org</a> with:</p>
            <ul>
                <li>Your order number</li>
                <li>A description of the issue</li>
                <li>Photos documenting the issue</li>
            </ul>
            <p>We will review your request and respond within 3–5 business days. Approved returns will receive instructions for coordinating freight pickup.</p>

            <h3>Return Shipping Costs</h3>
            <p>If a return is approved due to a defect or our error, Barn Dog will cover the cost of return freight. For all other approved returns, the customer is responsible for return freight costs, and a <strong>15% restocking fee</strong> will be deducted from the refund.</p>

            <h3>Refunds</h3>
            <p>Approved refunds will be issued to the original payment method within 5–10 business days of the return being received and inspected. Shipping costs are non-refundable unless the return is due to our error.</p>

        </div>

        <div class="policy-cta">
            <p>Have a question about your shipment or order?</p>
            <a href="<?php echo esc_url( home_url('/contact') ); ?>" class="btn btn-primary">Contact Us</a>
        </div>

    </div>
</div>

<?php get_footer(); ?>