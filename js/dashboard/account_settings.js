// ===============================
// TOGGLE PASSWORD
// ===============================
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

// ===============================
// DELETE USER ACCOUNT
// ===============================
$("#deleteAccountForm").on("submit", function (e) {
  e.preventDefault();

  $(".error-password").text("");

  let btn = $("#deleteAccountBtn");
  let spinner = $("#deleteSpinner");

  btn.prop("disabled", true);

  spinner.removeClass("d-none");

  let formData = new FormData(this);

  fetch("../controller/dashboard/delete_account.php", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      btn.prop("disabled", false);

      spinner.addClass("d-none");

      // VALIDATION
      if (data.status === "validation") {
        $(".error-password").text(data.message);

        return;
      }

      // WRONG PASSWORD
      if (data.status === "wrong_password") {
        $(".error-password").text("Incorrect password");

        showToast("Wrong password", "error");

        return;
      }

      // SUCCESS
      if (data.status === "success") {
        showToast("Account deleted successfully", "success");

        setTimeout(() => {
          window.location.href = "/homy/index.php";
        }, 1500);
      }
    })
    .catch(() => {
      btn.prop("disabled", false);

      spinner.addClass("d-none");

      showToast("Something went wrong", "error");
    });
});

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

// ===========================
// IMAGE PREVIEW
// ===========================
$("#profile_picture").on("change", function () {
  const file = this.files[0];

  if (!file) return;

  const reader = new FileReader();

  reader.onload = function (e) {
    $("#profilePreview").attr("src", e.target.result);
    $("#profilePrev").attr("src", e.target.result);
    
  };

  reader.readAsDataURL(file);
});

// ===========================
// UPDATE USER PROFILE LOGIC
// ===========================
$("#profileForm").on("submit", function (e) {
  e.preventDefault();

  $(".text-danger.small").text("");

  let btn = $("#profileBtn");
  let spinner = $("#profileSpinner");

  btn.prop("disabled", true);
  spinner.removeClass("d-none");

  let formData = new FormData(this);

  fetch("../controller/dashboard/update_profile.php", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      btn.prop("disabled", false);
      spinner.addClass("d-none");

      if (data.status === "validation") {
        Object.keys(data.errors).forEach((key) => {
          $(".error-" + key).text(data.errors[key]);
        });

        showToast("Please fix the errors", "error");
        return;
      }

      if (data.status === "nochange") {
        showToast("No changes made", "warning");
        return;
      }

      if (data.status === "success") {
        showToast("Profile updated successfully", "success");
      }
    })
    .catch(() => {
      btn.prop("disabled", false);
      spinner.addClass("d-none");

      showToast("Something went wrong", "error");
    });
});

$("#saveBankBtn").on("click", function () {
  const btn = $(this);
  const message = $("#bankMessage");
  const bank = $("#bank_code");
  const account = $("#account_number").val().replace(/\D/g, "");
  message.removeClass("text-danger text-success").text("");
  btn.prop("disabled", true);

  const body = new FormData();
  body.append("bank_code", bank.val());
  body.append("bank_name", bank.find("option:selected").text());
  body.append("account_number", account);

  fetch("../controller/dashboard/save_bank.php", { method: "POST", body })
    .then((res) => res.json())
    .then((data) => {
      message.text(data.message || "");
      message.addClass(data.status === "success" ? "text-success" : "text-danger");
      if (data.status === "success") {
        setTimeout(() => window.location.reload(), 800);
      }
      btn.prop("disabled", false);
    })
    .catch(() => {
      message.text("Could not save the account").addClass("text-danger");
      btn.prop("disabled", false);
    });
});
