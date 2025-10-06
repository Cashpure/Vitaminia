document.addEventListener("DOMContentLoaded", () => {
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

   const applyBtn = document.querySelector(".filters__button");
   const resetBtn = document.querySelector(".reset-btn");
   const priceRange = document.getElementById("priceRange");
   const priceValue = document.getElementById("priceValue");
   const grid = document.querySelector(".right-main__grid");
   const showButtons = document.querySelectorAll(".right-top__var");
   const resultBlock = document.querySelector(".right-top__result");
   const moreBtn = document.querySelector(".right-main__more");

   let currentLimit = 12;
   let currentPrice = null;

   if (priceRange && priceValue) {
      fetch(ajaxurl + "?action=get_max_sale_price")
         .then(res => res.json())
         .then(data => {
            priceRange.max = data.max_price;
            priceRange.value = data.max_price;
            priceValue.textContent = data.max_price;
         });

      priceRange.addEventListener("input", () => {
         priceValue.textContent = priceRange.value;
      });
   }

   function loadProducts() {
      const params = new URLSearchParams();
      params.append("action", "filter_products");
      if (currentPrice) params.append("max_price", currentPrice);
      if (currentLimit) params.append("limit", currentLimit);

      params.append("is_sales_attr_page", "1");

      grid.innerHTML = '<div class="spinner"></div>';

      return fetch(ajaxurl, {
         method: "POST",
         headers: { "Content-Type": "application/x-www-form-urlencoded" },
         body: params.toString(),
      })
         .then((res) => res.json())
         .then((data) => {
            grid.innerHTML = data.html;

            if (typeof initButtonAnim === "function") initButtonAnim();
            if (typeof reinitCartButtons === "function") reinitCartButtons();

            if (resultBlock) {
               const count = data.count;
               resultBlock.textContent = `Найдено ${count} товаров`;
            }
         });
   }

   function updateMoreButtonVisibility() {
      if (!moreBtn) return;
      if (currentLimit === -1) {
         moreBtn.style.display = "none";
      } else {
         moreBtn.style.display = "flex";
      }
   }

   if (applyBtn) {
      applyBtn.addEventListener("click", function (e) {
         e.preventDefault();
         currentPrice = priceRange.value;
         loadProducts().then(updateMoreButtonVisibility);
      });
   }

   if (resetBtn) {
      resetBtn.addEventListener("click", function () {
         priceRange.value = priceRange.max;
         priceValue.textContent = priceRange.max;
         currentPrice = null;
         loadProducts().then(updateMoreButtonVisibility);
      });
   }

   function setLimit(limit) {
      currentLimit = limit;
      loadProducts().then(updateMoreButtonVisibility);
   }

   if (showButtons.length) {
      showButtons.forEach(btn => {
         btn.addEventListener("click", function (e) {
            e.preventDefault();

            showButtons.forEach(b => b.classList.remove("right-top__var--active"));
            this.classList.add("right-top__var--active");

            if (this.classList.contains("right-top__var-all")) {
               setLimit(-1);
            } else {
               setLimit(parseInt(this.textContent.trim()));
            }

            loadProducts().then(updateMoreButtonVisibility);
         });
      });
   }

   if (moreBtn) {
      moreBtn.addEventListener("click", () => {
         const activeBtn = document.querySelector(".right-top__var--active");
         const variants = Array.from(showButtons);
         console.log(showButtons)
         if (!activeBtn) return;

         const currentIndex = variants.indexOf(activeBtn);

         if (currentIndex < variants.length - 1) {
            const nextBtn = variants[currentIndex + 1];
            nextBtn.click();
         }
      });
   }

   loadProducts().then(updateMoreButtonVisibility);
});