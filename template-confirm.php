<?php
/*
Template Name: Корзина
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
         <a href="<?php echo home_url('/confirm/'); ?>" class="location-current">Корзина</a>
      </div>
      <h2 class="main-title">Оформление заказа <span class="total-weight" style="display:none;">(1.29 кг)</span></h2>
      <div class="main-content">
         <div class="main-content__left">
            <div class="left-title main-content--title">ваш заказ</div>
            <div class="left-items__top">
               <div class="left-item__top">
                  <img src="<?php echo get_template_directory_uri() ?>/img/confirm-svg.svg" alt="svg">
               </div>
               <div class="left-item__top">Наименование</div>
               <div class="left-item__top">Цена</div>
               <div class="left-item__top">Кол-во</div>
               <div class="left-item__top">Сумма</div>
               <div class="left-item__top left-item__top-invis"></div>
            </div>
            <div class="left-items">
               <?php
               if ( ! defined( 'ABSPATH' ) ) exit;

               $cart_items = WC()->cart->get_cart();

               if ( ! empty( $cart_items ) ) :
                  foreach ( $cart_items as $cart_item_key => $cart_item ) :
                     $product = $cart_item['data'];
                     $quantity = $cart_item['quantity'];
                     $product_id = $product->get_id();

                     $product_name = $product->get_name();

                     $product_img = wp_get_attachment_url( $product->get_image_id() );

                     $current_price = wc_get_price_to_display( $product ) * $quantity;

                     $regular_price = $product->get_regular_price() * $quantity;

                     $attributes = $product->get_attributes();
                     $weight = '';
                     if ( isset($attributes['obem']) ) {
                           $weight = $attributes['obem'];
                     }
                  ?>
               <div class="left-item" data-cart-key="<?php echo esc_attr($cart_item_key); ?>">
                  <div class="left-item__img">
                     <img src="<?php echo esc_url($product_img); ?>" alt="<?php echo esc_attr($product_name); ?>">
                  </div>
                  <div class="left-item__name">
                     <?php echo esc_html($product_name); ?>
                     <span class="item-weight"><?php echo esc_html($weight); ?></span>
                  </div>
                  <div class="left-item__price">
                     <div class="left-item__price-current">
                        <div class="price-current"
                           data-unit-price="<?php echo esc_attr(wc_get_price_to_display($product)); ?>">
                           <?php echo wc_price(wc_get_price_to_display($product)); ?>
                        </div>
                     </div>
                     <?php if ( $regular_price > $current_price ) : ?>
                     <div class="left-item__price-sale"><?php echo wc_price($product->get_regular_price()); ?></div>
                     <?php endif; ?>
                  </div>
                  <div class="left-item__amount">
                     <div class="left-item__amount-minus"></div>
                     <div class="left-item__amount-number"><?php echo esc_html($quantity); ?></div>
                     <div class="left-item__amount-plus"></div>
                  </div>
                  <div class="left-item__price">
                     <div class="left-item__price-total">
                        <div class="price-total"><?php echo wc_price($current_price); ?></div>
                     </div>
                     <?php if ( $regular_price > $current_price ) : ?>
                     <div class="left-item__price-sale"><?php echo wc_price($regular_price); ?></div>
                     <?php endif; ?>
                  </div>
                  <a href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>"
                     class="left-item__delete">
                     <div class="left-item__delete-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/me-bucket.svg" alt="svg">
                     </div>
                     <div class="left-item__delete-text">Удалить</div>
                  </a>
               </div>
               <?php endforeach;
else : ?>
               <p>Корзина пуста</p>
               <?php endif; ?>
            </div>
            <div class="left-bottom">
               <a href="<?php echo home_url('/catalog/'); ?>" class="left-bottom__back-btn button-anim">
                  <span class="button-text">вернуться к покупкам</span>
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
               </a>
               <div class="left-bottom__inner">
                  <div class="left-bottom__price">
                     <div class="left-bottom__price-text">Стоимость товаров</div>
                     <div class="left-bottom__price-amount">
                        <div class="price-total-adapt"></div>
                     </div>
                  </div>
                  <button class="left-bottom__confirm-btn">
                     <span class="button-text">заказ в 1 клик</span>
                     <span class="button-arrow">
                        <svg width="19.499939" height="19.507812" viewBox="0 0 19.4999 19.5078" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path d="M18.5 9.75L1 9.75M9.75 18.5L18.5 9.75L9.75 1" stroke="#00582A"
                              stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                              stroke-linecap="round" />
                        </svg>
                     </span>
                  </button>
               </div>
            </div>
         </div>
         <div class="main-content__right">
         <div class="main-content--title right-title">
            <?php if ( is_user_logged_in() ) : ?>
               <?php 
               $current_user = wp_get_current_user();
               echo esc_html( $current_user->user_login ); 
               ?>
            <?php else : ?>
               ПОКУПАТЕЛЬ
            <?php endif; ?>
         </div>
            <?php if ( ! is_user_logged_in() ) : ?>
            <a href="<?php echo home_url('/registr/'); ?>" class="right__log">
               <span class="button-text">Я зарегистрирован</span>
               <span class="button-arrow">
                  <svg width="19.499939" height="19.507812" viewBox="0 0 19.4999 19.5078" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M18.5 9.75L1 9.75M9.75 18.5L18.5 9.75L9.75 1" stroke="#FFF" stroke-opacity="1.000000"
                        stroke-width="2.000000" stroke-linejoin="round" stroke-linecap="round" />
                  </svg>
               </span>
            </a>
            <div class="right__socials-title">войти через соцсети</div>
            <div class="right__socials">
               <a href="#" class="right__socials-item">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-vk.svg" alt="social">
               </a>
               <a href="#" class="right__socials-item">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-ok.svg" alt="social">
               </a>
               <a href="#" class="right__socials-item">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-googlw.svg" alt="social">
               </a>
               <a href="#" class="right__socials-item">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-a.svg" alt="social">
               </a>
               <a href="#" class="right__socials-item">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-ya.svg" alt="social">
               </a>
               <a href="#" class="right__socials-item">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-tg.svg" alt="social">
               </a>
               <a href="#" class="right__socials-item">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-whatsapp.svg" alt="social">
               </a>
               <a href="#" class="right__socials-item">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-yt.svg" alt="social">
               </a>
            </div>
            <div class="right-registr">Загеристрироваться</div>
            <div class="right-choose">
               <div class="right-choose__yes right-choose__item right-choose__item--active">Да</div>
               <div class="right-choose__no right-choose__item">Нет</div>
            </div>
            <?php endif; ?>
            <div class="right-attention">
               <div class="right-attention__text">Обратите внимание, поля, отмеченные * обязательны для
                  заполнения! Способы и стоимость доставки заказа, зависят от выбранного вами города и адреса
                  доставки.</div>
            </div>
            <?php if ( is_user_logged_in() ) : ?>
               <?php 
               $current_user = wp_get_current_user();
               $name  = get_user_meta( $current_user->ID, 'first_name', true );
               $phone = get_user_meta( $current_user->ID, 'billing_phone', true );
               $email = $current_user->user_email;
               $last_name = get_user_meta( $current_user->ID, 'last_name', true );
               ?>
            <?php endif; ?>

            <form action="post" class="right-form">
               <input 
                  required 
                  placeholder="+7 (9_ _) _ _ _ - _ _ - _ _ " 
                  type="tel" 
                  class="right-form__input input"
                  name="phone"
                  value="<?php echo is_user_logged_in() ? esc_attr($phone) : ''; ?>"
               >
               <input 
                  required 
                  placeholder="E-mail для уведомлений" 
                  type="email" 
                  class="right-form__input input"
                  name="email"
                  value="<?php echo is_user_logged_in() ? esc_attr($email) : ''; ?>"
               >
               <input 
                  required 
                  placeholder="Имя" 
                  type="text" 
                  class="right-form__input input"
                  name="first_name"
                  value="<?php echo is_user_logged_in() ? esc_attr($name) : ''; ?>"
               >
               <input 
                  required 
                  placeholder="Фамилия" 
                  type="text" 
                  class="right-form__input input"
                  name="last_name"
                  value="<?php echo is_user_logged_in() ? esc_attr($last_name) : ''; ?>"
               >
               <div class="right-form__block main-content--title">доставка</div>
               <input 
                  required 
                  placeholder="Регион" 
                  type="text" 
                  class="right-form__input input"
                  name="region"
               >
               <input 
                  required 
                  placeholder="Город" 
                  type="text" 
                  class="right-form__input input"
                  name="city"
               >
            </form>
            <?php
            $packages = WC()->cart->get_shipping_packages();
            WC()->shipping()->calculate_shipping( $packages );
            $package = reset( $packages );

            $rates = ! empty( $package['rates'] ) ? $package['rates'] : [];
            function get_delivery_cost( $rates, $id ) {
               if ( isset( $rates[$id] ) ) {
                  return wc_price( $rates[$id]->cost );
               }
               return '—';
            }
            ?>
            <div class="right-org">
               <div class="right-org__title">
                  <div>5Post (пятерочка)</div><img
                     src="<?php echo get_template_directory_uri() ?>/img/confirm-5post.svg" alt="brand">
               </div>
               <div class="right-org__item right-org__item-delivery right-org__item--active">
                  <div class="right-org__item-img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/confirm-5post.svg" alt="svg">
                  </div>
                  <div class="right-org__item-inner">
                     <div class="right-org__item-name">Доставка в пункт выдачи 5Post (Пятерочка)
                     </div>
                     <div class="right-org__item-info">
                        <div>Адрес магазина/постамата указать в поле Комментарий к заказу</div>
                        <span>Срок хранения в ПВЗ:</span> 7 дней
                     </div>
                     <div class="right-org__item-price">
                        <div class="delivery-price"><?php echo wc_price( $methods['flat_rate:2']->cost ); ?></div>
                     </div>
                  </div>
               </div>
               <div class="right-org__title">
                  <div>СДЭК</div><img src="<?php echo get_template_directory_uri() ?>/img/confirm-cdek.svg" alt="brand">
               </div>
               <div class="right-org__item right-org__item-delivery right-org__item-2">
                  <div class="right-org__item-img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/confirm-cdek.svg" alt="svg">
                  </div>
                  <div class="right-org__item-inner">
                     <div class="right-org__item-name">Доставка в пункт выдачи СДЭК: (1-2 раб. дня)
                     </div>
                     <div class="right-org__item-info">
                        <span>Адрес ПВЗ:</span>
                        <span>Примерное время доставки:</span>1-2 раб. дня <br>
                        <span>Срок хранения в ПВЗ:</span> 7 дней
                     </div>
                     <select name="call-request__input-question" required>
                        <option value="">Выберите пункт выдачи</option>
                        <option value="first-question">1-й пункт</option>
                        <option value="second-question">2-й пункт</option>
                        <option value="third-question">3-й пункт</option>
                     </select>
                     <div class="right-org__item-price"><a href="#">Выбрать пункт выдачи на карте</a>
                        <div class="delivery-price"><?php echo wc_price( $methods['flat_rate:2']->cost ); ?></div>
                     </div>
                  </div>
               </div>
               <div class="right-org__item right-org__item-delivery right-org__item-2">
                  <div class="right-org__item-img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/confirm-cdek.svg" alt="svg">
                  </div>
                  <div class="right-org__item-inner">
                     <div class="right-org__item-name">Доставка в постамат СДЭК: (1-2 раб. дня)
                     </div>
                     <div class="right-org__item-info">
                        <span>Адрес ПВЗ:</span>
                        <span>Примерное время доставки:</span>1-2 раб. дня <br>
                        <span>Срок хранения в постамате:</span> 3 дня
                     </div>
                     <select name="call-request__input-question" required>
                        <option value="">Выберите адрес постамата</option>
                        <option value="first-question">1-й адрес</option>
                        <option value="second-question">2-й адрес</option>
                        <option value="third-question">3-й адрес</option>
                     </select>
                     <div class="right-org__item-price"><a href="#">Выбрать пункт выдачи на карте</a>
                        <div class="delivery-price"><?php echo wc_price( $methods['flat_rate:2']->cost ); ?></div>
                     </div>
                  </div>
               </div>
               <div class="right-org__item right-org__item-delivery right-org__item-2">
                  <div class="right-org__item-img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/confirm-cdek.svg" alt="svg">
                  </div>
                  <div class="right-org__item-inner">
                     <div class="right-org__item-name">Доставка курьером СДЭК в г. Москва (1-2 раб. дня)
                     </div>
                     <div class="right-org__item-info">
                        <span>Примерное время доставки:</span> 1-2 раб. дня
                     </div>
                     <div class="right-org__item-price">
                        <div class="delivery-price"><?php echo wc_price( $methods['flat_rate:3']->cost ); ?></div>
                     </div>
                  </div>
               </div>
               <div class="right-org__title">
                  <div>ЯНДЕКС ДОСТАВКА</div><img src="<?php echo get_template_directory_uri() ?>/img/confirm-ya.svg"
                     alt="brand">
               </div>
               <div class="right-org__item right-org__item-delivery">
                  <div class="right-org__item-img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/confirm-ya.svg" alt="svg">
                  </div>
                  <div class="right-org__item-inner">
                     <div class="right-org__item-name">Доставка в пункт выдачи: (1-2 раб. дня)
                     </div>
                     <select name="call-request__input-question" required>
                        <option value="">Выберите пункт выдачи</option>
                        <option value="first-question">1-й адрес</option>
                        <option value="second-question">2-й адрес</option>
                        <option value="third-question">3-й адрес</option>
                     </select>
                     <div class="right-org__item-price"><a href="#">Выбрать пункт выдачи на карте</a>
                        <div class="delivery-price"><?php echo wc_price( $methods['flat_rate:2']->cost ); ?></div>
                     </div>
                  </div>
               </div>
               <div class="right-org__item right-org__item-delivery">
                  <div class="right-org__item-img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/confirm-ya.svg" alt="svg">
                  </div>
                  <div class="right-org__item-inner">
                     <div class="right-org__item-name">Экспресс-доставка (срочно или в течение дня)
                     </div>
                     <div class="right-org__item-price">
                        <div class="delivery-price"><?php echo wc_price( $methods['flat_rate:4']->cost ); ?></div>
                     </div>
                  </div>
               </div>
               <div class="right-org__item right-org__item-delivery">
                  <div class="right-org__item-img">
                     <img src="<?php echo get_template_directory_uri() ?>/img/confirm-ya.svg" alt="svg">
                  </div>
                  <div class="right-org__item-inner">
                     <div class="right-org__item-name">Доставка курьером Яндекс: (1-2 раб. дня)
                     </div>
                     <div class="right-org__item-price">
                        <div class="delivery-price"><?php echo wc_price( $methods['flat_rate:5']->cost ); ?></div>
                     </div>
                  </div>
               </div>
               <div class="right-form__block main-content--title">оплата</div>
               <div class="right-org__item-wrapper">
                  <div class="right-org__item right-org__item-pay right-org__item--active">
                     <div class="right-org__item-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/confirm-visa.svg" alt="svg">
                     </div>
                     <div class="right-org__item-inner">
                        <div class="right-org__item-name">Онлайн оплата картами <br> Visa, MasterCard, МИР
                        </div>
                     </div>
                  </div>
                  <div class="right-org__item right-org__item-pay">
                     <div class="right-org__item-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/confirm-sbp.svg" alt="svg">
                     </div>
                     <div class="right-org__item-inner">
                        <div class="right-org__item-name">СБП (Система быстрых платежей)
                        </div>
                     </div>
                  </div>
                  <div class="right-org__item right-org__item-pay">
                     <div class="right-org__item-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/confirm-tbank.svg" alt="svg">
                     </div>
                     <div class="right-org__item-inner">
                        <div class="right-org__item-name">T-Pay
                        </div>
                     </div>
                  </div>
                  <div class="right-org__item right-org__item-pay">
                     <div class="right-org__item-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/confirm-consult.svg" alt="svg">
                     </div>
                     <div class="right-org__item-inner">
                        <div class="right-org__item-name"><span>Оплата после бесплатной <br> консультации
                              менеджера</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="main-comment">
         <div class="main-comment__title">Комментарий к заказу</div>
         <input type="text" placeholder="Ваши пожелания к заказу" class="main-comment__input input">
         <div class="main-content--title main-comment__title">подтверждение и оплата заказа </div>
         <div class="main-comment-items__top">
            <div class="main-comment-item__top">
               <img src="<?php echo get_template_directory_uri() ?>/img/confirm-svg.svg" alt="svg">
            </div>
            <div class="main-comment-item__top">Наименование</div>
            <div class="main-comment-item__top">Цена</div>
            <div class="main-comment-item__top">Кол-во</div>
            <div class="main-comment-item__top">Сумма</div>
         </div>
         <div class="main-comment-items">
            <?php
            $cart_items = WC()->cart->get_cart();

            if ( ! empty( $cart_items ) ) :
               foreach ( $cart_items as $cart_item_key => $cart_item ) :
                  $product = $cart_item['data'];
                  $quantity = $cart_item['quantity'];
                  $product_id = $product->get_id();

                  $product_name = $product->get_name();
                  $product_img = wp_get_attachment_url( $product->get_image_id() );

                  $current_price = wc_get_price_to_display( $product );
                  $regular_price = $product->get_regular_price();

                  $attributes = $product->get_attributes();
                  $weight = '';
                  if ( isset($attributes['obem']) ) {
                        $weight = $attributes['obem'];
                  }
               ?>
            <div class="main-comment-item">
               <div class="main-comment-item__img">
                  <img src="<?php echo esc_url($product_img); ?>" alt="<?php echo esc_attr($product_name); ?>">
               </div>
               <div class="main-comment-item__name">
                  <?php echo esc_html($product_name); ?>
                  <span class="item-weight-bottom"><?php echo esc_html($weight); ?></span>
               </div>
               <div class="main-comment-item__price">
                  <div class="main-comment-item__price-current">
                     <div class="result-price-current" data-unit-price="<?php echo esc_attr($current_price); ?>">
                        <?php echo wc_price($current_price); ?>
                     </div>
                  </div>
                  <?php if ($regular_price > $current_price) : ?>
                  <div class="main-comment-item__price-sale"><?php echo wc_price($regular_price); ?></div>
                  <?php endif; ?>
               </div>
               <div class="main-comment-item__amount">
                  <div class="item-result-amount"><?php echo esc_html($quantity); ?></div> шт.
               </div>
               <div class="main-comment-item__price">
                  <div class="main-comment-item__price-current">
                     <div class="result-price-total"><?php echo wc_price($current_price * $quantity); ?></div>
                  </div>
                  <?php if ($regular_price > $current_price) : ?>
                  <div class="main-comment-item__price-sale"><?php echo wc_price($regular_price); ?></div>
                  <?php endif; ?>
               </div>
            </div>
            <?php endforeach;
else : ?>
            <p>Корзина пуста</p>
            <?php endif; ?>
         </div>
         <div class="main-comment__finish">
            <div class="main-comment__price main-comment__price-first">
               <div class="finish-text">Итого</div>
               <div class="finish-dots">
                  .................................................................................................................
               </div>
               <div class="finish-price">
                  <div class="final-price">1111</div>
               </div>
            </div>
            <div class="main-comment__price main-comment__price-delivery">
               <div class="finish-text">Доставка в пункт выдачи 5Post</div>
               <div class="finish-dots">
                  .................................................................................................................
               </div>
               <div class="finish-price">
                  <div class="final-price-delivery">Бесплатно</div>
               </div>
            </div>
            <div class="main-comment__price main-comment__price-second">
               <div class="finish-text">К оплате</div>
               <div class="finish-dots">
                  .................................................................................................................
               </div>
               <div class="finish-price">
                  <div class="final-price-total">5832</div>
               </div>
            </div>
            <form method="post" action="<?php echo wc_get_checkout_url(); ?>">
               <input type="hidden" name="order_comments" id="custom_order_comment">
               <label class="custom-checkbox">
                  <input type="checkbox" class="main-quest-request__left-input input-check" required>
                  Я ознакомлен(а) и согласен(а) с Политикой конфиденциальности
               </label>
               <button class="main-comment__button button-anim">
                  <span class="button-text">отправить</span>
                  <span class="button-decor">
                     <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z" fill="#00582A"
                           fill-opacity="1.000000" fill-rule="nonzero" />
                     </svg>
                  </span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="decor">
                  </span>
               </button>
            </form>
         </div>
      </div>
   </div>
</main>

<?php get_footer(); ?>