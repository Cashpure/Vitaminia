<?php
/*
Template Name: Статьи и новости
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
         <a href="<?php echo home_url('/news/'); ?>" class="location-current">Полезные статьи и новости</a>
      </div>
      <h2 class="main-title">Полезные статьи и новости</h2>
      <div class="main-top">
         <button class="category">
            <span class="category-decor">
               <img src="<?php echo get_template_directory_uri() ?>/img/filter-category.svg" alt="svg">
            </span>
            <span class="category-text">Фильтр по категории</span>
            <span class="category-arrow">
               <img src="<?php echo get_template_directory_uri() ?>/img/filter-arrow-down-green.svg" alt="svg">
            </span>
         </button>
         <div class="main-search header-main__search">
            <input placeholder="Поиск по каталогу" type="text" class="header-main__searchbar">
            <div class="header-main__search-svg">
               <img src="<?php echo get_template_directory_uri() ?>/img/search-green.svg" alt="svg">
            </div>
         </div>
      </div>
      <div class="main-content">
         <div class="main-content__left">
            <a href="<?php echo home_url('/news-page/'); ?>" class="main-content__left-item">
               <div class="item-overlay"></div>
               <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-1.png" alt="статья">
               <button class="item-button">
                  <span class="button-text">читать статью</span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </span>
               </button>
               <div class="item-inner">
                  <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?</div>
                  <div class="item-inner__stats">
                     <div class="item-inner__stats-rate">
                        <div class="rate-number">4,9</div>
                        <div class="rate-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                        </div>
                     </div>
                     <div class="item-inner__stats-views">
                        <div class="views-number">120</div>
                        <div class="views-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                        </div>
                     </div>
                  </div>
               </div>
            </a>
            <a href="<?php echo home_url('/news-page/'); ?>" class="main-content__left-item">
               <div class="item-overlay"></div>
               <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-2.png" alt="статья">
               <button class="item-button">
                  <span class="button-text">читать статью</span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </span>
               </button>
               <div class="item-inner">
                  <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?</div>
                  <div class="item-inner__stats">
                     <div class="item-inner__stats-rate">
                        <div class="rate-number">4,9</div>
                        <div class="rate-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                        </div>
                     </div>
                     <div class="item-inner__stats-views">
                        <div class="views-number">120</div>
                        <div class="views-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                        </div>
                     </div>
                  </div>
               </div>
            </a>
            <a href="<?php echo home_url('/news-page/'); ?>" class="main-content__left-item">
               <div class="item-overlay"></div>
               <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-1.png" alt="статья">
               <button class="item-button">
                  <span class="button-text">читать статью</span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </span>
               </button>
               <div class="item-inner">
                  <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?</div>
                  <div class="item-inner__stats">
                     <div class="item-inner__stats-rate">
                        <div class="rate-number">4,9</div>
                        <div class="rate-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                        </div>
                     </div>
                     <div class="item-inner__stats-views">
                        <div class="views-number">120</div>
                        <div class="views-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                        </div>
                     </div>
                  </div>
               </div>
            </a>
            <a href="<?php echo home_url('/news-page/'); ?>" class="main-content__left-item">
               <div class="item-overlay"></div>
               <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-2.png" alt="статья">
               <button class="item-button">
                  <span class="button-text">читать статью</span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </span>
               </button>
               <div class="item-inner">
                  <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?</div>
                  <div class="item-inner__stats">
                     <div class="item-inner__stats-rate">
                        <div class="rate-number">4,9</div>
                        <div class="rate-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                        </div>
                     </div>
                     <div class="item-inner__stats-views">
                        <div class="views-number">120</div>
                        <div class="views-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                        </div>
                     </div>
                  </div>
               </div>
            </a>
            <a href="<?php echo home_url('/news-page/'); ?>" class="main-content__left-item main-content__left-item--noblur">
               <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/block-4-1.png" alt="статья">
               <button class="item-button">
                  <span class="button-text">читать статью</span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </span>
               </button>
               <div class="item-inner">
                  <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?</div>
                  <div class="item-inner__stats">
                     <div class="item-inner__stats-rate">
                        <div class="rate-number">4,9</div>
                        <div class="rate-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                        </div>
                     </div>
                     <div class="item-inner__stats-views">
                        <div class="views-number">120</div>
                        <div class="views-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                        </div>
                     </div>
                  </div>
               </div>
            </a>
            <a href="<?php echo home_url('/news-page/'); ?>" class="main-content__left-item">
               <div class="item-overlay"></div>
               <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-1.png" alt="статья">
               <button class="item-button">
                  <span class="button-text">читать статью</span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </span>
               </button>
               <div class="item-inner">
                  <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?</div>
                  <div class="item-inner__stats">
                     <div class="item-inner__stats-rate">
                        <div class="rate-number">4,9</div>
                        <div class="rate-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                        </div>
                     </div>
                     <div class="item-inner__stats-views">
                        <div class="views-number">120</div>
                        <div class="views-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                        </div>
                     </div>
                  </div>
               </div>
            </a>
            <a href="<?php echo home_url('/news-page/'); ?>" class="main-content__left-item">
               <div class="item-overlay"></div>
               <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-2.png" alt="статья">
               <button class="item-button">
                  <span class="button-text">читать статью</span>
                  <span class="button-arrow">
                     <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                  </span>
               </button>
               <div class="item-inner">
                  <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?</div>
                  <div class="item-inner__stats">
                     <div class="item-inner__stats-rate">
                        <div class="rate-number">4,9</div>
                        <div class="rate-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                        </div>
                     </div>
                     <div class="item-inner__stats-views">
                        <div class="views-number">120</div>
                        <div class="views-img">
                           <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                        </div>
                     </div>
                  </div>
               </div>
            </a>
            <button class="main-content__left-button">
               <span class="button-text">открыть больше</span>
               <span class="button-arrow">
                  <img src="<?php echo get_template_directory_uri() ?>/img/button-arrow-right-white.svg" alt="svg">
               </span>
            </button>
         </div>
         <div class="main-content__right">
            <div class="right-title">Популярные статьи</div>
            <div class="swiper right-swiper">
               <div class="swiper-wrapper right-swiper-wrapper">
                  <a href="<?php echo home_url('/news-page/'); ?>" class="swiper-slide right-swiper-slide main-content__left-item">
                     <div class="item-overlay"></div>
                     <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-1.png" alt="статья">
                     <button class="item-button">
                        <span class="button-text">читать статью</span>
                        <span class="button-arrow">
                           <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                        </span>
                     </button>
                     <div class="item-inner">
                        <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?
                        </div>
                        <div class="item-inner__stats">
                           <div class="item-inner__stats-rate">
                              <div class="rate-number">4,9</div>
                              <div class="rate-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                              </div>
                           </div>
                           <div class="item-inner__stats-views">
                              <div class="views-number">120</div>
                              <div class="views-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                              </div>
                           </div>
                        </div>
                     </div>
                  </a>
                  <a href="<?php echo home_url('/news-page/'); ?>" class="swiper-slide right-swiper-slide main-content__left-item">
                     <div class="item-overlay"></div>
                     <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-2.png" alt="статья">
                     <button class="item-button">
                        <span class="button-text">читать статью</span>
                        <span class="button-arrow">
                           <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                        </span>
                     </button>
                     <div class="item-inner">
                        <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?
                        </div>
                        <div class="item-inner__stats">
                           <div class="item-inner__stats-rate">
                              <div class="rate-number">4,9</div>
                              <div class="rate-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                              </div>
                           </div>
                           <div class="item-inner__stats-views">
                              <div class="views-number">120</div>
                              <div class="views-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                              </div>
                           </div>
                        </div>
                     </div>
                  </a>
                  <a href="<?php echo home_url('/news-page/'); ?>" class="swiper-slide right-swiper-slide main-content__left-item">
                     <div class="item-overlay"></div>
                     <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-1.png" alt="статья">
                     <button class="item-button">
                        <span class="button-text">читать статью</span>
                        <span class="button-arrow">
                           <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                        </span>
                     </button>
                     <div class="item-inner">
                        <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?
                        </div>
                        <div class="item-inner__stats">
                           <div class="item-inner__stats-rate">
                              <div class="rate-number">4,9</div>
                              <div class="rate-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                              </div>
                           </div>
                           <div class="item-inner__stats-views">
                              <div class="views-number">120</div>
                              <div class="views-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                              </div>
                           </div>
                        </div>
                     </div>
                  </a>
                  <a href="<?php echo home_url('/news-page/'); ?>" class="swiper-slide right-swiper-slide main-content__left-item">
                     <div class="item-overlay"></div>
                     <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-2.png" alt="статья">
                     <button class="item-button">
                        <span class="button-text">читать статью</span>
                        <span class="button-arrow">
                           <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                        </span>
                     </button>
                     <div class="item-inner">
                        <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?
                        </div>
                        <div class="item-inner__stats">
                           <div class="item-inner__stats-rate">
                              <div class="rate-number">4,9</div>
                              <div class="rate-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                              </div>
                           </div>
                           <div class="item-inner__stats-views">
                              <div class="views-number">120</div>
                              <div class="views-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                              </div>
                           </div>
                        </div>
                     </div>
                  </a>
                  <a href="<?php echo home_url('/news-page/'); ?>" class="swiper-slide right-swiper-slide main-content__left-item">
                     <div class="item-overlay"></div>
                     <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-1.png" alt="статья">
                     <button class="item-button">
                        <span class="button-text">читать статью</span>
                        <span class="button-arrow">
                           <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                        </span>
                     </button>
                     <div class="item-inner">
                        <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?
                        </div>
                        <div class="item-inner__stats">
                           <div class="item-inner__stats-rate">
                              <div class="rate-number">4,9</div>
                              <div class="rate-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                              </div>
                           </div>
                           <div class="item-inner__stats-views">
                              <div class="views-number">120</div>
                              <div class="views-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                              </div>
                           </div>
                        </div>
                     </div>
                  </a>
                  <a href="<?php echo home_url('/news-page/'); ?>" class="swiper-slide right-swiper-slide main-content__left-item">
                     <div class="item-overlay"></div>
                     <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-2.png" alt="статья">
                     <button class="item-button">
                        <span class="button-text">читать статью</span>
                        <span class="button-arrow">
                           <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                        </span>
                     </button>
                     <div class="item-inner">
                        <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?
                        </div>
                        <div class="item-inner__stats">
                           <div class="item-inner__stats-rate">
                              <div class="rate-number">4,9</div>
                              <div class="rate-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                              </div>
                           </div>
                           <div class="item-inner__stats-views">
                              <div class="views-number">120</div>
                              <div class="views-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                              </div>
                           </div>
                        </div>
                     </div>
                  </a>
                  <a href="<?php echo home_url('/news-page/'); ?>" class="swiper-slide right-swiper-slide main-content__left-item">
                     <div class="item-overlay"></div>
                     <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-1.png" alt="статья">
                     <button class="item-button">
                        <span class="button-text">читать статью</span>
                        <span class="button-arrow">
                           <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                        </span>
                     </button>
                     <div class="item-inner">
                        <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?
                        </div>
                        <div class="item-inner__stats">
                           <div class="item-inner__stats-rate">
                              <div class="rate-number">4,9</div>
                              <div class="rate-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                              </div>
                           </div>
                           <div class="item-inner__stats-views">
                              <div class="views-number">120</div>
                              <div class="views-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                              </div>
                           </div>
                        </div>
                     </div>
                  </a>
                  <a href="<?php echo home_url('/news-page/'); ?>" class="swiper-slide right-swiper-slide main-content__left-item">
                     <div class="item-overlay"></div>
                     <img class="item-img" src="<?php echo get_template_directory_uri() ?>/img/news-2.png" alt="статья">
                     <button class="item-button">
                        <span class="button-text">читать статью</span>
                        <span class="button-arrow">
                           <img src="<?php echo get_template_directory_uri() ?>/img/arrow-right-green.svg" alt="svg">
                        </span>
                     </button>
                     <div class="item-inner">
                        <div class="item-inner__text">С чем лучше пить протеин и как правильно его разводить?
                        </div>
                        <div class="item-inner__stats">
                           <div class="item-inner__stats-rate">
                              <div class="rate-number">4,9</div>
                              <div class="rate-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/star-rate.svg" alt="svg">
                              </div>
                           </div>
                           <div class="item-inner__stats-views">
                              <div class="views-number">120</div>
                              <div class="views-img">
                                 <img src="<?php echo get_template_directory_uri() ?>/img/eye.svg" alt="svg">
                              </div>
                           </div>
                        </div>
                     </div>
                  </a>
               </div>
               <div class="swiper-scrollbar right-swiper-scrollbar"></div>
            </div>
         </div>
      </div>
   </div>
</main>

<?php get_footer(); ?>