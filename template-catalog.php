<?php
/*
Template Name: Каталог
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
         <a href="<?php echo home_url('/catalog/'); ?>" class="location-current">Каталог</a>
      </div>
      <h2 class="main-title">Каталог</h2>
      <div class="main-blocks">
         <a href="<?php echo home_url('/catalog/'); ?>" class="main-block">
            <div class="block-title">Витамины</div>
            <div class="block-img">
               <img style="z-index: 1; bottom: 10px; right: 45px;"
                  src="<?php echo get_template_directory_uri() ?>/img/catalog-block-1-1.png" alt="decor">
               <img src="<?php echo get_template_directory_uri() ?>/img/catalog-block-1-2.png" alt="decor">
            </div>
         </a>
         <a href="<?php echo home_url('/catalog/'); ?>" class="main-block">
            <div class="block-title">БАДы</div>
            <div class="block-img">
               <img style="z-index: 1; right: 70px;"
                  src="<?php echo get_template_directory_uri() ?>/img/catalog-block-2-1.png" alt="decor">
               <img src="<?php echo get_template_directory_uri() ?>/img/catalog-block-2-2.png" alt="decor">
            </div>
         </a>
         <a href="<?php echo home_url('/catalog/'); ?>" class="main-block">
            <div class="block-title">Спортивное питание</div>
            <div class="block-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/catalog-block-3-1.png" alt="decor">
            </div>
         </a>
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
      <div class="main-content">
         <div class="main-content__left">
            <div class="filters">
               <div class="filter-group">
                  <button class="filter-toggle">Витамины <img
                        src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content">
                     <div class="filter-content__text">Витамины для детей</div>
                     <div class="filter-content__text">Мультивитамины</div>
                     <div class="filter-content__text">Для женщин</div>
                     <div class="filter-content__text">Для мужчин</div>
                     <div class="filter-content__text">Омега-3</div>
                     <div class="filter-content__text">Витамин С</div>
                     <div class="filter-content__text">Цинк</div>
                  </div>
               </div>
               <div class="filter-group">
                  <button class="filter-toggle">БАДы <img
                        src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content">
                     <div class="filter-content__text">Хлорофилл</div>
                     <div class="filter-content__text">Спирулина</div>
                     <div class="filter-content__text">Куркумин</div>
                     <div class="filter-content__text">Хлорофилл</div>
                     <div class="filter-content__text">Спирулина</div>
                     <div class="filter-content__text">Куркумин</div>
                  </div>
               </div>
               <div class="filter-group">
                  <button class="filter-toggle">Спортивное питание<img
                        src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content"> </div>
               </div>
               <div class="filter-group">
                  <button class="filter-toggle">Фильтр по симптомам<img
                        src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content"> </div>
               </div>
               <div class="filter-group">
                  <button class="filter-toggle">Активный компонент<img
                        src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content"> </div>
               </div>
               <div class="filter-group">
                  <button class="filter-toggle">Бренды<img
                        src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content"> </div>
               </div>
               <div class="filter-group">
                  <button class="filter-toggle">рейтинГ товара<img
                        src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content"> </div>
               </div>
               <?php
               global $wpdb;
               $max_price = $wpdb->get_var("SELECT MAX(meta_value+0) FROM {$wpdb->postmeta} WHERE meta_key = '_price'");
               if ( ! $max_price ) $max_price = 1000;
               ?>
               <div class="filter-group">
                  <div class="filter-title">Фильтр по цене</div>
                  <input type="range" id="priceRange" min="0" max="<?php echo esc_attr( $max_price ); ?>"
                     value="<?php echo esc_attr( $max_price ); ?>" />
                  <div class="price-values">
                     <span>от 0</span>
                     <span>до <span id="priceValue"><?php echo esc_html( $max_price ); ?></span></span>
                  </div>
               </div>
               <button class="filters__button button-anim">
                  <span class="button-text">Применить</span>
                  <span class="button-decor">
                     <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                           fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                     </svg>
                  </span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="decor">
                  </span>
               </button>
               <button class="reset-btn">Сбросить все фильтры</button>
            </div>
            <div class="left-swiper">
               <div class="left-swiper__title">БЕСТСЕЛЛЕРЫ</div>
               <div class="swiper swiper-best">
                  <div class="swiper-wrapper swiper-wrapper-best">
                  <?php
                  if ( class_exists('WooCommerce') && function_exists('wc_get_template_part') ) :

                     $args = [
                        'post_type'      => 'product',
                        'posts_per_page' => 8,
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                     ];

                     $loop = new WP_Query($args);

                     if ($loop->have_posts()) :
                        while ($loop->have_posts()) : $loop->the_post();
                              wc_get_template_part('content', 'product-slider-best');
                        endwhile;
                        wp_reset_postdata();
                     else :
                        echo '<p>Товары не найдены.</p>';
                     endif;

                  endif;
                  ?>
                  </div>
                  <div class="swiper-button-prev swiper-button-prev-best swiper-button">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </div>
                  <div class="swiper-button-next swiper-button-next-best swiper-button">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </div>
                  <div class="swiper-scrollbar swiper-scrollbar-best"></div>
               </div>
            </div>
         </div>
         <div class="main-content__right">
            <div class="right-top">
            <?php 
            $count_posts = wp_count_posts('product'); 
            $published = isset($count_posts->publish) ? $count_posts->publish : 0;
            ?>
            <div class="right-top__result">Найдено <?php echo $published; ?> товаров</div>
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
                  if ( class_exists('WooCommerce') && function_exists('wc_get_template_part') ) :
                  $args = array(
                     'post_type'      => 'product',
                     'posts_per_page' => -1,
                     'orderby'        => 'date',
                     'order'          => 'DESC',
                  );

                  $loop = new WP_Query( $args );

                  if ( $loop->have_posts() ) {
                     while ( $loop->have_posts() ) {
                        $loop->the_post();
                        wc_get_template_part( 'content', 'product-grid' );
                     }
                  }
                  wp_reset_postdata();
                  else :
                     echo '<p>Товары не найдены.</p>';
                  endif;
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
      <section class="main-block-4 main-block">
         <div class="container">
            <div class="main-block-4-inner">
               <div class="main-block-4__top main-block__top">
                  <h2 class="main-block-4__title">акции и скидки</h2>
                  <a href="<?php echo home_url('/sales/'); ?>" class="main-block-4__top-button button-wathc-all">
                     <div class="button-text">Смотреть все</div>
                     <div class="button-arrow">
                        <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                     </div>
                  </a>
               </div>
               <div class="main-block-4__main swiper swiper-4">
                  <div class="swiper-wrapper swiper-wrapper-4">
                     <div class="main-block-4__main-item swiper-slide swiper-slide-4">
                        <div class="main-block-4__item-promo">
                           <div class="main-block-4__promo-text">Акция №1</div>
                           <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать
                              больше</a>
                        </div>
                        <img src="<?php echo get_template_directory_uri() ?>/img/block-4-1.png" alt="акция">
                     </div>
                     <div class="main-block-4__main-item swiper-slide swiper-slide-4">
                        <div class="main-block-4__item-promo">
                           <div class="main-block-4__promo-text">Акция №2</div>
                           <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать
                              больше</a>
                        </div>
                        <img src="<?php echo get_template_directory_uri() ?>/img/block-4-2.png" alt="акция">
                     </div>
                     <div class="main-block-4__main-item swiper-slide swiper-slide-4">
                        <div class="main-block-4__item-promo">
                           <div class="main-block-4__promo-text">ЛЕТО НА СПОРТЕ <span>Скидки на весь ассортимент
                                 протеина до 15 июля</span></div>
                           <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать
                              больше</a>
                        </div>
                        <img src="<?php echo get_template_directory_uri() ?>/img/block-4-3.png" alt="акция">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <section class="main-block-9 main-block">
         <div class="container">
            <div class="main-block-9__inner">
               <div class="main-block-9__top main-block__top">
                  <h2 class="main-block-9__title">Полезные статьи и новости</h2>
                  <a href="<?php echo home_url('/news/'); ?>" class="main-block-9__top-button button-wathc-all">
                     <div class="button-text">Смотреть все</div>
                     <div class="button-arrow">
                        <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                     </div>
                  </a>
               </div>
               <div class="swiper swiper-8">
                  <div class="main-block-9__grid swiper-wrapper swiper-wrapper-8">
                     <div class="main-block-9__item swiper-slide swiper-slide-8">
                        <div class="main-block-9__item-img"><img
                              src="<?php echo get_template_directory_uri() ?>/img/block-9-1.png" alt="совет"></div>
                        <div class="main-block-9__item-inner">
                           <div class="main-block-9__item-text">С чем лучше пить протеин и как правильно его
                              разводить</div>
                           <a href="<?php echo home_url('/news-page/'); ?>" class="main-block-9__item-link">Читать</a>
                        </div>
                     </div>
                     <div class="main-block-9__item swiper-slide swiper-slide-8">
                        <div class="main-block-9__item-img"><img
                              src="<?php echo get_template_directory_uri() ?>/img/block-9-2.png" alt="совет"></div>
                        <div class="main-block-9__item-inner">
                           <div class="main-block-9__item-text">С чем лучше пить протеин и как правильно его
                              разводить</div>
                           <a href="<?php echo home_url('/news-page/'); ?>" class="main-block-9__item-link">Читать</a>
                        </div>
                     </div>
                     <div class="main-block-9__item swiper-slide swiper-slide-8">
                        <div class="main-block-9__item-img"><img
                              src="<?php echo get_template_directory_uri() ?>/img/block-9-3.png" alt="совет"></div>
                        <div class="main-block-9__item-inner">
                           <div class="main-block-9__item-text">С чем лучше пить протеин и как правильно его
                              разводить</div>
                           <a href="<?php echo home_url('/news-page/'); ?>" class="main-block-9__item-link">Читать</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</main>

<?php get_footer(); ?>