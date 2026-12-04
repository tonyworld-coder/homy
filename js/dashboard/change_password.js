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

$("#changePasswordForm").on("submit", function (e) {
  e.preventDefault();

  $(".text-danger.small").text("");

  let btn = $("#passwordBtn");
  let spinner = $("#passwordSpinner");

  btn.prop("disabled", true);
  spinner.removeClass("d-none");

  let formData = new FormData(this);

  fetch("../controller/dashboard/change_password.php", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      btn.prop("disabled", false);
      spinner.addClass("d-none");

      // VALIDATION
      if (data.status === "validation") {
        Object.keys(data.errors).forEach((key) => {
          $(".error-" + key).text(data.errors[key]);
        });

        showToast("Please fix the errors", "error");
        return;
      }

      // WRONG PASSWORD
      if (data.status === "old_password_wrong") {
        $(".error-old_password").text("Current password is incorrect");

        showToast("Wrong current password", "error");

        return;
      }

      // SAME PASSWORD
      if (data.status === "same_password") {
        $(".error-new_password").text("Use a different password");

        showToast("New password cannot be same as old password", "warning");

        return;
      }

      // SUCCESS
      if (data.status === "success") {
        $("#changePasswordForm")[0].reset();

        showToast("Password changed successfully", "success");
      }
    })
    .catch(() => {
      btn.prop("disabled", false);
      spinner.addClass("d-none");

      showToast("Something went wrong", "error");
    });
});

// TOGGLE PASSWORD VISIBILITY
$(document).on("click", ".toggle-password", function () {
  let target = $(this).data("target");

  let input = $("#" + target);

  let icon = $(this).find("i");

  if (input.attr("type") === "password") {
    input.attr("type", "text");

    icon.removeClass("fa-eye");
    icon.addClass("fa-eye-slash");
  } else {
    input.attr("type", "password");

    icon.removeClass("fa-eye-slash");
    icon.addClass("fa-eye");
  }
});
