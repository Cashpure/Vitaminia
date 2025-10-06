document.addEventListener("DOMContentLoaded", () => {
   const reviews = document.querySelectorAll(".main-content__item");
   const moreBtn = document.querySelector(".main-content__more");

   const initialLimit = 3;

   if (!reviews.length) return;

   reviews.forEach((review, index) => {
      if (index >= initialLimit) {
         review.style.display = "none";
      }
   });

   if (reviews.length <= initialLimit && moreBtn) {
      moreBtn.style.display = "none";
      return;
   }

   if (moreBtn) {
      moreBtn.addEventListener("click", () => {
         reviews.forEach((review) => {
            review.style.display = "";
         });

         moreBtn.style.display = "none";
      });
   }
});