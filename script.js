// Wait until the browser has built the HTML document.
document.addEventListener("DOMContentLoaded", () => {
  // querySelectorAll returns every element matching the CSS selector.
  // This catches both the database toast and session flash toasts.
  const toasts = document.querySelectorAll(".toast");

  toasts.forEach((toast) => {
    // Keep the toast visible long enough for the user to read it.
    setTimeout(() => {
      // Adding the class starts the CSS fadeOut animation in style.css.
      toast.classList.add("hide");

      // Wait for the 400ms animation to finish, then remove the element.
      setTimeout(() => toast.remove(), 400);
    }, 3000);
  });
});
