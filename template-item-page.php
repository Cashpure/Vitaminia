<?php
/*
Template Name: Страница товара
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
         <a href="<?php echo home_url('/catalog/'); ?>" class="location-text location-current">Каталог</a>
         <div class="location-slesh">/</div>
         <a href="<?php echo home_url('/item-page/'); ?>" class="location-text location-current">Дейли Витс, 100 таблеток, NOW, годен до 08.2025</a>
      </div>
      <div class="main-item">
         <div class="main-item__left">
            <div class="swiper main-slider">
               <div class="swiper-wrapper">
                  <div class="swiper-slide">
                     <div class="swiper-slide__sale">
                        <div class="swiper-slide__sale-text">-20%</div>
                     </div>
                     <div class="swiper-slide__heart">
                        <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                              stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </div>
                     <img src="<?php echo get_template_directory_uri() ?>/img/item-page-1.png" alt="товар" />
                  </div>
                  <div class="swiper-slide"><img src="<?php echo get_template_directory_uri() ?>/img/item-page-1.png" alt="товар" /></div>
                  <div class="swiper-slide"><img src="<?php echo get_template_directory_uri() ?>/img/item-page-1.png" alt="товар" /></div>
                  <div class="swiper-slide"><img src="<?php echo get_template_directory_uri() ?>/img/item-page-1.png" alt="товар" /></div>
                  <div class="swiper-slide"><img src="<?php echo get_template_directory_uri() ?>/img/item-page-1.png" alt="товар" /></div>
               </div>
            </div>
            <div class="swiper thumb-slider">
               <div class="swiper-wrapper">
                  <div class="swiper-slide"><img src="<?php echo get_template_directory_uri() ?>/img/item-page-1.png" alt="товар" /></div>
                  <div class="swiper-slide"><img src="<?php echo get_template_directory_uri() ?>/img/item-page-1.png" alt="товар" /></div>
                  <div class="swiper-slide"><img src="<?php echo get_template_directory_uri() ?>/img/item-page-1.png" alt="товар" /></div>
                  <div class="swiper-slide"><img src="<?php echo get_template_directory_uri() ?>/img/item-page-1.png" alt="товар" /></div>
                  <div class="swiper-slide"><img src="<?php echo get_template_directory_uri() ?>/img/item-page-1.png" alt="товар" /></div>
               </div>
            </div>
         </div>
         <div class="main-item__right">
            <div class="main-item__right-title">Дейли Витс, 100 таблеток, NOW, годен до 08.2025</div>
            <div class="main-item__right-mid">
               <div class="mid-left">
                  <div class="mid-left__rate">
                     <div class="mid-left__rate-number">4,9</div>
                     <div class="mid-left__rate-star">
                        <img src="<?php echo get_template_directory_uri() ?>/img/star.svg" alt="star-rate">
                     </div>
                     <div class="mid-left__rate-amount">5 отзывов</div>
                  </div>
                  <div class="mid-left__info">
                     <div class="mid-left__info-title">О товаре</div>
                     <div class="mid-left__info-text">Натуральный комплекс, который содержит 28 активных
                        компонентов, а также такие вещества, как ликопин и лютеин</div>
                     <div class="mid-left__info-1 left__info">
                        <span>Объем:</span>80 г.
                     </div>
                     <div class="mid-left__info-2 left__info">
                        <span>Упаковка:</span>100 таблеток
                     </div>
                     <div class="mid-left__info-3 left__info">
                        <span>Изготовитель:</span><a href="<?php echo home_url('/brands/'); ?>">NOW</a>
                     </div>
                     <div class="mid-left__info-4 left__info">
                        <span>Цели продукта: </span><a href="#">Витамины, Общеукрепляющее</a>
                     </div>
                     <div class="mid-left__info-5 left__info">
                        <span>Похожие товары в разделе:</span><a href="<?php echo home_url('/catalog/'); ?>">Мультивитамины</a>
                     </div>
                  </div>
               </div>
               <div class="mid-right">
                  <div class="mid-right__block">
                     <div class="mid-right__block-price">
                        <div class="current-price">1 944 руб.</div>
                        <div class="sale-price">3 240 руб.</div>
                     </div>
                     <div class="mid-right__block-have"><span>Наличие:</span>1 265 шт.</div>
                     <div class="mid-right__block-amount">
                        <div class="amount-text">Количество:</div>
                        <div class="amount-clicker">
                           <div class="amount-clicker__minus"></div>
                           <div class="amount-clicker__number">1</div>
                           <div class="amount-clicker__plus"></div>
                        </div>
                     </div>
                     <button class="mid-right__block-add button-anim">
                        <span class="button-text">в корзину</span>
                        <span class="button-decor">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                 fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                        <span class="button-arrow">
                           <svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                 fill="#FFF" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                     </button>
                     <button class="mid-right__block-confirm">
                        <span class="button-text">заказ в 1 клик</span>
                        <span class="button-arrow">
                           <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
                        </span>
                     </button>
                  </div>
               </div>
            </div>
            <div class="main-item__right-bot">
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
         <li class="main-block-1__left-item me-link">
            <div class="main-block-1__item-dot"></div>
            <div class="main-block-1__item-link main-block-1__item-link-delivery me-link__child">Характеристики</div>
         </li>
         <li class="main-block-1__left-item me-link">
            <div class="main-block-1__item-dot"></div>
            <div class="main-block-1__item-link main-block-1__item-link-addresses me-link__child">Доставка
               и оплата</div>
         </li>
         <li class="main-block-1__left-item me-link">
            <div class="main-block-1__item-dot"></div>
            <div class="main-block-1__item-link main-block-1__item-link-feedback me-link__child">Отзывы
            </div>
         </li>
      </ul>
      <div class="item item-description">
         <div class="item-description__title">now foods daily vits</div>
         <div class="item-description__text">При сегодняшнем изобилии полуфабрикатов и быстром темпе жизни многие
            из нас не получают рекомендуемой дневной нормы витаминов, минералов и других питательных веществ.
            Набор витаминов может помочь заполнить области, недостающие в наших диетах, и он был сформулирован,
            чтобы обеспечить широкий диапазон питания. "Daily vits" используется для восполнения и профилактики
            недостатка в организме жизненно важных витаминов, минералов, микроэлементов, лютеина и ликопина, а
            также повышение сопротивляемости заболеваниям.</div>
         <div class="item-description__block">
            <div class="item-description__block-text">
               <span>Биологически активная добавка (БАД). Не является лекарственным средством.
                  Товар соответствует требованиям ТР ТС 021/2011 и ТР ТС 022/2011.</span>
               СоГР RU.77.99.01.003.Е.002472.02.15 от 04.02.2015
            </div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Способ применения</div>
            <div class="item-description__paragraph-text">По 1 таблетке в день во время еды.</div>
            <div class="item-description__paragraph-text">
               <span>Противопоказания:</span> не применять лицам с высокой чувствительностью к компонентам БАД и
               имеющимися аллергическими реакциями.
            </div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Состав</div>
            <div class="item-description__paragraph-text">бета-каротин 1,000 МЕ, Витамин A 4,000 МЕ, витамин C
               (как аскорбиновая кислота) 60 мг, витамин D (как эргокальциферол) 100 МЕ, витамин E из d-альфа
               Токоферол в комплексе с янтарной кислотой 30 МЕ, тиамин (витамин В1) 1.5 мг, рибофлавин (витамин
               В2) 1.7 мг, ниацин 20 мг, витамин B-6 (как пиридоксин HCI) 2 мг, фолиевая кислота 400 мкг, витамин
               B-12 (как цианокобаламин) 6 мкг, биотин 300 мкг, пантотеновая кислота 10 мг, кальций 150 мг, железо
               (хелатированное аминокислотой) 9 мг, йод (из водорослей) 150 мкг, магний (хелатированный
               аминокислотой) 75 мг, цинк (хелатированный аминокислотой) 15 мг, селен (селенметионин) 35 мкг, медь
               (хелатированный аминокислотой) 1 мг, марганец (хелатированный аминокислотой) 2 мг, хром
               (хелатированный аминокислотой) (Chelavite®) 60 мкг, молибден (хелатированный аминокислотой) 35 мкг,
               калий (хелатированный аминокислотой) 40 мг, бор (цитрат бора) 150 мкг, лютеин 100 мкг, ликопин
               (экстракт натуральных томатов) 100 мкг, ванадий (сульфат ванадия) 10 мкг, целлюлоза, стеариновая
               кислота (растительного происхождения), стеарат магния (растительного происхождения), растительная
               оболочка и кремнезем, соевые производные</div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Срок годности</div>
            <div class="item-description__paragraph-text">36 месяцев</div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Годен до</div>
            <div class="item-description__paragraph-text">2025-08-01</div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Условия хранения</div>
            <div class="item-description__paragraph-text">Хранить в сухом, защищенном от света и недоступном для
               детей месте при температуре не выше 25°С.</div>
         </div>
         <div class="item-description__paragraph">
            <div class="item-description__paragraph-title">Производитель</div>
            <div class="item-description__paragraph-text">NOW FOODS, США</div>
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
            <a href="#" class="main-block-2__top-button button-wathc-all">
               <div class="button-text">Смотреть все</div>
               <div class="button-arrow">
                  <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
               </div>
            </a>
         </div>
         <div class="main-block-2__slider">
            <div class="swiper swiper-2">
               <!-- Additional required wrapper -->
               <div class="swiper-wrapper swiper-wrapper-2">
                  <!-- Slides -->
                  <div class="swiper-slide swiper-slide-2">
                     <div class="slide-2-heart">
                        <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                              stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </div>
                     <div class="slide-2-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                     </div>
                     <div class="slide-2-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость, 30 мл
                     </div>
                     <div class="slide-2-rate">
                        <div class="rate-avg">4,9</div>
                        <div class="rate-star">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                        </div>
                        <div class="rate-comments">5 отзывов</div>
                     </div>
                     <div class="slide-2-price">
                        <div class="current-price">990 руб.</div>
                        <div class="sale-price">1190 руб.</div>
                     </div>
                     <button class="slide-2-button cart-button button-anim">
                        <span class="button-text cart-button__text">в корзину</span>
                        <span class="button-decor">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                 fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                        <span class="button-arrow">
                           <svg width="24.000000" height="24.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                 fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                     </button>
                  </div>
                  <div class="swiper-slide swiper-slide-2">
                     <div class="slide-2-discount">20%</div>
                     <div class="slide-2-heart">
                        <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                              stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </div>
                     <div class="slide-2-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-2.png" alt="Товар">
                     </div>
                     <div class="slide-2-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость, 30 мл
                     </div>
                     <div class="slide-2-rate">
                        <div class="rate-avg">4,9</div>
                        <div class="rate-star">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                        </div>
                        <div class="rate-comments">5 отзывов</div>
                     </div>
                     <div class="slide-2-price">
                        <div class="current-price">990 руб.</div>
                        <div class="sale-price">1190 руб.</div>
                     </div>
                     <button class="slide-2-button cart-button button-anim">
                        <span class="button-text cart-button__text">в корзину</span>
                        <span class="button-decor">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                 fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                        <span class="button-arrow">
                           <svg width="24.000000" height="24.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                 fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                     </button>
                  </div>
                  <div class="swiper-slide swiper-slide-2">
                     <div class="slide-2-heart">
                        <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                              stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </div>
                     <div class="slide-2-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-3.png" alt="Товар">
                     </div>
                     <div class="slide-2-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость, 30 мл
                     </div>
                     <div class="slide-2-rate">
                        <div class="rate-avg">4,9</div>
                        <div class="rate-star">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                        </div>
                        <div class="rate-comments">5 отзывов</div>
                     </div>
                     <div class="slide-2-price">
                        <div class="current-price">990 руб.</div>
                        <div class="sale-price">1190 руб.</div>
                     </div>
                     <button class="slide-2-button cart-button button-anim">
                        <span class="button-text cart-button__text">в корзину</span>
                        <span class="button-decor">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                 fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                        <span class="button-arrow">
                           <svg width="24.000000" height="24.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                 fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                     </button>
                  </div>
                  <div class="swiper-slide swiper-slide-2">
                     <div class="slide-2-heart">
                        <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                              stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </div>
                     <div class="slide-2-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-3.png" alt="Товар">
                     </div>
                     <div class="slide-2-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость, 30 мл
                     </div>
                     <div class="slide-2-rate">
                        <div class="rate-avg">4,9</div>
                        <div class="rate-star">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                        </div>
                        <div class="rate-comments">5 отзывов</div>
                     </div>
                     <div class="slide-2-price">
                        <div class="current-price">990 руб.</div>
                        <div class="sale-price">1190 руб.</div>
                     </div>
                     <button class="slide-2-button cart-button button-anim">
                        <span class="button-text cart-button__text">в корзину</span>
                        <span class="button-decor">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                 fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                        <span class="button-arrow">
                           <svg width="24.000000" height="24.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                 fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                     </button>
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
            <!-- If we need navigation buttons -->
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
               <!-- Additional required wrapper -->
               <div class="swiper-wrapper swiper-wrapper-6">
                  <!-- Slides -->
                  <div class="swiper-slide swiper-slide-6">
                     <div class="slide-6-heart">
                        <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                              stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </div>
                     <div class="slide-6-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-1.png" alt="Товар">
                     </div>
                     <div class="slide-6-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость, 30 мл
                     </div>
                     <div class="slide-6-rate">
                        <div class="rate-avg">4,9</div>
                        <div class="rate-star">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                        </div>
                        <div class="rate-comments">5 отзывов</div>
                     </div>
                     <div class="slide-6-price">
                        <div class="current-price">990 руб.</div>
                        <div class="sale-price">1190 руб.</div>
                     </div>
                     <button class="slide-6-button cart-button button-anim">
                        <span class="button-text cart-button__text">в корзину</span>
                        <span class="button-decor">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                 fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                        <span class="button-arrow">
                           <svg width="24.000000" height="24.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                 fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                     </button>
                  </div>
                  <div class="swiper-slide swiper-slide-6">
                     <div class="slide-6-discount">20%</div>
                     <div class="slide-6-heart">
                        <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                              stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </div>
                     <div class="slide-6-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-2.png" alt="Товар">
                     </div>
                     <div class="slide-6-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость, 30 мл
                     </div>
                     <div class="slide-6-rate">
                        <div class="rate-avg">4,9</div>
                        <div class="rate-star">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                        </div>
                        <div class="rate-comments">5 отзывов</div>
                     </div>
                     <div class="slide-6-price">
                        <div class="current-price">990 руб.</div>
                        <div class="sale-price">1190 руб.</div>
                     </div>
                     <button class="slide-6-button cart-button button-anim">
                        <span class="button-text cart-button__text">в корзину</span>
                        <span class="button-decor">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                 fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                        <span class="button-arrow">
                           <svg width="24.000000" height="24.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                 fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                     </button>
                  </div>
                  <div class="swiper-slide swiper-slide-6">
                     <div class="slide-6-heart">
                        <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                              stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </div>
                     <div class="slide-6-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-3.png" alt="Товар">
                     </div>
                     <div class="slide-6-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость, 30 мл
                     </div>
                     <div class="slide-6-rate">
                        <div class="rate-avg">4,9</div>
                        <div class="rate-star">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                        </div>
                        <div class="rate-comments">5 отзывов</div>
                     </div>
                     <div class="slide-6-price">
                        <div class="current-price">990 руб.</div>
                        <div class="sale-price">1190 руб.</div>
                     </div>
                     <button class="slide-6-button cart-button button-anim">
                        <span class="button-text cart-button__text">в корзину</span>
                        <span class="button-decor">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                 fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                        <span class="button-arrow">
                           <svg width="24.000000" height="24.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                 fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                     </button>
                  </div>
                  <div class="swiper-slide swiper-slide-6">
                     <div class="slide-6-heart">
                        <svg width="40.000000" height="40.000000" viewBox="0 0 35 35" fill="none"
                           xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                           <path
                              d="M4.37 12.46C4.37 20.59 17.5 29.89 17.5 29.89C17.5 29.89 30.62 20.59 30.62 12.46C30.62 7.42 27.52 5.1 23.69 5.1C20.98 5.1 18.63 6.76 17.5 9.17C16.36 6.76 14.01 5.1 11.3 5.1C7.47 5.1 4.37 8.39 4.37 12.46Z"
                              stroke="#00582A" stroke-opacity="1.000000" stroke-width="1.500000"
                              stroke-linejoin="round" />
                        </svg>
                     </div>
                     <div class="slide-6-img">
                        <img src="<?php echo get_template_directory_uri() ?>/img/slide-2-3.png" alt="Товар">
                     </div>
                     <div class="slide-6-description">BioExpert, «Экстракт ацеролы DreamWell», жидкость, 30 мл
                     </div>
                     <div class="slide-6-rate">
                        <div class="rate-avg">4,9</div>
                        <div class="rate-star">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="star-rate">
                        </div>
                        <div class="rate-comments">5 отзывов</div>
                     </div>
                     <div class="slide-6-price">
                        <div class="current-price">990 руб.</div>
                        <div class="sale-price">1190 руб.</div>
                     </div>
                     <button class="slide-6-button cart-button button-anim">
                        <span class="button-text cart-button__text">в корзину</span>
                        <span class="button-decor">
                           <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z"
                                 fill="#F0EEEE" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                        <span class="button-arrow">
                           <svg width="24.000000" height="24.000000" viewBox="0 0 35 35" fill="none"
                              xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                              <path
                                 d="M23.33 26.25C24.1 26.25 24.84 26.55 25.39 27.1C25.94 27.65 26.25 28.39 26.25 29.16C26.25 29.94 25.94 30.68 25.39 31.22C24.84 31.77 24.1 32.08 23.33 32.08C22.55 32.08 21.81 31.77 21.27 31.22C20.72 30.68 20.41 29.94 20.41 29.16C20.41 28.39 20.72 27.65 21.27 27.1C21.81 26.55 22.55 26.25 23.33 26.25ZM23.33 27.7C22.94 27.7 22.57 27.86 22.3 28.13C22.02 28.4 21.87 28.77 21.87 29.16C21.87 29.55 22.02 29.92 22.3 30.19C22.57 30.47 22.94 30.62 23.33 30.62C23.72 30.62 24.09 30.47 24.36 30.19C24.63 29.92 24.79 29.55 24.79 29.16C24.79 28.77 24.63 28.4 24.36 28.13C24.09 27.86 23.72 27.7 23.33 27.7ZM10.2 26.25C10.98 26.25 11.72 26.55 12.27 27.1C12.81 27.65 13.12 28.39 13.12 29.16C13.12 29.94 12.81 30.68 12.27 31.22C11.72 31.77 10.98 32.08 10.2 32.08C9.43 32.08 8.69 31.77 8.14 31.22C7.59 30.68 7.29 29.94 7.29 29.16C7.29 28.39 7.59 27.65 8.14 27.1C8.69 26.55 9.43 26.25 10.2 26.25ZM10.2 27.7C9.82 27.7 9.45 27.86 9.17 28.13C8.9 28.4 8.75 28.77 8.75 29.16C8.75 29.55 8.9 29.92 9.17 30.19C9.45 30.47 9.82 30.62 10.2 30.62C10.59 30.62 10.96 30.47 11.23 30.19C11.51 29.92 11.66 29.55 11.66 29.16C11.66 28.77 11.51 28.4 11.23 28.13C10.96 27.86 10.59 27.7 10.2 27.7ZM26.25 8.75L6.22 8.75L9.94 17.5L21.87 17.5C22.35 17.5 22.77 17.26 23.04 16.91L27.41 11.08C27.6 10.83 27.7 10.52 27.7 10.2C27.7 9.82 27.55 9.45 27.28 9.17C27 8.9 26.63 8.75 26.25 8.75ZM21.87 18.95L10.01 18.95L8.89 21.23L8.75 21.87C8.75 22.26 8.9 22.63 9.17 22.9C9.45 23.17 9.82 23.33 10.2 23.33L26.25 23.33L26.25 24.79L10.2 24.79C9.43 24.79 8.69 24.48 8.14 23.93C7.59 23.39 7.29 22.64 7.29 21.87C7.29 21.38 7.41 20.89 7.65 20.46L8.7 18.31L3.41 5.83L1.45 5.83L1.45 4.37L4.37 4.37L5.61 7.29L26.25 7.29C27.02 7.29 27.76 7.59 28.31 8.14C28.85 8.69 29.16 9.43 29.16 10.2C29.16 10.93 28.91 11.55 28.51 12.04L24.26 17.71C23.74 18.46 22.86 18.95 21.87 18.95Z"
                                 fill="#00582A" fill-opacity="1.000000" fill-rule="nonzero" />
                           </svg>
                        </span>
                     </button>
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
         </div>
      </div>
      <div class="item item-feedback item--disabled">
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
