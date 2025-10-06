<?php
/*
Template Name: Шаблон главной страницы
*/
get_header();
?>

<main class="main">
   <div class="main-slider__top">
      <div class="swiper swiper-1">
         <div class="swiper-wrapper swiper-wrapper-1">

            <?php if( have_rows('slider-1') ): ?>
            <?php while( have_rows('slider-1') ): the_row(); 
               $image = get_sub_field('slider-1__img');
               $text = get_sub_field('slider-1__text');
               ?>
            <div class="swiper-slide swiper-slide-1"
               style="background: url('<?php echo esc_url($image); ?>') center no-repeat; background-size: cover;">
               <div class="container">
                  <?php if( !empty($text) ): ?>
                  <div class="slide-1-text">
                     <?php echo wp_kses_post($text); ?>
                  </div>
                  <?php endif; ?>
               </div>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>
         </div>
         <div class="swiper-pagination swiper-pagination-1"></div>
      </div>
   </div>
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
   <div class="main-block-1 main-block">
      <div class="container">
         <div class="main-block-1__wrapper">
            <a href="<?php echo home_url('/catalog/'); ?>" class="main-block-1__item">
               <div class="main-block-1__item-img">
                  <img src="<?php the_field('main-block-1__img-1') ?>" alt="img">
               </div>
               <div class="main-block-1__item-bot">
                  <div class="main-block-1__bot-text"><?php the_field('main-block-1__text-1') ?></div>
                  <div class="main-block-1__bot-button">
                     <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
                  </div>
               </div>
            </a>
            <a href="<?php echo home_url('/catalog/'); ?>" class="main-block-1__item">
               <div class="main-block-1__item-img">
                  <img src="<?php the_field('main-block-1__img-2') ?>" alt="img">
               </div>
               <div class="main-block-1__item-bot">
                  <div class="main-block-1__bot-text"><?php the_field('main-block-1__text-2') ?></div>
                  <div class="main-block-1__bot-button">
                     <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
                  </div>
               </div>
            </a>
            <a href="<?php echo home_url('/catalog/'); ?>" class="main-block-1__item">
               <div class="main-block-1__item-img">
                  <img src="<?php the_field('main-block-1__img-3') ?>" alt="img">
               </div>
               <div class="main-block-1__item-bot">
                  <div class="main-block-1__bot-text"><?php the_field('main-block-1__text-3') ?></div>
                  <div class="main-block-1__bot-button">
                     <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
                  </div>
               </div>
            </a>
         </div>
      </div>
   </div>
   <section class="main-block-2 main-block">
      <div class="container">
         <div class="main-block-2__inner">
            <div class="main-block-2__top main-block__top">
               <h2 class="main-block-2__top-title">Популярные товары</h2>
               <a href="<?php echo home_url('/best/'); ?>" class="main-block-2__top-button button-wathc-all">
                  <div class="button-text">Смотреть все</div>
                  <div class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </div>
               </a>
            </div>
            <div class="main-block-2__slider">
               <div class="swiper swiper-2">
                  <div class="swiper-wrapper swiper-wrapper-2">
                     <?php
                     $args = array('post_type' => 'product', 'posts_per_page' => 8);
                     $loop = new WP_Query($args);
                     if ($loop->have_posts()):
                     while ($loop->have_posts()): $loop->the_post();
                     $slide_class = 'swiper-slide swiper-slide-2';
                     wc_get_template_part('content', 'product');
                     endwhile;
                     wp_reset_postdata();
                     endif;
                     ?>
                  </div>
               </div>
               <div class="swiper-button-prev swiper-button-switch swiper-button-prev-2">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </div>
               <div class="swiper-button-next swiper-button-switch swiper-button-next-2">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </div>
            </div>
         </div>
      </div>
   </section>
   <section class="main-block-3 main-block">
      <div class="container">
         <div class="main-block-3__inner">
            <div class="main-block-3__top main-block__top">
               <h2 class="main-block-3__title"><?php the_field('main-block-3__title') ?></h2>
               <a href="<?php echo home_url('/new/'); ?>" class="main-block-2__top-button button-wathc-all">
                  <div class="button-text">Смотреть все</div>
                  <div class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </div>
               </a>
            </div>
            <div class="main-block-3__main swiper swiper-3">
               <div class="swiper-wrapper swiper-wrapper-3">
                  <?php if( have_rows('main-block-3__item') ): ?>
                  <?php while( have_rows('main-block-3__item') ): the_row(); 
                     $image = get_sub_field('main-block-3__item-img');
                     $text  = get_sub_field('main-block-3__item-text');
                  ?>
                  <a href="<?php echo esc_url( home_url('/new/') ); ?>"
                     class="main-block-3__main-item swiper-slide swiper-slide-3">
                     <div class="main-block-3-item__inner">

                        <?php if( !empty($image) ): ?>
                        <div class="main-block-3__item-img">
                           <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($text ?: 'Слайд'); ?>">
                        </div>
                        <?php endif; ?>

                     </div>
                     <?php if( !empty($text) ): ?>
                     <div class="main-block-3__item-text">
                        <?php echo esc_html($text); ?>
                     </div>
                     <?php endif; ?>
                  </a>
                  <?php endwhile; ?>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>
   </section>
   <section class="main-block-4 main-block">
      <div class="container">
         <div class="main-block-4-inner">
            <div class="main-block-4__top main-block__top">
               <h2 class="main-block-4__title"><?php the_field('main-block-4__title') ?></h2>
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
                        <div class="main-block-4__promo-text"><?php the_field('main-block-4__text-1') ?></div>
                        <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать
                           больше</a>
                     </div>
                     <img src="<?php the_field('main-block-4__img-1') ?>" alt="акция">
                  </div>
                  <div class="main-block-4__main-item swiper-slide swiper-slide-4">
                     <div class="main-block-4__item-promo">
                        <div class="main-block-4__promo-text"><?php the_field('main-block-4__text-2') ?></div>
                        <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать
                           больше</a>
                     </div>
                     <img src="<?php the_field('main-block-4__img-2') ?>" alt="акция">
                  </div>
                  <div class="main-block-4__main-item swiper-slide swiper-slide-4">
                     <div class="main-block-4__item-promo">
                        <div class="main-block-4__promo-text"><?php the_field('main-block-4__text-3') ?></div>
                        <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать
                           больше</a>
                     </div>
                     <img src="<?php the_field('main-block-4__img-3') ?>" alt="акция">
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <section class="main-block-5 main-block">
      <div class="container">
         <div class="main-block-5__top main-block__top">
            <h2 class="main-block-5__title"><?php the_field('main-block-5__title') ?></h2>
            <a href="<?php echo home_url('/catalog/'); ?>" class="main-block-5__top-button button-wathc-all">
               <div class="button-text">Смотреть все</div>
               <div class="button-arrow">
                  <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
               </div>
            </a>
         </div>
      </div>
      <div class="main-block-5__inner">
         <div class="main-block-5__left">
            <img src="<?php the_field('main-block-5__img') ?>" alt="sale">
            <div class="main-block-5__left-text">
               <?php the_field('main-block-5__text') ?>
            </div>
         </div>
         <div class="main-block-5__right">
            <div class="swiper-5">
               <div class="swiper-wrapper swiper-wrapper-5">
               <?php
                     $args = array('post_type' => 'product', 'posts_per_page' => 8);
                     $loop = new WP_Query($args);
                     if ($loop->have_posts()):
                     while ($loop->have_posts()): $loop->the_post();
                     $slide_class = 'swiper-slide swiper-slide-5';
                     wc_get_template_part('content', 'product');
                     endwhile;
                     wp_reset_postdata();
                     endif;
                     ?>
               </div>
               <div class="swiper-scrollbar swiper-scrollbar-5"></div>
            </div>
         </div>
      </div>
   </section>
   <section class="main-block-6 main-block">
      <div class="container">
         <div class="main-block-6__inner">
            <div class="main-block-6__top main-block__top">
               <h2 class="main-block-6__top-title">витамины</h2>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-block-6__top-button button-wathc-all">
                  <div class="button-text">Смотреть все</div>
                  <div class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </div>
               </a>
            </div>
            <div class="main-block-6__slider">
               <div class="swiper swiper-6">
                  <div class="swiper-wrapper swiper-wrapper-6">
                  <?php
                     $args = array('post_type' => 'product', 'posts_per_page' => 8);
                     $loop = new WP_Query($args);
                     if ($loop->have_posts()):
                     while ($loop->have_posts()): $loop->the_post();
                     $slide_class = 'swiper-slide swiper-slide-6';
                     wc_get_template_part('content', 'product');
                     endwhile;
                     wp_reset_postdata();
                     endif;
                     ?>
                  </div>
               </div>
               <div class="swiper-button-prev swiper-button-switch swiper-button-prev-6">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </div>
               <div class="swiper-button-next swiper-button-switch swiper-button-next-6">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </div>
            </div>
            <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-6__main">
               <img src="<?php the_field('main-block-6__img') ?>" alt="sale">
               <div class="main-block-6__text"><?php the_field('main-block-6__text') ?></div>
            </a>
         </div>
      </div>
   </section>
   <section class="main-block-7 main-block">
      <div class="container">
         <div class="main-block-7__top main-block__top">
            <h2 class="main-block-7__title"><?php the_field('main-block-7__title') ?></h2>
            <a href="<?php echo home_url('/catalog/'); ?>" class="main-block-7__top-button button-wathc-all">
               <div class="button-text">Смотреть все</div>
               <div class="button-arrow">
                  <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
               </div>
            </a>
         </div>
      </div>
      <div class="main-block-7__inner">
         <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-7__left">
            <img src="<?php echo get_template_directory_uri() ?>/img/block-7-sale.png" alt="sale">
            <div class="main-block-7__left-text">
               SUPER SALE <span>OSH WELLNESS</span> <span>до 35%</span>
            </div>
         </a>
         <div class="main-block-7__right">
            <div class="swiper-7">
               <div class="swiper-wrapper swiper-wrapper-7">
               <?php
                     $args = array('post_type' => 'product', 'posts_per_page' => 8);
                     $loop = new WP_Query($args);
                     if ($loop->have_posts()):
                     while ($loop->have_posts()): $loop->the_post();
                     $slide_class = 'swiper-slide swiper-slide-7';
                     wc_get_template_part('content', 'product');
                     endwhile;
                     wp_reset_postdata();
                     endif;
                     ?>
               </div>
               <div class="swiper-scrollbar swiper-scrollbar-7"></div>
            </div>
         </div>
      </div>
   </section>
   <div class="running-stroke__wrapper">
      <div class="running-stroke">
         <div class="running-stroke__track" id="marquee-track">
            <div class="running-stroke__item">
               <span class="running-stroke__text">VITAMINIA</span>
               <div class="running-stroke__decor"></div>
            </div>
         </div>
      </div>
   </div>
   <section class="main-block-8 main-block">
      <div class="container">
         <div class="main-block-8__inner">
            <div class="main-block-8__left-top">
               <h2 class="main-block-8__title"><?php the_field('main-block-8__title') ?></h2>
               <div class="main-block-8__text"><?php the_field('main-block-8__text') ?></div>
            </div>
            <div class="main-block-8__left-bottom">
               <div class="main-block-8__title-2"><?php the_field('main-block-8__title-2') ?></div>
               <div class="main-block-8__grid">
                  <div class="main-block-8__item">
                     <img src="<?php echo get_template_directory_uri() ?>/img/zdorovie.svg" alt="приоритеты">
                  </div>
                  <div class="main-block-8__item">
                     <img src="<?php echo get_template_directory_uri() ?>/img/energy.svg" alt="приоритеты">
                  </div>
                  <div class="main-block-8__item">
                     <img src="<?php echo get_template_directory_uri() ?>/img/result.svg" alt="приоритеты">
                  </div>
               </div>
            </div>
            <div class="main-block-8__right">
               <div class="main-block-8__right-img">
                  <img src="<?php the_field('main-block-8__img') ?>" alt="decor">
               </div>
               <a href="<?php echo home_url('/about/'); ?>" class="main-block-8__right-button button-anim">
                  <div class="button-text">подробнее о нас</div>
                  <div class="button-decor">
                     <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                           fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                     </svg>
                  </div>
                  <div class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="decor">
                  </div>
               </a>
            </div>
         </div>
      </div>
   </section>
   <section class="main-block-9 main-block">
      <div class="container">
         <div class="main-block-9__inner">
            <div class="main-block-9__top main-block__top">
               <h2 class="main-block-9__title"><?php the_field('main-block-9__title') ?></h2>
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
                     <div class="main-block-9__item-img"><img src="<?php the_field('main-block-9__img-1') ?>"
                           alt="совет"></div>
                     <div class="main-block-9__item-inner">
                        <div class="main-block-9__item-text"><?php the_field('main-block-9__text-1') ?></div>
                        <a href="<?php echo home_url('/news/'); ?>" class="main-block-9__item-link">Читать</a>
                     </div>
                  </div>
                  <div class="main-block-9__item swiper-slide swiper-slide-8">
                     <div class="main-block-9__item-img"><img src="<?php the_field('main-block-9__img-2') ?>"
                           alt="совет"></div>
                     <div class="main-block-9__item-inner">
                        <div class="main-block-9__item-text"><?php the_field('main-block-9__text-2') ?></div>
                        <a href="<?php echo home_url('/news/'); ?>" class="main-block-9__item-link">Читать</a>
                     </div>
                  </div>
                  <div class="main-block-9__item swiper-slide swiper-slide-8">
                     <div class="main-block-9__item-img"><img src="<?php the_field('main-block-9__img-3') ?>"
                           alt="совет"></div>
                     <div class="main-block-9__item-inner">
                        <div class="main-block-9__item-text"><?php the_field('main-block-9__text-3') ?></div>
                        <a href="<?php echo home_url('/news/'); ?>" class="main-block-9__item-link">Читать</a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</main>

<?php get_footer(); ?>