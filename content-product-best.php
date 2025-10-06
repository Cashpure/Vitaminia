<?php
defined('ABSPATH') || exit;

if ( ! isset( $product ) && isset( $product_id ) ) {
    $product = wc_get_product( $product_id );
}

if ( ! $product ) {
    return;
}

$slide_class = isset($slide_class) ? $slide_class : 'swiper-slide-best grid-item';
?>

<div class="grid-item__wrapper">
    <div <?php wc_product_class( $slide_class, $product ); ?>>

        <div class="slide-best-img">
            <a href="<?php the_permalink(); ?>">
                <?php echo wp_get_attachment_image( $product->get_image_id(), 'medium' ); ?>
            </a>
        </div>

        <?php
        $user_id   = get_current_user_id();
        $favorites = $user_id ? get_user_meta($user_id, '_favorite_products', true) : [];

        $is_favorite = is_array($favorites) && in_array($product->get_id(), $favorites);
        ?>
        <div class="slide-2-heart slide-best-heart <?php echo $is_favorite ? 'slide-heart--active' : ''; ?>" data-product-id="<?php echo esc_attr( get_the_ID() ); ?>">
            <svg width="40" height="40" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z" stroke="#00582A" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="grid-item__inner">

            <div class="slide-best-description">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </div>

            <div class="slide-best-text">
                <?php echo wp_trim_words($product->get_short_description(), 20); ?>
            </div>

            <div class="slide-best-rate">
                <?php 
                if ( wc_review_ratings_enabled() ) {
                    $average = $product->get_average_rating();
                    $count   = $product->get_review_count();
                    if ( $count > 0 ) {
                        echo '<div class="rate-avg">' . number_format($average, 1) . '</div>';
                        echo '<div class="rate-star">
                                <img src="' . get_template_directory_uri() . '/img/star-rate.svg" alt="star-rate">
                            </div>';
                        echo '<div class="rate-comments">' . $count . ' отзыв' . ($count > 1 ? 'ов' : '') . '</div>';
                    }
                }
                ?>
            </div>

            <div class="slide-best-price">
                <?php 
                if ( $product->is_on_sale() ) {
                    $regular_price = wc_price( $product->get_regular_price() );
                    $sale_price    = wc_price( $product->get_sale_price() );
                    echo '<div class="current-price">' . $sale_price . '</div>';
                    echo '<div class="sale-price">' . $regular_price . '</div>';
                } else {
                    $price = wc_price( $product->get_price() );
                    echo '<div class="current-price">' . $price . '</div>';
                }
                ?>
            </div>

            <button class="slide-best-button button-anim add_to_cart_button ajax_add_to_cart"
                data-product_id="<?php echo esc_attr( $product->get_id() ); ?>">
                <span class="button-text">в корзину</span>
                <span class="button-decor">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z" fill="#F0EEEE"/>
                    </svg>
                </span>
                <span class="button-arrow">
                    <svg width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1Z" fill="#00582A"/>
                    </svg>
                </span>
            </button>
        </div>
    </div>
</div>