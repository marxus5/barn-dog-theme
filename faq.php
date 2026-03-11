<?php
/**
 * Template Name: FAQ
 */
get_header();

$faqs = [
    'Products & Ordering' => [
        [
            'q' => 'What sizes do Barn Dog houses come in?',
            'a' => 'Barn Dog houses are available in three sizes: Small (2ft × 3ft), Medium (3ft × 3ft), and Large (4ft × 4ft). These are designed to comfortably fit small, medium, and large breeds respectively. If you need a custom size, contact us for a quote.',
        ],
        [
            'q' => 'Can I choose my own colors?',
            'a' => 'Yes! Our pre-made houses come in several popular color combinations (Red & White, White & Black, Brown & Black, and more). For a fully custom color combination, contact us at support@thebarndog.org and we\'ll provide a custom order quote.',
        ],
        [
            'q' => 'Are the houses sold assembled or as a kit?',
            'a' => 'Every Barn Dog house ships fully assembled and ready to place. There is no assembly required on your end — just place it in your yard and your dog can move right in.',
        ],
        [
            'q' => 'What are the houses made of?',
            'a' => 'Barn Dog houses are built using post-frame construction techniques — the same methods the Harger family has used for full-size lifetime buildings since 1963. They feature a structural wood frame with metal barn-style roofing and siding panels.',
        ],
        [
            'q' => 'Are Barn Dog houses insulated?',
            'a' => 'Our standard houses are not insulated. However, the metal siding and roof panels, combined with the post-frame structure, provide excellent weather resistance. Contact us if you\'d like to discuss insulation options for a custom order.',
        ],
    ],
    'Shipping & Delivery' => [
        [
            'q' => 'Do you ship nationwide?',
            'a' => 'We ship to the continental United States. Due to the size of the houses, shipping costs vary significantly by location and product size. We recommend contacting us at support@thebarndog.org with your delivery zip code for an accurate shipping quote before placing your order.',
        ],
        [
            'q' => 'How long does shipping take?',
            'a' => 'Production and delivery typically takes 2–4 weeks from order confirmation. Transit times vary depending on your location. You will receive tracking information once your order has shipped.',
        ],
        [
            'q' => 'How is the house delivered?',
            'a' => 'Barn Dog houses are delivered via freight carrier on a pallet. You will need to be available to receive the delivery and have adequate space for the freight truck. Please ensure you have help available for unloading — the houses are heavy and require at least two people.',
        ],
        [
            'q' => 'Do you ship to Alaska, Hawaii, or internationally?',
            'a' => 'At this time we only ship within the continental United States. Contact us if you have specific needs and we\'ll see what we can arrange.',
        ],
    ],
    'Warranty & Returns' => [
        [
            'q' => 'What does the lifetime warranty cover?',
            'a' => 'The lifetime warranty covers defects in materials and workmanship including the structural frame, metal roofing and siding panels, hardware, and fasteners. It does not cover normal weathering, cosmetic wear, or damage from misuse or acts of nature. See our full Warranty Info page for details.',
        ],
        [
            'q' => 'How do I make a warranty claim?',
            'a' => 'Email support@thebarndog.org with your name, order number, a description of the issue, and photos if possible. A representative will respond within 3–5 business days to review your claim.',
        ],
        [
            'q' => 'Can I return my Barn Dog house?',
            'a' => 'Due to the size and custom nature of our products, returns are evaluated on a case-by-case basis. If your house arrives damaged or has a manufacturing defect, it will be covered under warranty. For other return requests, please contact us within 7 days of delivery.',
        ],
        [
            'q' => 'Is the warranty transferable if I sell my house?',
            'a' => 'The lifetime warranty applies to the original purchaser only and is non-transferable.',
        ],
    ],
    'Payments & Orders' => [
        [
            'q' => 'What payment methods do you accept?',
            'a' => 'We accept all major credit cards (Visa, MasterCard, American Express, Discover) as well as PayPal through our secure WooCommerce checkout.',
        ],
        [
            'q' => 'Can I modify or cancel my order after placing it?',
            'a' => 'Please contact us as soon as possible if you need to modify or cancel your order. Because we begin production quickly, cancellations may not be possible once production has started. We\'ll do our best to accommodate changes.',
        ],
        [
            'q' => 'Do you offer financing?',
            'a' => 'We do not currently offer in-house financing. However, many customers use third-party financing options such as PayPal Pay Later or their preferred credit card.',
        ],
    ],
];
?>

<div class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
            <span aria-hidden="true">›</span>
            <span>FAQ</span>
        </nav>
        <h1>Frequently Asked Questions</h1>
        <p>Everything you need to know about Barn Dog houses.</p>
    </div>
</div>

<div class="policy-wrap">
    <div class="container policy-container">

        <!-- Quick jump links -->
        <nav class="faq-jump" aria-label="Jump to section">
            <?php foreach ( array_keys($faqs) as $cat ) : ?>
                <a href="#faq-<?php echo esc_attr( sanitize_title($cat) ); ?>"><?php echo esc_html($cat); ?></a>
            <?php endforeach; ?>
        </nav>

        <!-- FAQ sections -->
        <?php foreach ( $faqs as $category => $items ) : ?>
        <div class="faq-section" id="faq-<?php echo esc_attr( sanitize_title($category) ); ?>">
            <h2 class="policy-section-title"><?php echo esc_html($category); ?></h2>
            <div class="faq-list">
                <?php foreach ( $items as $i => $item ) :
                    $id = 'faq-' . sanitize_title($category) . '-' . $i;
                ?>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false" aria-controls="<?php echo esc_attr($id); ?>" id="btn-<?php echo esc_attr($id); ?>">
                        <span><?php echo esc_html($item['q']); ?></span>
                        <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M6 9l6 6 6-6"/>
                        </svg>
                    </button>
                    <div class="faq-answer" id="<?php echo esc_attr($id); ?>" role="region" aria-labelledby="btn-<?php echo esc_attr($id); ?>" hidden>
                        <p><?php echo esc_html($item['a']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="policy-cta">
            <p>Didn't find what you were looking for?</p>
            <a href="<?php echo esc_url( home_url('/contact') ); ?>" class="btn btn-primary">Ask Us Directly</a>
        </div>

    </div>
</div>

<script>
document.querySelectorAll('.faq-question').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var expanded = this.getAttribute('aria-expanded') === 'true';
        var answerId = this.getAttribute('aria-controls');
        var answer   = document.getElementById(answerId);
        var chevron  = this.querySelector('.faq-chevron');

        // Close all others in the same section
        var section = this.closest('.faq-list');
        section.querySelectorAll('.faq-question').forEach(function(b) {
            if (b !== btn) {
                b.setAttribute('aria-expanded', 'false');
                var a = document.getElementById(b.getAttribute('aria-controls'));
                if (a) a.setAttribute('hidden', '');
                var c = b.querySelector('.faq-chevron');
                if (c) c.style.transform = '';
            }
        });

        // Toggle this one
        if (expanded) {
            this.setAttribute('aria-expanded', 'false');
            answer.setAttribute('hidden', '');
            if (chevron) chevron.style.transform = '';
        } else {
            this.setAttribute('aria-expanded', 'true');
            answer.removeAttribute('hidden');
            if (chevron) chevron.style.transform = 'rotate(180deg)';
        }
    });
});
</script>

<?php get_footer(); ?>