// booking.js

document.addEventListener("DOMContentLoaded", () => {
  const revealButtons = document.querySelectorAll(
    ".booking-phone-reveal"
  );

  revealButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const container = button.closest(".booking-phone");

      if (!container) return;

      const phoneLink = container.querySelector(
        ".booking-phone-link"
      );

      if (!phoneLink) return;

      button.hidden = true;
      phoneLink.hidden = false;
    });
  });
});
