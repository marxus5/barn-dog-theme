<?php
/**
 * My Account Page
 * Overrides: woocommerce/myaccount/my-account.php
 *
 * Note: woocommerce_account_content fires WC's own navigation + content.
 * We do NOT call barn_dog_page_hero() here because WC already outputs a
 * header block via its default hooks, which caused a double-hero.
 * Instead we just pad the top and let WC render everything inside our layout.
 */
defined( 'ABSPATH' ) || exit;

$current_user = wp_get_current_user();
get_header();
?>

<div class="account-wrap">
    <div class="container">

        <!-- Page title — simple, no full hero block -->
        <div class="account-page-header">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
                <span aria-hidden="true">›</span>
                <span><?php echo is_user_logged_in() ? 'My Account' : 'Sign In'; ?></span>
            </nav>
            <h1><?php echo is_user_logged_in() ? 'My Account' : 'Sign In'; ?></h1>
            <?php if ( is_user_logged_in() ) : ?>
                <p>Welcome back, <strong><?php echo esc_html( $current_user->display_name ); ?></strong></p>
            <?php endif; ?>
        </div>

        <div class="account-layout">

            <?php if ( is_user_logged_in() ) : ?>
                <nav class="account-nav" aria-label="Account navigation">
                    <ul>
                        <?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
                            <li>
                                <a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>"
                                   <?php echo wc_is_current_account_menu_item( $endpoint ) ? 'class="active" aria-current="page"' : ''; ?>>
                                    <?php echo esc_html( $label ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            <?php endif; ?>

            <div class="account-content">
                <?php wc_print_notices(); ?>
                <?php do_action( 'woocommerce_account_content' ); ?>
            </div>

        </div>
    </div>
</div>

<?php get_footer(); ?>