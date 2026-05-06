<?php
/* Template Name: Products Showcase */
get_header(); ?>

<main class="container">
    <h1>Our Products</h1>
    <p>Discover unique, high-quality products made right here in Lesotho.</p>

    <div class="product-grid">
        <!-- In a real WooCommerce site, this would be a loop of products -->
        <div class="product-card">
            <h3>Pure Lesotho Honey</h3>
            <p>Naturally harvested from the mountains.</p>
            <span class="price">M50.00</span>
            <button>Add to Cart</button>
        </div>
        <div class="product-card">
            <h3>Organic Peanut Butter</h3>
            <p>No additives, just pure roasted peanuts.</p>
            <span class="price">M35.00</span>
            <button>Add to Cart</button>
        </div>
        <div class="product-card">
            <h3>Rosehip Glycerin</h3>
            <p>Skincare from natural Lesotho rosehips.</p>
            <span class="price">M65.00</span>
            <button>Add to Cart</button>
        </div>
        <div class="product-card">
            <h3>Handmade Stationery</h3>
            <p>Unique designs from local artisans.</p>
            <span class="price">M20.00</span>
            <button>Add to Cart</button>
        </div>
    </div>

    <?php if ( is_user_logged_in() ) : ?>
        <section class="recommendations">
            <h2>Recommended for You</h2>
            <div class="product-grid">
                <?php 
                $recommendations = milco_get_recommendations( get_current_user_id() );
                if ( $recommendations ) {
                    foreach ( $recommendations as $product ) {
                        echo '<div class="product-card"><h3>' . get_the_title($product) . '</h3><button>View Product</button></div>';
                    }
                } else {
                    echo '<p>Start shopping to see personalized recommendations!</p>';
                }
                ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<style>
.price {
    display: block;
    font-size: 1.5rem;
    color: #2e7d32;
    margin: 10px 0;
}
button {
    background: #2e7d32;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
}
.recommendations {
    margin-top: 50px;
    padding-top: 20px;
    border-top: 2px solid #ddd;
}
</style>

<?php get_footer(); ?>
