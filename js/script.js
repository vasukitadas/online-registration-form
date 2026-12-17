$(document).ready(function () {
  var $form = $("#registrationForm");

  // Helper to show or clear a field error
  function setFieldError($group, errorSelector, message) {
    if (message) {
      $group.addClass("has-error");
      $(errorSelector).text(message);
      return false;
    } else {
      $group.removeClass("has-error");
      $(errorSelector).text("");
      return true;
    }
  }

  // Individual field validators
  function validateTextField(inputSelector, errorSelector, label) {
    var $input = $(inputSelector);
    var $group = $input.closest(".form-group");
    var val = $.trim($input.val());

    if (!val) {
      return setFieldError($group, errorSelector, label + " is required.");
    }
    return setFieldError($group, errorSelector, "");
  }

  function validateDob() {
    var $input = $("#dob");
    var $group = $input.closest(".form-group");
    var val = $input.val();

    if (!val) {
      return setFieldError($group, "#dobError", "Date of birth is required.");
    }

    var dobDate = new Date(val);
    var today = new Date();
    if (dobDate >= today) {
      return setFieldError($group, "#dobError", "Date of birth must be in the past.");
    }

    var age = today.getFullYear() - dobDate.getFullYear();
    var monthDiff = today.getMonth() - dobDate.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dobDate.getDate())) {
      age--;
    }

    if (age < 15 || age > 100) {
      return setFieldError($group, "#dobError", "Applicant age must be between 15 and 100 years.");
    }

    return setFieldError($group, "#dobError", "");
  }

  function validateGender() {
    var $group = $("#genderGroup").closest(".form-group");
    if ($("input[name='gender']:checked").length === 0) {
      return setFieldError($group, "#genderError", "Please select a gender.");
    }
    return setFieldError($group, "#genderError", "");
  }

  function validateEmail() {
    var $input = $("#email");
    var $group = $input.closest(".form-group");
    var val = $.trim($input.val());
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!val) {
      return setFieldError($group, "#emailError", "Email address is required.");
    }
    if (!emailPattern.test(val)) {
      return setFieldError($group, "#emailError", "Please enter a valid email address.");
    }
    return setFieldError($group, "#emailError", "");
  }

  function validatePhone() {
    var $input = $("#phone");
    var $group = $input.closest(".form-group");
    var val = $.trim($input.val());
    var digitsOnly = val.replace(/\D/g, "");

    if (!val) {
      return setFieldError($group, "#phoneError", "Phone number is required.");
    }
    if (digitsOnly.length !== 10) {
      return setFieldError($group, "#phoneError", "Enter a valid 10-digit phone number.");
    }
    return setFieldError($group, "#phoneError", "");
  }

  function validatePostalCode() {
    var $input = $("#postalCode");
    var $group = $input.closest(".form-group");
    var val = $.trim($input.val());

    if (!val) {
      return setFieldError($group, "#postalCodeError", "PIN / Postal code is required.");
    }
    if (!/^[A-Za-z0-9\s-]{4,10}$/.test(val)) {
      return setFieldError($group, "#postalCodeError", "Enter a valid postal code (4-10 characters).");
    }
    return setFieldError($group, "#postalCodeError", "");
  }

  function validateDeclaration() {
    var $box = $("#declaration").closest(".declaration-box");
    if (!$("#declaration").is(":checked")) {
      return setFieldError($box, "#declarationError", "You must agree to the declaration before submitting.");
    }
    return setFieldError($box, "#declarationError", "");
  }

  // Restrict phone input to digits only (max 10)
  $("#phone").on("input", function () {
    var digits = $(this).val().replace(/\D/g, "").slice(0, 10);
    $(this).val(digits);
  });

  // Live character counter for notes textarea
  $("#notes").on("input", function () {
    var len = $(this).val().length;
    $("#notesCount").text(len + " / 400");
  });

  // Validate fields on blur / change
  $("#firstName").on("blur", function () {
    validateTextField("#firstName", "#firstNameError", "First name");
  });
  $("#lastName").on("blur", function () {
    validateTextField("#lastName", "#lastNameError", "Last name");
  });
  $("#dob").on("change blur", validateDob);
  $("input[name='gender']").on("change", validateGender);
  $("#email").on("blur", validateEmail);
  $("#phone").on("blur", validatePhone);
  $("#address").on("blur", function () {
    validateTextField("#address", "#addressError", "Street address");
  });
  $("#city").on("blur", function () {
    validateTextField("#city", "#cityError", "City");
  });
  $("#state").on("blur", function () {
    validateTextField("#state", "#stateError", "State / Province");
  });
  $("#postalCode").on("blur", validatePostalCode);
  $("#country").on("change", function () {
    validateTextField("#country", "#countryError", "Country");
  });
  $("#program").on("change", function () {
    validateTextField("#program", "#programError", "Program / Course");
  });
  $("#qualification").on("change", function () {
    validateTextField("#qualification", "#qualificationError", "Highest qualification");
  });
  $("#declaration").on("change", validateDeclaration);

  // Clear all validation states on reset
  $("#resetBtn").on("click", function () {
    $(".form-group, .declaration-box").removeClass("has-error");
    $(".error-msg").text("");
    $("#notesCount").text("0 / 400");
  });

  // Full validation on form submission
  $form.on("submit", function (e) {
    var isValid = true;

    if (!validateTextField("#firstName", "#firstNameError", "First name")) isValid = false;
    if (!validateTextField("#lastName", "#lastNameError", "Last name")) isValid = false;
    if (!validateDob()) isValid = false;
    if (!validateGender()) isValid = false;
    if (!validateEmail()) isValid = false;
    if (!validatePhone()) isValid = false;
    if (!validateTextField("#address", "#addressError", "Street address")) isValid = false;
    if (!validateTextField("#city", "#cityError", "City")) isValid = false;
    if (!validateTextField("#state", "#stateError", "State / Province")) isValid = false;
    if (!validatePostalCode()) isValid = false;
    if (!validateTextField("#country", "#countryError", "Country")) isValid = false;
    if (!validateTextField("#program", "#programError", "Program / Course")) isValid = false;
    if (!validateTextField("#qualification", "#qualificationError", "Highest qualification")) isValid = false;
    if (!validateDeclaration()) isValid = false;

    if (!isValid) {
      e.preventDefault();
      var $firstError = $(".has-error").first();
      if ($firstError.length) {
        $("html, body").animate(
          { scrollTop: $firstError.offset().top - 24 },
          300
        );
      }
    }
  });
});
