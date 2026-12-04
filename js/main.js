// ===============================
// 🔄 SWITCH BETWEEN TABS
// ===============================
function switchToSignup(e) {
  if (e) e.preventDefault();

  const tabBtn = document.querySelector('[data-bs-target="#fc2"]');
  if (tabBtn) new bootstrap.Tab(tabBtn).show();
}

function switchToLogin(e) {
  if (e) e.preventDefault();

  const modal = new bootstrap.Modal(document.getElementById("loginModal"));
  modal.show();

  setTimeout(() => {
    const tabBtn = document.querySelector('[data-bs-target="#fc1"]');
    if (tabBtn) new bootstrap.Tab(tabBtn).show();
  }, 200);
}

// ===============================
// 🔐 LOGIN
// ===============================
document.getElementById("loginForm")?.addEventListener("submit", function (e) {
  e.preventDefault();

  let form = this;
  let formData = new FormData(form);

  let loginBtn = document.getElementById("loginBtn");
  let btnText = loginBtn.querySelector(".btn-text");
  let spinner = loginBtn.querySelector(".spinner-border");

  // LOADING STATE
  loginBtn.disabled = true;
  btnText.innerText = "Logging in...";
  spinner.classList.remove("d-none");

  // CLEAR ERRORS
  form
    .querySelectorAll(".is-invalid")
    .forEach((el) => el.classList.remove("is-invalid"));
  document
    .querySelectorAll(".error-email, .error-password")
    .forEach((el) => (el.innerText = ""));
  form.querySelectorAll(".form-error").forEach((el) => el.remove());

  fetch(form.action, {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.status === "error") {
        // FIELD ERRORS
        if (data.errors.email) {
          form.querySelector('[name="email"]').classList.add("is-invalid");
          document.querySelector(".error-email").innerText = data.errors.email;
        }

        if (data.errors.password) {
          form.querySelector('[name="password"]').classList.add("is-invalid");
          document.querySelector(".error-password").innerText =
            data.errors.password;
        }

        // GENERAL ERROR
        if (data.errors.general) {
          let errorBox = document.createElement("div");
          errorBox.className = "alert alert-danger form-error mb-3";
          errorBox.innerText = data.errors.general;
          form.prepend(errorBox);
        }

        shakeModal();
        resetLoginBtn();
        return;
      }

      if (data.status === "unverified") {
        window.location.href =
          "./controller/auth/notice.php?email=" +
          encodeURIComponent(form.email.value);
        return;
      }

      if (data.status === "success") {
        if (data.redirect) {
          window.location.href = data.redirect;
          return;
        }

        let redirect = document.getElementById("redirect")?.value;

        if (redirect) {
          window.location.href = decodeURIComponent(redirect);
        } else {
          window.location.reload(); // 🔥 stay on same page
        }
      }
    })
    .catch(() => {
      alert("Something went wrong");
      resetLoginBtn();
    });

  function resetLoginBtn() {
    loginBtn.disabled = false;
    btnText.innerText = "Login";
    spinner.classList.add("d-none");
  }
});

// ===============================
// 📝 REGISTER
// ===============================
document
  .getElementById("registerForm")
  ?.addEventListener("submit", function (e) {
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);

    let signUpBtn = document.getElementById("signUpBtn");
    let btnText = signUpBtn.querySelector(".btn-text");
    let spinner = signUpBtn.querySelector(".spinner-border");

    // LOADING STATE
    signUpBtn.disabled = true;
    btnText.innerText = "Signing up...";
    spinner.classList.remove("d-none");

    // CLEAR ERRORS
    form
      .querySelectorAll(".is-invalid")
      .forEach((el) => el.classList.remove("is-invalid"));
    form.querySelectorAll(".field-error").forEach((el) => el.remove());

    fetch(form.action, {
      method: "POST",
      body: formData,
    })
      .then((res) => res.json())
      .then((data) => {
        // CLEAR ERRORS AGAIN
        form
          .querySelectorAll(".is-invalid")
          .forEach((el) => el.classList.remove("is-invalid"));
        form.querySelectorAll(".field-error").forEach((el) => el.remove());

        if (data.status === "error") {
          Object.keys(data.errors).forEach((field) => {
            // 🔴 GENERAL ERROR (top)
            if (field === "general") {
              let box = document.createElement("div");
              box.className = "alert alert-danger mb-2 field-error";
              box.innerText = data.errors[field];
              form.prepend(box);
              return;
            }

            let input = form.querySelector(`[name="${field}"]`);

            if (input) {
              input.classList.add("is-invalid");

              let error = document.createElement("div");
              error.className = "text-danger small field-error";
              error.innerText = data.errors[field];

              input.parentElement.appendChild(error);
            }
          });

          // ===============================
          // 🔥 SCROLL + FOCUS FIRST ERROR
          // ===============================
          const firstError = form.querySelector(".is-invalid");

          if (firstError) {
            // Scroll to it
            firstError.scrollIntoView({
              behavior: "smooth",
              block: "center",
            });

            // Focus it (important for UX)
            setTimeout(() => {
              firstError.focus();
            }, 300);
          }

          resetSignUpBtn();
          shakeModal();
          return;
        }

        // ===============================
        // ✅ SUCCESS
        // ===============================
        if (data.status === "success") {
          window.location.href = data.redirect;
          return;
        }
      });

    function resetSignUpBtn() {
      signUpBtn.disabled = false;
      btnText.innerText = "Sign Up";
      spinner.classList.add("d-none");
    }

    function shakeModal() {
      form.classList.add("shake");
      setTimeout(() => form.classList.remove("shake"), 500);
    }
  });

