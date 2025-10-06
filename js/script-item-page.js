document.addEventListener('DOMContentLoaded', () => {
   const buttons = document.querySelectorAll(".cart-button");

   buttons.forEach(button => {
      const path = button.querySelector(".button-decor svg path");
      if (!path) return;

      const originalD = path.getAttribute("d");
      const squareD = "M0 0H40V40H0V0Z";

      let animationFrame;
      const duration = 200;
      let toggled = false;

      function animate(from, to, reverse = false) {
         const interpolator = flubber.interpolate(from, to);
         const start = performance.now();

         cancelAnimationFrame(animationFrame);

         function frame(now) {
            const elapsed = now - start;
            const t = Math.min(elapsed / duration, 1);
            path.setAttribute("d", interpolator(reverse ? 1 - t : t));

            if (t < 1) {
               animationFrame = requestAnimationFrame(frame);
            }
         }

         animationFrame = requestAnimationFrame(frame);
      }

      button.addEventListener("mouseenter", () => {
         if (window.innerWidth >= 900) {
            animate(originalD, squareD)
         }
      });
      button.addEventListener("mouseleave", () => {
         if (window.innerWidth >= 900) {
            animate(originalD, squareD, true)
         }
      });

      button.addEventListener("touchstart", () => animate(originalD, squareD));
      button.addEventListener("touchend", () => animate(originalD, squareD, true));
   });
   const thumbSlider = new Swiper(".thumb-slider", {
      spaceBetween: 5,
      slidesPerView: 4,
      watchSlidesProgress: true,
   });

   const mainSlider = new Swiper(".main-slider", {
      spaceBetween: 10,
      thumbs: {
         swiper: thumbSlider,
      },
   });

   const block = document.querySelector('.mid-right__block-amount');
   const minus = block.querySelector('.amount-clicker__minus');
   const plus = block.querySelector('.amount-clicker__plus');
   const number = block.querySelector('.amount-clicker__number');

   const priceBlock = document.querySelector('.current-price');
   const saleBlock = document.querySelector('.sale-price');

   const price = parseFloat(block.dataset.price);
   const regularPrice = parseFloat(block.dataset.regularPrice);
   const stock = parseInt(block.dataset.stock);
   const productId = block.dataset.productId;
   const ajaxUrl = block.dataset.ajaxUrl;

   let count = 1;

   function updateDisplay() {
      number.textContent = count;

      if (priceBlock) {
         priceBlock.textContent = new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB' }).format(price * count);
      }

      if (saleBlock) {
         saleBlock.textContent = new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB' }).format(regularPrice * count);
      }
   }

   minus.addEventListener('click', () => {
      if (count > 1) {
         count--;
         updateDisplay();
      }
   });

   plus.addEventListener('click', () => {
      if (count < stock) {
         count++;
         updateDisplay();
      }
   });

   const cart = document.querySelector('.header-main__link-cart')
   const cartNumber = document.querySelectorAll('.cart-number')
   let cartNumberDefault = cartNumber.textContent

   function updateCartCount(count, total) {
      cartNumber.forEach((el) => {
         if (count > 0) {
            el.style.display = 'block';
            el.textContent = count;
            el.dataset.count = count;
            el.dataset.total = total;
         } else {
            el.style.display = 'none';
         }
      })
   }

   function refreshCartData() {

      fetch(wc_add_to_cart_params.ajax_url, {
         method: "POST",
         headers: { "Content-Type": "application/x-www-form-urlencoded" },
         body: new URLSearchParams({ action: "get_cart_info" })
      })
         .then(res => res.json())
         .then(data => {
            updateCartCount(data.count, data.total);
            cartNumberDefault = data.count;
            cartNumber.forEach((el) => {
               el.style.background = '#00582A'
            })
         });
   }

   const addButton = document.querySelector('.mid-right__block-add');
   addButton.addEventListener('click', () => {
      const formData = new URLSearchParams();
      formData.append('add-to-cart', productId);
      formData.append('quantity', count);
      fetch('/', {
         method: 'POST',
         body: formData,
         credentials: 'same-origin'
      })
         .then(res => res.text())
         .then(() => {
            refreshCartData();
         })
         .catch(err => console.error(err));

   });

   jQuery(document.body).on('click', '.mid-right__block-add', function () {
      cartNumber.forEach((el) => {
         el.innerHTML = '<div class="spinner-cart"></div>';
         el.style.background = 'transparent'
      })
   });

   jQuery(document.body).on('mid-right__block-add', function () {
      refreshCartData();
   });

   let link = document.querySelectorAll('.me-link')

   link.forEach((el) => {
      el.onclick = () => {
         link.forEach((item) => item.classList.remove('main-block-1__left-item--active'));
         document.querySelectorAll('.item').forEach(element => {
            element.classList.add('item--disabled')
         });

         if (el == link[0]) {
            document.querySelector('.item-description').classList.remove('item--disabled')
         }
         if (el == link[1]) {
            document.querySelector('.item-feedback').classList.remove('item--disabled')
         }

         el.classList.add('main-block-1__left-item--active');
      }
   });

   window.onresize = () => {
      if (window.innerWidth <= 660) {
         document.querySelector('.item-feedback').classList.remove('item--disabled')
      }
   }

   const feedbackMenuCross = document.querySelector('.feedback-menu__cross')
   const feedbackButton = document.querySelector('.item-feedback__button')
   const feedbackMenu = document.querySelector('.feedback-menu')
   const overlay = document.querySelector('.overlay')
   feedbackButton.onclick = () => {
      feedbackMenu.classList.add('feedback-menu--active')
      overlay.classList.add('overlay--active')
   }
   overlay.onclick = () => {
      overlay.classList.remove('overlay--active')
   }
   feedbackMenuCross.onclick = () => {
      overlay.classList.remove('overlay--active')
      feedbackMenu.classList.remove('feedback-menu--active')
   }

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

   window.addEventListener('load', () => {
      initSwiper4();
   });

   window.addEventListener('resize', () => {
      initSwiper4();
   });

   const swiper2 = new Swiper('.swiper-2', {
      // Optional parameters
      breakpoints: {
         1230: {
            spaceBetween: 20,
         },
         768: {
            spaceBetween: 20,
            slidesPerView: 'auto',
         },
         460: {
            spaceBetween: 20,
            slidesPerView: 'auto',
         },
         1: {
            spaceBetween: 20,
            slidesPerView: 'auto',
         },
      },
      direction: 'horizontal',
      loop: false,
      slidesPerView: 'auto',
      spaceBetween: 15,

      navigation: {
         nextEl: '.swiper-button-next-2',
         prevEl: '.swiper-button-prev-2',
      },
   });
   const swiper6 = new Swiper('.swiper-6', {
      breakpoints: {
         1230: {
            spaceBetween: 20,
         },
         768: {
            spaceBetween: 20,
            slidesPerView: 'auto',
         },
         460: {
            spaceBetween: 20,
            slidesPerView: 'auto',
         },
         1: {
            spaceBetween: 20,
            slidesPerView: 'auto',
         },
      },
      direction: 'horizontal',
      loop: false,
      slidesPerView: 'auto',
      spaceBetween: 15,

      navigation: {
         nextEl: '.swiper-button-next-6',
         prevEl: '.swiper-button-prev-6',
      },
   });

   const stars = document.querySelectorAll('.star');
   const starsArr = Array.from(stars);
   const ratingInput = document.getElementById('rating-value');

   stars.forEach((el) => {
      el.onclick = () => {
         const index = starsArr.indexOf(el);
         stars.forEach((item) => item.classList.remove('star--active'));
         for (let i = 0; i <= index; i++) stars[i].classList.add('star--active');
         ratingInput.value = index + 1; // 1..5
         console.log('Выбран рейтинг:', ratingInput.value);
      };
   });

   document.getElementById('review-form').addEventListener('submit', function (e) {
      e.preventDefault();

      const form = e.target;
      const formData = new FormData(form);

      formData.append('action', 'submit_review');

      console.log('FormData:', [...formData]);

      fetch('/wp-admin/admin-ajax.php', {
         method: 'POST',
         body: formData
      })
         .then(res => res.json())
         .then(data => {
            console.log('Ответ сервера:', data);
            if (data.success) {
               alert('Отзыв успешно добавлен!');
               form.reset();
               stars.forEach(s => s.classList.remove('star--active'));
               ratingInput.value = 0;
            } else {
               alert('Ошибка: ' + data.data);
            }
         })
         .catch(err => {
            console.error(err);
            alert('Сетевая ошибка. Смотри консоль.');
         });
   });
})
