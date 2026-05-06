<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php wp_title(); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header>
    <h1>MILCO Lesotho</h1>
    <p>Only Made-in-Lesotho Products and Services</p>
</header>

<nav>
    <ul>
        <li><a href="<?php echo home_url(); ?>">Home</a></li>
        <li><a href="<?php echo get_permalink( get_page_by_path( 'products' ) ); ?>">Products</a></li>
        <li><a href="<?php echo get_permalink( get_page_by_path( 'stakeholders' ) ); ?>">Stakeholders</a></li>
        <li><a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>">Contact Us</a></li>
        <li><a href="<?php echo wc_get_cart_url(); ?>">Cart</a></li>
    </ul>
</nav>

<?php if ( is_front_page() ) : ?>
<div class="banner">
    <div class="banner-content">
        <h2>New Arrival: Fresh Lesotho Honey!</h2>
        <p>Support local artisans and get the best quality products.</p>
        <a href="<?php echo home_url('/new-products'); ?>">View New Products & Subscriptions</a>
    </div>
</div>
<?php endif; ?>
