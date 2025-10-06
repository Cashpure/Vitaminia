<?php
/*
Template Name: Страница регистрации и авторизации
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
         <a href="<?php echo home_url('/registr/'); ?>" class="location-current location-current-2 location-current--disabled">Авторизация</a>
      </div>
      <div class="registr">
         <div class="registr-top">
            <button class="registr-top__reg registr-button registr-button--active">регистрация</button>
            <button class="registr-top__aut registr-button">авторизация</button>
         </div>
         <form class="registr-form registr-form__reg registr-form--active">
            <label for="input-name">Как к Вам обращаться?*</label>
            <input id="input-name" required placeholder="Например: Иван Иванов" type="text" class="input">
            <label for="input-mail">Электронная почта*</label>
            <input id="input-mail" required placeholder="Например: ivanov.ivan@mail.ru" type="text" class="input">
            <label for="input-pass">Пароль минимум 8 символов*</label>
            <input id="input-pass" required type="password" class="input">
            <label for="input-pass__repeat">Повторите пароль*</label>
            <input id="input-pass__repeat" required type="password" class="input">
            <label for="input-check" class="label-check custom-checkbox">
               <div class="label-text">Я хочу получать информациюо скидках, новинках, подарках и новостях и <a
               href="<?php echo home_url('/privacy/'); ?>">соглашаюсь с политикой конфиденциальности</a></div>
               <input id="input-check" name="agree" type="checkbox" class="input input-check">
            </label>
            <button class="main-quest-request__left-button registr-button button-anim">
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
            <div class="registr-or">или <a href="#">Авторизоваться</a></div>
         </form>
         <form class="registr-form registr-form__aut">
            <label for="input-mainl-aut">Электронная почта*</label>
            <input id="input-mainl-aut" type="email" class="input registr-form__aut-input">
            <label for="input-pass-aut">Пароль минимум 8 символов*</label>
            <input id="input-pass-aut" type="password" class="input registr-form__aut-input">
            <label class="custom-checkbox custom-checkbox-aut" for="input-check-aut">Не запоминать на этом устройстве
               <input id="input-check-aut" type="checkbox" class="input registr-form__aut-input">
            </label>
            <a href="#" class="registr-form__aut-remind">Напомнить пароль</a>
            <button class="main-quest-request__left-button registr-button button-anim">
               <span class="button-text">войти</span>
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
            <div class="registr-or">или <a href="#">Зарегистрироваться</a></div>
            <button type="submit" class="registr-form__aut-button">
               <span class="button-text">сохранить все изменения</span>
               <span class="button-arrow">
                  <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
               </span>
            </button>
         </form>
         <div class="congrats">
            <h2 class="congrats-title">Поздравляем!</h2>
            <div class="congrats-text">Вы успешно зарегистрировались!</div>
            <a href="<?php echo home_url('/confirm/'); ?>" type="submit" class="registr-form__aut-button">
               <span class="button-text">Продолжить оформление заказа</span>
               <span class="button-arrow">
                  <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
               </span>
            </a>
            <a href="<?php echo home_url('/me/'); ?>" class="congrats-link">Позже</a>
         </div>
      </div>
   </div>
</main>

<?php get_footer(); ?>