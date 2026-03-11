<?php
/**
 * Template Name: Warranty Info
 */
get_header();
?>

<div class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
            <span aria-hidden="true">›</span>
            <span>Warranty Info</span>
        </nav>
        <h1>Lifetime Warranty</h1>
        <p>Every Barn Dog house is backed by our ironclad lifetime guarantee.</p>
    </div>
</div>

<div class="policy-wrap">
    <div class="container policy-container">

        <!-- Warranty hero badge -->
        <div class="warranty-hero-card">
            <div class="warranty-hero-icon" aria-hidden="true">🛡️</div>
            <div>
                <h2>The Barn Dog Lifetime Warranty</h2>
                <p>Every Barn Dog Mini Pole Barn Dog House is warranted against defects in materials and workmanship for the <strong>lifetime of the original purchaser</strong>. We stand behind every structure we build — the same commitment that has driven the Harger family's post-frame building business since 1963.</p>
            </div>
        </div>

        <!-- Coverage grid -->
        <h2 class="policy-section-title">What's Covered</h2>
        <div class="coverage-grid">
            <div class="coverage-card coverage-card--yes">
                <div class="coverage-card__icon" aria-hidden="true">✅</div>
                <h3>Structural Frame</h3>
                <p>All post-frame structural components including posts, rafters, and purlins against rot, warping, and structural failure.</p>
            </div>
            <div class="coverage-card coverage-card--yes">
                <div class="coverage-card__icon" aria-hidden="true">✅</div>
                <h3>Metal Roofing & Siding</h3>
                <p>Barn-style metal panels against manufacturer defects, premature rust, and paint adhesion failure under normal conditions.</p>
            </div>
            <div class="coverage-card coverage-card--yes">
                <div class="coverage-card__icon" aria-hidden="true">✅</div>
                <h3>Hardware & Fasteners</h3>
                <p>All screws, hinges, door hardware, and fasteners against premature corrosion or failure under normal use.</p>
            </div>
            <div class="coverage-card coverage-card--yes">
                <div class="coverage-card__icon" aria-hidden="true">✅</div>
                <h3>Workmanship</h3>
                <p>Any defect arising from errors in assembly, cutting, or construction by Barn Dog craftsmen.</p>
            </div>
            <div class="coverage-card coverage-card--no">
                <div class="coverage-card__icon" aria-hidden="true">❌</div>
                <h3>Normal Wear & Weathering</h3>
                <p>Surface weathering, fading, or cosmetic changes from sun and weather exposure over time are considered normal and are not covered.</p>
            </div>
            <div class="coverage-card coverage-card--no">
                <div class="coverage-card__icon" aria-hidden="true">❌</div>
                <h3>Damage from Misuse</h3>
                <p>Damage resulting from improper installation, modification, misuse, neglect, or acts of nature (floods, fire, extreme storms) is not covered.</p>
            </div>
        </div>

        <!-- How to claim -->
        <h2 class="policy-section-title">How to Make a Warranty Claim</h2>
        <div class="steps-list">
            <div class="step">
                <div class="step__num" aria-hidden="true">1</div>
                <div class="step__body">
                    <h3>Contact Us</h3>
                    <p>Email <a href="mailto:support@thebarndog.org">support@thebarndog.org</a> with your name, order number, and a description of the issue. Include photos if possible — this speeds up the process significantly.</p>
                </div>
            </div>
            <div class="step">
                <div class="step__num" aria-hidden="true">2</div>
                <div class="step__body">
                    <h3>Review & Approval</h3>
                    <p>A Barn Dog representative will review your claim within 3–5 business days and determine whether the issue is covered under warranty.</p>
                </div>
            </div>
            <div class="step">
                <div class="step__num" aria-hidden="true">3</div>
                <div class="step__body">
                    <h3>Resolution</h3>
                    <p>Approved claims will be resolved by repair, replacement of defective parts, or full replacement of the unit at our discretion — at no cost to you.</p>
                </div>
            </div>
        </div>

        <!-- Fine print -->
        <div class="policy-note">
            <strong>Important Notes:</strong> The lifetime warranty is non-transferable and applies only to the original purchaser. Warranty claims require proof of purchase. Barn Dog reserves the right to request the return of defective components before issuing replacements. This warranty gives you specific legal rights; you may also have other rights that vary by state.
        </div>

        <div class="policy-cta">
            <p>Questions about your warranty? We're happy to help.</p>
            <a href="<?php echo esc_url( home_url('/contact') ); ?>" class="btn btn-primary">Contact Us</a>
        </div>

    </div>
</div>

<?php get_footer(); ?>.