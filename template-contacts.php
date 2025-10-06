<?php
/*
Template Name: Контакты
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
         <a href="<?php echo home_url('/contacts/'); ?>" class="location-current">Контакты</a>
      </div>
      <h2 class="main-title">Контакты</h2>
      <div class="main-social">
         <div class="main-social__phone main-social__item">
            <div class="main-social__phone-text main-social__text">Телефон</div>
            <a href="tel:+74959216121" class="main-social__phone-tel main-social__item-bot">+7 (495) 921-61-21</a>
         </div>
         <div class="main-social__mail main-social__item">
            <div class="main-social__mail-text main-social__text">Электронная почта</div>
            <div class="main-social__mail-mail main-social__item-bot">info@vitamin-ia.ru</div>
         </div>
         <div class="main-social__links main-social__item">
            <div class="main-social__links-text main-social__text">Социальные сети</div>
            <div class="main-social__links-inner">
               <a href="#" class="main-social__links-link">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-vk.svg" alt="контакт">
               </a>
               <a href="#" class="main-social__links-link">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-ok.svg" alt="контакт">
               </a>
               <a href="#" class="main-social__links-link">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-tg.svg" alt="контакт">
               </a>
               <a href="#" class="main-social__links-link">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-whatsapp.svg" alt="контакт">
               </a>
               <a href="#" class="main-social__links-link">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts-yt.svg" alt="контакт">
               </a>
            </div>
         </div>
      </div>
      <div class="main-call-request">
         <div class="main-call-request__inner">
            <div class="main-call-request__left">
               <div class="main-call-request__left-title">Мы всегда рады Вам!</div>
               <div class="main-call-request__left-text">Позвоните или напишите нам любым удобным способом, и мы с
                  радостью ответим на все интересующие Вас вопросы и проконсультируем по продукции магазина. Или
                  Вы можете заполнить краткую форму ниже, и мы позвоним Вам сами.</div>
               <form action="" method="post" class="main-call-request__left-form">
                  <input name="mini_call_phone" type="tel" placeholder="+7 (9_ _) _ _ _ - _ _ - _ _ "
                     class="main-quest-request__left-input input-phone input" required>
                  <button type="submit" name="mini_call_submit" class="main-quest-request__left-button main-call-request__left-button button-anim">
                     <span class="button-text">перезвоните мне</span>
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
            <div class="main-call-request__right">
               <div class="main-call-request__right-img">
                  <img src="<?php echo get_template_directory_uri() ?>/img/contacts.png" alt="img">
               </div>
            </div>
         </div>
      </div>
      <div class="main-map">
         <div class="main-map__text">Адрес пункта самовывоза</div>
         <h2 class="main-map__adress">г. Москва, Ярославское шоссе д.19, к.1</h2>
         <div class="main-map__map">
            <iframe
               src="https://yandex.ru/map-widget/v1/?um=constructor%3A91f7e6238151516599da471bdfb9590eb0f3d2fc190fdf2e30eab7351bac52a9&amp;source=constructor"></iframe>
         </div>
      </div>
      <div class="main-quest-request">
         <div class="main-quest-request__left">
            <h2 class="main-quest-request__left-title">У ВАС ЕСТЬ вопросы или пожелания? Напишите нам!</h2>
            <form action="" method="post" class="main-quest-request__left-form">
               <input name="quest_name" type="text" placeholder="Имя" class="main-quest-request__left-input input-name input" required>
               <input name="quest_phone" type="tel" placeholder="+7 (9_ _) _ _ _ - _ _ - _ _ "
                  class="main-quest-request__left-input input-phone input" required>
               <input name="quest_email" type="email" placeholder="E-mail" class="main-quest-request__left-input input-mail input"
                  required>
               <input name="quest_message" type="text" placeholder="Сообщение" class="main-quest-request__left-input input-text input"
                  required>
               <label class="custom-checkbox">
                  <input name="quest_agree" type="checkbox" class="main-quest-request__left-input input-check" required>
                  Я даю согласие на обработку персональных данных
               </label>
               <button name="quest_submit" class="main-quest-request__left-button button-anim">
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