<?php
/*
Template Name: Страница акции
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
         <a href="<?php echo home_url('/sales/'); ?>" class="location-text location-current">Акции и скидки</a>
         <div class="location-slesh">/</div>
         <a href="<?php echo home_url('/sales-page/'); ?>" class="location-text location-current">Скидки до 60% на товары категории Витамины</a>
      </div>
      <div class="main-sale">
         <div class="main-sale__text">Скидка 20% на весь ассортимент</div>
         <img src="<?php echo get_template_directory_uri() ?>/img/sales-page-sale.png" alt="акция">
      </div>
      <h2 class="main-title">Условия акции</h2>
      <div class="main-title__description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam lectus
         risus, finibus ornare vestibulum et, feugiat quis dui. Vivamus sit amet dolor et magna facilisis rhoncus.
         Curabitur maximus est sed porta scelerisque. Sed suscipit, arcu volutpat feugiat posuere, eros nisi tristique
         nibh, mollis vehicula lectus tortor eu purus. Donec ut tortor blandit, sagittis diam eget, suscipit eros.</div>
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
      <div class="main-content">
         <div class="main-content__right">
            <div class="right-top">
               <div class="right-top__result">Найдено <?php echo wp_count_posts('product')->publish; ?> товаров</div>
               <div class="right-top__inner">
                  <div class="right-top__left">
                     <div class="right-top__text">Показывать по:</div>
                     <a href="#" class="right-top__var right-top__var-30 right-top__var--active">12</a>
                     <a href="#" class="right-top__var right-top__var-60">24</a>
                     <a href="#" class="right-top__var right-top__var-120">60</a>
                     <a href="#" class="right-top__var right-top__var-all">Все</a>
                  </div>
                  <div class="right-top__right">
                     <div class="right-top__right-text">Отобразить: карточками</div>
                     <div class="right-top__right-var right-top__right-var--active">
                        <div class="var-img">
                           <svg width="29.000000" height="29.000000" viewBox="0 0 29 29" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <rect rx="2.000000" width="12.000000" height="12.000000" fill="#C9C9C9"
                                 fill-opacity="1.000000" />
                              <rect y="17.000000" rx="2.000000" width="12.000000" height="12.000000" fill="#C9C9C9"
                                 fill-opacity="1.000000" />
                              <rect x="17.000000" rx="2.000000" width="12.000000" height="12.000000" fill="#C9C9C9"
                                 fill-opacity="1.000000" />
                              <rect x="17.000000" y="17.000000" rx="2.000000" width="12.000000" height="12.000000"
                                 fill="#C9C9C9" fill-opacity="1.000000" />
                           </svg>
                        </div>
                     </div>
                     <div class="right-top__right-var">
                        <div class="var-img">
                           <svg width="29.000000" height="26.000000" viewBox="0 0 29 26" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <rect rx="2.000000" width="29.000000" height="4.000000" fill="#C9C9C9"
                                 fill-opacity="1.000000" />
                              <rect y="11.000000" rx="2.000000" width="29.000000" height="4.000000" fill="#C9C9C9"
                                 fill-opacity="1.000000" />
                              <rect y="22.000000" rx="2.000000" width="29.000000" height="4.000000" fill="#C9C9C9"
                                 fill-opacity="1.000000" />
                           </svg>
                        </div>
                     </div>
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
                  'tax_query'      => array(
                        array(
                           'taxonomy' => 'pa_akciya',
                           'field'    => 'slug',
                           'terms'    => 'skidki-60-vitaminy',
                        ),
                  ),
               );

               $loop = new WP_Query( $args );

               if ( $loop->have_posts() ) {
                  while ( $loop->have_posts() ) {
                        $loop->the_post();
                        wc_get_template_part( 'content', 'product-grid' );
                  }
               } else {
                  echo '<p>Товары по акции не найдены.</p>';
               }

               wp_reset_postdata();
               ?>
               </div>
               <button class="right-main__more">
                  <span class="right-main__more-text">открыть больше</span>
                  <span class="right-main__more-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
                  </span>
               </button>
            </div>
         </div>
      </div>
   </div>
</main>

<?php get_footer(); ?>