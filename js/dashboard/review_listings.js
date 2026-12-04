document.querySelectorAll("[data-review]").forEach(function (btn) {
  btn.addEventListener("click", function () {
    const propertyId = btn.getAttribute("data-id");
    const action = btn.getAttribute("data-review");
    let note = "";

    if (action === "reject") {
      note = window.prompt("Why is this ownership proof rejected?");
      if (!note) return;
    }

    btn.disabled = true;

    fetch("../controller/admin/review_property.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({
        property_id: propertyId,
        action: action,
        note: note,
      }),
    })
      .then(function (res) {
        return res.json();
      })
      .then(function (data) {
        if (data.status === "success") {
          window.location.reload();
          return;
        }
        alert(data.message || "Could not update this listing");
        btn.disabled = false;
      })
      .catch(function () {
        alert("Could not update this listing");
        btn.disabled = false;
      });
  });
});
