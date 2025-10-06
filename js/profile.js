document.addEventListener("DOMContentLoaded", function () {
   const saveButton = document.querySelector(".personal-button");

   if (saveButton) {
      saveButton.addEventListener("click", function (e) {
         e.preventDefault();

         const name = document.querySelector("input[name='profile_name']").value;
         const phone = document.querySelector("input[name='profile_phone']").value;
         const email = document.querySelector("input[name='profile_email']").value;
         const oldPass = document.querySelector("input[name='old_password']").value;
         const newPass = document.querySelector("input[name='new_password']").value;

         const data = new URLSearchParams();
         data.append("action", "update_user_profile");
         data.append("name", name);
         data.append("phone", phone);
         data.append("email", email);
         if (oldPass && newPass) {
            data.append("old_password", oldPass);
            data.append("new_password", newPass);
         }

         fetch(ajaxurl, {
            method: "POST",
            body: data
         })
            .then(res => res.json())
            .then(response => {
               if (response.success) {
                  alert(response.data.message);
                  location.reload();
               } else {
                  alert(response.data.message || "Ошибка сохранения");
               }
            })
            .catch(err => console.error("Ошибка:", err));
      });
   }

   document.querySelectorAll(".toggle-edit").forEach(link => {
      link.addEventListener("click", function (e) {
         e.preventDefault();
         const input = this.previousElementSibling;
         input.disabled = !input.disabled;
         input.focus();
         this.textContent = input.disabled ? "изменить" : "сохранить";
      });
   });

   const addressesContainer = document.querySelector(".me-addresses");

   function initToggleEdit(container) {
      container.querySelectorAll(".toggle-edit").forEach(link => {
         link.addEventListener("click", function(e){
            e.preventDefault();
            const input = this.previousElementSibling;
            if (!input) return;
            input.disabled = !input.disabled;
            input.focus();
            this.textContent = input.disabled ? "изменить" : "сохранить";
         });
      });
   }

   function initDelete(container) {
      container.querySelectorAll(".delete-address").forEach(btn => {
         btn.addEventListener("click", function(e){
            e.preventDefault();
            this.closest(".me-addresses__address").remove();
         });
      });
   }

   initToggleEdit(addressesContainer);
   initDelete(addressesContainer);

   addressesContainer.querySelector(".add-address").addEventListener("click", function(e){
      e.preventDefault();
      const count = addressesContainer.querySelectorAll(".me-addresses__address").length + 1;

      const html = `
      <div class="me-addresses__address" data-index="${count}">
         <div class="me-addresses__address-number">${count}</div>
         <div class="me-addresses__inner">
            <div class="me-addresses__address-mid">
               <div class="mid-top">
                  <input type="text" name="address_label[new_${count}]" value="Новый адрес" class="mid-top__name-input" disabled>
                  <a href="#" class="mid-top__change toggle-edit">изменить название</a>
               </div>
               <div class="input-inner">
                  <input type="text" name="address_value[new_${count}]" value="" placeholder="Введите адрес" class="mid-bottom" disabled>
                  <a href="#" class="mid-bottom__change toggle-edit">изменить</a>
               </div>
            </div>
            <div class="me-addresses__address-right">
               <div class="right-img">
                  <img src="${theme_uri}/img/me-bucket.svg" alt="svg">
               </div>
               <a href="#" class="right-change delete-address">удалить адрес</a>
            </div>
         </div>
      </div>
      `;
      addressesContainer.insertAdjacentHTML("beforeend", html);

      initToggleEdit(addressesContainer);
      initDelete(addressesContainer);
   });

   addressesContainer.querySelector(".save-addresses-button").addEventListener("click", function(e){
      e.preventDefault();

      const data = new FormData();
      addressesContainer.querySelectorAll(".me-addresses__address").forEach((addr, idx) => {
         const label = addr.querySelector(".mid-top__name-input").value.trim();
         const value = addr.querySelector(".mid-bottom").value.trim();
         if(value) data.append(`addresses[${idx}][label]`, label);
         if(value) data.append(`addresses[${idx}][value]`, value);
      });

      data.append("action", "update_user_addresses");

      fetch(ajaxurl, { method: "POST", body: data })
         .then(res => res.json())
         .then(res => {
            if(res.success){
               alert(res.data.message || "Адреса сохранены");
               location.reload();
            } else {
               alert(res.data.message || "Ошибка сохранения");
            }
         })
         .catch(err => console.error(err));
   });


   ////////////

   document.querySelectorAll(".item-right__button-repeat").forEach(btn => {
      btn.addEventListener("click", function () {
         const orderId = this.dataset.orderId;

         fetch(ajaxurl, {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
               action: "repeat_order",
               order_id: orderId
            })
         })
            .then(res => res.json())
            .then(response => {
               if (response.success) {
                  window.location.href = "/confirm/";
               } else {
                  alert(response.data || "Некоторых товаров нет в наличии");
               }
            });
      });
   });

   const tabs = document.querySelectorAll(".me-delivery__top-choose .choose-item");
   const orders = document.querySelectorAll(".me-delivery__content-item");

   tabs.forEach(tab => {
      tab.addEventListener("click", function () {
         tabs.forEach(t => t.classList.remove("choose-item--active"));
         this.classList.add("choose-item--active");

         const text = this.textContent.toLowerCase();

         orders.forEach(order => {
            order.style.display = "none";

            if (text === "все" && order.classList.contains("order-all")) {
               order.style.display = "";
            }
            if (text === "активные" && order.classList.contains("order-active")) {
               order.style.display = "";
            }
            if (text === "завершенные" && order.classList.contains("order-completed")) {
               order.style.display = "";
            }
         });
      });
   });




   const modal = document.getElementById("order-details-modal");
   const overlay = document.querySelector('.overlay')
   const catalogSearchMobile = document.querySelector('.catalog-search__mobile')

   document.querySelectorAll(".item-right__button-details").forEach(btn => {
      btn.addEventListener("click", function () {
         overlay.classList.add('overlay--active')
         if (catalogSearchMobile) {
            catalogSearchMobile.style.display = 'none'
         }
         const orderId = this.getAttribute("data-order-id");

         const data = new URLSearchParams();
         data.append("action", "get_order_details");
         data.append("order_id", orderId);

         fetch(ajaxurl, { method: "POST", body: data })
            .then(res => res.json())
            .then(response => {
               if (!response.success) {
                  alert(response.data);
                  return;
               }

               const order = response.data;

               modal.querySelector(".order-number").textContent = "Заказ №" + order.number;
               modal.querySelector(".order-status").textContent = order.status;
               modal.querySelector(".order-status").className = "order-status " + order.status_class;
               modal.querySelector(".info-date").textContent = "Дата заказа: " + order.date;
               modal.querySelector(".info-price").textContent = "Сумма заказа: " + order.total;
               modal.querySelector(".final-price").textContent = order.subtotal;
               modal.querySelector(".final-price-delivery").textContent = order.shipping_price;
               modal.querySelector(".final-price-total").textContent = order.total;
               modal.querySelector(".order-details__price-delivery .finish-text").textContent = order.shipping;

               const itemsContainer = modal.querySelector(".order-details__mid");
               itemsContainer.innerHTML = "";
               order.items.forEach(item => {
                  const html = `
                     <div class="order-details-item">
                        <div class="order-details-item__img">
                           <img src="${item.img}" alt="${item.name}">
                        </div>
                        <div class="order-details-item__name">${item.name}</div>
                        <div class="order-details-item__price">
                           <div class="order-details-item__price-current">${item.price}</div>
                        </div>
                        <div class="order-details-item__amount">${item.qty} шт.</div>
                        <div class="order-details-item__price">
                           <div class="order-details-item__price-current price-overall">${item.total}</div>
                        </div>
                     </div>
                  `;
                  itemsContainer.insertAdjacentHTML("beforeend", html);
               });

               modal.style.display = "block";

               const pdfButton = modal.querySelector(".order-pdf");
               pdfButton.onclick = function (e) {
                  e.preventDefault();

                  const content = modal.cloneNode(true);
                  content.style.display = "block";

                  const opt = {
                     margin: 10,
                     filename: "order-" + order.number + ".pdf",
                     image: { type: "jpeg", quality: 0.98 },
                     html2canvas: { scale: 2 },
                     jsPDF: { unit: "mm", format: "a4", orientation: "portrait" }
                  };

                  html2pdf().set(opt).from(content).save();
               };
            })
            .catch(err => console.error(err));
      });
   });
});