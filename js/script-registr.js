document.addEventListener('DOMContentLoaded', () => {
   let reg = document.querySelector('.registr-top__reg')
   const aut = document.querySelector('.registr-top__aut')
   const regTop = document.querySelector('.registr-top')
   const regBtn = document.querySelector('.main-quest-request__left-button')

   reg.onclick = () => {
      reg.classList.add('registr-button--active')
      aut.classList.remove('registr-button--active')
      document.querySelector('.registr-form__reg').style.display = 'block'
      document.querySelector('.registr-form__aut').style.display = 'none'
   }
   aut.onclick = () => {
      aut.classList.add('registr-button--active')
      reg.classList.remove('registr-button--active')
      document.querySelector('.registr-form__reg').style.display = 'none'
      document.querySelector('.registr-form__aut').style.display = 'block'
   }

   regBtn.onclick = () => {
      document.querySelector('.congrats').style.display = 'block'
      document.querySelector('.registr-form__aut').style.display = 'none'
      document.querySelector('.registr-form__reg').style.display = 'none'
      regTop.style.display = 'none'
   }

   // Регистрация
   const regForm = document.querySelector('.registr-form__reg');
   regForm.addEventListener('submit', function (e) {
      e.preventDefault();

      const agree = document.querySelector('#input-check').checked;
      if (!agree) {
         alert('Вы должны согласиться с политикой конфиденциальности');
         return;
      }

      const name = document.querySelector('#input-name').value;
      const email = document.querySelector('#input-mail').value;
      const password = document.querySelector('#input-pass').value;

      fetch(my_ajax_object.ajax_url, {
         method: 'POST',
         headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
         body: new URLSearchParams({
            action: 'custom_register',
            name,
            email,
            password
         })
      })
         .then(res => res.json())
         .then(data => {
            if (data.success) {
               document.querySelector('.congrats').style.display = 'block';
               document.querySelector('.registr-form__aut').style.display = 'none';
               document.querySelector('.registr-form__reg').style.display = 'none';
               regTop.style.display = 'none';
            } else {
               alert(data.data);
            }
         });
   });

   const autForm = document.querySelector('.registr-form__aut');
   autForm.addEventListener('submit', function (e) {
      e.preventDefault();

      const email = document.querySelector('#input-mainl-aut').value;
      const password = document.querySelector('#input-pass-aut').value;
      const remember = document.querySelector('#input-check-aut').checked ? 1 : 0;

      fetch(my_ajax_object.ajax_url, {
         method: 'POST',
         headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
         body: new URLSearchParams({
            action: 'custom_login',
            email,
            password,
            remember
         })
      })
         .then(res => res.json())
         .then(data => {
            if (data.success) {
               window.location.href = "https://vitamin-ia.ru/me/";
            } else {
               alert(data.data);
            }
         });
   });
});
