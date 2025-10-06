<?php
/*
Template Name: Избранное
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
         <a href="<?php echo home_url('/'); ?>" class="location-main">Главная</a>
         <div class="location-slesh">/</div>
         <a href="<?php echo home_url('/catalog/'); ?>" class="location-current">Избранное</a>
      </div>
      <h2 class="main-title">Избранное</h2>
      <div class="main-content__right">
               <div class="right-top">
                  <div class="right-top__inner">

                  </div>
               </div>
               <div class="right-main">
                  <?php
                  if (is_user_logged_in()) {
                     $favorites = get_user_meta(get_current_user_id(), '_favorite_products', true);

                     if (!empty($favorites)) {
                        echo '<div class="right-main__grid">';
                        $query = new WP_Query([
                              'post_type' => 'product',
                              'post__in' => $favorites
                        ]);
                        while ($query->have_posts()) : $query->the_post();
                              wc_get_template_part('content', 'product-grid');
                        endwhile;
                        wp_reset_postdata();
                        echo '</div>';
                     } else {
                        echo '<p>Избранных товаров пока нет.</p>';
                     }
                  } else {
                     echo '<p>Необходимо авторизоваться, чтобы добавлять товары в избранное.</p>';
                  }
                  ?>
               </div>
            </div>
   </div>

</main>


<?php get_footer(); ?>
