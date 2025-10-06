<?php
/*
Template Name: Шаблон страницы 'о нас'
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
         <a href="<?php echo home_url('/about/'); ?>" class="location-current">О компании</a>
      </div>
      <h2 class="main-title">О нас</h2>
      <div class="main-block-1">
         <div class="main-block-1__left">
            <div class="main-block-1__title">Миссия нашего интернет-магазина</div>
            <div class="main-block-1__text">
               <span class="main-block-1__text-item">Мы верим, что здоровье и активный образ жизни — основа
                  счастливой и продуктивной жизни.
                  Наша цель — помогать людям достигать своих целей, будь то спортивные достижения, укрепление
                  иммунитета или поддержание энергии каждый день. </span>
               <span class="main-block-1__text-item">Мы тщательно отбираем только качественные витамины, БАДы и
                  спортивное питание от проверенных производителей, чтобы вы могли быть уверены в эффективности и
                  безопасности каждого продукта. </span>
               <span class="main-block-1__text-item">Наша миссия — не просто продавать, а информировать,
                  вдохновлять
                  и поддерживать вас на пути к здоровью и идеальной форме. Мы стремимся сделать покупки удобными,
                  а
                  консультации — профессиональными, чтобы каждый клиент нашел именно то, что нужно для его
                  организма
                  и образа жизни. </span>
               <span class="main-block-1__text-item">Ваше здоровье — наш главный приоритет! </span>
            </div>
            <div class="main-block-1__blocks">
               <div class="main-block-1__blocks-title">Наши приоритеты</div>
               <div class="main-block-1__blocks-inner">
                  <div class="main-block-1__blocks-block">
                     <img src="<?php echo get_template_directory_uri() ?>/img/about-energy.svg" alt="svg">
                  </div>
                  <div class="main-block-1__blocks-block">
                     <img src="<?php echo get_template_directory_uri() ?>/img/about-health.svg" alt="svg">
                  </div>
                  <div class="main-block-1__blocks-block">
                     <img src="<?php echo get_template_directory_uri() ?>/img/about-result.svg" alt="svg">
                  </div>
               </div>
            </div>
         </div>
         <div class="main-block-1__right">
            <div class="main-block-1__right-img">
               <img src="<?php echo get_template_directory_uri() ?>/img/about-block-1.png" alt="img">
            </div>
         </div>
      </div>
   </div>
   <div class="main-block-2 main-block">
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
      <div class="container">
         <div class="main-block-2__inner">
            <div class="main-block-2__grid">
               <div class="main-block-2__grid-item">
                  <div class="grid-item__number">01</div>
                  <div class="grid-item__title">Широкий ассортимент</div>
                  <div class="grid-item__description">У нас есть всё: от протеинов и аминокислот до премиальных
                     витаминных комплексов и натуральных БАДов. Вы найдёте продукцию как для профессиональных
                     спортсменов, так и для тех, кто просто заботится о своём здоровье.  </div>
               </div>
               <div class="main-block-2__grid-item">
                  <div class="grid-item__number">02</div>
                  <div class="grid-item__title">Строгий контроль качества</div>
                  <div class="grid-item__description">Вся продукция сопровождается:  
                     обязательной маркировкой согласно требованиям законодательства РФ  
                     сертификатами соответствия  
                     декларациями производителей  </div>
               </div>
               <div class="main-block-2__grid-item">
                  <div class="grid-item__number">03</div>
                  <div class="grid-item__title">Опыт и экспертиза</div>
                  <div class="grid-item__description">Мы работаем на рынке с 1995 года и знаем всё о качестве
                     добавок. Наши консультанты помогут подобрать оптимальное решение под ваши цели.  </div>
               </div>
               <div class="main-block-2__grid-item grid-item__text"><span>Наши преимущества</span></div>
            </div>
            <div class="main-block-2__flex-wrapper">
               <div class="main-block-2__flex main-block-2__flex-1">
                  <div class="main-block-2__flex-item main-block-2__flex-item-1">
                     <div class="flex-item__number">04</div>
                     <div class="flex-item__title">Клиентоориентированный сервис</div>
                     <div class="flex-item__description">Мы обеспечиваем:  
                        - персональный подход к каждому покупателю  
                        - гибкие условия оплаты (включая безналичный расчет)  
                        - несколько вариантов доставки по территории РФ</div>
                  </div>
                  <div class="main-block-2__flex-item main-block-2__flex-item-1">
                     <div class="flex-item__number">05</div>
                     <div class="flex-item__title">Прямые поставки от производителей</div>
                     <div class="flex-item__description">Благодаря собственной логистике и импортным контрактам 
                        мы предлагаем лучшие мировые бренды  по выгодным ценам, без переплат посредникам. </div>
                  </div>
               </div>
               <div class="main-block-2__flex main-block-2__flex-2">
                  <div class="main-block-2__flex-item main-block-2__flex-item-2">
                     <div class="flex-item__number">06</div>
                     <div class="flex-item-2__inner">
                        <div class="flex-item__title">Удобство и сервис</div>
                        <div class="flex-item__description">Быстрая доставка по Москве и всей России, несколько
                           способов оплаты и персональные рекомендации от наших специалистов. </div>
                     </div>
                  </div>
                  <div class="main-block-2__flex-item main-block-2__flex-item-2">
                     <div class="flex-item__number">07</div>
                     <div class="flex-item-2__inner">
                        <div class="flex-item__title">Гарантия подлинности</div>
                        <div class="flex-item__description">Вся продукция сертифицирована, имеет маркировку
                           «Честный ЗНАК» и проходит строгий контроль перед отправкой.</div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <h2 class="main-block-2__title">Наши преимущества</h2>
         <div class="main-block-2__swiper swiper">
            <div class="swiper-wrapper">
               <div class="swiper-slide swiper-slide-1">
                  <div class="swiper-slide__number">01</div>
                  <div class="swiper-slide__title">Широкий ассортимент</div>
                  <div class="swiper-slide__description">У нас есть всё: от протеинов и аминокислот до премиальных
                     витаминных комплексов и натуральных БАДов. Вы найдёте продукцию как для профессиональных
                     спортсменов, так и для тех, кто просто заботится о своём здоровье.  </div>
               </div>
               <div class="swiper-slide swiper-slide-1">
                  <div class="swiper-slide__number">02</div>
                  <div class="swiper-slide__title">Строгий контроль качества</div>
                  <div class="swiper-slide__description">Вся продукция сопровождается:  
                     обязательной маркировкой согласно требованиям законодательства РФ  
                     сертификатами соответствия  
                     декларациями производителей  </div>
               </div>
               <div class="swiper-slide swiper-slide-1">
                  <div class="swiper-slide__number">03</div>
                  <div class="swiper-slide__title">Опыт и экспертиза</div>
                  <div class="swiper-slide__description">Мы работаем на рынке с 1995 года и знаем всё о качестве
                     добавок. Наши консультанты помогут подобрать оптимальное решение под ваши цели.   </div>
               </div>
               <div class="swiper-slide swiper-slide-1">
                  <div class="swiper-slide__number">04</div>
                  <div class="swiper-slide__title">Клиентоориентированный сервис</div>
                  <div class="swiper-slide__description">Мы обеспечиваем:  
                     - персональный подход к каждому покупателю  
                     - гибкие условия оплаты (включая безналичный расчет)  
                     - несколько вариантов доставки по территории РФ </div>
               </div>
               <div class="swiper-slide swiper-slide-1">
                  <div class="swiper-slide__number">05</div>
                  <div class="swiper-slide__title">Прямые поставки от производителей</div>
                  <div class="swiper-slide__description">Благодаря собственной логистике и импортным контрактам 
                     мы предлагаем лучшие мировые бренды  по выгодным ценам, без переплат посредникам. </div>
               </div>
               <div class="swiper-slide swiper-slide-1">
                  <div class="swiper-slide__number">06</div>
                  <div class="swiper-slide__title">Удобство и сервис</div>
                  <div class="swiper-slide__description">Быстрая доставка по Москве и всей России, несколько
                     способов оплаты и персональные рекомендации от наших специалистов. </div>
               </div>
               <div class="swiper-slide swiper-slide-1">
                  <div class="swiper-slide__number">07</div>
                  <div class="swiper-slide__title">Гарантия подлинности</div>
                  <div class="swiper-slide__description">Вся продукция сертифицирована, имеет маркировку «Честный
                     ЗНАК» и проходит строгий контроль перед отправкой.</div>
               </div>
            </div>
         </div>
      </div>
      <div class="main-block-2__orange">
         <div class="container">
            <div class="main-block-2__orange-title">Выбирайте лучшее — выбирайте Витаминию</div>
            <div class="main-block-2__orange-text">В  магазине Витаминия мы не просто продаём витамины , БАДы и
               спортивное питание —
               мы помогаем вам достигать лучших результатов в спорте, здоровье и повседневной жизни. Вот почему
               покупатели выбирают нас:  </div>
         </div>
      </div>
   </div>
   <div class="main-block-3">
      <div class="container">
         <div class="main-block-3__inner">
            <div class="main-block-3__left">
               <div class="main-block-3__left-title main-block-3__title">Реквизиты организации</div>
               <div class="main-block-3__left-main">
                  <span>Полное наименование</span>
                  <span>Общество с ограниченной ответственностью "КЛАН"</span>
               </div>
               <div class="main-block-3__left-main">
                  <span>Сокращенное наименование</span>
                  <span>ООО "КЛАН"</span>
               </div>
               <div class="main-block-3__left-main">
                  <span>ИНН</span>
                  <span>7728068328</span>
               </div>
               <div class="main-block-3__left-main">
                  <span>КПП</span>
                  <span>502401001</span>
               </div>
               <div class="main-block-3__left-main">
                  <span>ОГРН</span>
                  <span>1037739486311</span>
               </div>
               <div class="main-block-3__left-main">
                  <span>Юридический адрес</span>
                  <span>143402, Московская область, г.о. Красногорск, Октябрьская ул, д.1, офис 27</span>
               </div>
               <div class="main-block-3__left-main">
                  <span>Генеральный директор</span>
                  <span>Андриянова Надежда Александровна</span>
               </div>
            </div>
            <div class="main-block-3__right">
               <div class="main-block-3__right-title main-block-3__title">Платежная информация</div>
               <div class="main-block-3__right-main">
                  <span>Р/с</span>
                  <span>40702810238280103224</span>
               </div>
               <div class="main-block-3__right-main">
                  <span>Банк</span>
                  <span>ПАО СБЕРБАНК</span>
               </div>
               <div class="main-block-3__right-main">
                  <span>БИК</span>
                  <span>044525225</span>
               </div>
               <div class="main-block-3__right-main">
                  <span>К/с</span>
                  <span>30101810400000000225</span>
               </div>
               <div class="main-block-3__right-main">
                  <span>Телефон</span>
                  <span>+7 495 921 61 61</span>
               </div>
               <div class="main-block-3__right-main">
                  <span>E-mail</span>
                  <span>ooo.clan@mail.ru</span>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="container">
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