// ===============================
// 🔁 FORGOT PASSWORD POPUP MODAL
// ===============================

function openForgotModal(e) {
  e.preventDefault();

  // Close login modal
  const loginModalEl = document.getElementById("loginModal");
  const loginModal = bootstrap.Modal.getInstance(loginModalEl);
  if (loginModal) loginModal.hide();

  // Open forgot modal
  const forgotModalEl = document.getElementById("forgotModal");
  const forgotModal = new bootstrap.Modal(forgotModalEl);

  setTimeout(() => {
    forgotModal.show();
  }, 300); // smooth transition
}

// ===============================
// 🔁 FORGOT PASSWORD
// ===============================
document.getElementById("forgotForm")?.addEventListener("submit", function (e) {
  e.preventDefault();

  let form = this;
  let formData = new FormData(form);

  let btn = document.getElementById("forgotBtn");
  let text = btn.querySelector(".btn-text");
  let spinner = btn.querySelector(".spinner-border");

  btn.disabled = true;
  text.innerText = "Sending...";
  spinner.classList.remove("d-none");

  fetch(form.action, {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      document.querySelector(".error-forgot").innerText = "";

      if (data.status === "error") {
        document.querySelector(".error-forgot").innerText = data.message;
        shakeModal();
      } else {
        let successBox = document.createElement("div");
        successBox.className = "alert alert-success text-center";
        successBox.innerText = "✅ " + data.message;

        form.prepend(successBox);
        form.reset();

        // ⏳ Wait 2–3 seconds, then close modal
        setTimeout(() => {
          // Remove success message
          successBox.remove();

          // Close forgot modal
          const forgotModalEl = document.getElementById("forgotModal");
          const forgotModal = bootstrap.Modal.getInstance(forgotModalEl);

          if (forgotModal) {
            forgotModal.hide();
          }
        }, 2500);
      }

      btn.disabled = false;
      text.innerText = "Send Reset Link";
      spinner.classList.add("d-none");
    });
});

// ===============================
// 🎯 MODAL AUTO TRIGGERS
// ===============================
document.addEventListener("DOMContentLoaded", function () {
  const params = new URLSearchParams(window.location.search);

  // VERIFIED
  if (params.get("verified") === "1") {
    openLoginModal();

    let email = params.get("email");
    if (email) {
      document.querySelector('#loginForm [name="email"]').value = email;
    }
  }

  // RESET SUCCESS
  if (params.get("reset") === "success") {
    openLoginModal();

    let email = params.get("email");
    if (email) {
      document.querySelector('#loginForm [name="email"]').value = email;
    }
  }

  // RESET PASSWORD TOKEN INVALID
  if (params.get("reset_error") === "invalid") {
    openLoginModal();

    let form = document.querySelector("#loginForm");

    let box = document.createElement("div");
    box.className = "alert alert-danger text-center";
    box.innerText = "Reset link expired. Request a new one.";

    form.prepend(box);

    setTimeout(() => box.remove(), 5000);
  }

  // RESET PASSWORD TOKEN EXPIRED
  if (params.get("reset_error") === "expired") {
    openLoginModal();

    let form = document.querySelector("#loginForm");

    let box = document.createElement("div");
    box.className = "alert alert-danger text-center";
    box.innerText = "Reset link expired. Request a new one.";

    form.prepend(box);

    setTimeout(() => box.remove(), 5000);
  }

  // LOGOUT
  if (params.get("logout") === "1") {
    openLoginModal();

    let form = document.querySelector("#loginForm");

    let box = document.createElement("div");
    box.className = "alert alert-success text-center";
    box.innerText = "👋 You have been logged out successfully.";

    form.prepend(box);

    setTimeout(() => box.remove(), 5000);
  }

  // SESSION TIMEOUT
  if (params.get("timeout") === "1") {
    openLoginModal();

    let form = document.querySelector("#loginForm");

    let box = document.createElement("div");
    box.className = "alert alert-danger text-center";
    box.innerText = "⏳ Session expired. Please login again.";

    form.prepend(box);

    setTimeout(() => box.remove(), 5000);
  }

  // CLEAN URL
  if (window.history.replaceState) {
    window.history.replaceState({}, document.title, window.location.pathname);
  }
});

