<?php
/*
Template Name: Бренды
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
         <div class="location-text location-slesh">/</div>
         <a href="<?php echo home_url('/catalog/'); ?>" class="location-text location-current">Каталог</a>
         <div class="location-slesh">/</div>
         <a href="<?php echo home_url('/brands/'); ?>" class="location-text location-current">Бренды</a>
      </div>
      <h2 class="main-title">Бренды</h2>
      <a href="<?php echo home_url('/catalog/'); ?>" class="home-button button-anim">
         <span class="button-text">вернуться к каталогу</span>
         <span class="button-decor">
            <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"
               xmlns:xlink="http://www.w3.org/1999/xlink">
               <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z" fill="#F0EEEE"
                  fill-opacity="1.000000" fill-rule="nonzero" />
            </svg>
         </span>
         <span class="button-arrow">
            <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
               xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
               <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A" stroke-opacity="1.000000"
                  stroke-width="2.000000" stroke-linejoin="round" stroke-linecap="round" />
            </svg>
         </span>
      </a>
      <div class="main-brands">
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-1.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-2.png" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-3.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-4.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-1.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-2.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-3.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-4.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-1.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-2.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-3.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-4.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-1.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-2.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-3.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
         <div class="main-brands__item">
            <div class="item-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/brand-4.svg" alt="brand-logo">
            </div>
            <div class="item-name">Название бренда</div>
            <div class="item-bottom">
               <div class="item-bottom__inner">
                  <div class="item-bottom__inner-amount">25 товаров</div>
                  <a href="<?php echo home_url('/catalog/'); ?>" class="item-bottom__inner-link">Каталог товаров бренда</a>
               </div>
               <a href="<?php echo home_url('/brand-page/'); ?>" class="item-bottom__button">
                  <svg width="16.583008" height="16.591309" viewBox="0 0 16.583 16.5913" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <path d="M15.58 8.29L1 8.29M8.29 15.58L15.58 8.29L8.29 1" stroke="#00582A"
                        stroke-opacity="1.000000" stroke-width="2.000000" stroke-linejoin="round"
                        stroke-linecap="round" />
                  </svg>
               </a>
            </div>
         </div>
      </div>
      <div class="main-content__brands">
         <div class="main-content__brands-title main-title">алфавитный указатель</div>
         <div class="brand-grid">
            <div class="brand-column">
               <strong>0-9</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">137 Degrees</a>

               <strong>А</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">АЕВИТ</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Академия Т</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Акулий жир</a>

               <strong>В</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Вербена</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Витамир</a>
               <strong>Д</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Доктор море</a>
               <strong>Е</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Едим с пользой</a>
               <strong>З</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Золотой лен</a>
            </div>
            <div class="brand-column">
               <strong>Л</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Леовит</a>

               <strong>О</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Океанол</a>

               <strong>П</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Пища богов</a>
               <strong>С</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Скорая помощь</a>
               <strong>У</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">УНИК</a>
               <strong>Х</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Хелинорм</a>
               <strong>Э</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Эвалар</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Эксидермр</a>
            </div>
            <div class="brand-column">
               <strong>A</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Alerana</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">ANTI-AGE</a>

               <strong>E</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Ecolatier</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Elemax</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Elmex</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">ERZIG</a>

               <strong>K</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Kaine</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">KERASYS</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">King Island</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">KLAIRS</a>
               <strong>M</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">MAE PLOY</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Marbella</a>
            </div>
            <div class="brand-column">
               <strong>O</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">OBLEPIKHA SIBERICA</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Ollin Professional</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Open face</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">ORA2</a>

               <strong>R</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">R.O.C.S.</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Rexona</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">Roi Thai</a>

               <strong>S</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Sanita</a>
               <a href="<?php echo home_url('/brand-page/'); ?>">SHARY</a>
               <strong>W</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">Weleda</a>
               <strong>Z</strong>
               <a href="<?php echo home_url('/brand-page/'); ?>">ZEITUN</a>
            </div>
         </div>
      </div>
   </div>
</main>

<?php get_footer(); ?>