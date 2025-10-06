document.addEventListener("DOMContentLoaded", () => {
   const cart = document.querySelector('.header-main__link-cart')
   const cartNumber = document.querySelectorAll('.cart-number')
   cartNumber.forEach((el) => {
      el.style.display = 'block'
      el.style.background = 'transparent'
      el.innerHTML = '<div class="spinner-cart"></div>';
   })

   const alertBoxCall = document.getElementById("call-request-success");
   if (alertBoxCall) {
      setTimeout(() => {
         alertBoxCall.classList.add("hidden");
      }, 3000);
   }
   const alertBoxSub = document.getElementById("subscription-success");
   if (alertBoxSub) {
      setTimeout(() => {
         alertBoxSub.classList.add("hidden");
      }, 3000);
   }
   const alertBoxQuest = document.getElementById("quest-request-success");
   if (alertBoxQuest) {
      setTimeout(() => {
         alertBoxQuest.classList.add("hidden");
      }, 3000);
   }
   const alertBoxMiniPhone = document.getElementById("mini-call-success");
   if (alertBoxMiniPhone) {
      setTimeout(() => {
         alertBoxMiniPhone.classList.add("hidden");
      }, 3000);
   }

   let phoneIcon = document.querySelector('.header-top__phone-inner')
   const phoneIconMain = document.querySelector('.header-main__phone-icon')
   const phoneText = document.querySelector('.header-top__phone-text')
   const overlay = document.querySelector('.overlay')
   const callCross = document.querySelector('.call-request__cross')
   const callRequest = document.querySelector('.call-request')
   const headerLinkCatalog = document.querySelectorAll('.catalog-header')
   const headerLinkCatalogArrow = document.querySelector('.catalog-arrow')
   const footerLinkCatalog = document.querySelector('.footer-under__catalog')
   const catalogMenu = document.querySelector('.catalog-menu')
   const catalogMenuTitleLink = document.querySelectorAll('.catalog-menu__block-title-link')
   const catalogSearchMobile = document.querySelector('.catalog-search__mobile')
   const container = document.querySelector('.container')
   const feedbackMenu = document.querySelector('.feedback-menu')

   phoneIcon.onmouseover = () => {
      phoneIcon = document.querySelector('.header-top__phone-inner')
      phoneIcon.classList.add('header-top__phone-inner--active')
      setTimeout(() => {
      }, 100);
      phoneText.style.display = 'block'
   }
   phoneIcon.onmouseout = () => {
      phoneIcon = document.querySelector('.header-top__phone-inner')
      phoneIcon.classList.remove('header-top__phone-inner--active')
      phoneText.style.display = 'none'
   }
   phoneIcon.onclick = () => {
      overlay.classList.add('overlay--active')
      callRequest.classList.add('call-request--active')
      if (catalogSearchMobile) {
         catalogSearchMobile.style.display = 'none'
      }
   }
   phoneIconMain.onclick = () => {
      overlay.classList.add('overlay--active')
      callRequest.classList.add('call-request--active')
      if (catalogSearchMobile) {
         catalogSearchMobile.style.display = 'none'
      }
   }
   overlay.onclick = () => {
      overlay.classList.remove('overlay--active')
      callRequest.classList.remove('call-request--active')
      if (feedbackMenu) {
         feedbackMenu.classList.remove('feedback-menu--active')
      }
      const modal = document.getElementById("order-details-modal");
      if (modal) {
         modal.style.display = 'none'
      }
      if (catalogSearchMobile) {
         catalogSearchMobile.style.display = 'flex'
      }
   }
   callCross.onclick = () => {
      overlay.classList.remove('overlay--active')
      callRequest.classList.remove('call-request--active')
      if (catalogSearchMobile) {
         catalogSearchMobile.style.display = 'flex'
      }
      if (feedbackMenu) {
         feedbackMenu.classList.remove('feedback-menu--active')
      }
      const modal = document.getElementById("order-details-modal");
      if (modal) {
         modal.style.display = 'none'
      }
   }

   headerLinkCatalog.forEach((el) => {
      el.onclick = () => {
         catalogMenu.classList.toggle('catalog-menu--active')
         headerLinkCatalogArrow.classList.toggle('catalog-arrow--active')
         document.querySelector('.catalog-main').classList.toggle('catalog-main--active')

         if (window.innerWidth <= 1230) {
            document.querySelector('.header-main__inner').classList.toggle('header-main__inner--catalog')
         }
      }
   })

   footerLinkCatalog.onclick = () => {
      footerLinkCatalog.classList.toggle('footer-under__catalog--active')
      catalogMenu.classList.toggle('catalog-menu--active')
      headerLinkCatalogArrow.classList.toggle('catalog-arrow--active')
      document.querySelector('.catalog-main').classList.toggle('catalog-main--active')
      document.querySelectorAll('.footer-under__link').forEach((el) => {
         el.classList.toggle('footer-under__link--active')
      })
   }

   catalogMenuTitleLink.forEach((el) => {
      el.onmouseover = () => {
         el.classList.add('catalog-menu__block-title-link--active')
      }
   })
   catalogMenuTitleLink.forEach((el) => {
      el.onmouseout = () => {
         el.classList.remove('catalog-menu__block-title-link--active')
      }
   })

   const catalogMenuSize = () => {
      if (window.innerWidth >= 1230) {
         catalogMenu.style.width = getComputedStyle(container).getPropertyValue('width')
         document.querySelectorAll('.catalog-menu__block-list').forEach((el) => {
            el.style.display = 'block'
         })
      } else {
         catalogMenu.style.width = '100%'
         catalogMenu.classList.remove('catalog-menu--active')
         headerLinkCatalogArrow.classList.remove('catalog-arrow--active')
         document.querySelector('.catalog-main').classList.remove('catalog-main--active')
         document.querySelector('.header-main__inner').classList.remove('header-main__inner--catalog')
         document.querySelectorAll('.footer-under__link').forEach((el) => {
            el.classList.remove('footer-under__link--active')
         })
         footerLinkCatalog.classList.remove('footer-under__catalog--active')
         document.querySelectorAll('.catalog-menu__block-list').forEach((el) => {
            el.style.display = 'none'
         })
      }
   }

   window.onload = () => {
      catalogMenuSize()
   }
   window.onresize = () => {
      catalogMenuSize()
   }

   const up = document.querySelector('.up')
   up.onclick = () => {
      window.scrollTo({
         top: 0,
         behavior: 'smooth'
      })
   }

   window.onscroll = () => {
      if (window.scrollY >= 200) {
         up.style.opacity = '1'
      } else up.style.opacity = '0'
   }

   const phoneInput = document.querySelectorAll('.input-phone');
   phoneInput.forEach((el) => {
      el.addEventListener('input', onPhoneInput);
      el.addEventListener('focus', onPhoneInput);
      el.addEventListener('blur', onPhoneBlur);
      el.addEventListener('keydown', onPhoneKeyDown);
   })

   function onPhoneInput(e) {
      let input = e.target,
         inputNumbersValue = input.value.replace(/\D/g, ''),
         formattedInputValue = '+7 (';

      if (!inputNumbersValue) return input.value = '';

      if (inputNumbersValue[0] === '8') {
         inputNumbersValue = inputNumbersValue.substring(1);
      } else if (inputNumbersValue.startsWith('7')) {
         inputNumbersValue = inputNumbersValue.substring(1);
      }

      if (inputNumbersValue[0] !== '9') {
         inputNumbersValue = '9' + inputNumbersValue;
      }

      if (inputNumbersValue.length > 0) {
         formattedInputValue += inputNumbersValue.substring(0, 3);
      }
      if (inputNumbersValue.length >= 4) {
         formattedInputValue += ') ' + inputNumbersValue.substring(3, 6);
      }
      if (inputNumbersValue.length >= 7) {
         formattedInputValue += '-' + inputNumbersValue.substring(6, 8);
      }
      if (inputNumbersValue.length >= 9) {
         formattedInputValue += '-' + inputNumbersValue.substring(8, 10);
      }

      input.value = formattedInputValue;
   }

   function onPhoneBlur(e) {
      const input = e.target;
      if (input.value.replace(/\D/g, '').length < 11) {
         input.value = '';
      }
   }

   function onPhoneKeyDown(e) {
      const input = e.target;
      if (e.key === 'Backspace' && input.value.replace(/\D/g, '').length <= 1) {
         input.value = '';
      }
   }

   document.querySelectorAll('.catalog-title__acc').forEach(toggle => {
      toggle.addEventListener('click', () => {
         if (window.innerWidth <= 1230) {
            const content = toggle.nextElementSibling;
            content.style.display = content.style.display === 'block' ? 'none' : 'block';
            toggle.classList.toggle('catalog-title__acc--active')
         }
      });
   });

   function initButtonAnim() {
      const buttons = document.querySelectorAll(".button-anim");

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
   }
   initButtonAnim()

   const searchInputs = document.querySelectorAll(".catalog-search__input");

   if (searchInputs.length > 0) {
      searchInputs.forEach(input => {
         const searchBlock = input.closest(".search-block");
         const resultsContainer = searchBlock.querySelector(".search-results");

         // Поиск при вводе
         input.addEventListener("keyup", function () {
            let query = this.value.trim();

            if (query.length < 2) {
               resultsContainer.innerHTML = "";
               resultsContainer.style.display = "none";
               return;
            } else {
               resultsContainer.style.display = "block";
            }

            fetch(my_ajax_object.ajax_url + "?action=search_products&term=" + encodeURIComponent(query))
               .then(response => response.json())
               .then(data => {
                  let html = "";
                  if (data.length > 0) {
                     html = "<ul>";
                     data.forEach(item => {
                        html += `
                        <li>
                           <a href="${item.url}">
                              <img src="${item.image}" style="width:40px;height:40px;object-fit:cover;margin-right:8px;border-radius:50%;">
                              ${item.title} - ${item.price}
                           </a>
                        </li>`;
                     });
                     html += "</ul>";
                  } else {
                     html = "<p style='padding:10px;'>Ничего не найдено</p>";
                  }

                  resultsContainer.innerHTML = html;
               });
         });

         // Клик по инпуту не закрывает список
         input.addEventListener("focus", () => {
            if (resultsContainer.innerHTML.trim() !== "") {
               resultsContainer.style.display = "block";
            }
         });

         // Клик вне поиска скрывает список
         document.addEventListener("click", function (e) {
            if (!searchBlock.contains(e.target)) {
               resultsContainer.style.display = "none";
            }
         });
      });
   }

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

   let refreshFlag = false

   function refreshCartData() {
      fetch(wc_add_to_cart_params.ajax_url, {
         method: "POST",
         headers: { "Content-Type": "application/x-www-form-urlencoded" },
         body: new URLSearchParams({ action: "get_cart_info" })
      })
         .then(res => res.json())
         .then(data => {
            if (refreshFlag == true) {
               document.querySelector('.cart-success').style.opacity = '1'
               setTimeout(() => {
                  document.querySelector('.cart-success').style.opacity = '0'
               }, 2000);
            } else refreshFlag = true

            updateCartCount(data.count, data.total);
            cartNumberDefault = data.count;
            cartNumber.forEach((el) => {
               el.style.background = '#00582A'
            })
         });
   }

   refreshCartData();

   jQuery(document.body).on('click', '.add_to_cart_button', function () {
      cartNumber.forEach((el) => {
         el.innerHTML = '<div class="spinner-cart"></div>';
         el.style.background = 'transparent'
      })
   });

   jQuery(document.body).on('added_to_cart', function () {
      refreshCartData();
   });

   cart.onmouseover = () => {
      cartNumber.forEach((el) => {
         const count = el.dataset.count || 0;
         const total = el.dataset.total || 0;
         el.textContent = `${count} товаров на сумму ${total} руб.`;
      })
   }

   cart.onmouseout = () => {
      cartNumber.forEach((el) => {
         el.textContent = el.dataset.count || 0;
      })
   }

})

