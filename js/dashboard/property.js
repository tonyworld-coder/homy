$(document).ready(function () {
  // =========================
  // DATA (NO NEED FOR locations.js NOW)
  // =========================
  const locations = {
    Nigeria: {
      Lagos: ["Ikeja", "Lekki", "Yaba", "Surulere"],
      Abuja: ["Wuse", "Maitama", "Garki"],
      Rivers: ["Port Harcourt", "Obio-Akpor"],
      Anambra: ["Awka", "Onitsha", "Nnewi"],
      Enugu: ["Enugu North", "Enugu South"],
      Oyo: ["Ibadan", "Ogbomosho"],
    },
  };

  const country = $("#country");
  const state = $("#state");
  const city = $("#city");

  // =========================
  // INIT NICE SELECT
  // =========================
  $("select").niceSelect();

  // =========================
  // LOAD COUNTRIES
  // =========================
  Object.keys(locations).forEach(function (c) {
    country.append(`<option value="${c}">${c}</option>`);
  });

  country.niceSelect("update");

  // =========================
  // COUNTRY → STATES
  // =========================
  country.on("change", function () {
    let selectedCountry = $(this).val();

    // RESET
    state.html('<option value="">Select State</option>');
    city.html('<option value="">Select City</option>');

    if (!locations[selectedCountry]) {
      $("select").niceSelect("update");
      return;
    }

    Object.keys(locations[selectedCountry]).forEach(function (s) {
      state.append(`<option value="${s}">${s}</option>`);
    });

    state.niceSelect("update");
    city.niceSelect("update");
  });

  // =========================
  // STATE → CITIES
  // =========================
  state.on("change", function () {
    let selectedCountry = country.val();
    let selectedState = $(this).val();

    city.html('<option value="">Select City</option>');

    if (
      !locations[selectedCountry] ||
      !locations[selectedCountry][selectedState]
    ) {
      city.niceSelect("update");
      return;
    }

    locations[selectedCountry][selectedState].forEach(function (c) {
      city.append(`<option value="${c}">${c}</option>`);
    });

    city.niceSelect("update");
  });
});

// PROPERTY IMAGE SECTION
document.getElementById("images").addEventListener("change", function () {
  let preview = document.getElementById("preview");
  preview.innerHTML = "";

  Array.from(this.files).forEach((file) => {
    let img = document.createElement("img");
    img.src = URL.createObjectURL(file);
    img.style.width = "100px";
    preview.appendChild(img);
  });
});

// PRICE BETTER UI DISPLAY (ADDS COMA WHILE TYPING)
document.getElementById("price").addEventListener("input", function (e) {
  let value = e.target.value.replace(/[^0-9]/g, ""); // remove non-numbers

  if (value) {
    e.target.value = Number(value).toLocaleString(); // format with commas
  } else {
    e.target.value = "";
  }
});

