<?php
/**
 * Barn Dog Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'BARN_DOG_VERSION', '1.0.1' ); // change this each time
define( 'BARN_DOG_DIR', get_template_directory() );
define( 'BARN_DOG_URI', get_template_directory_uri() );

/* ============================================================
   THEME SETUP
   ============================================================ */
function barn_dog_setup() {
    load_theme_textdomain( 'barn-dog', BARN_DOG_DIR . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    // WooCommerce support
    add_theme_support( 'woocommerce', [
        'thumbnail_image_width' => 600,
        'single_image_width'    => 900,
        'product_grid'          => [
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 3,
            'min_columns'     => 1,
            'max_columns'     => 4,
        ],
    ] );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Navigation menus
    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', 'barn-dog' ),
        'footer'   => __( 'Footer Navigation', 'barn-dog' ),
    ] );

    // Image sizes
    add_image_size( 'barn-dog-hero',    1920, 1080, true );
    add_image_size( 'barn-dog-product', 600,  600,  true );
    add_image_size( 'barn-dog-gallery', 800,  600,  true );
    add_image_size( 'barn-dog-card',    600,  400,  true );
}
add_action( 'after_setup_theme', 'barn_dog_setup' );

/* ============================================================
   ENQUEUE ASSETS
   ============================================================ */
