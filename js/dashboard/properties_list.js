// REMOVE ADD PROPERTY SUCCESS MESSAGE ON property_list.php file
document.addEventListener("DOMContentLoaded", function () {
  // REMOVE SUCCESS MESSAGE AFTER 4s
  setTimeout(() => {
    const alertBox = document.querySelector(
      "div.alert.alert-success.property-success",
    );
    if (alertBox) {
      alertBox.style.transition = "opacity 0.5s";
      alertBox.style.opacity = "0";
      setTimeout(() => alertBox.remove(), 500);
    }
  }, 4000);

  // CLEAN URL (?success=1)
  if (window.location.search.includes("success")) {
    if (window.history.replaceState) {
      window.history.replaceState({}, document.title, window.location.pathname);
    }
  }
});

// ===============================
// 🔔 TOAST FUNCTION (ADD HERE)
// ===============================
function showToast(message, type = "success") {
  let bg = "#28a745"; // success

  if (type === "error") bg = "#dc3545";
  if (type === "warning") bg = "#ffc107";
  if (type === "info") bg = "#17a2b8";

  const toast = $(`
    <div class="custom-toast">
      ${message}
    </div>
  `);

  toast.css({
    position: "fixed",
    bottom: "20px",
    right: "20px",
    background: bg,
    color: "#fff",
    padding: "12px 18px",
    borderRadius: "6px",
    zIndex: 9999,
    fontSize: "14px",
    boxShadow: "0 5px 15px rgba(0,0,0,0.2)",
    display: "none",
  });

  $("body").append(toast);

  toast.fadeIn(300);

  setTimeout(() => {
    toast.fadeOut(300, function () {
      $(this).remove();
    });
  }, 3000);
}


// ===============================
// 🗑 SOFT DELETE PROPERTY
// ===============================
let selectedPropertyId = null;

document.addEventListener("click", function (e) {

  if (e.target.classList.contains("open-delete-modal")) {
    selectedPropertyId = e.target.getAttribute("data-id");
  }

});

document.querySelector(".confirm-delete-btn")?.addEventListener("click", function () {

  if (!selectedPropertyId) return;

  fetch("../controller/dashboard/delete_property.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "id=" + selectedPropertyId
  })
  .then(res => res.json())
  .then(data => {

    if (data.status === "success") {

      // REMOVE CARD
      let card = document.getElementById("property-" + selectedPropertyId);
      if (card) card.remove();

      // CLOSE MODAL
      let modalEl = document.getElementById("deletePropertyModal");
      let modal = bootstrap.Modal.getInstance(modalEl);
      modal.hide();

      // ✅ SHOW SUCCESS TOAST
      showToast("Property deleted successfully", "success");

    } else {
      showToast(data.message || "Delete failed", "danger");
    }

  })
  .catch(() => {
    showToast("Something went wrong", "danger");
  });

});