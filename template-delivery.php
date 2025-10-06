<?php
/*
Template Name: Доставка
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
         <a href="<?php echo home_url('/delivery/'); ?>" class="location-current">Доставка и оплата</a>
      </div>
      <h2 class="main-title">Доставка</h2>
      <div class="main-info">
         <div class="main-info__item">
            <div class="main-info__title">Способы доставки</div>
            <div class="main-info__text">
               Мы предлагаем: 
               <ul class="main-info__text-list" style="list-style-position: inside;">
                  <li class="main-info__text-item">Доставка курьером</li>
                  <li class="main-info__text-item">Доставка до ПВЗ</li>
                  <li class="main-info__text-item">Доставка до постамата </li>
                  <li class="main-info__text-item">Экспресс-доставка по Москве. Возможно получение заказа в день
                     обращения.</li>
               </ul>
            </div>
         </div>
         <div class="main-info__item">
            <div class="main-info__title">Преимущества доставки от ВИТАМИНИИ</div>
            <div class="main-info__text">
               У сервиса «Доставка» от нашего магазина множество преимуществ:
               <ul class="main-info__text-list" style="list-style-position: inside;">
                  <li class="main-info__text-item">Удобная коммуникация : отслеживание заказа в удобном интерфейсе
                     приложения Яндекс Go непосредственно на сайте
                  </li>
                  <li class="main-info__text-item">Доставляем заказы до 200 кг, габариты до 500 см по сумме 3х
                     сторон, одна сторона не более 300 см.
                  </li>
                  <li class="main-info__text-item">Широкая география. Единый договор действует в 400 городах
                     России
                      </li>
                  <li class="main-info__text-item">Высокая скорость доставки</li>
               </ul>
            </div>
         </div>
         <div class="main-info__item">
            <div class="main-info__title">Условия доставки</div>
            <div class="main-info__text">
               <ul class="main-info__text-list" style="list-style-position: inside;">
                  <li class="main-info__text-item">Минимальный вес покупки не ограничен. Привезём от одной пачки.
                  </li>
                  <li class="main-info__text-item">Мы не осуществляем доставку в ночное время.
                  </li>
                  <li class="main-info__text-item">В выходные и праздничные дни служба доставки не работает.
                  </li>
                  <li class="main-info__text-item">Сроки доставки от 1 до 14 дней , в зависимости от района
                     доставки, загруженности курьерской службы. 
                  </li>
                  <li class="main-info__text-item">Всегда соблюдается обратная связь с заказчиком. Менеджер
                     магазина свяжется с заказчиком максимально быстро после оформления заказа. 
                  </li>
               </ul>
            </div>
         </div>
         <div class="main-info__item">
            <div class="main-info__title">Стоимость доставки</div>
            <div class="main-info__text">Стоимость доставки для Москвы рассчитывается автоматически  , в
               зависимости от адреса, веса  и желаемого времени получения.
               Мы предлагаем бесплатную доставку по Москве для всех заказов свыше 10000 рублей .
               Стоимость доставки для региональных покупателей рассчитывается индивидуально и зависит от адреса ,
               веса заказа и выбранной транспортной компании. Мы оставляем клиентам возможность выбирать
               транспортную компанию из списка самых авторитетных и проверенных , таких как:</div>
         </div>
      </div>
      <div class="main-blocks">
         <div class="main-blocks__inner">
            <div class="main-block">
               <img src="<?php echo get_template_directory_uri() ?>/img/cdek.svg" alt="сдэк">
            </div>
            <div class="main-block">
               <img src="<?php echo get_template_directory_uri() ?>/img/yandex.svg" alt="яндекс">
            </div>
            <div class="main-block">
               <img src="<?php echo get_template_directory_uri() ?>/img/x5.svg" alt="x5">
            </div>
         </div>
         <div class="main-blocks__text">Также вы можете предложить наиболее удобную для вас компанию , которая
            работает в вашем регионе.</div>
      </div>
      <div class="main-info">
         <div class="main-info__item">
            <div class="main-info__title">Упаковка и отправка</div>
            <div class="main-info__text">
               Квалифицированный персонал надёжно и качественно упакует Ваш заказ. Отправка будет осуществлена на
               следующий же день после поступления средств на счёт продавца. Наши менеджеры смогут рассчитать
               стоимость доставки в любой город России только после получения от Вас полной информации о весе
               груза и желаемом адресе доставки. Стоимость доставки рассчитывается на официальных сайтах
               транспортных компаний. Покупатель также может самостоятельно рассчитать стоимость доставки, либо
               дождаться , пока это сделает наш менеджер. Доставка оплачивается отдельно непосредственно при
               получении груза. 
               Обращаем Ваше внимание , что иногда стоимость доставки из Москвы до Вашего города может превышать
               стоимость самой покупки.
               Поэтому, пожалуйста, учитывайте рентабельность покупки заранее. 
            </div>
         </div>
         <div class="main-info__item">
            <div class="main-info__title">Подтверждение и отслеживание</div>
            <div class="main-info__text">
               После оформления заказа вы получите подтверждение заказа по электронной почте. После того, как Ваш
               заказ будет отправлен, Вы получите электронное письмо с подтверждением доставки, которое также
               будет содержать информацию об отслеживании. Если Вы не видите ни одного письма, пожалуйста,
               проверьте папку спама электронной почты. Если Вы отправили на несколько адресов, Вы получите одно
               письмо с подтверждением заказа и отдельные письма с подтверждением доставки для каждого адреса
               доставки.
            </div>
         </div>
         <div class="main-info__item">
            <div class="main-info__title">Оптовые закупки</div>
            <div class="main-info__text">
               Особое внимание уделяем оптовым покупателям. У Вас будет персональный менеджер , с которым всегда
               поддерживается обратная связь.
               Вы можете заказать у нас продукцию с доставкой во все регионы России и даже в ближнее зарубежье :
               Казахстан , Беларусь.
               Мы имеем опыт отправки заказов проверенными транспортными компаниями : "Яндекс Доставка", "Русская
               Экспресс Почта", "КИТ", "ПЭК", "СДЭК", "Деловые Линии", "Энергия", "Boxberry". Вы так же можете
               выбрать наиболее удобную для Вас грузовую компанию представленную в Вашем регионе. Ознакомьтесь с
               тарифами и в комментарии к заказу напишите название этой компании. После выставления счета , мы
               осуществим отправку на указанный адрес и сообщим трекер с кодом груза. Квалифицированный персонал
               качественно упакует Ваш заказ и обеспечит своевременную отправку посылки. Вы всегда сможете
               поддерживать связь со своим персональным менеджером по междугородним продажам.
            </div>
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