function barn_dog_assets() {
    // Google Fonts
    wp_enqueue_style(
        'barn-dog-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=Source+Sans+3:wght@300;400;600;700&family=Courier+Prime:wght@400;700&display=swap',
        [],
        null
    );

    // Theme stylesheet
    wp_enqueue_style( 'barn-dog-style', get_stylesheet_uri(), [ 'barn-dog-fonts' ], BARN_DOG_VERSION );

    // Theme scripts
    wp_enqueue_script( 'barn-dog-main', BARN_DOG_URI . '/assets/js/main.js', [], BARN_DOG_VERSION, true );

    // WooCommerce cart fragments
    if ( class_exists( 'WooCommerce' ) ) {
        wp_localize_script( 'barn-dog-main', 'barnDogData', [
            'ajax_url'     => admin_url( 'admin-ajax.php' ),
            'cart_count'   => WC()->cart ? WC()->cart->get_cart_contents_count() : 0,
            'shop_url'     => wc_get_page_permalink( 'shop' ),
            'checkout_url' => wc_get_checkout_url(),
        ] );
    }

    // Comment reply script
    if ( is_singular() && comments_open() ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'barn_dog_assets' );

/* ============================================================
   WOOCOMMERCE CONFIGURATION
   ============================================================ */

// Remove default WooCommerce breadcrumb (we handle it)
// add_action( 'init', function() { remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 ); } );

// Remove WooCommerce default styles (we style everything)
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Replace variable product price range with "Starting at: $X" everywhere except the main product summary
// The single-product.php template sets $GLOBALS['bd_in_product_summary'] = true around do_action('woocommerce_single_product_summary')
add_filter( 'woocommerce_variable_price_html', function( $price, $product ) {
    if ( ! empty( $GLOBALS['bd_in_product_summary'] ) ) return $price; // full range in main summary
    $min = $product->get_variation_price( 'min', true );
    if ( ! $min ) return $price;
    return '<span class="bd-starting-at">Starting at: ' . wc_price( $min ) . '</span>';
}, 10, 2 );

// Hide quantity input for single products
add_filter( 'woocommerce_quantity_input_args', function( $args ) {
    $args['input_value'] = 1; // Always default to 1
    return $args;
} );
add_filter( 'woocommerce_quantity_input', function( $html, $product ) {
    if ( is_product() ) return ''; // Remove quantity input on product page
    return $html;
}, 10, 2 );

// Buy Now: redirect straight to checkout when _redirect field is present
add_filter( 'woocommerce_add_to_cart_redirect', function( $url ) {
    if ( ! empty( $_POST['_redirect'] ) ) {
        return wc_get_checkout_url();
    }
    return $url;
} );

// Ensure WC cart fragments JS always loads (needed for add-to-cart notice + count update)
add_filter( 'woocommerce_is_rest_api_request', '__return_false' );

// Remove WC's default breadcrumb + page title on account pages — we render our own header
add_action( 'template_redirect', function() {
    if ( is_account_page() ) {
        remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
        add_filter( 'woocommerce_show_page_title', '__return_false' );
    }
} );

// Product columns
add_filter( 'loop_shop_columns', function() { return 3; } );
add_filter( 'loop_shop_per_page', function() { return 12; } );

// Cart fragments for AJAX cart update
add_filter( 'woocommerce_add_to_cart_fragments', function( $fragments ) {
    ob_start();
    ?>
    <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
    <?php
    $fragments['span.cart-count'] = ob_get_clean();
    return $fragments;
} );

// Custom checkout fields order
add_filter( 'woocommerce_checkout_fields', function( $fields ) {
    $fields['billing']['billing_first_name']['priority'] = 10;
    $fields['billing']['billing_last_name']['priority']  = 20;
    $fields['billing']['billing_email']['priority']      = 30;
    $fields['billing']['billing_phone']['priority']      = 40;
    return $fields;
} );

/* ============================================================
   WIDGETS
   ============================================================ */
function barn_dog_widgets_init() {
    register_sidebar( [
        'name'          => __( 'Shop Sidebar', 'barn-dog' ),
        'id'            => 'shop-sidebar',
        'description'   => __( 'Add widgets here for the shop page sidebar.', 'barn-dog' ),
        'before_widget' => '<div class="sidebar-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ] );

    register_sidebar( [
        'name'          => __( 'Footer Widget Area', 'barn-dog' ),
        'id'            => 'footer-widgets',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'barn_dog_widgets_init' );

/* ============================================================
   HELPER FUNCTIONS
   ============================================================ */

/**
 * Render page hero banner
 */
function barn_dog_page_hero( $title = '', $subtitle = '' ) {
    global $post;
    if ( ! $title ) {
        $title = is_shop() ? woocommerce_page_title( false ) : get_the_title();
    }
    ?>
    <div class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                <span aria-hidden="true">›</span>
                <span><?php echo esc_html( $title ); ?></span>
            </nav>
            <h1><?php echo esc_html( $title ); ?></h1>
            <?php if ( $subtitle ) : ?>
                <p><?php echo esc_html( $subtitle ); ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

add_action('admin_head', 'move_admin_bar_left');
function move_admin_bar_left() {
    echo '<style>
        #wpadminbar .ab-top-secondary { float: left; }
    </style>';
}

/**
 * Cart item count
 */
function barn_dog_cart_count() {
    if ( ! class_exists( 'WooCommerce' ) ) return 0;
    return WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Check if WooCommerce is active
 */
function barn_dog_woo_active() {
    return class_exists( 'WooCommerce' );
}

/* ============================================================
   CUSTOM POST TYPES / META
   ============================================================ */

// Custom product attributes for sizing
add_action( 'woocommerce_product_options_general_product_data', function() {
    echo '<div class="options_group">';
    woocommerce_wp_text_input( [
        'id'          => '_barn_dog_warranty',
        'label'       => __( 'Warranty Info', 'barn-dog' ),
        'placeholder' => __( 'e.g. Lifetime Warranty', 'barn-dog' ),
        'desc_tip'    => true,
        'description' => __( 'Warranty information displayed on the product page.', 'barn-dog' ),
    ] );
    echo '</div>';
} );

add_action( 'woocommerce_process_product_meta', function( $post_id ) {
    if ( isset( $_POST['_barn_dog_warranty'] ) ) {
        update_post_meta( $post_id, '_barn_dog_warranty', sanitize_text_field( $_POST['_barn_dog_warranty'] ) );
    }
} );

/* ============================================================
   BODY CLASSES
   ============================================================ */
add_filter( 'body_class', function( $classes ) {
    if ( is_front_page() ) $classes[] = 'is-front-page';
    if ( barn_dog_woo_active() ) {
        if ( is_woocommerce() ) $classes[] = 'is-woo-page';
        if ( is_shop() )         $classes[] = 'is-shop';
        if ( is_product() )      $classes[] = 'is-product';
        if ( is_cart() )         $classes[] = 'is-cart';
        if ( is_checkout() )     $classes[] = 'is-checkout';
        if ( is_account_page() ) $classes[] = 'is-account';
    }
    return $classes;
} );

/* ============================================================
   CUSTOMIZER — Homepage Gallery Picker
   ============================================================ */
add_action( 'customize_register', function( WP_Customize_Manager $wp_customize ) {

    $wp_customize->add_section( 'barn_dog_gallery', [
        'title'       => __( 'Homepage Gallery', 'barn-dog' ),
        'description' => __( 'Upload up to 5 photos for the homepage gallery. Image 1 displays larger (featured spot). Leave any slot empty to skip it.', 'barn-dog' ),
        'priority'    => 30,
    ] );

    for ( $i = 1; $i <= 5; $i++ ) :
        $key = 'barn_dog_gallery_img_' . $i;
        $label = $i === 1 ? __( 'Image 1 (large/featured)', 'barn-dog' ) : sprintf( __( 'Image %d', 'barn-dog' ), $i );

        $wp_customize->add_setting( $key, [
            'default'           => '',
            'sanitize_callback' => 'absint',
            'transport'         => 'refresh',
        ] );

        $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $key, [
            'label'     => $label,
            'section'   => 'barn_dog_gallery',
            'mime_type' => 'image',
        ] ) );
    endfor;

} );

/* ============================================================
   SECURITY & CLEANUP
   ============================================================ */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
add_filter( 'the_generator', '__return_false' );