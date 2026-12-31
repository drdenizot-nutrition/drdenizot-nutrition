// booking.js

document.addEventListener("DOMContentLoaded", () => {
  const revealButtons = document.querySelectorAll(
    ".booking-phone-reveal .wp-block-button__link"
  );

  revealButtons.forEach((button) => {
    button.addEventListener("click", (event) => {
        
      const phoneNumber = "03 80 74 38 38<br>Appuyer pour appeler";

      if(button.textContent !== phoneNumber){
          event.preventDefault();
      }

      button.textContent = phoneNumber;
      button.href = "tel:+33380743838";
      button.setAttribute("aria-label", `Appeler le cabinet au ${phoneNumber}`);
    });
  });
});
