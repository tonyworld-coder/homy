// ===============================
// LOCATION (STATIC JS DATA)
// ===============================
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

// ===============================
// LOAD COUNTRIES
// ===============================
function loadCountries() {
  country.html('<option value="">Select Country</option>');

  Object.keys(locations).forEach((c) => {
    country.append(
      `<option value="${c}" ${c === selectedCountry ? "selected" : ""}>${c}</option>`,
    );
  });

  country.niceSelect("update");
}

// ===============================
// LOAD STATES
// ===============================
function loadStates(countryName, selected = null) {
  state.html('<option value="">Select State</option>');
  city.html('<option value="">Select City</option>');

  if (!locations[countryName]) return;

  Object.keys(locations[countryName]).forEach((s) => {
    state.append(
      `<option value="${s}" ${s === selected ? "selected" : ""}>${s}</option>`,
    );
  });

  state.niceSelect("update");

  // 🔥 Load cities if editing
  if (selected) {
    loadCities(countryName, selected, selectedCity);
  }
}

// ===============================
// LOAD CITIES
// ===============================
function loadCities(countryName, stateName, selected = null) {
  city.html('<option value="">Select City</option>');

  if (!locations[countryName] || !locations[countryName][stateName]) return;

  locations[countryName][stateName].forEach((c) => {
    city.append(
      `<option value="${c}" ${c === selected ? "selected" : ""}>${c}</option>`,
    );
  });

  city.niceSelect("update");
}

// ===============================
// EVENTS
// ===============================
country.on("change", function () {
  let selected = $(this).val();
  loadStates(selected);
});

state.on("change", function () {
  let selectedStateVal = $(this).val();
  loadCities(country.val(), selectedStateVal);
});

