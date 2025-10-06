document.addEventListener("DOMContentLoaded", () => {
   let swiper4;
   function initSwiper4() {
      const screenWidth = window.innerWidth;

      if (screenWidth < 768 && !swiper4) {
         swiper4 = new Swiper('.swiper-4', {
            slidesPerView: 'auto',
            loop: false,
            spaceBetween: 10,
         });
      } else if (screenWidth >= 768 && swiper4) {
         swiper4.destroy(true, true);
         swiper4 = undefined;
      }
   }

   let swiper8;
   function initSwiper8() {
      const screenWidth = window.innerWidth;

      if (screenWidth < 768 && !swiper8) {
         swiper8 = new Swiper('.swiper-8', {
            slidesPerView: 'auto',
            loop: false,
         });
      } else if (screenWidth >= 768 && swiper8) {
         swiper8.destroy(true, true);
         swiper8 = undefined;
      }
   }

   const gridVar = () => {
      const serachFilterVars = document.querySelectorAll('.right-top__right-var')
      const mainGrid = document.querySelector('.right-main__grid')
      if (window.innerWidth <= 600) {
         serachFilterVars.forEach((el) => {
            el.classList.remove('right-top__right-var--active')
         })
         serachFilterVars[0].classList.add('right-top__right-var--active')
         mainGrid.classList.remove('right-main__grid--lines')
      }
   }

   window.addEventListener('load', () => {
      initSwiper4();
      initSwiper8();
   });

   window.addEventListener('resize', () => {
      initSwiper4();
      initSwiper8();
      gridVar();
   });
});
