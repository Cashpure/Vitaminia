document.addEventListener('DOMContentLoaded', () => {
   const rightChooseItem = document.querySelectorAll('.right-choose__item')

   rightChooseItem.forEach((el) => {
      el.onclick = () => {
         rightChooseItem.forEach((item) => {
            item.classList.remove('right-choose__item--active')
         })
         el.classList.add('right-choose__item--active')
      }
   })

   const choosePayment = document.querySelectorAll('.right-org__item-pay')

   choosePayment.forEach((el) => {
      el.onclick = () => {
         choosePayment.forEach((item) => {
            item.classList.remove('right-org__item--active')
         })
         el.classList.add('right-org__item--active')
      }
   })

   const itemTop = document.querySelectorAll('.main-comment-item__top')
   const leftItemTop = document.querySelectorAll('.left-item__top')

   function resize() {
      let imgWidth = window.getComputedStyle(document.querySelector('.main-comment-item__img')).width
      let nameWidth = window.getComputedStyle(document.querySelector('.main-comment-item__name')).width
      let priceWidth = window.getComputedStyle(document.querySelector('.main-comment-item__price-current')).width
      let amountWidth = window.getComputedStyle(document.querySelector('.main-comment-item__amount')).width

      let nameTopWidth = window.getComputedStyle(document.querySelector('.left-item__name')).width
      let priceTopWidth = window.getComputedStyle(document.querySelector('.left-item__price-current')).width
      let amountTopWidth = window.getComputedStyle(document.querySelector('.left-item__amount')).width

      itemTop[0].style.width = imgWidth
      itemTop[1].style.width = nameWidth
      itemTop[2].style.width = priceWidth
      itemTop[3].style.width = amountWidth
      itemTop[4].style.width = priceWidth

      leftItemTop[0].style.width = imgWidth
      leftItemTop[1].style.width = nameTopWidth
      leftItemTop[2].style.width = priceTopWidth
      leftItemTop[3].style.width = amountTopWidth
      leftItemTop[4].style.width = priceTopWidth
   }

   resize()

   window.addEventListener('resize', resize)

   const updateCartQuantity = (cartItemKey, quantity, callback) => {
      fetch('/?wc-ajax=update_cart', {
         method: 'POST',
         headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
         },
         body: `updates[${cartItemKey}]=${quantity}`
      })
         .then(response => response.text())
         .then(() => {
            if (callback) callback();
         })
         .catch(err => console.error(err));
   };

   document.querySelectorAll('.left-item__amount-minus').forEach(button => {
      button.addEventListener('click', () => {
         const parent = button.closest('.left-item');
         const qtyElem = parent.querySelector('.left-item__amount-number');
         let quantity = parseInt(qtyElem.textContent);
         if (quantity > 1) {
            quantity--;
            qtyElem.textContent = quantity;

            const cartItemKey = parent.dataset.cartKey;
            updateCartQuantity(cartItemKey, quantity, () => {
               const priceCurrent = parseFloat(parent.querySelector('.price-current').dataset.unitPrice);
               parent.querySelector('.price-total').textContent = (priceCurrent * quantity).toFixed(2);
            });
         }
      });
   });

   document.querySelectorAll('.left-item__amount-plus').forEach(button => {
      button.addEventListener('click', () => {
         const parent = button.closest('.left-item');
         const qtyElem = parent.querySelector('.left-item__amount-number');
         let quantity = parseInt(qtyElem.textContent);
         quantity++;
         qtyElem.textContent = quantity;

         const cartItemKey = parent.dataset.cartKey;
         updateCartQuantity(cartItemKey, quantity, () => {
            const priceCurrent = parseFloat(parent.querySelector('.price-current').dataset.unitPrice);
            parent.querySelector('.price-total').textContent = (priceCurrent * quantity).toFixed(2);
         });
      });
   });

   const updateFinalPrices = () => {
      let totalProducts = 0;
      document.querySelectorAll('.main-comment-item').forEach(item => {
         const qty = parseInt(item.querySelector('.item-result-amount').textContent);
         const unitPrice = parseFloat(item.querySelector('.result-price-current').dataset.unitPrice);
         totalProducts += qty * unitPrice;
      });

      const finalPriceElem = document.querySelector('.final-price');
      const totalPriceElem = document.querySelector('.price-total-adapt');
      if (finalPriceElem) finalPriceElem.textContent = totalProducts.toFixed(2) + ' руб.';
      if (totalPriceElem) totalPriceElem.textContent = totalProducts.toFixed(2) + ' руб.';

      const activeDelivery = document.querySelector('.right-org__item.right-org__item--active .delivery-price');
      let deliveryPrice = 0;
      if (activeDelivery) {
         const dp = parseFloat(activeDelivery.textContent.replace(/\D/g, ''));
         deliveryPrice = isNaN(dp) ? 0 : dp;
      }

      const finalDeliveryElem = document.querySelector('.final-price-delivery');
      if (finalDeliveryElem) {
         finalDeliveryElem.textContent = deliveryPrice === 0 ? 'Бесплатно' : deliveryPrice;
      }

      const finalTotalElem = document.querySelector('.final-price-total');
      if (finalTotalElem) {
         finalTotalElem.textContent = `${(totalProducts + deliveryPrice).toFixed(2)} руб.`;
      }
   };

   document.querySelectorAll('.right-org__item').forEach(item => {
      item.addEventListener('click', () => {
         document.querySelectorAll('.right-org__item').forEach(i => i.classList.remove('right-org__item--active'));
         item.classList.add('right-org__item--active');

         updateFinalPrices();
      });
   });

   jQuery(document).on('click', '.right-org__item-delivery', function(){
      let method_id = jQuery(this).data('method-id');
      jQuery('input[name^="shipping_method"][value="'+method_id+'"]').prop('checked', true).trigger('change');
   });

   updateFinalPrices();

   document.querySelectorAll('.left-item__amount-minus, .left-item__amount-plus').forEach(button => {
      button.addEventListener('click', () => {
         setTimeout(updateFinalPrices, 100);
      });
   });

   //оплата
   jQuery(document).ready(function($){
      $('.main-comment__button').on('click', function(e){
         if (!$('.input-check').is(':checked')) {
            e.preventDefault();
            alert('Необходимо согласиться с политикой конфиденциальности');
            return;
         }
   
         let comment = $('.main-comment__input').val();
         $('#custom_order_comment').val(comment);
      });
   });
});