// ===============================
// INIT (FOR EDIT PAGE)
// ===============================
$(document).ready(function () {
  loadCountries();

  if (selectedCountry) {
    loadStates(selectedCountry, selectedState);
  }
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

// ===============================
// GLOBAL FILE STATE
// ===============================
let selectedFiles = [];
let selectedDocs = [];
let deletedImages = [];
let deletedDocs = [];

// ===============================
// IMAGE SELECT (ONLY ONE HANDLER)
// ===============================
$("#images")
  .off("change")
  .on("change", function () {
    selectedFiles = Array.from(this.files);
    renderPreview();
  });

// ===============================
// RENDER IMAGE PREVIEW
// ===============================
function renderPreview() {
  const preview = $("#preview");
  preview.html("");

  selectedFiles.forEach((file, index) => {
    if (!file.type.startsWith("image/")) return;

    const reader = new FileReader();

    reader.onload = function (e) {
      preview.append(`
        <div class="col-md-3 mb-3">
          <img src="${e.target.result}" 
               class="img-fluid rounded"
               style="height:150px; object-fit:cover; width:100%;">

          <button type="button"
                  class="btn btn-danger btn-sm w-100 mt-2 remove-preview"
                  data-index="${index}">
            Remove
          </button>
        </div>
      `);
    };

    reader.readAsDataURL(file);
  });
}

// ===============================
// REMOVE IMAGE BEFORE SUBMIT
// ===============================
$(document).on("click", ".remove-preview", function () {
  const index = $(this).data("index");

  selectedFiles.splice(index, 1);

  const dt = new DataTransfer();
  selectedFiles.forEach((file) => dt.items.add(file));

  $("#images")[0].files = dt.files;

  renderPreview();
});

// ===============================
// DOCUMENT SELECT
// ===============================
$("input[name='documents[]']")
  .off("change")
  .on("change", function () {
    selectedDocs = Array.from(this.files);
    renderDocs();
  });

// ===============================
// RENDER DOC PREVIEW
// ===============================
function renderDocs() {
  const preview = $("#docPreview");
  preview.html("");

  selectedDocs.forEach((file, index) => {
    preview.append(`
      <div class="d-flex justify-content-between align-items-center mb-2 border p-2 rounded">
        <span class="small">📄 ${file.name}</span>
        <button type="button"
                class="btn btn-sm btn-danger remove-doc-preview"
                data-index="${index}">
          Remove
        </button>
      </div>
    `);
  });
}

// ===============================
// REMOVE DOC BEFORE SUBMIT
// ===============================
$(document).on("click", ".remove-doc-preview", function () {
  const index = $(this).data("index");

  selectedDocs.splice(index, 1);

  const dt = new DataTransfer();
  selectedDocs.forEach((file) => dt.items.add(file));

  $("input[name='documents[]']")[0].files = dt.files;

  renderDocs();
});

let deleteType = ""; // image | document
let deleteId = "";

// ===============================
// CLICK REMOVE IMAGE
// ===============================
$(document).on("click", ".remove-image", function () {
  deleteType = "image";
  deleteId = $(this).data("id");

  $("#confirmMessage").text("Remove this image?");
  $("#confirmDeleteModal").modal("show");
});

// ===============================
// CLICK REMOVE DOCUMENT
// ===============================
$(document).on("click", ".remove-doc", function () {
  deleteType = "document";
  deleteId = $(this).data("id");

  $("#confirmMessage").text("Remove this document?");
  $("#confirmDeleteModal").modal("show");
});

// ===============================
// CONFIRM DELETE
// ===============================
$("#confirmDeleteBtn").on("click", function () {
  let url =
    deleteType === "image"
      ? "../controller/dashboard/delete_image.php"
      : "../controller/dashboard/delete_document.php";

  fetch(url, {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "id=" + deleteId,
  })
    .then((res) => res.json())
    .then((data) => {
      $("#confirmDeleteModal").modal("hide");

      if (data.status === "success") {
        if (deleteType === "image") {
          $("#image-" + deleteId).remove();
          deletedImages.push(deleteId); // ✅ track deletion
        } else {
          $("#doc-" + deleteId).remove();
          deletedDocs.push(deleteId); // ✅ track deletion
        }

        showToast(
          deleteType === "image" ? "Image removed" : "Document removed",
          "success",
        );
      } else {
        showToast("Failed to remove", "error");
      }
    })
    .catch(() => {
      $("#confirmDeleteModal").modal("hide");
      showToast("Error occurred", "error");
    });
});

// ===============================
// PRICE FORMAT
// ===============================
document.getElementById("price").addEventListener("input", function (e) {
  let value = e.target.value.replace(/[^0-9]/g, "");

  e.target.value = value ? Number(value).toLocaleString() : "";
});

// ===============================
// SUBMIT
// ===============================
$("#editPropertyForm").on("submit", function (e) {
  e.preventDefault();

  let priceInput = document.getElementById("price");

  // remove commas before submit
  let rawPrice = priceInput.value.replace(/,/g, "");
  priceInput.value = rawPrice;

  let formData = new FormData(this);

  formData.append("deleted_images", JSON.stringify(deletedImages));
  formData.append("deleted_docs", JSON.stringify(deletedDocs));

  let btn = $("#editPropertyBtn");
  let btnText = btn.find(".btn-text");
  let spinner = btn.find(".spinner-border");

  btn.prop("disabled", true);
  btnText.text("Updating...");
  spinner.removeClass("d-none");

  fetch("../controller/dashboard/update_property.php", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      // restore price format
      if (rawPrice) {
        priceInput.value = Number(rawPrice).toLocaleString();
      }

      btn.prop("disabled", false);
      btnText.text("Update Property");
      spinner.addClass("d-none");

      if (data.status === "nochange") {
        showToast("No changes made", "info");
        return;
      }

      if (data.status === "error") {
        showToast("Validation error", "error");
        return;
      }

      if (data.warning) {
        let msg = "";

        if (data.warning.images.length) {
          msg += "Images skipped: " + data.warning.images.join(", ") + "\n";
        }

        if (data.warning.documents.length) {
          msg += "Documents skipped: " + data.warning.documents.join(", ");
        }

        if (msg.trim() !== "") {
          showToast(msg, "warning");

          // Delay redirect so user sees the message
          setTimeout(() => {
            window.location.href = "properties_list.php?updated=1";
          }, 2000); // 2 seconds
          return;
        }
      }

      // No warning → redirect immediately
      window.location.href = "properties_list.php?updated=1";
    })
    .catch(() => {
      btn.prop("disabled", false);
      btnText.text("Update Property");
      spinner.addClass("d-none");

      showToast("Something went wrong", "error");

      // restore price format
      if (rawPrice) {
        priceInput.value = Number(rawPrice).toLocaleString();
      }
    });
});
