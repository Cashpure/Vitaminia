<?php
/*
Template Name: Акции и скидки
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
         <a href="<?php echo home_url('/sales/'); ?>" class="location-current">Акции и скидки</a>
      </div>
      <h2 class="main-title">Акции и скидки</h2>
      <div class="main-title__description">В магазине «My-Vitamin» мы регулярно радуем наших клиентов выгодными
         предложениями! Успейте воспользоваться специальными условиями и приобрести качественные витамины, БАДы и
         спортивное питание по лучшим ценам.  </div>
      <div class="main-sales">
         <div class="main-sales__item">
            <div class="main-block-4__item-promo">
               <div class="main-block-4__promo-text">Акция №1</div>
               <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать больше</a>
            </div>
            <img src="<?php echo get_template_directory_uri() ?>/img/block-4-1.png" alt="акция">
         </div>
         <div class="main-sales__item">
            <div class="main-block-4__item-promo">
               <div class="main-block-4__promo-text">Акция №2</div>
               <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать больше</a>
            </div>
            <img src="<?php echo get_template_directory_uri() ?>/img/block-4-2.png" alt="акция">
         </div>
         <div class="main-sales__item">
            <div class="main-block-4__item-promo">
               <div class="main-block-4__promo-text">Акция №3</div>
               <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать больше</a>
            </div>
            <img src="<?php echo get_template_directory_uri() ?>/img/block-4-3.png" alt="акция">
         </div>
         <div class="main-sales__item">
            <div class="main-block-4__item-promo">
               <div class="main-block-4__promo-text">Акция №4</div>
               <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать больше</a>
            </div>
            <img src="<?php echo get_template_directory_uri() ?>/img/block-4-3.png" alt="акция">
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
      <div class="main-content">
         <div class="main-content__left">
            <div class="filters">
               <div class="filter-group">
                  <button class="filter-toggle">Витамины <img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg" alt="svg"></button>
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
                  <button class="filter-toggle">БАДы <img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg" alt="svg"></button>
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
                  <button class="filter-toggle">Спортивное питание<img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content"> </div>
               </div>
               <div class="filter-group">
                  <button class="filter-toggle">Фильтр по симптомам<img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content"> </div>
               </div>
               <div class="filter-group">
                  <button class="filter-toggle">Активный компонент<img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content"> </div>
               </div>
               <div class="filter-group">
                  <button class="filter-toggle">Бренды<img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg" alt="svg"></button>
                  <div class="filter-content"> </div>
               </div>
               <div class="filter-group">
                  <button class="filter-toggle">рейтинГ товара<img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg"
                        alt="svg"></button>
                  <div class="filter-content"> </div>
               </div>
               <div class="filter-group">
                  <div class="filter-title">Фильтр по цене</div>
                  <input type="range" id="priceRange" min="0" max="7899" value="7899" />
                  <div class="price-values">
                     <span>от 0</span>
                     <span>до <span id="priceValue">7899</span></span>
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
                     $args = array(
                        'post_type'      => 'product',
                        'posts_per_page' => 8, // сколько товаров в слайдере
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                     );

                     $loop = new WP_Query( $args );

                     if ( $loop->have_posts() ) {
                        while ( $loop->have_posts() ) {
                           $loop->the_post();
                           wc_get_template_part( 'content', 'product-slider-best' );
                        }
                     }
                     wp_reset_postdata();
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
                  <div class="grid-item__wrapper">
                     <div class="swiper-slide-best grid-item">
                        <div class="slide-best-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                        </div>
                        <div class="slide-best-heart">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                                 stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                                 stroke-linejoin="round" />
                           </svg>
                        </div>
                        <div class="grid-item__inner">
                           <div class="slide-best-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость,
                              30
                              мл
                           </div>
                           <div class="slide-best-text">Краткое описание товара BioExpert, «Экстракт ацеролы
                              DreamWell», жидкость, 30 мл</div>
                           <div class="slide-best-rate">
                              <div class="rate-avg">4,9</div>
                              <div class="rate-star">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                              </div>
                              <div class="rate-comments">5 отзывов</div>
                           </div>
                           <div class="slide-best-price">
                              <div class="current-price">990 руб.</div>
                              <div class="sale-price">1190 руб.</div>
                           </div>
                           <button class="slide-best-button button-anim">
                              <span class="button-text">в корзину</span>
                              <span class="button-decor">
                                 <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                       fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                              <span class="button-arrow">
                                 <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path
                                       d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                       fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                           </button>
                        </div>
                     </div>
                  </div>
                  <div class="grid-item__wrapper">
                     <div class="swiper-slide-best grid-item">
                        <div class="slide-best-heart">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                                 stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                                 stroke-linejoin="round" />
                           </svg>
                        </div>
                        <div class="slide-best-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                        </div>
                        <div class="grid-item__inner">
                           <div class="slide-best-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость,
                              30
                              мл
                           </div>
                           <div class="slide-best-rate">
                              <div class="rate-avg">4,9</div>
                              <div class="rate-star">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                              </div>
                              <div class="rate-comments">5 отзывов</div>
                           </div>
                           <div class="slide-best-price">
                              <div class="current-price">990 руб.</div>
                              <div class="sale-price">1190 руб.</div>
                           </div>
                           <button class="slide-best-button button-anim">
                              <span class="button-text">в корзину</span>
                              <span class="button-decor">
                                 <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                       fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                              <span class="button-arrow">
                                 <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path
                                       d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                       fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                           </button>
                        </div>
                     </div>
                  </div>
                  <div class="grid-item__wrapper">
                     <div class="swiper-slide-best grid-item">
                        <div class="slide-best-heart">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                                 stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                                 stroke-linejoin="round" />
                           </svg>
                        </div>
                        <div class="slide-best-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                        </div>
                        <div class="grid-item__inner">
                           <div class="slide-best-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость,
                              30
                              мл
                           </div>
                           <div class="slide-best-rate">
                              <div class="rate-avg">4,9</div>
                              <div class="rate-star">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                              </div>
                              <div class="rate-comments">5 отзывов</div>
                           </div>
                           <div class="slide-best-price">
                              <div class="current-price">990 руб.</div>
                              <div class="sale-price">1190 руб.</div>
                           </div>
                           <button class="slide-best-button button-anim">
                              <span class="button-text">в корзину</span>
                              <span class="button-decor">
                                 <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                       fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                              <span class="button-arrow">
                                 <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path
                                       d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                       fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                           </button>
                        </div>
                     </div>
                  </div>
                  <div class="grid-item__wrapper">
                     <div class="swiper-slide-best grid-item">
                        <div class="slide-best-heart">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                                 stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                                 stroke-linejoin="round" />
                           </svg>
                        </div>
                        <div class="slide-best-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                        </div>
                        <div class="grid-item__inner">
                           <div class="slide-best-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость,
                              30
                              мл
                           </div>
                           <div class="slide-best-rate">
                              <div class="rate-avg">4,9</div>
                              <div class="rate-star">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                              </div>
                              <div class="rate-comments">5 отзывов</div>
                           </div>
                           <div class="slide-best-price">
                              <div class="current-price">990 руб.</div>
                              <div class="sale-price">1190 руб.</div>
                           </div>
                           <button class="slide-best-button button-anim">
                              <span class="button-text">в корзину</span>
                              <span class="button-decor">
                                 <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                       fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                              <span class="button-arrow">
                                 <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path
                                       d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                       fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                           </button>
                        </div>
                     </div>
                  </div>
                  <div class="grid-item__wrapper">
                     <div class="swiper-slide-best grid-item">
                        <div class="slide-best-heart">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                                 stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                                 stroke-linejoin="round" />
                           </svg>
                        </div>
                        <div class="slide-best-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                        </div>
                        <div class="grid-item__inner">
                           <div class="slide-best-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость,
                              30
                              мл
                           </div>
                           <div class="slide-best-rate">
                              <div class="rate-avg">4,9</div>
                              <div class="rate-star">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                              </div>
                              <div class="rate-comments">5 отзывов</div>
                           </div>
                           <div class="slide-best-price">
                              <div class="current-price">990 руб.</div>
                              <div class="sale-price">1190 руб.</div>
                           </div>
                           <button class="slide-best-button button-anim">
                              <span class="button-text">в корзину</span>
                              <span class="button-decor">
                                 <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                       fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                              <span class="button-arrow">
                                 <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path
                                       d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                       fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                           </button>
                        </div>
                     </div>
                  </div>
                  <div class="grid-item__wrapper">
                     <div class="swiper-slide-best grid-item">
                        <div class="slide-best-heart">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                                 stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                                 stroke-linejoin="round" />
                           </svg>
                        </div>
                        <div class="slide-best-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                        </div>
                        <div class="grid-item__inner">
                           <div class="slide-best-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость,
                              30
                              мл
                           </div>
                           <div class="slide-best-rate">
                              <div class="rate-avg">4,9</div>
                              <div class="rate-star">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                              </div>
                              <div class="rate-comments">5 отзывов</div>
                           </div>
                           <div class="slide-best-price">
                              <div class="current-price">990 руб.</div>
                              <div class="sale-price">1190 руб.</div>
                           </div>
                           <button class="slide-best-button button-anim">
                              <span class="button-text">в корзину</span>
                              <span class="button-decor">
                                 <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                       fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                              <span class="button-arrow">
                                 <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path
                                       d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                       fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                           </button>
                        </div>
                     </div>
                  </div>
                  <div class="grid-item__wrapper">
                     <div class="swiper-slide-best grid-item">
                        <div class="slide-best-heart">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                                 stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                                 stroke-linejoin="round" />
                           </svg>
                        </div>
                        <div class="slide-best-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                        </div>
                        <div class="grid-item__inner">
                           <div class="slide-best-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость,
                              30
                              мл
                           </div>
                           <div class="slide-best-rate">
                              <div class="rate-avg">4,9</div>
                              <div class="rate-star">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                              </div>
                              <div class="rate-comments">5 отзывов</div>
                           </div>
                           <div class="slide-best-price">
                              <div class="current-price">990 руб.</div>
                              <div class="sale-price">1190 руб.</div>
                           </div>
                           <button class="slide-best-button button-anim">
                              <span class="button-text">в корзину</span>
                              <span class="button-decor">
                                 <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                       fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                              <span class="button-arrow">
                                 <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path
                                       d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                       fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                           </button>
                        </div>
                     </div>
                  </div>
                  <div class="grid-item__wrapper">
                     <div class="swiper-slide-best grid-item">
                        <div class="slide-best-heart">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                                 stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                                 stroke-linejoin="round" />
                           </svg>
                        </div>
                        <div class="slide-best-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                        </div>
                        <div class="grid-item__inner">
                           <div class="slide-best-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость,
                              30
                              мл
                           </div>
                           <div class="slide-best-rate">
                              <div class="rate-avg">4,9</div>
                              <div class="rate-star">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                              </div>
                              <div class="rate-comments">5 отзывов</div>
                           </div>
                           <div class="slide-best-price">
                              <div class="current-price">990 руб.</div>
                              <div class="sale-price">1190 руб.</div>
                           </div>
                           <button class="slide-best-button button-anim">
                              <span class="button-text">в корзину</span>
                              <span class="button-decor">
                                 <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                       fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                              <span class="button-arrow">
                                 <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path
                                       d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                       fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                           </button>
                        </div>
                     </div>
                  </div>
                  <div class="grid-item__wrapper">
                     <div class="swiper-slide-best grid-item">
                        <div class="slide-best-heart">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                                 stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                                 stroke-linejoin="round" />
                           </svg>
                        </div>
                        <div class="slide-best-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                        </div>
                        <div class="grid-item__inner">
                           <div class="slide-best-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость,
                              30
                              мл
                           </div>
                           <div class="slide-best-rate">
                              <div class="rate-avg">4,9</div>
                              <div class="rate-star">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                              </div>
                              <div class="rate-comments">5 отзывов</div>
                           </div>
                           <div class="slide-best-price">
                              <div class="current-price">990 руб.</div>
                              <div class="sale-price">1190 руб.</div>
                           </div>
                           <button class="slide-best-button button-anim">
                              <span class="button-text">в корзину</span>
                              <span class="button-decor">
                                 <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                       fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                              <span class="button-arrow">
                                 <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path
                                       d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                       fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                                 </svg>
                              </span>
                           </button>
                        </div>
                     </div>
                  </div>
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
      <div class="main-special">
         <div class="main-special__title">Специальные предложения ВИТАМИНИИ</div>
         <div class="main-special__item">
            <div class="main-special__item-text">Добро пожаловать, уважаемый посетитель!
               Мы рады вас видеть в нашем магазине и поэтому хотим ознакомить вас с некоторыми преимуществами ,
               которые получают постоянные клиенты.
               В магазине Витаминия периодически проводятся различные акции:</div>
         </div>
         <div class="main-special__item">
            <div class="main-special__item-title">Товары с желтым ценником</div>
            <div class="main-special__item-text">Предлагаются товары со скидкой. Следите за блоком «Товары с
               жёлтым ценником». Тут видны продукты, на которые в данный момент времени снижена цена. Это может
               быть потому, что официальный дистрибьютор устраивает акцию по привлечению клиентов путём
               предложения наилучшей цены на рынке. Или мы сделали огромную закупку у импортёра или
               завода-производителя и можем выбросить на распродажу продукцию с минимальной маржей, чтоб
               порадовать своих покупателей.</div>
         </div>
         <div class="main-special__item">
            <div class="main-special__item-title">Чем больше, тем дешевле</div>
            <div class="main-special__item-text">Выгодные предложения при покупке определенного количества тех или
               иных продуктов. Например: При покупке двух баночек витаминов – третью Вы получаете в подарок.
               Следите за рекламными баннерами.</div>
         </div>
         <div class="main-special__item">
            <div class="main-special__item-title">Программа лояльности</div>
            <div class="main-special__item-text">Существует система накопительных скидок как для юридических лиц
               оптовиков , так и для постоянных посетителей магазина. Это может быть разовая покупка или несколько
               совершённых покупок. В вашем аккаунте магазина, менеджер видит все исполненные заказы и напоминает
               вам , что все следующие покупки для вас будут на несколько процентов дешевле. Согласитесь, всегда
               приятно состоять в клубе избранных.</div>
         </div>
         <div class="main-special__item">
            <div class="main-special__item-title small-title">Накопительные скидки для всех покупателей магазина:
            </div>
            <div class="main-special__item-inner">
               <div class="item-inner">
                  <div class="item-number">1%</div>
                  <div class="item-description">При покупке от 12 000 до 23 000</div>
               </div>
               <div class="item-inner">
                  <div class="item-number">2%</div>
                  <div class="item-description">При покупке от 23 001 до 34 000</div>
               </div>
               <div class="item-inner">
                  <div class="item-number">3%</div>
                  <div class="item-description">При покупке от 34 001 до 45 000</div>
               </div>
               <div class="item-inner">
                  <div class="item-number">4%</div>
                  <div class="item-description">При покупке от 45 001 до 56 000</div>
               </div>
               <div class="item-inner">
                  <div class="item-number">5%</div>
                  <div class="item-description">При покупке от 56 001 до 67 000</div>
               </div>
               <div class="item-inner">
                  <div class="item-number">6%</div>
                  <div class="item-description">При покупке от 67 001 до 78 000</div>
               </div>
            </div>
         </div>
         <div class="main-special__item">
            <div class="main-special__item-title small-title">Покупайте больше, а платите меньше.
            </div>
            <div class="main-special__item-text">Конечно же существует и индивидуальный подход. Вы даже можете
               предложить свою цену за тот или иной товар. Мы обязательно рассмотрим ваш вопрос и постараемся сделать
               наилучшее предложение. Не стесняйтесь – спрашивайте.</div>
         </div>
         <div class="main-special__item">
            <div class="main-special__item-title">Спецпредложение для оптовых и региональных покупателей
            </div>
            <div class="main-special__item-text">Мы можем предложить оптовые цены для всех желающих стать нашим
               представителем в своем регионе. Вам гарантировано будет сделано наилучшее ценовое предложение. Вам только
               нужно обратиться наш отдел продаж и менеджер проконсультирует обо всех действующих акциях по вашему
               направлению.</div>
         </div>
         <div class="main-special__item">
            <div class="main-special__item-title">Бонус при крупных заказах
            </div>
            <div class="main-special__item-text">При заказе товара на сумму свыше 10000 рублей, доставка по Москве
               бесплатная.</div>
         </div>
      </div>
      <div class="main-bot">
         <div class="main-bot__text">Мы поставляем витамины по всей России, и нам важно, чтоб все покупатели магазина
            оставались довольными. Оставляйте свои комментарии и пожелания в разделе ниже, и мы обязательно отреагируем
            на ваши вопросы и пожелания.</div>
      </div>
   </div>
</main>

<?php get_footer(); ?>
