<?php
/**
 * Milco Theme functions and definitions
 */

function milco_setup() {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'milco_setup' );

function milco_scripts() {
    wp_enqueue_style( 'milco-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'milco_scripts' );

/**
 * 1. Cart Processing - Allow reduction and increase
 * WooCommerce handles this by default in the cart page, 
 * but we can ensure the quantity inputs are enabled.
 */
add_filter( 'woocommerce_cart_item_quantity', 'milco_cart_item_quantity', 10, 3 );
function milco_cart_item_quantity( $product_quantity, $cart_item_key, $cart_item ) {
    return $product_quantity; // Standard quantity input allows increase/decrease
}

/**
 * 2. Payment Processing - Stock reduction
 * WooCommerce handles stock reduction automatically on order completion,
 * but we can hook into the payment complete action to be explicit.
 */
add_action( 'woocommerce_payment_complete', 'milco_reduce_stock_on_payment' );
function milco_reduce_stock_on_payment( $order_id ) {
    $order = wc_get_order( $order_id );
    foreach ( $order->get_items() as $item_id => $item ) {
        $product = $item->get_product();
        if ( $product->managing_stock() ) {
            $new_stock = $product->get_stock_quantity() - $item->get_quantity();
            wc_update_product_stock( $product, $new_stock );
        }
    }
}

/**
 * 3. Notifications - Push email and system dashboard notifications
 */
add_action( 'transition_post_status', 'milco_new_product_notification', 10, 3 );
function milco_new_product_notification( $new_status, $old_status, $post ) {
    if ( $new_status == 'publish' && $old_status != 'publish' && $post->post_type == 'product' ) {
        // Send email to customers (simplified)
        $users = get_users( array( 'role' => 'customer' ) );
        foreach ( $users as $user ) {
            // In a real scenario, we'd check buying behavior here
            wp_mail( $user->user_email, 'New Product at MILCO!', 'Check out our new product: ' . $post->post_title );
        }
        
        // Dashboard notification (using admin notices for demo)
        set_transient( 'milco_new_product_alert', 'New product published: ' . $post->post_title, 3600 );
    }
}

/**
 * 4. Recommendations based on buying behavior
 * Simple implementation: Recommend products from the same category as last purchase.
 */
function milco_get_recommendations( $user_id ) {
    $last_order = wc_get_customer_last_order( $user_id );
    if ( ! $last_order ) return array();

    $categories = array();
    foreach ( $last_order->get_items() as $item ) {
        $product_id = $item->get_product_id();
        $terms = get_the_terms( $product_id, 'product_cat' );
        if ( $terms ) {
            foreach ( $terms as $term ) {
                $categories[] = $term->term_id;
            }
        }
    }

    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 4,
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $categories,
            ),
        ),
    );
    return get_posts( $args );
}

/**
 * 5. SEO Optimization
 */
function milco_seo_meta_tags() {
    if ( is_single() || is_page() ) {
        echo '<meta name="description" content="' . get_the_excerpt() . '">';
    } else {
        echo '<meta name="description" content="MILCO - Made In Lesotho Cooperative. The best local products from Lesotho.">';
    }
    echo '<meta name="keywords" content="Lesotho, Local Products, Honey, Peanut Butter, Crafts">';
}
add_action( 'wp_head', 'milco_seo_meta_tags' );
