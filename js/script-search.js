
document.addEventListener("DOMContentLoaded", () => {
   document.querySelectorAll('.filter-toggle').forEach(toggle => {
      toggle.addEventListener('click', () => {
         const content = toggle.nextElementSibling;
         content.style.display = content.style.display === 'block' ? 'none' : 'block';
         toggle.classList.toggle('filter-toggle--active')
      });
   });

   const swiperBest = new Swiper('.swiper-best', {
      direction: 'horizontal',
      loop: false,
      slidesPerView: 'auto',
      centeredSlides: true,
      spaceBetween: 15,
      centeredSlides: true,

      breakpoints: {

      },
      scrollbar: {
         el: '.swiper-scrollbar-best',
         draggable: true,
         enabled: true
      },

      navigation: {
         nextEl: '.swiper-button-next-best',
         prevEl: '.swiper-button-prev-best',
      },
   });

   const serachFilterVars = document.querySelectorAll('.right-top__right-var')

   serachFilterVars.forEach((el) => {
      el.onclick = () => {
         for (let i = 0; i < serachFilterVars.length; i++) {
            serachFilterVars[i].classList.remove('right-top__right-var--active')
         }
         el.classList.add('right-top__right-var--active')
         if (el == serachFilterVars[1]) {
            document.querySelector('.right-main__grid').classList.add('right-main__grid--lines')
         } else document.querySelector('.right-main__grid').classList.remove('right-main__grid--lines')
      }
   })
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
   window.addEventListener('resize', () => {
      gridVar();
   });
});