// PROPERTY FORM SUBMIT SYSTEM
document
  .getElementById("propertyForm")
  .addEventListener("submit", function (e) {
    e.preventDefault();

    // remove commas from price input before sending to backend
    let priceInput = document.getElementById("price");
    priceInput.value = priceInput.value.replace(/,/g, "");

    let form = this;
    let formData = new FormData(form);

    // SUBMIT BUTTON TEXT & SPINNER CHANGE FUNCTION
    let btn = document.getElementById("addPropertyBtn");
    let text = btn.querySelector(".btn-text");
    let spinner = btn.querySelector(".spinner-border");

    btn.disabled = true;
    text.innerText = "Submitting...";
    spinner.classList.remove("d-none");

    fetch(this.action, {
      method: "POST",
      body: formData,
    })
      .then((res) => res.text())
      .then((raw) => {
        console.log("RAW:", raw);

        if (!raw) throw new Error("Empty response");

        let data = JSON.parse(raw);

        // CLEAR ERRORS
        document
          .querySelectorAll(".text-danger")
          .forEach((el) => (el.innerText = ""));

        // REMOVE INVALID FROM INPUT, TEXTAREA, SELECT
        document
          .querySelectorAll(".is-invalid")
          .forEach((el) => el.classList.remove("is-invalid"));

        // 🔥 ALSO CLEAR NICE-SELECT VISUAL
        document
          .querySelectorAll(".nice-select")
          .forEach((el) => el.classList.remove("is-invalid"));

        if (data.status === "error") {
          Object.keys(data.errors).forEach((field) => {
            let input = document.querySelector(`[name="${field}"]`);

            // 🔥 FORCE FIX FOR TEXTAREA (DESCRIPTION)
            if (field === "description") {
              input = document.getElementById("description");
            }

            // 🔥 FALLBACK (SAFETY)
            if (!input) {
              input = document.getElementById(field);
            }

            let errorDiv = document.querySelector(`.error-${field}`);

            if (input) {
              input.classList.add("is-invalid");

              // ✅ NICE-SELECT FIX
              if (input.tagName === "SELECT") {
                let niceSelect = input.nextElementSibling;

                if (
                  niceSelect &&
                  niceSelect.classList.contains("nice-select")
                ) {
                  niceSelect.classList.add("is-invalid");
                }
              }
            } else {
              console.warn("❌ NOT FOUND:", field);
            }

            if (errorDiv) {
              errorDiv.innerText = data.errors[field];
            }
          });

          // ✅ SCROLL TO FIRST ERROR
          const firstError = document.querySelector(".is-invalid");

          if (firstError) {
            // 🔥 HANDLE NICE-SELECT
            if (firstError.tagName === "SELECT") {
              const niceSelect = firstError.nextElementSibling;

              if (niceSelect && niceSelect.classList.contains("nice-select")) {
                niceSelect.scrollIntoView({
                  behavior: "smooth",
                  block: "center",
                });

                // OPTIONAL: focus/open dropdown
                niceSelect.classList.add("open");
                resetAddPropertyBtn();
                return;
              }
            }

            // ✅ NORMAL INPUT / TEXTAREA
            firstError.scrollIntoView({
              behavior: "smooth",
              block: "center",
            });

            firstError.focus();
          }

          resetAddPropertyBtn();
          return;
        }

        if (data.status === "success") {
          if (data.warning) {
            let warningBox = document.getElementById("uploadWarning");

            let messages = [];

            if (data.warning.images?.length) {
              messages.push(
                `${data.warning.images.length} image(s) skipped (invalid format or too large).`,
              );
            }

            if (data.warning.documents?.length) {
              messages.push(
                `${data.warning.documents.length} document(s) skipped (invalid format or too large).`,
              );
            }

            warningBox.innerHTML = messages.join("<br>");
            warningBox.classList.remove("d-none");

            // ⏳ DELAY REDIRECT (VERY IMPORTANT)
            setTimeout(() => {
              window.location.href = data.redirect;
            }, 2500); // 2.5 seconds
          } else {
            // ✅ No warning → redirect immediately
            window.location.href = data.redirect;
          }
        }
      })
      .catch((err) => {
        console.error("ERROR:", err);
        alert("Something went wrong");
        resetAddPropertyBtn();
      });

    function resetAddPropertyBtn() {
      btn.disabled = false;
      text.innerText = "Submit Property";
      spinner.classList.add("d-none");
    }
  });

// Property Doc Preview Section
let selectedFiles = [];

document.getElementById("documents").addEventListener("change", function () {
  selectedFiles = Array.from(this.files);
  renderFiles();
});

function renderFiles() {
  const preview = document.getElementById("docPreview");
  preview.innerHTML = "";

  selectedFiles.forEach((file, index) => {
    let div = document.createElement("div");

    let icon = file.type.includes("image") ? "🖼️" : "📄";

    div.innerHTML = `
      ${icon} ${file.name}
      <button onclick="removeFile(${index})">❌</button>
    `;

    preview.appendChild(div);
  });
}
function removeFile(index) {
  selectedFiles.splice(index, 1);
  renderFiles();
}