// Open Login Modal
function openLoginModal() {
  const modal = new bootstrap.Modal(document.getElementById("loginModal"));
  modal.show();

  setTimeout(() => {
    const tabBtn = document.querySelector('[data-bs-target="#fc1"]');
    if (tabBtn) new bootstrap.Tab(tabBtn).show();
  }, 200);
}

// ===============================
// 💥 SHAKE EFFECT
// ===============================
function shakeModal() {
  const modalContent = document.querySelector(".modal-content");
  modalContent.classList.add("modal-shake");
  setTimeout(() => modalContent.classList.remove("modal-shake"), 300);
}

// RESET PASSWORD AUTO REOPEN LOGIN MODAL AND EMAIL AUTOFILL
document.addEventListener("DOMContentLoaded", function () {
  const resetSuccess = window.APP_DATA?.resetSuccess;
  const resetEmail = window.APP_DATA?.resetEmail;

  if (resetSuccess) {
    console.log("✅ RESET FLOW TRIGGERED");

    // OPEN LOGIN MODAL
    const modalEl = document.getElementById("loginModal");
    if (!modalEl) {
      console.error("❌ loginModal not found");
      return;
    }

    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    // SWITCH TO LOGIN TAB
    setTimeout(() => {
      const loginTabBtn = document.querySelector('[data-bs-target="#fc1"]');
      if (loginTabBtn) {
        new bootstrap.Tab(loginTabBtn).show();
      }
    }, 300);

    // ADD SUCCESS MESSAGE
    setTimeout(() => {
      const loginForm = document.getElementById("loginForm");

      if (!loginForm) {
        console.error("❌ loginForm not found");
        return;
      }

      // REMOVE OLD MESSAGE
      const oldMsg = loginForm.querySelector(".reset-success");
      if (oldMsg) oldMsg.remove();

      let msg = document.createElement("div");
      msg.className = "alert alert-success text-center mb-3 reset-success";
      msg.innerText = "✅ Password reset successful! You can now log in.";

      loginForm.prepend(msg);

      // AUTO REMOVE
      setTimeout(() => msg.remove(), 4000);

      // AUTOFILL EMAIL
      if (resetEmail) {
        const emailInput = loginForm.querySelector('[name="email"]');
        if (emailInput) emailInput.value = resetEmail;
      }
    }, 400);
  }
});

// SIMILAR HOMES LISTING DETAILS PAGE
$(".similar-listing-slider-one").owlCarousel({
  loop: true,
  margin: 20,
  nav: true,
  responsive: {
    0: { items: 1 },
    768: { items: 2 },
    1200: { items: 3 },
  },
});

document.querySelectorAll('#registerForm [name="password"], #resetForm [name="password"]').forEach(function (input) {
  if (input.dataset.meter) return;
  input.dataset.meter = "1";

  const meter = document.createElement("div");
  meter.className = "small mt-1";
  input.insertAdjacentElement("afterend", meter);

  input.addEventListener("input", function () {
    const value = input.value;
    let score = 0;
    if (value.length >= 8) score++;
    if (/[A-Z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[\W]/.test(value)) score++;

    const labels = ["Too weak", "Weak", "Fair", "Good", "Strong"];
    const colors = ["#c0392b", "#e67e22", "#d4a017", "#1e8449", "#0e6655"];
    meter.textContent = value ? labels[score] : "";
    meter.style.color = value ? colors[score] : "";
  });
});

document.getElementById("unlockContactBtn")?.addEventListener("click", function () {
  document.getElementById("ownerContact")?.classList.remove("d-none");
});

document.getElementById("inquiryForm")?.addEventListener("submit", function (e) {
  e.preventDefault();
  const form = this;
  const msg = document.getElementById("inquiryMsg");
  const btn = document.getElementById("inquiryBtn");
  btn.disabled = true;

  fetch("./controller/listing/inquiry.php", {
    method: "POST",
    body: new FormData(form),
  })
    .then(function (res) {
      return res.json();
    })
    .then(function (data) {
      msg.textContent = data.message || "";
      msg.className = "small mt-2 " + (data.status === "success" ? "text-success" : "text-danger");
      if (data.status === "success") form.reset();
      btn.disabled = false;
    })
    .catch(function () {
      msg.textContent = "Could not send the inquiry";
      msg.className = "small mt-2 text-danger";
      btn.disabled = false;
    });
});

