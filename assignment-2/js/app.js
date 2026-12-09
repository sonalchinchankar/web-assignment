/* ==========================================================================
   Assignment 2: Client Validation & AJAX Submission (JavaScript + jQuery)
   ========================================================================== */

$(document).ready(function () {
  var $form = $("#registrationForm");
  var $formAlert = $("#formAlert");
  var $submitBtn = $("#submitBtn");
  var $formContainer = $("#formContainer");
  var $resultContainer = $("#applicationResult");

  // Fill Sample Data for fast testing
  $("#fillSampleBtn").on("click", function () {
    clearAllErrors();
    $("#fullName").val("Sonal");
    $("#email").val("sonal@example.com");
    $("#phone").val("9876543210");
    $("#dob").val("2005-05-15");
    $("input[name='gender'][value='Female']").prop("checked", true);
    $("#program").val("B.E. Computer Science & Engineering");
    $("#semester").val("5th Semester");
    $("#cgpa").val("8.85");
    $("input[name='skills[]']").prop("checked", false);
    $("input[name='skills[]'][value='Web Development']").prop("checked", true);
    $("input[name='skills[]'][value='Cloud Computing']").prop("checked", true);
    $("input[name='skills[]'][value='Database Systems']").prop("checked", true);
    $("#address").val("#42, Hampankatta Main Road, Mangaluru - 575001, Karnataka");
    $("#declaration").prop("checked", true);
  });

  // Reset Form button handler
  $("#resetBtn").on("click", function () {
    clearAllErrors();
  });

  // Clear field error on input/change
  $form.on("input change", "input, select, textarea", function () {
    var name = $(this).attr("name") || $(this).attr("id");
    var cleanName = name.replace("[]", "");
    $(this).removeClass("invalid");
    $("#error-" + cleanName).text("");
  });

  // Form Submission via jQuery AJAX to PHP backend
  $form.on("submit", function (event) {
    event.preventDefault();
    clearAllErrors();

    if (!validateClientForm()) {
      $formAlert
        .text("Please correct the highlighted fields before submitting.")
        .fadeIn(180);
      return;
    }

    $submitBtn.prop("disabled", true).text("Submitting...");

    $.ajax({
      url: "process.php",
      type: "POST",
      data: $form.serialize() + "&ajax=1",
      dataType: "json",
      success: function (response) {
        if (response && response.success) {
          $formContainer.slideUp(220, function () {
            $resultContainer.html(response.html).fadeIn(240);
            $("html, body").animate({ scrollTop: 0 }, 250);
          });
        } else {
          handleServerErrors(response);
        }
      },
      error: function (xhr) {
        if (xhr.status === 422 && xhr.responseJSON) {
          handleServerErrors(xhr.responseJSON);
        } else {
          $formAlert
            .text(
              "Unable to reach process.php. Make sure this app is running on a PHP server."
            )
            .fadeIn(180);
        }
      },
      complete: function () {
        $submitBtn.prop("disabled", false).text("Submit Application");
      }
    });
  });

  // Delegated click handlers for buttons inside dynamically rendered PHP result
  $resultContainer.on("click", "#printApplicationBtn", function () {
    window.print();
  });

  $resultContainer.on("click", "#newApplicationBtn", function () {
    $resultContainer.fadeOut(180, function () {
      $form[0].reset();
      clearAllErrors();
      $formContainer.slideDown(220);
    });
  });

  function validateClientForm() {
    var isValid = true;

    var fullName = $.trim($("#fullName").val());
    if (fullName.length < 2) {
      showFieldError("fullName", "Please enter your full name (at least 2 characters).");
      isValid = false;
    }

    var email = $.trim($("#email").val());
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      showFieldError("email", "Please enter a valid email address.");
      isValid = false;
    }

    var phone = $.trim($("#phone").val());
    if (!/^[0-9]{10}$/.test(phone)) {
      showFieldError("phone", "Please enter a valid 10-digit mobile number.");
      isValid = false;
    }

    var dob = $("#dob").val();
    if (!dob) {
      showFieldError("dob", "Please select your date of birth.");
      isValid = false;
    }

    if (!$("input[name='gender']:checked").val()) {
      showFieldError("gender", "Please select your gender.");
      isValid = false;
    }

    if (!$("#program").val()) {
      showFieldError("program", "Please select a program.");
      isValid = false;
    }

    if (!$("#semester").val()) {
      showFieldError("semester", "Please select your current semester.");
      isValid = false;
    }

    var cgpa = $.trim($("#cgpa").val());
    if (!cgpa || isNaN(cgpa) || Number(cgpa) < 0 || Number(cgpa) > 100) {
      showFieldError("cgpa", "Enter a valid CGPA (0-10) or Percentage (0-100).");
      isValid = false;
    }

    if ($("input[name='skills[]']:checked").length === 0) {
      showFieldError("skills", "Please select at least one technical interest.");
      isValid = false;
    }

    var address = $.trim($("#address").val());
    if (address.length < 8) {
      showFieldError("address", "Please enter your complete residential address.");
      isValid = false;
    }

    if (!$("#declaration").is(":checked")) {
      showFieldError("declaration", "You must confirm the declaration to submit.");
      isValid = false;
    }

    return isValid;
  }

  function handleServerErrors(response) {
    if (response && response.errors) {
      $.each(response.errors, function (field, msg) {
        showFieldError(field, msg);
      });
    }
    $formAlert
      .text(
        (response && response.message) ||
          "Validation failed on the server. Please review your inputs."
      )
      .fadeIn(180);
  }

  function showFieldError(field, message) {
    $("#" + field).addClass("invalid");
    $("#error-" + field).text(message);
  }

  function clearAllErrors() {
    $formAlert.hide().text("");
    $form.find(".invalid").removeClass("invalid");
    $form.find(".error-msg").text("");
  }
});
