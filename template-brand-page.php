<?php
/*
Template Name: Страница бренда
*/
get_header();
?>

<main class="main main-block">
   <div class="container">
      <div class="catalog-search catalog-search__mobile search-block">
         <div class="search-text">
            <input class="search-input catalog-search__input" placeholder="Поиск по каталогу"></input>
         </div>
         <div class="search-decor">
            <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"
               xmlns:xlink="http://www.w3.org/1999/xlink">
               <path id="Rectangle 290" d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                  fill="#f9f9f9" fill-opacity="1.000000" fill-rule="nonzero" />
            </svg>
         </div>
         <a href="#" class="search-img">
            <img src="<?php echo get_template_directory_uri() ?>/img/search-green.svg" alt="svg">
         </a>
         <div class="search-results"></div>
      </div>
   </div>
   <div class="container">
   <div class="location">
         <a href="<?php echo home_url('/'); ?>" class="location-text location-main">Главная</a>
         <div class="location-slesh">/</div>
         <a href="<?php echo home_url('/brands/'); ?>" class="location-text location-current">Бренды</a>
         <div class="location-slesh">/</div>
         <?php
         $brand_slug = isset($_GET['brand']) ? sanitize_text_field($_GET['brand']) : '';
         $brand_obj  = $brand_slug ? get_term_by('slug', $brand_slug, 'product_brand') : false;
         ?>

         <a href="<?php echo home_url('/brand-page/'); ?>" class="location-text location-current">
            <?php 
            if ( $brand_obj ) {
               echo esc_html( $brand_obj->name ); 
            } else {
               echo 'Все бренды';
            }
            ?>
         </a>
      </div>
      <div class="top">
         <div class="top-left">
         <?php
         $brand_slug = isset($_GET['brand']) ? sanitize_text_field($_GET['brand']) : '';

         if ( $brand_slug ) {
            $term = get_term_by( 'slug', $brand_slug, 'product_brand' );

            if ( $term && ! is_wp_error( $term ) ) {
               $thumb_id = get_term_meta( $term->term_id, 'thumbnail_id', true );

               if ( $thumb_id ) {
                     $img_url = wp_get_attachment_image_url( $thumb_id, 'full' );

                     if ( $img_url ) {
                        echo '<div class="top-left__img">';
                        echo '<img src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $term->name ) . '">';
                        echo '</div>';
                     }
               }
            }
         }
         ?>
         </div>
         <div class="top-right">
            <div class="top-right__title">О БРЕНДЕ</div>
            <div class="top-right__text">
            <?php
            $brand_slug = isset($_GET['brand']) ? sanitize_text_field($_GET['brand']) : '';

            if ( $brand_slug ) {
               $term = get_term_by( 'slug', $brand_slug, 'product_brand' );

               if ( $term && ! is_wp_error( $term ) ) {
                  echo wpautop( wp_kses_post( $term->description ) );
               }
            }
            ?>
            </div>
         </div>
      </div>
      <div class="main-top">
         <button class="filter">
            <span class="filter-decor">
               <img src="<?php echo get_template_directory_uri() ?>/img/filter.svg" alt="svg">
            </span>
            <span class="filter-text">Самые популярные</span>
            <span class="filter-arrow">
               <img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg" alt="svg">
            </span>
         </button>
         <button class="category">
            <span class="category-text">Категория</span>
            <span class="category-arrow">
               <img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg" alt="svg">
            </span>
         </button>
      </div>
      <div class="right-top">
         <div class="right-top__result">
            <?php
            $brand_slug = isset($_GET['brand']) ? sanitize_text_field($_GET['brand']) : '';

            if ( $brand_slug ) {
               $term = get_term_by( 'slug', $brand_slug, 'product_brand' );

               if ( $term && ! is_wp_error( $term ) ) {
                     $query = new WP_Query( array(
                        'post_type'      => 'product',
                        'post_status'    => 'publish',
                        'posts_per_page' => 1,
                        'tax_query'      => array(
                           array(
                                 'taxonomy' => 'product_brand',
                                 'field'    => 'slug',
                                 'terms'    => $brand_slug,
                           ),
                        ),
                     ) );

                     echo 'Найдено ' . $query->found_posts . ' товаров';
                     wp_reset_postdata();
               }
            }
            ?>
         </div>
               <div class="right-top__inner">
                  <div class="right-top__left">
                     <div class="right-top__text">Показывать по:</div>
                     <a href="#" class="right-top__var right-top__var-30 right-top__var--active">12</a>
                     <a href="#" class="right-top__var right-top__var-60">24</a>
                     <a href="#" class="right-top__var right-top__var-120">60</a>
                     <a href="#" class="right-top__var right-top__var-all">Все</a>
                  </div>
               </div>
            </div>
      <div class="right-main">
         <div class="right-main__grid">
         <?php
            $args = array(
               'post_type'      => 'product',
               'posts_per_page' => -1,
               'orderby'        => 'date',
               'order'          => 'DESC',
            );

            if ( $brand_slug ) {
               $args['tax_query'] = array(
                  array(
                     'taxonomy' => 'product_brand',
                     'field'    => 'slug',
                     'terms'    => $brand_slug,
                  ),
               );
            }

            $loop = new WP_Query( $args );

            if ( $loop->have_posts() ) {
               while ( $loop->have_posts() ) {
                  $loop->the_post();
                  wc_get_template_part( 'content', 'product-grid' );
               }
            } else {
               echo '<p>Товары бренда не найдены.</p>';
            }

            wp_reset_postdata();
            ?>
         </div>
      </div>
   </div>
</main>

<?php get_footer(); ?>