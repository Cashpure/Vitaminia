<?php
/*
Template Name: Кастомная страница товара
*/
defined( 'ABSPATH' ) || exit;
get_header();
global $product;
if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
   $product = wc_get_product( get_the_ID() );
}
?>

<main class="main main-block">
   <div class="container">
      <div class="location">
         <a href="<?php echo home_url('/'); ?>" class="location-text location-main">Главная</a>
         <div class="location-slesh">/</div>
         <a href="<?php echo home_url('/catalog/'); ?>" class="location-text location-current">Каталог</a>
         <div class="location-slesh">/</div>
         <a href="#" class="location-text location-current"><?php echo $product->get_name(); ?></a>
      </div>
      <div class="main-item">
         <div class="main-item__left">
            <div class="swiper main-slider">
               <div class="swiper-wrapper">
               <?php 
               $main_image_id = $product->get_image_id();
               $user_id       = get_current_user_id();
               $favorites     = $user_id ? get_user_meta($user_id, '_favorite_products', true) : [];
               $is_favorite   = is_array($favorites) && in_array($product->get_id(), $favorites);

               if ( $main_image_id ) {
                  echo '<div class="swiper-slide">';
                     echo '<div class="slide-2-heart swiper-slide__heart ' . ( $is_favorite ? 'slide-heart--active' : '' ) . '" 
                              data-product-id="' . esc_attr( $product->get_id() ) . '">
                           <svg width="40" height="40" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path id="Vector"
                                    d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                                    stroke="#00582A" stroke-width="1.5" stroke-linejoin="round"/>
                           </svg>
                        </div>';
                     echo wp_get_attachment_image( $main_image_id, 'full', false, array( 'alt' => get_the_title() ) );
                  echo '</div>';
               }

               $gallery_image_ids = $product->get_gallery_image_ids();
               foreach ( $gallery_image_ids as $image_id ) {
                  echo '<div class="swiper-slide">';
                     echo wp_get_attachment_image( $image_id, 'full', false, array( 'alt' => get_the_title() ) );
                  echo '</div>';
               }
               ?>
               </div>
            </div>

            <div class="swiper thumb-slider">
               <div class="swiper-wrapper">
                  <?php
                  if ( $main_image_id ) {
                     echo '<div class="swiper-slide">';
                        echo wp_get_attachment_image( $main_image_id, 'thumbnail', false, array( 'alt' => get_the_title() ) );
                     echo '</div>';
                  }

                  foreach ( $gallery_image_ids as $image_id ) {
                        echo '<div class="swiper-slide">';
                        echo wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'alt' => get_the_title() ) );
                        echo '</div>';
                  }
                  ?>
               </div>
            </div>
         </div>
         <div class="main-item__right">
            <div class="main-item__right-title">
               <?php echo $product->get_name(); ?>
            </div>

            <div class="main-item__right-mid">
               <div class="mid-left">
                  <div class="mid-left__rate">
                     <?php 
                     if ( wc_review_ratings_enabled() ) {
                        wc_delete_product_transients( $product->get_id() );
                        $product = wc_get_product( $product->get_id() );
                        $average = $product->get_average_rating();
                        $count   = $product->get_review_count();

                        if ( $count > 0 ) {
                           echo '<div class="mid-left__rate-number">' . number_format($average, 1) . '</div>';
                           echo '<div class="mid-left__rate-star"><img src="' . get_template_directory_uri() . '/img/star.svg" alt="star-rate"></div>';
                           echo '<a class="mid-left__rate-amount" href="' . site_url('/product-reviews/?id=' . $product->get_id()) . '">';
                           echo $count . ' отзыв' . ($count > 1 ? 'ов' : '');
                           echo '</a>';
                        }
                     }
                     ?>
                  </div>

                  <div class="mid-left__info">
                     <div class="mid-left__info-title">О товаре</div>
                     <div class="mid-left__info-text">
                        <?php echo apply_filters( 'woocommerce_short_description', $post->post_excerpt ); ?>
                     </div>

                     <div class="mid-left__info-1 left__info">
                        <span>Объем:</span>
                        <?php echo $product->get_attribute('объем'); ?>
                     </div>

                     <div class="mid-left__info-3 left__info">
                        <span>Изготовитель:</span>
                        <?php
                        $terms = get_the_terms( $product->get_id(), 'product_brand' );

                        if ( $terms && ! is_wp_error( $terms ) ) {
                           foreach ( $terms as $term ) {
                              echo '<a href="' . esc_url( home_url( '/brand-page/?brand=' . $term->slug ) ) . '">' . esc_html( $term->name ) . '</a>';
                           }
                        }
                        ?>
                     </div>
                     <div class="mid-left__info-5 left__info">
                        <span>Похожие товары в разделе:</span>
                        <a href="catalog.html">
                           <?php
                              $categories = get_the_terms( $product->get_id(), 'product_cat' );

                              if ( $categories && ! is_wp_error( $categories ) ) {
                                 foreach ( $categories as $cat ) {
                                    echo '<a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
                                 }
                              }
                           ?>
                        </a>
                     </div>
                  </div>
               </div>

               <div class="mid-right">
                  <div class="mid-right__block">
                     <div class="mid-right__block-price">
                        <div class="current-price"><?php echo wc_price($product->get_price()); ?></div>
                        <?php if ( $product->get_regular_price() ) : ?>
                        <div class="sale-price"><?php echo wc_price($product->get_regular_price()); ?></div>
                        <?php endif; ?>
                     </div>

                     <div class="mid-right__block-have">
                        <span>Наличие:</span><?php echo $product->get_stock_quantity(); ?> шт.
                     </div>

                     <div class="mid-right__block-amount" data-price="<?php echo $product->get_price(); ?>"
                        data-regular-price="<?php echo $product->get_regular_price(); ?>"
                        data-stock="<?php echo $product->get_stock_quantity(); ?>"
                        data-product-id="<?php echo $product->get_id(); ?>"
                        data-ajax-url="<?php echo admin_url('admin-ajax.php'); ?>">
                        <div class="amount-text">Количество:</div>
                        <div class="amount-clicker">
                           <div class="amount-clicker__minus">—</div>
                           <div class="amount-clicker__number">1</div>
                           <div class="amount-clicker__plus">+</div>
                        </div>
                     </div>
                     <button class="mid-right__block-add button-anim">
                        <div class="button-text">в корзину</div>
                        <div class="button-decor">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path id="Rectangle 290"
                                 d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                 fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </div>
                        <div class="button-arrow">
                           <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path id="Vector"
                                 d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                 fill="#FFF" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </div>
                     </button>
                     <button class="mid-right__block-confirm">
                        <div class="button-text">заказ в 1 клик</div>
                        <div class="button-arrow">
                           <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg"
                              alt="svg">
                        </div>
                     </button>
                  </div>
               </div>

            </div>

            <div class="main-item__right-bot" style="display:none">
               <div class="right-item">
                  <div class="right-item__img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/item-page-right-1.svg" alt="svg">
                  </div>
                  <div class="right-item__inner">
                     <div class="right-item__text">Политика конфиденциальности</div>
                     <a href="<?php echo home_url('/privacy/'); ?>" class="right-item__link">Подробнее</a>
                  </div>
               </div>
               <div class="right-item">
                  <div class="right-item__img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/item-page-right-2.svg" alt="svg">
                  </div>
                  <div class="right-item__inner">
                     <div class="right-item__text">Политика конфиденциальности</div>
                     <a href="<?php echo home_url('/privacy/'); ?>" class="right-item__link">Подробнее</a>
                  </div>
               </div>
               <div class="right-item">
                  <div class="right-item__img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/item-page-right-3.svg" alt="svg">
                  </div>
                  <div class="right-item__inner">
                     <div class="right-item__text">Политика конфиденциальности</div>
                     <a href="<?php echo home_url('/privacy/'); ?>" class="right-item__link">Подробнее</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <ul class="main-block-1__left-list">
         <li class="main-block-1__left-item main-block-1__left-item--active me-link">
            <div class="main-block-1__item-dot"></div>
            <div class="main-block-1__item-link main-block-1__item-link-data main-block-1__item-link-1 me-link__child">
               Описание</div>
         </li>
         <!-- <li class="main-block-1__left-item me-link">
            <div class="main-block-1__item-dot"></div>
            <div class="main-block-1__item-link main-block-1__item-link-delivery me-link__child">Характеристики</div>
         </li>
         <li class="main-block-1__left-item me-link">
            <div class="main-block-1__item-dot"></div>
            <div class="main-block-1__item-link main-block-1__item-link-addresses me-link__child">Доставка
               и оплата</div>
         </li> -->
         <li class="main-block-1__left-item me-link">
            <div class="main-block-1__item-dot"></div>
            <div class="main-block-1__item-link main-block-1__item-link-feedback me-link__child">Отзывы
            </div>
         </li>
      </ul>
      <div class="item item-description">
         <div class="item-description__title">
            <?php
                  $terms = get_the_terms( $product->get_id(), 'product_brand' );
                  if ( $terms && ! is_wp_error( $terms ) ) {
                     $brand_names = wp_list_pluck( $terms, 'name' ); // достаём только названия
                     echo esc_html( implode( ', ', $brand_names ) ); // соединяем через запятую
                  }
               ?>
         </div>
         <div class="item-description__text">
            <?php echo $product->get_description(); ?>
         </div>
         <div class="item-description__block">
            <div class="item-description__block-text">
               <span>Биологически активная добавка (БАД). Не является лекарственным средством.
                  Товар соответствует требованиям ТР ТС 021/2011 и ТР ТС 022/2011.</span>
               СоГР RU.77.99.01.003.Е.002472.02.15 от 04.02.2015
            </div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Способ применения</div>
            <div class="item-description__paragraph-text"><?php echo $product->get_attribute('способ применения'); ?>
            </div>
            <div class="item-description__paragraph-text">
               <span>Противопоказания:</span> не применять лицам с высокой чувствительностью к компонентам БАД и
               имеющимися аллергическими реакциями.
            </div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Состав</div>
            <div class="item-description__paragraph-text"><?php echo $product->get_attribute('состав'); ?></div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Срок годности</div>
            <div class="item-description__paragraph-text"><?php echo $product->get_attribute('срок годности'); ?></div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Годен до</div>
            <div class="item-description__paragraph-text"><?php echo $product->get_attribute('годен до'); ?></div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Условия хранения</div>
            <div class="item-description__paragraph-text"><?php echo $product->get_attribute('условия хранения'); ?>
            </div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Производитель</div>
            <div class="item-description__paragraph-text">
               <?php
                  $terms = get_the_terms( $product->get_id(), 'product_brand' );
                  if ( $terms && ! is_wp_error( $terms ) ) {
                     $brand_names = wp_list_pluck( $terms, 'name' ); // достаём только названия
                     echo esc_html( implode( ', ', $brand_names ) ); // соединяем через запятую
                  }
               ?>
            </div>
         </div>
         <div class="item-alert">
            <div class="item-alert__img">
               <img src="<?php echo get_template_directory_uri() ?>/img/item-alert.svg" alt="alert">
            </div>
            <div class="item-alert__text">Производитель оставляет за собой право изменить внешний вид упаковки,
               состав продукта, вкусовые добавки и его консистенцию. Мы стараемся следить за изменениями, но если
               вы заметили какое-либо несоответствие, пожалуйста, сообщите нам об этом в письме или в комментарии
               к товару. Спасибо!</div>
         </div>
      </div>
      <div class="main-block-2__inner">
         <div class="main-block-2__top main-block__top">
            <h2 class="main-block-2__top-title">ВЫ НЕдавно просматривали</h2>
            <!-- <a href="#" class="main-block-2__top-button button-wathc-all">
               <div class="button-text">Смотреть все</div>
               <div class="button-arrow">
                  <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
               </div>
            </a> -->
         </div>
         <div class="main-block-2__slider">
            <div class="swiper swiper-2">
               <div class="swiper-wrapper swiper-wrapper-2">
                  <?php
                  if ( is_user_logged_in() ) {
                        $user_id = get_current_user_id();
                        $viewed_products = get_user_meta( $user_id, '_viewed_products', true );

                        if ( ! empty( $viewed_products ) && is_array( $viewed_products ) ) {
                           $args = [
                              'post_type'      => 'product',
                              'posts_per_page' => 20,
                              'post__in'       => $viewed_products,
                              'orderby'        => 'post__in',
                           ];

                           $loop = new WP_Query( $args );
                           if ( $loop->have_posts() ) :
                              while ( $loop->have_posts() ) : $loop->the_post();
                                    wc_get_template_part( 'content', 'product' );
                              endwhile;
                              wp_reset_postdata();
                           endif;
                        } else {
                           echo '<p>Вы ещё не смотрели товары</p>';
                        }
                  } else {
                        echo '<p>Авторизуйтесь, чтобы видеть просмотренные товары</p>';
                  }
                  ?>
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
      <div class="main-block-6__inner">
         <div class="main-block-6__top main-block__top">
            <h2 class="main-block-6__top-title">Вам может понравиться</h2>
            <a href="#" class="main-block-6__top-button button-wathc-all">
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
                  global $product;

                  if ( ! $product ) {
                        $product = wc_get_product( get_the_ID() );
                  }

                  // получаем категории текущего товара
                  $terms = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'ids' ) );

                  if ( $terms && ! is_wp_error( $terms ) ) {
                        $args = array(
                           'post_type'      => 'product',
                           'posts_per_page' => 8,
                           'post__not_in'   => array( $product->get_id() ), // исключаем текущий товар
                           'tax_query'      => array(
                              array(
                                    'taxonomy' => 'product_cat',
                                    'field'    => 'term_id',
                                    'terms'    => $terms,
                              ),
                           ),
                        );

                        $loop = new WP_Query( $args );
                        if ( $loop->have_posts() ) :
                           while ( $loop->have_posts() ) : $loop->the_post();
                              wc_get_template_part( 'content', 'product' );
                           endwhile;
                           wp_reset_postdata();
                        endif;
                  } else {
                     echo '<p>Это единственной товар из этой категории. Загляните позже!</p>';
                  }
                  ?>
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
         </div>
      </div>
      <div class="item item-feedback item--disabled">
         <div class="feedback-menu">
            <div class="feedback-menu__inner">
               <div class="feedback-menu__cross"></div>
               <div class="feedback-menu__title">Оставить отзыв о товаре</div>
               <div class="feedback-menu__name"><?php echo $product->get_name(); ?></div>
               <div class="feedback-menu__stars-title">Насколько вам понравился товар?</div>
               <div class="feedback-menu__stars">
                  <div class="star"><svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect rx="0.000000" width="34.000000" height="34.000000"
                           transform="translate(0.500000 0.500000)" fill="#FFFFFF" fill-opacity="0" />
                        <path
                           d="M18.22 4.57C18 4.44 17.75 4.37 17.5 4.37C17.24 4.37 16.99 4.44 16.77 4.57C16.55 4.69 16.37 4.88 16.25 5.1C15.96 5.63 15.68 6.17 15.41 6.71C14.56 8.43 13.84 10.22 13.25 12.04C13.05 12.67 12.45 13.11 11.76 13.13C9.67 13.18 7.59 13.39 5.53 13.75C4.41 13.95 3.98 15.23 4.78 16.02C4.97 16.2 5.15 16.37 5.34 16.55C6.73 17.87 8.21 19.1 9.76 20.23C10.29 20.63 10.51 21.3 10.31 21.91C9.53 24.25 8.97 26.66 8.65 29.1C8.5 30.2 9.68 30.98 10.7 30.45C12.73 29.41 14.67 28.21 16.51 26.85C16.79 26.64 17.14 26.53 17.5 26.53C17.85 26.53 18.2 26.64 18.48 26.85C20.32 28.21 22.26 29.41 24.29 30.45C25.31 30.98 26.49 30.2 26.34 29.1C26.29 28.69 26.23 28.28 26.16 27.87C25.82 25.85 25.33 23.86 24.68 21.91C24.48 21.3 24.7 20.63 25.23 20.23C26.99 18.95 28.65 17.54 30.21 16.02C31.01 15.23 30.58 13.95 29.45 13.75C27.4 13.39 25.32 13.18 23.23 13.13C22.9 13.12 22.58 13.02 22.32 12.82C22.05 12.63 21.85 12.36 21.74 12.04C20.97 9.64 19.96 7.31 18.74 5.1C18.62 4.88 18.43 4.69 18.22 4.57Z"
                           stroke="#FFA837" stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" />
                     </svg>
                  </div>
                  <div class="star"><svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect rx="0.000000" width="34.000000" height="34.000000"
                           transform="translate(0.500000 0.500000)" fill="#FFFFFF" fill-opacity="0" />
                        <path
                           d="M18.22 4.57C18 4.44 17.75 4.37 17.5 4.37C17.24 4.37 16.99 4.44 16.77 4.57C16.55 4.69 16.37 4.88 16.25 5.1C15.96 5.63 15.68 6.17 15.41 6.71C14.56 8.43 13.84 10.22 13.25 12.04C13.05 12.67 12.45 13.11 11.76 13.13C9.67 13.18 7.59 13.39 5.53 13.75C4.41 13.95 3.98 15.23 4.78 16.02C4.97 16.2 5.15 16.37 5.34 16.55C6.73 17.87 8.21 19.1 9.76 20.23C10.29 20.63 10.51 21.3 10.31 21.91C9.53 24.25 8.97 26.66 8.65 29.1C8.5 30.2 9.68 30.98 10.7 30.45C12.73 29.41 14.67 28.21 16.51 26.85C16.79 26.64 17.14 26.53 17.5 26.53C17.85 26.53 18.2 26.64 18.48 26.85C20.32 28.21 22.26 29.41 24.29 30.45C25.31 30.98 26.49 30.2 26.34 29.1C26.29 28.69 26.23 28.28 26.16 27.87C25.82 25.85 25.33 23.86 24.68 21.91C24.48 21.3 24.7 20.63 25.23 20.23C26.99 18.95 28.65 17.54 30.21 16.02C31.01 15.23 30.58 13.95 29.45 13.75C27.4 13.39 25.32 13.18 23.23 13.13C22.9 13.12 22.58 13.02 22.32 12.82C22.05 12.63 21.85 12.36 21.74 12.04C20.97 9.64 19.96 7.31 18.74 5.1C18.62 4.88 18.43 4.69 18.22 4.57Z"
                           stroke="#FFA837" stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" />
                     </svg>
                  </div>
                  <div class="star"><svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect rx="0.000000" width="34.000000" height="34.000000"
                           transform="translate(0.500000 0.500000)" fill="#FFFFFF" fill-opacity="0" />
                        <path
                           d="M18.22 4.57C18 4.44 17.75 4.37 17.5 4.37C17.24 4.37 16.99 4.44 16.77 4.57C16.55 4.69 16.37 4.88 16.25 5.1C15.96 5.63 15.68 6.17 15.41 6.71C14.56 8.43 13.84 10.22 13.25 12.04C13.05 12.67 12.45 13.11 11.76 13.13C9.67 13.18 7.59 13.39 5.53 13.75C4.41 13.95 3.98 15.23 4.78 16.02C4.97 16.2 5.15 16.37 5.34 16.55C6.73 17.87 8.21 19.1 9.76 20.23C10.29 20.63 10.51 21.3 10.31 21.91C9.53 24.25 8.97 26.66 8.65 29.1C8.5 30.2 9.68 30.98 10.7 30.45C12.73 29.41 14.67 28.21 16.51 26.85C16.79 26.64 17.14 26.53 17.5 26.53C17.85 26.53 18.2 26.64 18.48 26.85C20.32 28.21 22.26 29.41 24.29 30.45C25.31 30.98 26.49 30.2 26.34 29.1C26.29 28.69 26.23 28.28 26.16 27.87C25.82 25.85 25.33 23.86 24.68 21.91C24.48 21.3 24.7 20.63 25.23 20.23C26.99 18.95 28.65 17.54 30.21 16.02C31.01 15.23 30.58 13.95 29.45 13.75C27.4 13.39 25.32 13.18 23.23 13.13C22.9 13.12 22.58 13.02 22.32 12.82C22.05 12.63 21.85 12.36 21.74 12.04C20.97 9.64 19.96 7.31 18.74 5.1C18.62 4.88 18.43 4.69 18.22 4.57Z"
                           stroke="#FFA837" stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" />
                     </svg>
                  </div>
                  <div class="star"><svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect rx="0.000000" width="34.000000" height="34.000000"
                           transform="translate(0.500000 0.500000)" fill="#FFFFFF" fill-opacity="0" />
                        <path
                           d="M18.22 4.57C18 4.44 17.75 4.37 17.5 4.37C17.24 4.37 16.99 4.44 16.77 4.57C16.55 4.69 16.37 4.88 16.25 5.1C15.96 5.63 15.68 6.17 15.41 6.71C14.56 8.43 13.84 10.22 13.25 12.04C13.05 12.67 12.45 13.11 11.76 13.13C9.67 13.18 7.59 13.39 5.53 13.75C4.41 13.95 3.98 15.23 4.78 16.02C4.97 16.2 5.15 16.37 5.34 16.55C6.73 17.87 8.21 19.1 9.76 20.23C10.29 20.63 10.51 21.3 10.31 21.91C9.53 24.25 8.97 26.66 8.65 29.1C8.5 30.2 9.68 30.98 10.7 30.45C12.73 29.41 14.67 28.21 16.51 26.85C16.79 26.64 17.14 26.53 17.5 26.53C17.85 26.53 18.2 26.64 18.48 26.85C20.32 28.21 22.26 29.41 24.29 30.45C25.31 30.98 26.49 30.2 26.34 29.1C26.29 28.69 26.23 28.28 26.16 27.87C25.82 25.85 25.33 23.86 24.68 21.91C24.48 21.3 24.7 20.63 25.23 20.23C26.99 18.95 28.65 17.54 30.21 16.02C31.01 15.23 30.58 13.95 29.45 13.75C27.4 13.39 25.32 13.18 23.23 13.13C22.9 13.12 22.58 13.02 22.32 12.82C22.05 12.63 21.85 12.36 21.74 12.04C20.97 9.64 19.96 7.31 18.74 5.1C18.62 4.88 18.43 4.69 18.22 4.57Z"
                           stroke="#FFA837" stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" />
                     </svg>
                  </div>
                  <div class="star"><svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <rect rx="0.000000" width="34.000000" height="34.000000"
                           transform="translate(0.500000 0.500000)" fill="#FFFFFF" fill-opacity="0" />
                        <path
                           d="M18.22 4.57C18 4.44 17.75 4.37 17.5 4.37C17.24 4.37 16.99 4.44 16.77 4.57C16.55 4.69 16.37 4.88 16.25 5.1C15.96 5.63 15.68 6.17 15.41 6.71C14.56 8.43 13.84 10.22 13.25 12.04C13.05 12.67 12.45 13.11 11.76 13.13C9.67 13.18 7.59 13.39 5.53 13.75C4.41 13.95 3.98 15.23 4.78 16.02C4.97 16.2 5.15 16.37 5.34 16.55C6.73 17.87 8.21 19.1 9.76 20.23C10.29 20.63 10.51 21.3 10.31 21.91C9.53 24.25 8.97 26.66 8.65 29.1C8.5 30.2 9.68 30.98 10.7 30.45C12.73 29.41 14.67 28.21 16.51 26.85C16.79 26.64 17.14 26.53 17.5 26.53C17.85 26.53 18.2 26.64 18.48 26.85C20.32 28.21 22.26 29.41 24.29 30.45C25.31 30.98 26.49 30.2 26.34 29.1C26.29 28.69 26.23 28.28 26.16 27.87C25.82 25.85 25.33 23.86 24.68 21.91C24.48 21.3 24.7 20.63 25.23 20.23C26.99 18.95 28.65 17.54 30.21 16.02C31.01 15.23 30.58 13.95 29.45 13.75C27.4 13.39 25.32 13.18 23.23 13.13C22.9 13.12 22.58 13.02 22.32 12.82C22.05 12.63 21.85 12.36 21.74 12.04C20.97 9.64 19.96 7.31 18.74 5.1C18.62 4.88 18.43 4.69 18.22 4.57Z"
                           stroke="#FFA837" stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" />
                     </svg>
                  </div>
               </div>
               <form action="post" id="review-form" enctype="multipart/form-data" class="feedback-menu__form">
                  <input type="text" name="author" class="input feedback-menu__form-name" placeholder="Имя">
                  <textarea name="comment" class="input feedback-menu__form-comment"
                     placeholder="Комментарий"></textarea>
                  <input type="hidden" name="rating" id="rating-value" value="0">
                  <input type="hidden" name="product_id" value="<?php echo get_the_ID(); ?>">
                  <label class="feedback-menu__img-title" for="feedback-menu__form-img">Добавьте фото товара</label>
                  <input type="file" name="review_image" id="feedback-menu__form-img" class="feedback-menu__form-img"
                     accept="image/*">
                  <div class="feedback-menu__form-votes-title">Вы рекомендуете данный товар?</div>
                  <div class="feedback-menu__form-votes-wrapper">
                     <label class="custom-radio yes">
                        <input type="radio" name="recommend" value="yes">
                        <div class="label-content">
                           <svg width="20.312500" height="22.395508" viewBox="0 0 20.3125 22.3955" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path id="Vector"
                                 d="M0.78 9.35L1.55 9.29C1.54 9.09 1.44 8.9 1.29 8.77C1.14 8.64 0.94 8.57 0.74 8.58C0.54 8.58 0.35 8.67 0.21 8.81C0.07 8.96 0 9.15 0 9.35L0.78 9.35ZM18.73 11.25L18 15.5L19.53 15.77L20.27 11.52L18.73 11.25ZM11.45 20.83L6.6 20.83L6.6 22.39L11.45 22.39L11.45 20.83ZM5.66 19.96L4.81 10.17L3.25 10.31L4.1 20.09L5.66 19.96ZM18 15.5C17.47 18.55 14.71 20.83 11.45 20.83L11.45 22.39C15.43 22.39 18.87 19.61 19.53 15.77L18 15.5ZM11.46 4L10.77 8.22L12.31 8.47L13 4.26L11.46 4ZM5.14 9.37L6.64 8.07L5.62 6.89L4.12 8.18L5.14 9.37ZM9.36 3.87L9.86 1.96L8.35 1.57L7.85 3.48L9.36 3.87ZM10.61 1.59L10.76 1.64L11.24 0.15L11.08 0.1L10.61 1.59ZM8.61 5.79C8.94 5.18 9.19 4.54 9.36 3.87L7.85 3.48C7.71 4.03 7.5 4.56 7.23 5.06L8.61 5.79ZM10.76 1.64C10.91 1.68 11.04 1.76 11.15 1.87C11.26 1.99 11.34 2.12 11.38 2.27L12.89 1.88C12.78 1.47 12.58 1.1 12.29 0.8C12 0.5 11.64 0.27 11.24 0.15L10.76 1.64ZM9.86 1.96C9.88 1.89 9.92 1.82 9.97 1.76C10.02 1.7 10.08 1.65 10.15 1.62L9.47 0.21C8.92 0.48 8.5 0.97 8.35 1.57L9.86 1.96ZM10.15 1.62C10.3 1.55 10.46 1.54 10.61 1.59L11.08 0.1C10.55 -0.07 9.98 -0.03 9.47 0.21L10.15 1.62ZM12.39 10.13L17.79 10.13L17.79 8.57L12.39 8.57L12.39 10.13ZM2.57 20.99L1.55 9.29L0 9.42L1.01 21.12L2.57 20.99ZM1.56 21.1L1.56 9.35L0 9.35L0 21.1L1.56 21.1ZM1.01 21.12C1.01 21.09 1.01 21.05 1.02 21.01C1.03 20.98 1.05 20.94 1.08 20.92C1.11 20.89 1.14 20.87 1.17 20.85C1.21 20.84 1.25 20.83 1.28 20.83L1.28 22.39C2.04 22.39 2.63 21.74 2.57 20.99L1.01 21.12ZM13 4.26C13.13 3.47 13.09 2.66 12.89 1.88L11.38 2.27C11.53 2.84 11.55 3.43 11.46 4L13 4.26ZM6.6 20.83C6.37 20.83 6.14 20.74 5.96 20.58C5.78 20.41 5.68 20.19 5.66 19.96L4.1 20.09C4.16 20.72 4.44 21.3 4.91 21.73C5.37 22.15 5.98 22.39 6.6 22.39L6.6 20.83ZM6.64 8.07C7.35 7.46 8.11 6.74 8.61 5.79L7.23 5.06C6.87 5.73 6.3 6.3 5.62 6.89L6.64 8.07ZM20.27 11.52C20.33 11.16 20.32 10.79 20.22 10.43C20.12 10.08 19.95 9.75 19.72 9.47C19.48 9.19 19.19 8.96 18.85 8.81C18.52 8.65 18.16 8.57 17.79 8.57L17.79 10.13C18.38 10.13 18.83 10.67 18.73 11.25L20.27 11.52ZM1.28 20.83C1.44 20.83 1.56 20.95 1.56 21.1L0 21.1C0 21.81 0.57 22.39 1.28 22.39L1.28 20.83ZM10.77 8.22C10.73 8.45 10.74 8.7 10.81 8.93C10.87 9.16 10.98 9.37 11.14 9.55C11.29 9.74 11.49 9.88 11.7 9.98C11.92 10.08 12.16 10.13 12.39 10.13L12.39 8.57C12.38 8.57 12.37 8.57 12.36 8.56C12.35 8.56 12.33 8.55 12.33 8.54C12.32 8.53 12.32 8.52 12.31 8.51C12.31 8.5 12.31 8.48 12.31 8.47L10.77 8.22ZM4.81 10.17C4.8 10.02 4.82 9.87 4.88 9.73C4.94 9.59 5.02 9.46 5.14 9.37L4.12 8.18C3.82 8.44 3.58 8.77 3.43 9.14C3.28 9.51 3.22 9.91 3.25 10.31L4.81 10.17Z"
                                 fill="#000" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                           Да
                        </div>
                     </label>
                     <label class="custom-radio no">
                        <input type="radio" name="recommend" value="no">
                        <div class="label-content">
                           <svg width="20.312500" height="22.395508" viewBox="0 0 20.3125 22.3955" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path id="Vector"
                                 d="M0.78 9.35L1.55 9.29C1.54 9.09 1.44 8.9 1.29 8.77C1.14 8.64 0.94 8.57 0.74 8.58C0.54 8.58 0.35 8.67 0.21 8.81C0.07 8.96 0 9.15 0 9.35L0.78 9.35ZM18.73 11.25L18 15.5L19.53 15.77L20.27 11.52L18.73 11.25ZM11.45 20.83L6.6 20.83L6.6 22.39L11.45 22.39L11.45 20.83ZM5.66 19.96L4.81 10.17L3.25 10.31L4.1 20.09L5.66 19.96ZM18 15.5C17.47 18.55 14.71 20.83 11.45 20.83L11.45 22.39C15.43 22.39 18.87 19.61 19.53 15.77L18 15.5ZM11.46 4L10.77 8.22L12.31 8.47L13 4.26L11.46 4ZM5.14 9.37L6.64 8.07L5.62 6.89L4.12 8.18L5.14 9.37ZM9.36 3.87L9.86 1.96L8.35 1.57L7.85 3.48L9.36 3.87ZM10.61 1.59L10.76 1.64L11.24 0.15L11.08 0.1L10.61 1.59ZM8.61 5.79C8.94 5.18 9.19 4.54 9.36 3.87L7.85 3.48C7.71 4.03 7.5 4.56 7.23 5.06L8.61 5.79ZM10.76 1.64C10.91 1.68 11.04 1.76 11.15 1.87C11.26 1.99 11.34 2.12 11.38 2.27L12.89 1.88C12.78 1.47 12.58 1.1 12.29 0.8C12 0.5 11.64 0.27 11.24 0.15L10.76 1.64ZM9.86 1.96C9.88 1.89 9.92 1.82 9.97 1.76C10.02 1.7 10.08 1.65 10.15 1.62L9.47 0.21C8.92 0.48 8.5 0.97 8.35 1.57L9.86 1.96ZM10.15 1.62C10.3 1.55 10.46 1.54 10.61 1.59L11.08 0.1C10.55 -0.07 9.98 -0.03 9.47 0.21L10.15 1.62ZM12.39 10.13L17.79 10.13L17.79 8.57L12.39 8.57L12.39 10.13ZM2.57 20.99L1.55 9.29L0 9.42L1.01 21.12L2.57 20.99ZM1.56 21.1L1.56 9.35L0 9.35L0 21.1L1.56 21.1ZM1.01 21.12C1.01 21.09 1.01 21.05 1.02 21.01C1.03 20.98 1.05 20.94 1.08 20.92C1.11 20.89 1.14 20.87 1.17 20.85C1.21 20.84 1.25 20.83 1.28 20.83L1.28 22.39C2.04 22.39 2.63 21.74 2.57 20.99L1.01 21.12ZM13 4.26C13.13 3.47 13.09 2.66 12.89 1.88L11.38 2.27C11.53 2.84 11.55 3.43 11.46 4L13 4.26ZM6.6 20.83C6.37 20.83 6.14 20.74 5.96 20.58C5.78 20.41 5.68 20.19 5.66 19.96L4.1 20.09C4.16 20.72 4.44 21.3 4.91 21.73C5.37 22.15 5.98 22.39 6.6 22.39L6.6 20.83ZM6.64 8.07C7.35 7.46 8.11 6.74 8.61 5.79L7.23 5.06C6.87 5.73 6.3 6.3 5.62 6.89L6.64 8.07ZM20.27 11.52C20.33 11.16 20.32 10.79 20.22 10.43C20.12 10.08 19.95 9.75 19.72 9.47C19.48 9.19 19.19 8.96 18.85 8.81C18.52 8.65 18.16 8.57 17.79 8.57L17.79 10.13C18.38 10.13 18.83 10.67 18.73 11.25L20.27 11.52ZM1.28 20.83C1.44 20.83 1.56 20.95 1.56 21.1L0 21.1C0 21.81 0.57 22.39 1.28 22.39L1.28 20.83ZM10.77 8.22C10.73 8.45 10.74 8.7 10.81 8.93C10.87 9.16 10.98 9.37 11.14 9.55C11.29 9.74 11.49 9.88 11.7 9.98C11.92 10.08 12.16 10.13 12.39 10.13L12.39 8.57C12.38 8.57 12.37 8.57 12.36 8.56C12.35 8.56 12.33 8.55 12.33 8.54C12.32 8.53 12.32 8.52 12.31 8.51C12.31 8.5 12.31 8.48 12.31 8.47L10.77 8.22ZM4.81 10.17C4.8 10.02 4.82 9.87 4.88 9.73C4.94 9.59 5.02 9.46 5.14 9.37L4.12 8.18C3.82 8.44 3.58 8.77 3.43 9.14C3.28 9.51 3.22 9.91 3.25 10.31L4.81 10.17Z"
                                 fill="#000" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                           Нет
                        </div>
                     </label>
                  </div>
                  <label class="custom-checkbox">
                     <input type="checkbox" name="anonymous" class="main-quest-request__left-input input-check">
                     Опубликовать анонимно
                  </label>
                  <button type="submit" class="feedback-menu__form-button button-anim">
                     <span class="button-text">Оставить отзыв</span>
                     <span class="button-decor">
                        <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                              fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                        </svg>
                     </span>
                     <span class="button-arrow">
                        <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg"
                           alt="decor">
                     </span>
                  </button>
               </form>
            </div>
         </div>
         <div class="item-feedback__title">Отзывы</div>
         <div class="item-feedback__text">На этот товар пока нет отзывов. Будьте первым!</div>
         <button class="item-feedback__button">
            <span class="button-text">написать отзыв</span>
            <span class="button-arrow">
               <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
            </span>
         </button>
      </div>
      <div class="main-block-4__main swiper swiper-4">
         <div class="swiper-wrapper swiper-wrapper-4">
            <div class="main-block-4__main-item swiper-slide swiper-slide-4">
               <div class="main-block-4__item-promo">
                  <div class="main-block-4__promo-text">Акция №1</div>
                  <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать больше</a>
               </div>
               <img src="<?php echo get_template_directory_uri() ?>/img/block-4-1.png" alt="акция">
            </div>
            <div class="main-block-4__main-item swiper-slide swiper-slide-4">
               <div class="main-block-4__item-promo">
                  <div class="main-block-4__promo-text">Акция №2</div>
                  <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать больше</a>
               </div>
               <img src="<?php echo get_template_directory_uri() ?>/img/block-4-2.png" alt="акция">
            </div>
            <div class="main-block-4__main-item swiper-slide swiper-slide-4">
               <div class="main-block-4__item-promo">
                  <div class="main-block-4__promo-text">ЛЕТО НА СПОРТЕ <span>Скидки на весь ассортимент
                        протеина до 15 июля</span></div>
                  <a href="<?php echo home_url('/sales-page/'); ?>" class="main-block-4__promo-more">Узнать больше</a>
               </div>
               <img src="<?php echo get_template_directory_uri() ?>/img/block-4-3.png" alt="акция">
            </div>
         </div>
      </div>
      <div class="main-quest-request">
         <div class="main-quest-request__left">
            <h2 class="main-quest-request__left-title">У ВАС ЕСТЬ вопросы или пожелания? Напишите нам!</h2>
            <form action="post" class="main-quest-request__left-form">
               <input type="text" placeholder="Имя" class="main-quest-request__left-input input-name input">
               <input type="tel" placeholder="+7 (9_ _) _ _ _ - _ _ - _ _ "
                  class="main-quest-request__left-input input-phone input" required>
               <input type="email" placeholder="E-mail" class="main-quest-request__left-input input-mail input"
                  required>
               <input type="text" placeholder="Сообщение" class="main-quest-request__left-input input-text input"
                  required>
               <label class="custom-checkbox">
                  <input type="checkbox" class="main-quest-request__left-input input-check" required>
                  Я даю согласие на обработку персональных данных
               </label>
               <button class="main-quest-request__left-button button-anim">
                  <span class="button-text">отправить</span>
                  <span class="button-decor">
                     <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                           fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                     </svg>
                  </span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="decor">
                  </span>
               </button>
            </form>
         </div>
         <div class="main-quest-request__right">
            <div class="main-quest-request__right-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/quest.png" alt="img">
            </div>
         </div>
      </div>
   </div>
</main>

<?php get_footer(); ?>