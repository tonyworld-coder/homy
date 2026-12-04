document.addEventListener("DOMContentLoaded", function () {

  const alertBox = document.querySelector(".auto-dismiss");

  if (alertBox) {

    // ⏳ Fade out after 4 seconds
    setTimeout(() => {
      alertBox.style.transition = "opacity 0.5s";
      alertBox.style.opacity = "0";

      setTimeout(() => alertBox.remove(), 500);
    }, 4000);

    // 🧹 Clean URL (remove ?error=...)
    if (window.location.search.includes("error")) {
      if (window.history.replaceState) {
        window.history.replaceState({}, document.title, window.location.pathname);
      }
    }
  }

});