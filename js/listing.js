// ADD & REMOVE COMMA FROM MIN & MAX INPUT DURING SEARCH IN LISTING PAGE
document.querySelectorAll(".price-input").forEach((input) => {
  // FORMAT EXISTING VALUES
  if (input.value !== "") {
    input.value = Number(input.value.replace(/,/g, "")).toLocaleString();
  }

  // FORMAT WHILE TYPING
  input.addEventListener("input", function () {
    let value = this.value.replace(/,/g, "");

    // ONLY NUMBERS
    value = value.replace(/\D/g, "");

    if (value === "") {
      this.value = "";

      return;
    }

    this.value = Number(value).toLocaleString();
  });
});

// REMOVE COMMAS BEFORE SUBMIT
document
  .getElementById("propertySearchForm")
  .addEventListener("submit", function () {
    document.querySelectorAll(".price-input").forEach((input) => {
      input.value = input.value.replace(/,/g, "");
    });
  });
