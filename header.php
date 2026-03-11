<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="site-header" class="at-top" role="banner">
    <div class="nav-inner">

        <!-- Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="<?php bloginfo( 'name' ); ?> - Home">
            <?php
            $logo_id = get_theme_mod( 'custom_logo' ); 
            if ( $logo_id ) :
                echo wp_get_attachment_image( $logo_id, 'full', false, [ 'alt' => get_bloginfo( 'name' ) ] );
            else :
            ?>
                <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect width="44" height="44" rx="4" fill="#8B2020"/>
                    <path d="M8 24L22 12L36 24V38H28V30H16V38H8V24Z" fill="white"/>
                    <path d="M16 12H28V18L22 12L16 18V12Z" fill="#C8922A"/>
                </svg>
            <?php endif; ?>
            <span class="logo-text"><?php bloginfo( 'name' ); ?></span>
        </a>

        <!-- Mobile Toggle -->
        <button class="nav-toggle" id="nav-toggle" aria-controls="primary-nav" aria-expanded="false" aria-label="Toggle navigation">
            <svg width="22" height="16" viewBox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect width="22" height="2" rx="1" fill="currentColor"/>
                <rect y="7" width="22" height="2" rx="1" fill="currentColor"/>
                <rect y="14" width="22" height="2" rx="1" fill="currentColor"/>
            </svg>
        </button>

        <!-- Navigation -->
        <ul class="nav-menu" id="primary-nav" role="list">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php echo is_front_page() ? 'aria-current="page"' : ''; ?>>Home</a></li>

            <?php if ( barn_dog_woo_active() ) : ?>
                <li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" <?php echo is_shop() || is_product() ? 'aria-current="page"' : ''; ?>>Shop</a></li>
            <?php endif; ?>

            <?php
            // Link to mission page if it exists
            $mission_page = get_page_by_path( 'our-mission' );
            if ( $mission_page ) :
            ?>
                <li><a href="<?php echo esc_url( get_permalink( $mission_page ) ); ?>" <?php echo is_page( 'our-mission' ) ? 'aria-current="page"' : ''; ?>>Our Mission</a></li>
            <?php endif; ?>

            <?php if ( ! is_front_page() ) : ?>
                <li><a href="<?php echo esc_url( home_url( '/#gallery' ) ); ?>">Gallery</a></li>
                <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a></li>
            <?php else : ?>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a></li>

            <?php endif; ?>

            <?php if ( barn_dog_woo_active() ) : ?>
                <li>
                    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="nav-cart-link" aria-label="Shopping cart">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 01-8 0"/>
                        </svg>
                        Cart
                        <span class="cart-count"><?php echo barn_dog_cart_count(); ?></span>
                    </a>
                </li>

                <?php if ( is_user_logged_in() ) : ?>
                    <li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">My Account</a></li>
                <?php else : ?>
                    <li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">Sign In</a></li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>

    </div>
</header>

<div id="page" class="site">
<main id="main" class="site-main" role="main">
