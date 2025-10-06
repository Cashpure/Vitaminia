<?php
/*
Template Name: Страница статьи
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
         <a href="<?php echo home_url('/news/'); ?>" class="location-text location-current">Полезные статьи и новости</a>
         <div class="location-slesh">/</div>
         <a href="<?php echo home_url('/news-page/'); ?>" class="location-text location-current">Как клетчатка улучшает пищеварение?</a>
      </div>
      <h2 class="main-title">Как клетчатка улучшает пищеварение?</h2>
      <div class="main-top">
         <div class="main-top__share">
            <div class="main-topo__share-text">Поделиться статьей</div>
            <div class="main-topo__share-links">
               <a href="#" class="main-topo__share-link">
                  <img src="<?php echo get_template_directory_uri() ?>/img/news-page-copy.svg" alt="svg">
               </a>
               <a href="#" class="main-topo__share-link">
                  <svg width="30.000000" height="30.000000" viewBox="0 0 30 30" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <clipPath>
                        <rect rx="0.000000" width="29.000000" height="29.000000"
                           transform="translate(0.500000 0.500000)" fill="white" fill-opacity="0" />
                     </clipPath>
                     <rect rx="0.000000" width="29.000000" height="29.000000" transform="translate(0.500000 0.500000)"
                        fill="#FFFFFF" fill-opacity="0" />
                     <path
                        d="M11.56 18.44C9.05 15.93 7.2 10.92 9.37 8.75C10 8.12 10.87 8.04 11.4 8.06C11.7 8.08 11.97 8.26 12.15 8.51L13.34 10.18C13.51 10.42 13.59 10.71 13.57 11.01C13.54 11.3 13.41 11.58 13.2 11.79L12.08 12.91C12.29 13.54 12.95 15.04 13.95 16.04C14.95 17.04 16.45 17.7 17.08 17.91L18.2 16.79C18.41 16.58 18.69 16.45 18.99 16.42C19.28 16.4 19.57 16.48 19.82 16.65L21.48 17.84C21.73 18.02 21.91 18.29 21.93 18.59C21.95 19.12 21.88 19.99 21.25 20.62C19.07 22.79 14.06 20.94 11.56 18.44Z"
                        stroke="#1E1E1E" stroke-opacity="1.000000" stroke-width="1.000000" stroke-linejoin="round" />
                     <path
                        d="M28.12 15C28.12 7.75 22.24 1.87 15 1.87C7.75 1.87 1.87 7.75 1.87 15C1.87 17.39 2.51 19.63 3.63 21.56L2.53 27.46L8.43 26.36C10.43 27.52 12.69 28.12 15 28.12C22.24 28.12 28.12 22.24 28.12 15Z"
                        stroke="#1E1E1E" stroke-opacity="1.000000" stroke-width="1.000000" stroke-linejoin="round" />
                  </svg>
               </a>
               <a href="#" class="main-topo__share-link"><svg width="30.000000" height="30.000000" viewBox="0 0 30 30"
                     fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <clipPath>
                        <rect rx="0.000000" width="29.000000" height="29.000000"
                           transform="translate(0.500000 0.500000)" fill="white" fill-opacity="0" />
                     </clipPath>
                     <rect rx="0.000000" width="29.000000" height="29.000000" transform="translate(0.500000 0.500000)"
                        fill="#FFFFFF" fill-opacity="0" />
                     <path
                        d="M27.43 3.45C27.16 3.23 26.83 3.08 26.49 3.03C26.14 2.97 25.79 3.01 25.46 3.15L3.07 12.19C2.7 12.34 2.4 12.59 2.18 12.92C1.97 13.25 1.86 13.63 1.87 14.02C1.88 14.41 2.01 14.79 2.24 15.11C2.47 15.43 2.79 15.66 3.16 15.79L8 17.47L10.61 26.13C10.62 26.14 10.64 26.16 10.64 26.17C10.67 26.24 10.71 26.3 10.76 26.36C10.83 26.44 10.93 26.51 11.04 26.54C11.05 26.54 11.06 26.55 11.08 26.56L11.08 26.56L11.09 26.56C11.18 26.58 11.28 26.57 11.38 26.54L11.41 26.54C11.5 26.51 11.58 26.45 11.65 26.38C11.66 26.38 11.67 26.37 11.67 26.37L15.44 22.21L20.94 26.47C21.27 26.73 21.68 26.87 22.11 26.87C23.02 26.87 23.82 26.23 24 25.33L28.08 5.31C28.15 4.97 28.13 4.62 28.01 4.29C27.9 3.96 27.69 3.67 27.43 3.45L27.43 3.45ZM11.98 19.11L11.1 23.41L9.25 17.31L18.4 12.55L12.15 18.8C12.06 18.88 12 18.99 11.98 19.11ZM22.78 25.08C22.76 25.19 22.7 25.3 22.63 25.38C22.55 25.47 22.45 25.54 22.35 25.58C22.24 25.62 22.12 25.63 22.01 25.61C21.9 25.6 21.79 25.55 21.7 25.48L15.75 20.87C15.63 20.77 15.47 20.73 15.31 20.74C15.16 20.75 15.01 20.83 14.91 20.94L12.28 23.83L13.16 19.55L22.15 10.56C22.26 10.46 22.32 10.32 22.33 10.17C22.34 10.02 22.3 9.87 22.21 9.75C22.13 9.63 22 9.55 21.85 9.51C21.71 9.48 21.55 9.5 21.42 9.56L8.47 16.31L3.57 14.61C3.44 14.57 3.33 14.48 3.25 14.37C3.17 14.26 3.12 14.13 3.12 14C3.11 13.86 3.15 13.72 3.23 13.6C3.3 13.49 3.41 13.4 3.54 13.35L25.93 4.31C26.05 4.26 26.17 4.24 26.29 4.26C26.42 4.28 26.53 4.33 26.63 4.41C26.72 4.49 26.79 4.59 26.83 4.7C26.87 4.82 26.88 4.94 26.86 5.06L22.78 25.08Z"
                        fill="#1E1E1E" fill-opacity="1.000000" fill-rule="nonzero" />
                  </svg>
               </a>
               <a href="#" class="main-topo__share-link">
                  <svg width="30.000000" height="30.000000" viewBox="0 0 30 30" fill="none"
                     xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                     <clipPath>
                        <rect rx="0.000000" width="29.000000" height="29.000000"
                           transform="translate(0.500000 0.500000)" fill="white" fill-opacity="0" />
                     </clipPath>
                     <rect rx="0.000000" width="29.000000" height="29.000000" transform="translate(0.500000 0.500000)"
                        fill="#FFFFFF" fill-opacity="0" />
                     <path
                        d="M5.76 23.75C5.19 23.75 4.71 23.55 4.32 23.17C3.94 22.78 3.75 22.3 3.75 21.73L3.75 8.27C3.75 7.69 3.94 7.21 4.32 6.82C4.71 6.44 5.19 6.25 5.76 6.25L24.23 6.25C24.8 6.25 25.28 6.44 25.67 6.82C26.05 7.21 26.25 7.69 26.25 8.27L26.25 21.73C26.25 22.3 26.05 22.78 25.67 23.17C25.28 23.55 24.8 23.75 24.23 23.75L5.76 23.75ZM15 15.14L5 8.6L5 21.73C5 21.95 5.07 22.13 5.21 22.28C5.36 22.42 5.54 22.5 5.76 22.5L24.23 22.5C24.45 22.5 24.63 22.42 24.78 22.28C24.92 22.13 25 21.95 25 21.73L25 8.6L15 15.14ZM15 13.75L24.61 7.5L5.38 7.5L15 13.75ZM5 8.6L5 7.5L5 21.73C5 21.95 5.07 22.13 5.21 22.28C5.36 22.42 5.54 22.5 5.76 22.5L5 22.5L5 8.6Z"
                        fill="#1E1E1E" fill-opacity="1.000000" fill-rule="nonzero" />
                  </svg>
               </a>
            </div>
         </div>
      </div>
      <div class="main-content">
         <div class="main-content__top">
            <div class="main-content__top-text main-content__text">Lorem ipsum dolor sit amet, consectetur
               adipiscing elit. Aliquam lectus risus, finibus ornare vestibulum et, feugiat quis dui. Vivamus sit
               amet dolor et magna facilisis rhoncus. Curabitur maximus est sed porta scelerisque. Sed suscipit,
               arcu volutpat feugiat posuere, eros nisi tristique nibh, mollis vehicula lectus tortor eu purus.
               Donec ut tortor blandit, sagittis diam eget, suscipit eros.</div>
            <div class="main-content__top-text main-content__text">Lorem ipsum dolor sit amet, consectetur
               adipiscing elit. Aliquam lectus risus, finibus ornare vestibulum et, feugiat quis dui. Vivamus sit
               amet dolor et magna facilisis rhoncus. Curabitur maximus est sed porta scelerisque. Sed suscipit,
               arcu volutpat feugiat posuere, eros nisi tristique nibh, mollis vehicula lectus tortor eu purus.
               Donec ut tortor blandit, sagittis diam eget, suscipit eros.</div>
         </div>
         <div class="main-content__img">
            <img src="<?php echo get_template_directory_uri() ?>/img/news-page-1.png" alt="decor">
         </div>
         <div class="main-content__main-text main-content__text">Lorem ipsum dolor sit amet, consectetur
            adipiscing elit. Aliquam lectus risus, finibus ornare vestibulum et, feugiat quis dui. Vivamus sit
            amet dolor et magna facilisis rhoncus. Curabitur maximus est sed porta scelerisque. Sed suscipit, arcu
            volutpat feugiat posuere, eros nisi tristique nibh, mollis vehicula lectus tortor eu purus. Donec ut
            tortor blandit, sagittis diam eget, suscipit eros. Lorem ipsum dolor sit amet, consectetur adipiscing
            elit. Aliquam lectus risus, finibus ornare vestibulum et, feugiat quis dui. Vivamus sit amet dolor et
            magna facilisis rhoncus. Curabitur maximus est sed porta scelerisque. Sed suscipit, arcu volutpat
            feugiat posuere, eros nisi tristique nibh, mollis vehicula lectus tortor eu purus. Donec ut tortor
            blandit, sagittis diam eget, suscipit eros. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
            Aliquam lectus risus, finibus ornare vestibulum et, feugiat quis dui. Vivamus sit amet dolor et magna
            facilisis rhoncus. Curabitur maximus est sed porta scelerisque. Sed suscipit, arcu volutpat feugiat
            posuere, eros nisi tristique nibh, mollis vehicula lectus tortor eu purus. Donec ut tortor blandit,
            sagittis diam eget, suscipit eros.</div>
         <div class="main-content__pics">
            <div class="main-content__img">
               <img src="<?php echo get_template_directory_uri() ?>/img/news-page-2.png" alt="decor">
            </div>
            <div class="main-content__img">
               <img src="<?php echo get_template_directory_uri() ?>/img/news-page-3.png" alt="decor">
            </div>
         </div>
         <div class="main-content__main-text main-content__text main-block">Lorem ipsum dolor sit amet,
            consectetur adipiscing elit. Aliquam lectus risus, finibus ornare vestibulum et, feugiat quis dui.
            Vivamus sit amet dolor et magna facilisis rhoncus. Curabitur maximus est sed porta scelerisque. Sed
            suscipit, arcu volutpat feugiat posuere, eros nisi tristique nibh, mollis vehicula lectus tortor eu
            purus. Donec ut tortor blandit, sagittis diam eget, suscipit eros. Lorem ipsum dolor sit amet,
            consectetur adipiscing elit. Aliquam lectus risus, finibus ornare vestibulum et, feugiat quis dui.
            Vivamus sit amet dolor et magna facilisis rhoncus. Curabitur maximus est sed porta scelerisque. Sed
            suscipit, arcu volutpat feugiat posuere, eros nisi tristique nibh, mollis vehicula lectus tortor eu
            purus. Donec ut tortor blandit, sagittis diam eget, suscipit eros. Lorem ipsum dolor sit amet,
            consectetur adipiscing elit. Aliquam lectus risus, finibus ornare vestibulum et, feugiat quis dui.
            Vivamus sit amet dolor et magna facilisis rhoncus. Curabitur maximus est sed porta scelerisque. Sed
            suscipit, arcu volutpat feugiat posuere, eros nisi tristique nibh, mollis vehicula lectus tortor eu
            purus. Donec ut tortor blandit, sagittis diam eget, suscipit eros.</div>
      </div>
      <div class="main-feedback">
         <div class="main-feedback__title">Вам понравилась статья? Напишите свое мнение!</div>
         <div class="main-feedback__stars">
            <div class="star"><svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect rx="0.000000" width="34.000000" height="34.000000" transform="translate(0.500000 0.500000)"
                     fill="#FFFFFF" fill-opacity="0" />
                  <path
                     d="M18.22 4.57C18 4.44 17.75 4.37 17.5 4.37C17.24 4.37 16.99 4.44 16.77 4.57C16.55 4.69 16.37 4.88 16.25 5.1C15.96 5.63 15.68 6.17 15.41 6.71C14.56 8.43 13.84 10.22 13.25 12.04C13.05 12.67 12.45 13.11 11.76 13.13C9.67 13.18 7.59 13.39 5.53 13.75C4.41 13.95 3.98 15.23 4.78 16.02C4.97 16.2 5.15 16.37 5.34 16.55C6.73 17.87 8.21 19.1 9.76 20.23C10.29 20.63 10.51 21.3 10.31 21.91C9.53 24.25 8.97 26.66 8.65 29.1C8.5 30.2 9.68 30.98 10.7 30.45C12.73 29.41 14.67 28.21 16.51 26.85C16.79 26.64 17.14 26.53 17.5 26.53C17.85 26.53 18.2 26.64 18.48 26.85C20.32 28.21 22.26 29.41 24.29 30.45C25.31 30.98 26.49 30.2 26.34 29.1C26.29 28.69 26.23 28.28 26.16 27.87C25.82 25.85 25.33 23.86 24.68 21.91C24.48 21.3 24.7 20.63 25.23 20.23C26.99 18.95 28.65 17.54 30.21 16.02C31.01 15.23 30.58 13.95 29.45 13.75C27.4 13.39 25.32 13.18 23.23 13.13C22.9 13.12 22.58 13.02 22.32 12.82C22.05 12.63 21.85 12.36 21.74 12.04C20.97 9.64 19.96 7.31 18.74 5.1C18.62 4.88 18.43 4.69 18.22 4.57Z"
                     stroke="#FFA837" stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" />
               </svg>
            </div>
            <div class="star"><svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect rx="0.000000" width="34.000000" height="34.000000" transform="translate(0.500000 0.500000)"
                     fill="#FFFFFF" fill-opacity="0" />
                  <path
                     d="M18.22 4.57C18 4.44 17.75 4.37 17.5 4.37C17.24 4.37 16.99 4.44 16.77 4.57C16.55 4.69 16.37 4.88 16.25 5.1C15.96 5.63 15.68 6.17 15.41 6.71C14.56 8.43 13.84 10.22 13.25 12.04C13.05 12.67 12.45 13.11 11.76 13.13C9.67 13.18 7.59 13.39 5.53 13.75C4.41 13.95 3.98 15.23 4.78 16.02C4.97 16.2 5.15 16.37 5.34 16.55C6.73 17.87 8.21 19.1 9.76 20.23C10.29 20.63 10.51 21.3 10.31 21.91C9.53 24.25 8.97 26.66 8.65 29.1C8.5 30.2 9.68 30.98 10.7 30.45C12.73 29.41 14.67 28.21 16.51 26.85C16.79 26.64 17.14 26.53 17.5 26.53C17.85 26.53 18.2 26.64 18.48 26.85C20.32 28.21 22.26 29.41 24.29 30.45C25.31 30.98 26.49 30.2 26.34 29.1C26.29 28.69 26.23 28.28 26.16 27.87C25.82 25.85 25.33 23.86 24.68 21.91C24.48 21.3 24.7 20.63 25.23 20.23C26.99 18.95 28.65 17.54 30.21 16.02C31.01 15.23 30.58 13.95 29.45 13.75C27.4 13.39 25.32 13.18 23.23 13.13C22.9 13.12 22.58 13.02 22.32 12.82C22.05 12.63 21.85 12.36 21.74 12.04C20.97 9.64 19.96 7.31 18.74 5.1C18.62 4.88 18.43 4.69 18.22 4.57Z"
                     stroke="#FFA837" stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" />
               </svg>
            </div>
            <div class="star"><svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect rx="0.000000" width="34.000000" height="34.000000" transform="translate(0.500000 0.500000)"
                     fill="#FFFFFF" fill-opacity="0" />
                  <path
                     d="M18.22 4.57C18 4.44 17.75 4.37 17.5 4.37C17.24 4.37 16.99 4.44 16.77 4.57C16.55 4.69 16.37 4.88 16.25 5.1C15.96 5.63 15.68 6.17 15.41 6.71C14.56 8.43 13.84 10.22 13.25 12.04C13.05 12.67 12.45 13.11 11.76 13.13C9.67 13.18 7.59 13.39 5.53 13.75C4.41 13.95 3.98 15.23 4.78 16.02C4.97 16.2 5.15 16.37 5.34 16.55C6.73 17.87 8.21 19.1 9.76 20.23C10.29 20.63 10.51 21.3 10.31 21.91C9.53 24.25 8.97 26.66 8.65 29.1C8.5 30.2 9.68 30.98 10.7 30.45C12.73 29.41 14.67 28.21 16.51 26.85C16.79 26.64 17.14 26.53 17.5 26.53C17.85 26.53 18.2 26.64 18.48 26.85C20.32 28.21 22.26 29.41 24.29 30.45C25.31 30.98 26.49 30.2 26.34 29.1C26.29 28.69 26.23 28.28 26.16 27.87C25.82 25.85 25.33 23.86 24.68 21.91C24.48 21.3 24.7 20.63 25.23 20.23C26.99 18.95 28.65 17.54 30.21 16.02C31.01 15.23 30.58 13.95 29.45 13.75C27.4 13.39 25.32 13.18 23.23 13.13C22.9 13.12 22.58 13.02 22.32 12.82C22.05 12.63 21.85 12.36 21.74 12.04C20.97 9.64 19.96 7.31 18.74 5.1C18.62 4.88 18.43 4.69 18.22 4.57Z"
                     stroke="#FFA837" stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" />
               </svg>
            </div>
            <div class="star"><svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect rx="0.000000" width="34.000000" height="34.000000" transform="translate(0.500000 0.500000)"
                     fill="#FFFFFF" fill-opacity="0" />
                  <path
                     d="M18.22 4.57C18 4.44 17.75 4.37 17.5 4.37C17.24 4.37 16.99 4.44 16.77 4.57C16.55 4.69 16.37 4.88 16.25 5.1C15.96 5.63 15.68 6.17 15.41 6.71C14.56 8.43 13.84 10.22 13.25 12.04C13.05 12.67 12.45 13.11 11.76 13.13C9.67 13.18 7.59 13.39 5.53 13.75C4.41 13.95 3.98 15.23 4.78 16.02C4.97 16.2 5.15 16.37 5.34 16.55C6.73 17.87 8.21 19.1 9.76 20.23C10.29 20.63 10.51 21.3 10.31 21.91C9.53 24.25 8.97 26.66 8.65 29.1C8.5 30.2 9.68 30.98 10.7 30.45C12.73 29.41 14.67 28.21 16.51 26.85C16.79 26.64 17.14 26.53 17.5 26.53C17.85 26.53 18.2 26.64 18.48 26.85C20.32 28.21 22.26 29.41 24.29 30.45C25.31 30.98 26.49 30.2 26.34 29.1C26.29 28.69 26.23 28.28 26.16 27.87C25.82 25.85 25.33 23.86 24.68 21.91C24.48 21.3 24.7 20.63 25.23 20.23C26.99 18.95 28.65 17.54 30.21 16.02C31.01 15.23 30.58 13.95 29.45 13.75C27.4 13.39 25.32 13.18 23.23 13.13C22.9 13.12 22.58 13.02 22.32 12.82C22.05 12.63 21.85 12.36 21.74 12.04C20.97 9.64 19.96 7.31 18.74 5.1C18.62 4.88 18.43 4.69 18.22 4.57Z"
                     stroke="#FFA837" stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" />
               </svg>
            </div>
            <div class="star"><svg width="35.000000" height="35.000000" viewBox="0 0 35 35" fill="none"
                  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect rx="0.000000" width="34.000000" height="34.000000" transform="translate(0.500000 0.500000)"
                     fill="#FFFFFF" fill-opacity="0" />
                  <path
                     d="M18.22 4.57C18 4.44 17.75 4.37 17.5 4.37C17.24 4.37 16.99 4.44 16.77 4.57C16.55 4.69 16.37 4.88 16.25 5.1C15.96 5.63 15.68 6.17 15.41 6.71C14.56 8.43 13.84 10.22 13.25 12.04C13.05 12.67 12.45 13.11 11.76 13.13C9.67 13.18 7.59 13.39 5.53 13.75C4.41 13.95 3.98 15.23 4.78 16.02C4.97 16.2 5.15 16.37 5.34 16.55C6.73 17.87 8.21 19.1 9.76 20.23C10.29 20.63 10.51 21.3 10.31 21.91C9.53 24.25 8.97 26.66 8.65 29.1C8.5 30.2 9.68 30.98 10.7 30.45C12.73 29.41 14.67 28.21 16.51 26.85C16.79 26.64 17.14 26.53 17.5 26.53C17.85 26.53 18.2 26.64 18.48 26.85C20.32 28.21 22.26 29.41 24.29 30.45C25.31 30.98 26.49 30.2 26.34 29.1C26.29 28.69 26.23 28.28 26.16 27.87C25.82 25.85 25.33 23.86 24.68 21.91C24.48 21.3 24.7 20.63 25.23 20.23C26.99 18.95 28.65 17.54 30.21 16.02C31.01 15.23 30.58 13.95 29.45 13.75C27.4 13.39 25.32 13.18 23.23 13.13C22.9 13.12 22.58 13.02 22.32 12.82C22.05 12.63 21.85 12.36 21.74 12.04C20.97 9.64 19.96 7.31 18.74 5.1C18.62 4.88 18.43 4.69 18.22 4.57Z"
                     stroke="#FFA837" stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" />
               </svg>
            </div>
         </div>
         <form action="post" class="main-feedback__form">
            <input placeholder="Ваше имя" type="text" class="input">
            <input placeholder="Комментарий" type="text" class="input">
            <button class="main-feedback__form-button button-anim">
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
</main>

<?php get_footer(); ?>
