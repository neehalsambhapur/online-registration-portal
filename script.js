$(function () {
  const form = $("#registrationForm");
  const today = new Date().toISOString().split("T")[0];
  $("#dob").attr("max", today);

  function showError(input, message) {
    $(input).addClass("invalid").siblings(".error").text(message);
  }
  function clearError(input) {
    $(input).removeClass("invalid").siblings(".error").text("");
  }
  form.find("input, select, textarea").on("input change", function () {
    clearError(this);
    if (this.id === "terms") $(".terms-error").text("");
  });

  form.on("submit", function (event) {
    let valid = true;
    const required = ["#full_name", "#email", "#phone", "#dob", "#gender",
                      "#qualification", "#programme", "#address"];
    required.forEach(function (selector) {
      const el = $(selector)[0];
      if (!el.value.trim()) {
        showError(el, "This field is required.");
        valid = false;
      } else if (!el.checkValidity()) {
        showError(el, selector === "#email" ? "Enter a valid email address." :
          selector === "#phone" ? "Enter a 10-digit phone number." : "Please check this value.");
        valid = false;
      }
    });
    if ($("#full_name").val().trim().length < 2) {
      showError("#full_name", "Name must contain at least 2 characters."); valid = false;
    }
    if ($("#dob").val() && $("#dob").val() > today) {
      showError("#dob", "Date of birth cannot be in the future."); valid = false;
    }
    if (!$("#terms").is(":checked")) {
      $(".terms-error").text("Please accept the confirmation to continue."); valid = false;
    }
    if (!valid) {
      event.preventDefault();
      $(".invalid").first().trigger("focus");
    }
  });
});