<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="author" content="Saurabh Mishra">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Background candle chart (aria-hidden) -->
<div id="realisticBackground" aria-hidden="true" class="market-section">
    <div class="candle-track" id="realisticTrack"></div>
</div>

<header class="site-header">
    <div class="container">
        <div class="header-content">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    echo '<span>📈</span> ' . get_bloginfo('name');
                }
                ?>
            </a>
            
            <nav class="main-nav" id="mainNav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'nav-menu',
                    'fallback_cb' => 'tradingsadvisor_default_menu',
                ));
                ?>
            </nav>
            
            <div class="contact-header">
                <span class="phone-icon">📞</span>
                <a href="tel:9167397030" title="Call Support" class="contact-phone">+91 9167397030</a>
                <span class="support-badge">24/7 Support</span>
            </div>
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<?php
// Default menu fallback
function tradingsadvisor_default_menu() {
    echo '<ul>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#market-data')) . '">Live Market</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#features')) . '">Features</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#trading-tools')) . '">Trading Tools</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#contact')) . '">Contact</a></li>';
    echo '</ul>';
}
?>

