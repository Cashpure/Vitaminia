<!doctype html>
<html <?php language_attributes(); ?>>

<head>
   <meta charset="<?php bloginfo('charset'); ?>">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="profile" href="https://gmpg.org/xfn/11">

   <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
   <?php wp_body_open(); ?>

   <div class="overlay"></div>
   <div class="cart-success">Товар добавлен в корзину!</div>
   <div class="favorite-success">Товар добавлен в избранное!</div>
   <?php if (isset($_GET['subscribed']) && $_GET['subscribed'] == 1): ?>
   <div class="subscription-success" id="subscription-success">
      Спасибо, подписка оформлена!
   </div>
   <?php endif; ?>
   <?php if (isset($_GET['call_sent']) && $_GET['call_sent'] == 1): ?>
   <div class="call-request-success" id="call-request-success">
      Спасибо! Ваша заявка отправлена, мы свяжемся с вами.
   </div>
   <?php endif; ?>
   <?php if (isset($_GET['quest_sent']) && $_GET['quest_sent'] == 1): ?>
   <div class="quest-request-success" id="quest-request-success">
      Спасибо! Ваше сообщение отправлено.
   </div>
   <?php endif; ?>
   <?php if (isset($_GET['mini_call_sent']) && $_GET['mini_call_sent'] == 1): ?>
   <div class="mini-call-success" id="mini-call-success">
      Спасибо! Мы скоро перезвоним.
   </div>
   <?php endif; ?>
   <div class="call-request">
      <div class="call-request__inner">
         <div class="call-request__cross"></div>
         <div class="call-request__title">заказать <br> обрытный звонок</div>
         <form action="" method="post" class="call-request__form">
            <input name="call_name" placeholder="Имя" type="text" class="call-request__input call-request__input-name input" required>
            <input name="call_phone" placeholder="Телефон" type="tel"
               class="call-request__input call-request__input-tel input input-phone" required>
            <input name="call_message" placeholder="Сообщение" type="text" class="call-request__input call-request__input-message input"
               required>
            <select name="call_question" required>
               <option value="">Ваш вопрос</option>
               <?php if( have_rows('call-request') ): ?>
               <?php while( have_rows('call-request') ): the_row(); 
                  $question = get_sub_field('call-request__question'); 
               ?>
               <?php if( !empty($question) ): ?>
               <option value="<?php echo esc_attr($question); ?>">
                  <?php echo esc_html($question); ?>
               </option>
               <?php endif; ?>
               <?php endwhile; ?>
               <?php endif; ?>
            </select>
            <label for="call-request__time" class="call-request__time">
               <?php the_field('call-request__time') ?>
            </label>
            <input id="call-request__time" class="input" type="time" name="callback_time" required>
            <button name="call_submit" type="submit" class="call-request__button button-anim">
               <span class="button-text">Перезвоните мне</span>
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
         <div class="call-request__privacy">Нажимая эту кнопку, Вы даете согласие на <a
               href="<?php echo home_url('/agree/'); ?>">обработку
               персональных
               данных</a></div>
      </div>
   </div>
   <div class="wrapper">
      <header class="header">
         <div class="header-top__wrapper">
            <div class="container">
               <div class="header-top">
                  <nav class="header-top__nav">
                     <ul class="header-top__nav-list">
                        <li class="header-top__nav-item">
                           <a href="<?php echo home_url('/about/'); ?>"
                              class="header-top__nav-link"><?php the_field('header-top__link-1') ?></a>
                        </li>
                        <li class="header-top__nav-item">
                           <a href="<?php echo home_url('/news/'); ?>"
                              class="header-top__nav-link"><?php the_field('header-top__link-2') ?></a>
                        </li>
                        <li class="header-top__nav-item">
                           <a href="<?php echo home_url('/product-reviews/'); ?>"
                              class="header-top__nav-link"><?php the_field('header-top__link-3') ?></a>
                        </li>
                     </ul>
                  </nav>
                  <div class="header-top__phone-wrapper">
                     <div class="header-top__phone-inner">
                        <div class="header-top__phone-text">Заказать звонок</div>
                        <img class="header-top__phone-svg"
                           src="<?php echo get_template_directory_uri() ?>/img/phone-icon.svg" alt="phone-icon">
                     </div>
                     <?php the_phone_link(); ?>
                  </div>
               </div>
            </div>
         </div>
         <div class="header-main">
            <div class="container">
               <div class="header-main__inner">
                  <a href="<?php echo home_url('/'); ?>" class="header-main__logo">
                     <img src="<?php echo get_template_directory_uri() ?>/img/Vitaminia_logo_01.png" alt="logo">
                  </a>
                  <div class="header-main__phone">
                     <div class="header-main__phone-icon">
                        <img src="<?php echo get_template_directory_uri() ?>/img/phone-icon.svg" alt="svg">
                     </div>
                     <?php the_phone_link('header-main__phone-number'); ?>
                  </div>
                  <div class="header-main__search search-block">
                     <input placeholder="Поиск по каталогу" type="text" class="header-main__searchbar catalog-search__input" id="product-search">
                     <div class="header-main__search-svg">
                        <img src="<?php echo get_template_directory_uri() ?>/img/search-green.svg" alt="svg">
                     </div>
                     <div class="search-results" id="search-results"></div>
                  </div>
                  <div class="header-main__links">
                     <a href="<?php echo home_url('/confirm/'); ?>" class="header-main__link header-main__link-cart">
                        <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                              fill="#7C7C7C" fill-opacity="1.000000" fill-rule="nonzero" />
                        </svg>
                        <div class="cart-number" style="display:none">0</div>
                     </a>
                     <a href="<?php echo home_url('/favorite/'); ?>" class="header-main__link header-main__link-fav">
                        <div class="favorite-count" style="display:none">0</div>
                        <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                              stroke="#7C7C7C" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </a>
                     <a href="<?php echo home_url('/me/'); ?>" class="header-main__link header-main__link-acc">
                        <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M28.73 29.83C29.01 29.55 29.16 29.18 29.16 28.8L29.16 26.98C29.17 22.89 23.37 19.68 17.5 19.68C11.62 19.68 5.83 22.89 5.83 26.98L5.83 28.8C5.83 29.18 5.98 29.55 6.26 29.83C6.53 30.1 6.9 30.26 7.29 30.26L27.7 30.26C28.09 30.26 28.46 30.1 28.73 29.83ZM22.35 12C22.09 12.64 21.7 13.22 21.21 13.71C20.72 14.2 20.14 14.58 19.51 14.85C18.87 15.11 18.19 15.25 17.5 15.25C16.81 15.25 16.12 15.11 15.48 14.85C14.85 14.58 14.27 14.2 13.78 13.71C13.29 13.22 12.9 12.64 12.64 12C12.38 11.36 12.24 10.68 12.24 9.99C12.24 8.6 12.79 7.26 13.78 6.27C14.76 5.29 16.1 4.73 17.5 4.73C18.89 4.73 20.23 5.29 21.21 6.27C22.2 7.26 22.75 8.6 22.75 9.99C22.75 10.68 22.62 11.36 22.35 12Z"
                              stroke="#7C7C7C" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </a>
                     <div class="catalog-main catalog-header">
                        <div class="catalog-text">Свернуть</div>
                        <div class="catalog-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/catalog-search.svg" alt="svg">
                        </div>
                     </div>
                  </div>
                  <button class="header-main__catalog">
                     <span class="header-main__catalog-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/catalog-search.svg" alt="svg">
                     </span>
                  </button>
               </div>
            </div>
         </div>
         <div class="header-bot">
            <div class="container">
               <div class="header-bot__inner">
                  <ul class="header-bot__list">
                     <li class="header-bot__item">
                        <a href="#" class="header-bot__link header-bot__link-catalog catalog-header">
                           <div class="catalog-arrow">
                              <svg width="12.316055" height="12.316162" viewBox="0 0 12.3161 12.3162" fill="none"
                                 xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                 <path id="Vector" d="M11.31 11.31L1 1M1 11.31L11.31 11.31L11.31 1" stroke="#00582A"
                                    stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                                    stroke-linecap="round" />
                              </svg>
                           </div>
                           <div class="catalog-text">Каталог</div>
                        </a>
                     </li>
                     <li class="header-bot__item">
                        <a href="<?php echo home_url('/catalog/'); ?>" class="header-bot__link">
                           <div class="catalog-text"><?php the_field('header-bot__link-1') ?></div>
                        </a>
                     </li>
                     <li class="header-bot__item">
                        <a href="<?php echo home_url('/catalog/'); ?>" class="header-bot__link">
                           <div class="catalog-text"><?php the_field('header-bot__link-2') ?></div>
                        </a>
                     </li>
                     <li class="header-bot__item">
                        <a href="<?php echo home_url('/catalog/'); ?>" class="header-bot__link">
                           <div class="catalog-text"><?php the_field('header-bot__link-3') ?></div>
                        </a>
                     </li>
                     <li class="header-bot__item">
                        <a href="<?php echo home_url('/best/'); ?>" class="header-bot__link">
                           <div class="catalog-text"><?php the_field('header-bot__link-4') ?></div>
                        </a>
                     </li>
                     <li class="header-bot__item">
                        <a href="#" class="header-bot__link">
                           <div class="catalog-text"><?php the_field('header-bot__link-5') ?></div>
                        </a>
                     </li>
                     <li class="header-bot__item">
                        <a href="<?php echo home_url('/sales/'); ?>" class="header-bot__link">
                           <div class="catalog-text"><?php the_field('header-bot__link-6') ?></div>
                        </a>
                     </li>
                     <li class="header-bot__item">
                        <a href="<?php echo home_url('/delivery/'); ?>" class="header-bot__link">
                           <div class="catalog-text"><?php the_field('header-bot__link-7') ?></div>
                        </a>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </header>
      <div class="catalog-menu">
         <div class="catalog-menu__title">КАТАЛОГ</div>
         <div class="catalog-menu__left">
            <div class="catalog-menu__block">
               <div class="catalog-menu__block-title catalog-title__acc"><span><?php the_field('catalog-title-1') ?></span>
                  <div class="title-decor">
                     <img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg" alt="svg">
                  </div>
               </div>
               <ul class="catalog-menu__block-list">
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/catalog/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-1') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/catalog/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-2') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/catalog/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-3') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/catalog/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-4') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/catalog/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-5') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/catalog/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-6') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/catalog/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-7') ?></a>
                  </li>
               </ul>
            </div>
            <div class="catalog-menu__block">
               <div class="catalog-menu__block-title catalog-title__acc"><span><?php the_field('catalog-title-2') ?></span>
                  <div class="title-decor">
                     <img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg" alt="svg">
                  </div>
               </div>
               <ul class="catalog-menu__block-list">
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-8') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-9') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-10') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-11') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-12') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-13') ?></a>
                  </li>
               </ul>
            </div>
            <div class="catalog-menu__block">
               <div class="catalog-menu__block-title catalog-title__acc"><span><?php the_field('catalog-title-3') ?></span>
                  <div class="title-decor">
                     <img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg" alt="svg">
                  </div>
               </div>
               <ul class="catalog-menu__block-list">
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-14') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-15') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-16') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-17') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-18') ?></a>
                  </li>
               </ul>
            </div>
            <div class="catalog-menu__block">
               <div class="catalog-menu__block-title catalog-title__acc"><span><?php the_field('catalog-title-4') ?></span>
                  <div class="title-decor">
                     <img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg" alt="svg">
                  </div>
               </div>
               <ul class="catalog-menu__block-list">
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-19') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-20') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-21') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-22') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-23') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-24') ?></a>
                  </li>
                  <li class="catalog-menu__block-item">
                     <a href="<?php echo home_url('/item-page/'); ?>" class="catalog-menu__block-link"><?php the_field('catalog-link-25') ?></a>
                  </li>
               </ul>
            </div>
            <div class="catalog-menu__block">
               <a href="<?php echo home_url('/brands/'); ?>"
                  class="catalog-menu__block-title catalog-menu__block-title-link"><?php the_field('catalog-link__big-1') ?></a>
               <a href="<?php echo home_url('/best/'); ?>"
                  class="catalog-menu__block-title catalog-menu__block-title-link"><?php the_field('catalog-link__big-2') ?></a>
               <a href="<?php echo home_url('/new/'); ?>"
                  class="catalog-menu__block-title catalog-menu__block-title-link"><?php the_field('catalog-link__big-3') ?></a>
               <a href="<?php echo home_url('/sales/'); ?>"
                  class="catalog-menu__block-title catalog-menu__block-title-link"><?php the_field('catalog-link__big-4') ?></a>
            </div>
         </div>
         <div class="catalog-menu__right">
            <a href="<?php echo home_url('/sales/'); ?>" class="catalog-menu__right-img-wrapper">
               <img alt="картинка товара" src="<?php the_field('catalog-block-1__img') ?>"
                  class="catalog-menu__right-img">
               <div class="catalog-menu__img-text"><?php the_field('catalog-block-1__text') ?></div>
               <div class="catalog-menu__img-title"><?php the_field('catalog-block-1__title') ?></div>
            </a>
            <a href="<?php echo home_url('/sales/'); ?>" class="catalog-menu__right-img-wrapper">
               <img alt="картинка товара" src="<?php the_field('catalog-block-2__img') ?>"
                  class="catalog-menu__right-img">
               <div class="catalog-menu__img-text"><?php the_field('catalog-block-2__text') ?></div>
               <div class="catalog-menu__img-title"><?php the_field('catalog-block-2__title') ?></div>
            </a>
         </div>
      </div>