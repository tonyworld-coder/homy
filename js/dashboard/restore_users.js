// ===============================
// SHOW TOAST INITIALIZATION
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

let restoreUserId = null;
let restoreRow = null;

// OPEN MODAL
$(document).on("click", ".restore-user", function () {
  restoreUserId = $(this).data("id");

  // SAVE CURRENT ROW
  restoreRow = $(this).closest("tr");

  $("#restoreModal").modal("show");
});

// CONFIRM RESTORE
$("#confirmRestoreBtn").on("click", function () {
  let btn = $(this);

  btn.prop("disabled", true).text("Restoring...");

  fetch("../controller/admin/restore_user.php", {
    method: "POST",

    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },

    body: "user_id=" + restoreUserId,
  })
    .then((res) => res.json())

    .then((data) => {
      btn.prop("disabled", false).text("Restore");

      $("#restoreModal").modal("hide");

      if (data.status === "success") {
        // REMOVE ROW IMMEDIATELY
        restoreRow.fadeOut(300, function () {
          $(this).remove();

          // CHECK IF TABLE EMPTY
          if ($("tbody tr").length === 0) {
            $("table").replaceWith(`
            <div class="alert alert-info text-center">
              No deleted users found.
            </div>
          `);
          }
        });

        // TOAST
        showToast("User restored successfully", "success");
      } else {
        showToast(data.message || "Restore failed", "error");
      }
    })

    .catch(() => {
      btn.prop("disabled", false).text("Restore");

      showToast("Something went wrong", "error");
    });
});
