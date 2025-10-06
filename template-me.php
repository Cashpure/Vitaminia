<?php
/*
Template Name: Личный кабинет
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
         <a href="<?php echo home_url('/me/'); ?>" class="location-current">Личный кабинет</a>
         <div class="location-slesh location-slesh-2 location-slesh--disabled">/</div>
         <a href="#" class="location-current location-current-2 location-current--disabled"></a>
      </div>
      <div class="main-block-1__top">
         <h2 class="main-title">Личный кабинет</h2>
         <div class="main-block-1__top-item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/me-exit.svg" alt="svg">
            </div>
            <a href="<?php echo wp_logout_url( site_url('/registr/') ); ?>" class="main-block-1__top-link">Выход</a>
         </div>
      </div>
      <div class="main-block-1">
         <div class="main-block-1__left">
            <ul class="main-block-1__left-list">
               <li class="main-block-1__left-item main-block-1__left-item--active me-link">
                  <div class="main-block-1__item-dot"></div>
                  <a href="#"
                     class="main-block-1__item-link main-block-1__item-link-data main-block-1__item-link-1 me-link__child">Личные
                     данные</a>
               </li>
               <li class="main-block-1__left-item me-link">
                  <div class="main-block-1__item-dot"></div>
                  <a href="#" class="main-block-1__item-link main-block-1__item-link-delivery me-link__child">Мои
                     заказы</a>
               </li>
               <li class="main-block-1__left-item me-link">
                  <div class="main-block-1__item-dot"></div>
                  <a href="#" class="main-block-1__item-link main-block-1__item-link-addresses me-link__child">Мои
                     адреса</a>
               </li>
               <li class="main-block-1__left-item me-link">
                  <div class="main-block-1__item-dot"></div>
                  <a href="#" class="main-block-1__item-link main-block-1__item-link-feedback me-link__child">Мои
                     отзывы</a>
               </li>
               <li class="main-block-1__left-item">
                  <div class="item-img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/me-exit.svg" alt="svg">
                  </div>
                  <a href="<?php echo wp_logout_url( site_url('/registr/') ); ?>" class="main-block-1__item-link">Выход</a>
               </li>
            </ul>
         </div>
         <div class="main-block-1__right">
         <div class="main-block-1__right-personal main-block-1__right-personal--active me-block">
               <?php 
                  $current_user = wp_get_current_user();
                  $name  = get_user_meta($current_user->ID, 'first_name', true);
                  $phone = get_user_meta($current_user->ID, 'billing_phone', true);
                  $email = $current_user->user_email;
               ?>

               <div class="personal-line">
                  <div class="personal-line__left">Имя</div>
                  <div class="personal-line__inner">
                     <input 
                        type="text"
                        name="profile_name"
                        value="<?php echo esc_attr($name); ?>" 
                        class="first-input personal-line__mid" 
                        disabled
                     >
                     <a href="#" class="personal-line__right toggle-edit">изменить</a>
                  </div>
               </div>

               <div class="personal-line">
                  <div class="personal-line__left">Номер телефона</div>
                  <div class="personal-line__inner">
                     <input 
                        type="tel"
                        name="profile_phone"
                        value="<?php echo esc_attr($phone); ?>" 
                        placeholder="+7 (987) 654-66-8_" 
                        class="personal-line__mid input input-phone" 
                        <?php echo $phone ? 'disabled' : ''; ?>
                     >
                     <a href="#" class="personal-line__right toggle-edit">
                        <?php echo $phone ? 'изменить' : 'сохранить'; ?>
                     </a>
                  </div>
               </div>

               <div class="personal-line">
                  <div class="personal-line__left">Эл. почта</div>
                  <div class="personal-line__inner">
                     <input 
                        type="email"
                        name="profile_email"
                        value="<?php echo esc_attr($email); ?>" 
                        class="first-input personal-line__mid" 
                        disabled
                     >
                     <a href="#" class="personal-line__right toggle-edit">изменить</a>
                  </div>
               </div>

               <div class="personal-line">
                  <div class="personal-line__left">Изменить пароль</div>
                  <form method="post" class="personal-line__mid personal-line__form">
                     <input 
                        required 
                        type="password"
                        name="old_password"
                        placeholder="Введите старый пароль"
                        class="personal-line__input input"
                     >
                     <input 
                        required 
                        type="password"
                        name="new_password"
                        placeholder="Введите новый пароль"
                        class="personal-line__input input"
                     >
                     <button type="submit" class="personal-line__button button">
                        <span class="button-text">Сменить пароль</span>
                     </button>
                  </form>
               </div>
               <button type="submit" class="personal-button">
                  <span class="button-text">сохранить все изменения</span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
                  </span>
               </button>
            </div>
            <?php
            $current_user = wp_get_current_user();
            $addresses = get_user_unique_addresses($current_user->ID);
            ?>

            <div class="me-addresses me-block">
               <div class="me-addresses__title">Мои адреса</div>

               <?php foreach ($addresses as $i => $addr): ?>
               <div class="me-addresses__address" data-index="<?php echo $i; ?>">
                  <div class="me-addresses__address-number"><?php echo $i + 1; ?></div>
                  <div class="me-addresses__inner">
                     <div class="me-addresses__address-mid">
                        <div class="mid-top">
                           <input type="text" 
                              name="address_label[<?php echo $i; ?>]" 
                              value="<?php echo esc_attr($addr['label']); ?>" 
                              class="mid-top__name-input" disabled>
                           <a href="#" class="mid-top__change toggle-edit">изменить название</a>
                        </div>
                        <div class="input-inner">
                           <input type="text" 
                              name="address_value[<?php echo $i; ?>]" 
                              value="<?php echo esc_attr($addr['value']); ?>" 
                              class="mid-bottom" disabled>
                           <a href="#" class="mid-bottom__change toggle-edit">изменить</a>
                        </div>
                     </div>
                     <div class="me-addresses__address-right">
                        <div class="right-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/me-bucket.svg" alt="svg">
                        </div>
                        <a href="#" class="right-change delete-address">удалить адрес</a>
                     </div>
                  </div>
               </div>
               <?php endforeach; ?>

               <button class="save-addresses-button button-anim">
                  <span class="button-text">Сохранить все адреса</span>
               </button>
               <button class="me-addresses__button button-anim add-address">
                  <span class="button-text">добавить адрес</span>
                  <span class="button-decor">
                     <svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                           fill="#F0EEEE" />
                     </svg>
                  </span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/me-add.svg" alt="decor">
                  </span>
               </button>
            </div>
            <div class="me-delivery me-block">
               <div class="me-delivery__top">
                  <div class="me-delivery__top-title">История заказов</div>
                  <div class="me-delivery__top-choose">
                     <div class="choose-item choose-item--active">Все</div>
                     <div class="choose-item">активные</div>
                     <div class="choose-item">Завершенные</div>
                  </div>
               </div>
               <div class="me-delivery__content">
                  <div class="order-details" id="order-details-modal" style="display:none;">
                     <div class="order-details__top">
                        <div class="order-details__top-left">
                           <div class="order-details__top-left-order">
                              <div class="order-number"></div>
                              <div class="order-status"></div>
                           </div>
                           <div class="order-details__top-left-info">
                              <div class="info-date"></div>
                              <div class="info-price"></div>
                           </div>
                        </div>
                        <div class="order-details__top-right">
                           <button type="submit" class="order-pdf personal-button">
                              <span class="button-text">скачать pdf</span>
                              <span class="button-arrow">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
                              </span>
                           </button>
                        </div>
                     </div>
                     <div class="order-details__mid"></div>
                     <div class="order-details__bot">
                        <div class="order-details__price order-details__price-first">
                           <div class="finish-text">Стоимость товаров</div>
                           <div class="finish-dots">................................................................................</div>
                           <div class="finish-price"><div class="final-price"></div></div>
                        </div>
                        <div class="order-details__price order-details__price-delivery">
                           <div class="finish-text"></div>
                           <div class="finish-dots">................................................................................</div>
                           <div class="finish-price"><div class="final-price-delivery"></div></div>
                        </div>
                        <div class="order-details__price order-details__price-second">
                           <div class="finish-text">Оплачено</div>
                           <div class="finish-dots">................................................................................</div>
                           <div class="finish-price"><div class="final-price-total"></div></div>
                        </div>
                     </div>
                  </div>
                  <?php
                  if ( is_user_logged_in() ) {
                     $customer_id = get_current_user_id();
                     $orders = wc_get_orders( array(
                        'customer_id' => $customer_id,
                        'status'      => array('completed','processing','cancelled','on-hold'),
                        'limit'       => -1,
                        'orderby'     => 'date',
                        'order'       => 'DESC',
                     ) );

                     if ( $orders ) {
                        foreach ( $orders as $order ) :
                           $order_id   = $order->get_id();
                           $order_date = $order->get_date_created()->date('d-m-Y');
                           $order_total= $order->get_total();
                           $order_status = $order->get_status();

                           $status_class = '';
                           $filter_class = 'order-all';

                           if ( $order_status === 'completed' ) {
                              $status_class = 'item-left__top-status--active';
                              $filter_class .= ' order-completed';
                           } elseif ( in_array( $order_status, ['processing','on-hold'] ) ) {
                              $status_class = 'item-left__top-status--delivery';
                              $filter_class .= ' order-active';
                           } elseif ( $order_status === 'cancelled' ) {
                              $filter_class .= ' order-completed';
                           }
                           ?>
                           <div class="me-delivery__content-item <?php echo $filter_class; ?>" data-order-id="<?php echo $order_id; ?>">
                              <div class="item-left">
                                 <div class="item-left__top">
                                    <div class="item-left__top-title">Заказ №<?php echo $order->get_order_number(); ?></div>
                                    <div class="item-left__top-status <?php echo $status_class; ?>"></div>
                                 </div>
                                 <div class="item-left__info">
                                    <div class="item-left__info-date">Дата заказа: <?php echo esc_html($order_date); ?></div>
                                    <div class="item-left__info-price">Сумма заказа: <?php echo wc_price($order_total); ?></div>
                                 </div>
                                 <div class="item-left__items">
                                    <div class="item-left__items-title">Товары по заказу</div>
                                    <div class="item-left__items-inner">
                                       <?php foreach ( $order->get_items() as $item ) :
                                          $product = $item->get_product();
                                          if ( ! $product ) continue;
                                          $img = wp_get_attachment_image_src( $product->get_image_id(), 'thumbnail' );
                                          ?>
                                          <div class="item-left__items-item">
                                             <div class="item-pic">
                                                <img src="<?php echo esc_url( $img[0] ?: wc_placeholder_img_src() ); ?>" alt="<?php echo esc_attr($product->get_name()); ?>">
                                             </div>
                                             <div class="item-name"><?php echo esc_html($product->get_name()); ?></div>
                                          </div>
                                       <?php endforeach; ?>
                                    </div>
                                 </div>
                              </div>
                              <div class="item-right">
                              <button class="item-right__button item-right__button-details button-anim" 
                              data-order-id="<?php echo $order_id; ?>">
                                    <span class="button-text">детали</span>
                                    <span class="button-decor">
                                       <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                                          <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z" fill="#F0EEEE"/>
                                       </svg>
                                    </span>
                                    <span class="button-arrow">
                                       <img src="<?php echo get_template_directory_uri() ?>/img/button-details-decor.svg" alt="decor">
                                    </span>
                                 </button>
                                 <button class="item-right__button item-right__button-repeat" data-order-id="<?php echo $order_id; ?>">
                                    <span class="button-text">повторить заказ</span>
                                 </button>
                              </div>
                           </div>
                           <?php
                        endforeach;
                     } else {
                        echo '<p>Вы еще не совершали заказы</p>';
                     }
                  } else {
                     echo '<p>Пожалуйста, авторизуйтесь для просмотра заказов.</p>';
                  }
                  ?>
               </div>
            </div>
            <div class="me-feedback me-block">
               <div class="me-feedback__title">Мои отзывы</div>
               <div class="me-feedback__items">
               <?php
               $current_user = wp_get_current_user();

               $args = array(
                  'user_id'  => $current_user->ID,
                  'post_type'=> 'product',
                  'status'   => 'approve',
                  'type'     => 'review',
                  'orderby'  => 'comment_date',
                  'order'    => 'DESC',
               );

               $comments = get_comments($args);

               if ( $comments ) {
                  $i = 1;
                  foreach ( $comments as $comment ) :
                     $product    = wc_get_product( $comment->comment_post_ID );
                     $rating     = intval( get_comment_meta( $comment->comment_ID, 'rating', true ) );
                     $recommend  = get_comment_meta( $comment->comment_ID, 'recommend', true );
                     $image_id   = get_comment_meta( $comment->comment_ID, 'review_image', true );
                     $image_url  = $image_id ? wp_get_attachment_url($image_id) : '';
                     ?>
                     <div class="me-feedback__item">
                        <div class="me-feedback__item-number"><?php echo $i; ?></div>
                        <div class="me-feedback__item-content">
                           <div class="item-title"><?php echo esc_html( $product->get_name() ); ?></div>

                           <div class="item-mid">
                              <div class="item-mid__comment">
                                 <div class="item-mid__comment-title">Комментарий</div>
                                 <div class="item-mid__comment-text"><?php echo esc_html( $comment->comment_content ); ?></div>
                              </div>

                              <div class="item-mid__grade">
                                 <div class="item-mid__grade-title">Оценка</div>
                                 <div class="item-mid__grade-stars">
                                    <?php 
                                    if ( $rating > 0 ) {
                                       for ( $star = 1; $star <= 5; $star++ ) {
                                          if ( $star <= $rating ) {
                                             echo '<img src="' . get_template_directory_uri() . '/img/star.svg" alt="*">';
                                          } else {
                                             echo '<img src="' . get_template_directory_uri() . '/img/star-hollow.svg" alt="*">';
                                          }
                                       }
                                    }
                                    ?>
                                 </div>
                              </div>

                              <div class="item-mid__date">
                                 <div class="item-mid__date-title">Дата</div>
                                 <div class="item-mid__date-date">
                                    <?php echo date_i18n( 'j F Y', strtotime( $comment->comment_date ) ); ?>
                                 </div>
                              </div>
                           </div>

                           <?php if ( $image_url ) : ?>
                              <div class="item-photos">
                                 <div class="item-photos__title">Фотографии</div>
                                 <div class="item-photos__inner">
                                    <div class="item-photo">
                                       <img src="<?php echo esc_url( $image_url ); ?>" alt="фото отзыва">
                                    </div>
                                 </div>
                              </div>
                           <?php endif; ?>

                           <div class="item-thumb">
                              <?php if ( $recommend === 'yes' ) : ?>
                                 <div class="item-thumb__thumb-up">
                                    <svg width="20.312500" height="22.395508" viewBox="0 0 20.3125 22.3955" fill="none"
                                       xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                       <path id="Vector"
                                          d="M0.78 9.35L1.55 9.29C1.54 9.09 1.44 8.9 1.29 8.77C1.14 8.64 0.94 8.57 0.74 8.58C0.54 8.58 0.35 8.67 0.21 8.81C0.07 8.96 0 9.15 0 9.35L0.78 9.35ZM18.73 11.25L18 15.5L19.53 15.77L20.27 11.52L18.73 11.25ZM11.45 20.83L6.6 20.83L6.6 22.39L11.45 22.39L11.45 20.83ZM5.66 19.96L4.81 10.17L3.25 10.31L4.1 20.09L5.66 19.96ZM18 15.5C17.47 18.55 14.71 20.83 11.45 20.83L11.45 22.39C15.43 22.39 18.87 19.61 19.53 15.77L18 15.5ZM11.46 4L10.77 8.22L12.31 8.47L13 4.26L11.46 4ZM5.14 9.37L6.64 8.07L5.62 6.89L4.12 8.18L5.14 9.37ZM9.36 3.87L9.86 1.96L8.35 1.57L7.85 3.48L9.36 3.87ZM10.61 1.59L10.76 1.64L11.24 0.15L11.08 0.1L10.61 1.59ZM8.61 5.79C8.94 5.18 9.19 4.54 9.36 3.87L7.85 3.48C7.71 4.03 7.5 4.56 7.23 5.06L8.61 5.79ZM10.76 1.64C10.91 1.68 11.04 1.76 11.15 1.87C11.26 1.99 11.34 2.12 11.38 2.27L12.89 1.88C12.78 1.47 12.58 1.1 12.29 0.8C12 0.5 11.64 0.27 11.24 0.15L10.76 1.64ZM9.86 1.96C9.88 1.89 9.92 1.82 9.97 1.76C10.02 1.7 10.08 1.65 10.15 1.62L9.47 0.21C8.92 0.48 8.5 0.97 8.35 1.57L9.86 1.96ZM10.15 1.62C10.3 1.55 10.46 1.54 10.61 1.59L11.08 0.1C10.55 -0.07 9.98 -0.03 9.47 0.21L10.15 1.62ZM12.39 10.13L17.79 10.13L17.79 8.57L12.39 8.57L12.39 10.13ZM2.57 20.99L1.55 9.29L0 9.42L1.01 21.12L2.57 20.99ZM1.56 21.1L1.56 9.35L0 9.35L0 21.1L1.56 21.1ZM1.01 21.12C1.01 21.09 1.01 21.05 1.02 21.01C1.03 20.98 1.05 20.94 1.08 20.92C1.11 20.89 1.14 20.87 1.17 20.85C1.21 20.84 1.25 20.83 1.28 20.83L1.28 22.39C2.04 22.39 2.63 21.74 2.57 20.99L1.01 21.12ZM13 4.26C13.13 3.47 13.09 2.66 12.89 1.88L11.38 2.27C11.53 2.84 11.55 3.43 11.46 4L13 4.26ZM6.6 20.83C6.37 20.83 6.14 20.74 5.96 20.58C5.78 20.41 5.68 20.19 5.66 19.96L4.1 20.09C4.16 20.72 4.44 21.3 4.91 21.73C5.37 22.15 5.98 22.39 6.6 22.39L6.6 20.83ZM6.64 8.07C7.35 7.46 8.11 6.74 8.61 5.79L7.23 5.06C6.87 5.73 6.3 6.3 5.62 6.89L6.64 8.07ZM20.27 11.52C20.33 11.16 20.32 10.79 20.22 10.43C20.12 10.08 19.95 9.75 19.72 9.47C19.48 9.19 19.19 8.96 18.85 8.81C18.52 8.65 18.16 8.57 17.79 8.57L17.79 10.13C18.38 10.13 18.83 10.67 18.73 11.25L20.27 11.52ZM1.28 20.83C1.44 20.83 1.56 20.95 1.56 21.1L0 21.1C0 21.81 0.57 22.39 1.28 22.39L1.28 20.83ZM10.77 8.22C10.73 8.45 10.74 8.7 10.81 8.93C10.87 9.16 10.98 9.37 11.14 9.55C11.29 9.74 11.49 9.88 11.7 9.98C11.92 10.08 12.16 10.13 12.39 10.13L12.39 8.57C12.38 8.57 12.37 8.57 12.36 8.56C12.35 8.56 12.33 8.55 12.33 8.54C12.32 8.53 12.32 8.52 12.31 8.51C12.31 8.5 12.31 8.48 12.31 8.47L10.77 8.22ZM4.81 10.17C4.8 10.02 4.82 9.87 4.88 9.73C4.94 9.59 5.02 9.46 5.14 9.37L4.12 8.18C3.82 8.44 3.58 8.77 3.43 9.14C3.28 9.51 3.22 9.91 3.25 10.31L4.81 10.17Z"
                                          fill="#1C9466" fill-opacity="1.000000" fill-rule="nonzero" />
                                    </svg>
                                 </div>
                                 <div class="item-thumb__text">Рекомендую к покупке!</div>
                              <?php elseif ( $recommend === 'no' ) : ?>
                                 <div class="item-thumb__thumb-down">
                                    <svg width="20.312500" height="22.395508" viewBox="0 0 20.3125 22.3955" fill="none"
                                       xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                       <path id="Vector"
                                          d="M0.78 9.35L1.55 9.29C1.54 9.09 1.44 8.9 1.29 8.77C1.14 8.64 0.94 8.57 0.74 8.58C0.54 8.58 0.35 8.67 0.21 8.81C0.07 8.96 0 9.15 0 9.35L0.78 9.35ZM18.73 11.25L18 15.5L19.53 15.77L20.27 11.52L18.73 11.25ZM11.45 20.83L6.6 20.83L6.6 22.39L11.45 22.39L11.45 20.83ZM5.66 19.96L4.81 10.17L3.25 10.31L4.1 20.09L5.66 19.96ZM18 15.5C17.47 18.55 14.71 20.83 11.45 20.83L11.45 22.39C15.43 22.39 18.87 19.61 19.53 15.77L18 15.5ZM11.46 4L10.77 8.22L12.31 8.47L13 4.26L11.46 4ZM5.14 9.37L6.64 8.07L5.62 6.89L4.12 8.18L5.14 9.37ZM9.36 3.87L9.86 1.96L8.35 1.57L7.85 3.48L9.36 3.87ZM10.61 1.59L10.76 1.64L11.24 0.15L11.08 0.1L10.61 1.59ZM8.61 5.79C8.94 5.18 9.19 4.54 9.36 3.87L7.85 3.48C7.71 4.03 7.5 4.56 7.23 5.06L8.61 5.79ZM10.76 1.64C10.91 1.68 11.04 1.76 11.15 1.87C11.26 1.99 11.34 2.12 11.38 2.27L12.89 1.88C12.78 1.47 12.58 1.1 12.29 0.8C12 0.5 11.64 0.27 11.24 0.15L10.76 1.64ZM9.86 1.96C9.88 1.89 9.92 1.82 9.97 1.76C10.02 1.7 10.08 1.65 10.15 1.62L9.47 0.21C8.92 0.48 8.5 0.97 8.35 1.57L9.86 1.96ZM10.15 1.62C10.3 1.55 10.46 1.54 10.61 1.59L11.08 0.1C10.55 -0.07 9.98 -0.03 9.47 0.21L10.15 1.62ZM12.39 10.13L17.79 10.13L17.79 8.57L12.39 8.57L12.39 10.13ZM2.57 20.99L1.55 9.29L0 9.42L1.01 21.12L2.57 20.99ZM1.56 21.1L1.56 9.35L0 9.35L0 21.1L1.56 21.1ZM1.01 21.12C1.01 21.09 1.01 21.05 1.02 21.01C1.03 20.98 1.05 20.94 1.08 20.92C1.11 20.89 1.14 20.87 1.17 20.85C1.21 20.84 1.25 20.83 1.28 20.83L1.28 22.39C2.04 22.39 2.63 21.74 2.57 20.99L1.01 21.12ZM13 4.26C13.13 3.47 13.09 2.66 12.89 1.88L11.38 2.27C11.53 2.84 11.55 3.43 11.46 4L13 4.26ZM6.6 20.83C6.37 20.83 6.14 20.74 5.96 20.58C5.78 20.41 5.68 20.19 5.66 19.96L4.1 20.09C4.16 20.72 4.44 21.3 4.91 21.73C5.37 22.15 5.98 22.39 6.6 22.39L6.6 20.83ZM6.64 8.07C7.35 7.46 8.11 6.74 8.61 5.79L7.23 5.06C6.87 5.73 6.3 6.3 5.62 6.89L6.64 8.07ZM20.27 11.52C20.33 11.16 20.32 10.79 20.22 10.43C20.12 10.08 19.95 9.75 19.72 9.47C19.48 9.19 19.19 8.96 18.85 8.81C18.52 8.65 18.16 8.57 17.79 8.57L17.79 10.13C18.38 10.13 18.83 10.67 18.73 11.25L20.27 11.52ZM1.28 20.83C1.44 20.83 1.56 20.95 1.56 21.1L0 21.1C0 21.81 0.57 22.39 1.28 22.39L1.28 20.83ZM10.77 8.22C10.73 8.45 10.74 8.7 10.81 8.93C10.87 9.16 10.98 9.37 11.14 9.55C11.29 9.74 11.49 9.88 11.7 9.98C11.92 10.08 12.16 10.13 12.39 10.13L12.39 8.57C12.38 8.57 12.37 8.57 12.36 8.56C12.35 8.56 12.33 8.55 12.33 8.54C12.32 8.53 12.32 8.52 12.31 8.51C12.31 8.5 12.31 8.48 12.31 8.47L10.77 8.22ZM4.81 10.17C4.8 10.02 4.82 9.87 4.88 9.73C4.94 9.59 5.02 9.46 5.14 9.37L4.12 8.18C3.82 8.44 3.58 8.77 3.43 9.14C3.28 9.51 3.22 9.91 3.25 10.31L4.81 10.17Z"
                                          fill="#1C9466" fill-opacity="1.000000" fill-rule="nonzero" />
                                    </svg>
                                 </div>
                                 <div class="item-thumb__text">Не рекомендую к покупке</div>
                              <?php endif; ?>
                           </div>
                        </div>
                     </div>
                     <?php
                     $i++;
                  endforeach;
               } else {
                  echo '<p>Вы еще не оставляли отзывы на товары.</p>';
               }
               ?>
               </div>
            </div>
         </div>
         <div class="main-block-1__mobile">
            <ul class="main-block-1__mobile-list">
               <li class="main-block-1__mobile-item me-link">
                  <div class="mobile-item__img"><img src="<?php echo get_template_directory_uri() ?>/img/me-mobile-1.svg" alt="svg"></div>
                  <a href="#" class="mobile-item__link me-link__child me-link__child-data">Личные данные</a>
               </li>
               <li class="main-block-1__mobile-item me-link">
                  <div class="mobile-item__img"><img src="<?php echo get_template_directory_uri() ?>/img/me-mobile-2.svg" alt="svg"></div>
                  <a href="#" class="mobile-item__link me-link__child me-link__child-delivery">Мои заказы</a>
               </li>
               <li class="main-block-1__mobile-item me-link">
                  <div class="mobile-item__img"><img src="<?php echo get_template_directory_uri() ?>/img/me-mobile-3.svg" alt="svg"></div>
                  <a href="#" class="mobile-item__link me-link__child me-link__child-addresses">Мои адреса</a>
               </li>
               <li class="main-block-1__mobile-item me-link">
                  <div class="mobile-item__img"><img src="<?php echo get_template_directory_uri() ?>/img/me-mobile-4.svg" alt="svg"></div>
                  <a href="#" class="mobile-item__link me-link__child me-link__child-feedback">Мои отзывы</a>
               </li>
               <li class="main-block-1__mobile-item">
                  <div class="mobile-item__img"><img src="<?php echo get_template_directory_uri() ?>/img/me-mobile-5.svg" alt="svg"></div>
                  <a href="<?php echo wp_logout_url( site_url('/registr/') ); ?>" class="mobile-item__link">Выход</a>
               </li>
            </ul>
         </div>
      </div>
   </div>
</main>

<script>
   const theme_uri = "<?php echo get_template_directory_uri(); ?>";
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<?php get_footer(); ?>