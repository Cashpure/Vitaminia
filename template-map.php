<?php
/*
Template Name: Навигация по магазину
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
         <a href="<?php echo home_url('/map/'); ?>" class="location-current">Карта сайта</a>
      </div>
      <h2 class="main-title">Карта сайта</h2>
      <button class="home-button button-anim">
         <span class="button-text">НА ГЛАВНУЮ</span>
         <span class="button-decor">
            <svg width="40.000000" height="40.000000" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"
               xmlns:xlink="http://www.w3.org/1999/xlink">
               <path d="M0 0C15.92 16.63 24.69 17.01 40 0L40 40C24.05 24.72 15.31 25.49 0 40L0 0Z" fill="#F0EEEE"
                  fill-opacity="1.000000" fill-rule="nonzero" />
            </svg>
         </span>
         <span class="button-arrow">
            <img src="<?php echo get_template_directory_uri() ?>/img/home-svg.svg" alt="svg">
         </span>
      </button>
      <div class="main-content">
         <div class="main-content__left">
            <div class="main-content__left main-content__block">
               <div class="main-content__left-title main-title">Каталог</div>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-link__big">Витамины</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Мультивитамины</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Для женщин</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Для мужчин</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Омега-3</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Витамин С</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Цинк</a>
            </div>
            <div class="main-content__left main-content__block">
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-link__big">БАДы</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Хлорофилл</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Спирулина</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Куркумин</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Хлорофилл</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Спирулина</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Куркумин</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Хлорофилл</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Спирулина</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Куркумин</a>
            </div>
            <div class="main-content__left main-content__block">
               <a href="<?php echo home_url('/best/'); ?>" class="main-link__big">Бестселлеры</a>
               <a href="<?php echo home_url('/new/'); ?>" class="main-link__big">Новинки</a>
               <a href="<?php echo home_url('/sales/'); ?>" class="main-link__big">Акционные товары</a>
            </div>
         </div>

         <div class="main-content__mid">
            <div class="main-content__mid main-content__block">
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-link__big">Спортивное питание</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-link">Л-карнитин</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-link">Протеины</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-link">Гейнер</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-link">Креатин</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-link">Аминокислоты</a>
            </div>
         </div>
         <div class="main-content__right">
            <div class="main-content__right main-content__block">
               <div class="main-content__left-title main-title">Страницы</div>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Мультивитамины</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Как сделать заказ</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Доставка и оплата</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Оптовый прайс-лист</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Политика конфиденциальности и оферта</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Пользовательское соглашение</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Карта сайта</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">О компании</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Контакты</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Статьи и новости</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Отзывы о товарах</a>
            </div>
            <div class="main-content__right main-content__block">
               <div class="main-content__left-title main-title">Личный кабинет</div>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Вход</a>
               <a href="<?php echo home_url('/catalog/'); ?>" class="main-content__left-link main-link">Создать новую учетную запись</a>
            </div>
         </div>
      </div>
      <div class="main-content__brands">
         <div class="main-content__brands-title main-title">Бренды</div>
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