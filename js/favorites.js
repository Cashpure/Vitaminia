jQuery(document).ready(function ($) {

   const FAVORITE_CLASS = 'slide-heart--active';
   const PROCESSING_ATTR = 'data-fav-processing';

   const $favCountEls = $('.favorite-count');

   function showFavoriteMessage(text, isDelete = false) {
      const favSuccess = document.querySelector('.favorite-success');
      if (!favSuccess) return;

      if (isDelete) {
         favSuccess.classList.add('favorite-success--delete');
      } else {
         favSuccess.classList.remove('favorite-success--delete');
      }

      favSuccess.style.opacity = '1';
      favSuccess.innerHTML = text;

      setTimeout(() => {
         favSuccess.style.opacity = '0';
      }, 2000);
   }

   function setFavoriteCount(count) {
      $favCountEls.each(function () {
         $(this).text(count);
         if (count > 0) {
            $(this).css('background', '#00582A');
            $(this).css('display', 'block');
         } else {
            $(this).css('background', 'transparent');
            $(this).css('display', 'none');
         }
      });
   }

   function updateFavoriteUI(productId, inFavorites) {
      const selector = '.slide-2-heart[data-product-id="' + productId + '"]';
      const $hearts = $(selector);
      if (inFavorites) {
         $hearts.addClass(FAVORITE_CLASS);
      } else {
         $hearts.removeClass(FAVORITE_CLASS);
         $hearts.each(function () {
            const $slide = $(this).closest('.swiper-slide, .favorite-item');
            if ($slide.length && $('body').hasClass('page-template-page-favorites')) {
               $slide.remove();
            }
         });
      }
   }

   function showSpinnerOnCounts() {
      $favCountEls.each(function () {
         $(this).css('display', 'block');
         $(this).html('<div class="spinner-cart"></div>').css('background', 'transparent');
      });
   }

   showSpinnerOnCounts();

   $.ajax({
      url: favorites_ajax.url,
      method: 'POST',
      dataType: 'json',
      data: {
         action: 'get_favorite_ids',
         _ajax_nonce: favorites_ajax.nonce
      }
   }).done(function (resp) {
      if (resp && resp.success) {
         const ids = resp.data.ids || [];
         const count = resp.data.count || 0;
         setFavoriteCount(count);
         ids.forEach(function (id) {
            updateFavoriteUI(id, true);
         });
      } else {
         setFavoriteCount(0);
      }
   }).fail(function () {
      setFavoriteCount(0);
   });

   $(document).on('click', '.slide-2-heart', function (e) {
      e.preventDefault();
      showSpinnerOnCounts();

      if (!parseInt(favorites_ajax.is_logged_in)) {
         window.location.href = favorites_ajax.login_url;
         return;
      }

      const $heart = $(this);
      const productId = parseInt($heart.data('product-id'));

      if (isNaN(productId) || productId <= 0) return;

      if ($heart.attr(PROCESSING_ATTR) === '1') return;
      $heart.attr(PROCESSING_ATTR, '1').addClass('fav-processing');

      $.ajax({
         url: favorites_ajax.url,
         method: 'POST',
         dataType: 'json',
         data: {
            action: 'toggle_favorite',
            product_id: productId,
            _ajax_nonce: favorites_ajax.nonce
         }
      }).done(function (resp) {
         if (resp && resp.success) {
            updateFavoriteUI(productId, !!resp.data.in_favorites);
            setFavoriteCount(resp.data.count || 0);
            if (resp.data.in_favorites) {
               showFavoriteMessage('Товар добавлен в избранное!', false);
            } else {
               showFavoriteMessage('Товар удален из избранного', true);
            }
         } else {
            const msg = resp && resp.data && resp.data.message ? resp.data.message : 'Ошибка';
            alert(msg);
         }
      }).fail(function () {
         alert('Ошибка сервера. Попробуйте позже.');
      }).always(function () {
         $heart.removeAttr(PROCESSING_ATTR).removeClass('fav-processing');
      });
   });

});