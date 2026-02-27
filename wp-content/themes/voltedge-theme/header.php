<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header>
    <?php wp_nav_menu( array(
    'theme_location' => 'header-menu',
    'container' => 'nav',
) );
?>
    <nav>
        <ul>
            <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
            <li><a href="<?php echo site_url('/about-us'); ?>">About Us</a></li>
            <li><a href="<?php echo site_url('/products'); ?>">Products</a></li>
            <li><a href="<?php echo site_url('/services'); ?>">Services</a></li>
            <li><a href="<?php echo site_url('/blog'); ?>">Blog</a></li>
            <li><a href="<?php echo site_url('/contact'); ?>">Contact</a></li>
            <li><a href="<?php echo site_url('/faq'); ?>">FAQ</a></li>
        </ul>
    </nav>
</header>
<main>