/* ==========================================================================
   Assignment 1: Interactive Behavior (JavaScript + jQuery)
   ========================================================================== */

$(document).ready(function () {
  // 1. Dynamic Footer Year
  $("#currentYear").text(new Date().getFullYear());

  // 2. Active Navigation Link Highlighting
  var currentPage = window.location.pathname.split("/").pop() || "index.html";
  $(".nav-links a").each(function () {
    var href = $(this).attr("href");
    if (href === currentPage) {
      $(this).addClass("active").attr("aria-current", "page");
    }
  });

  // 3. Mobile Navigation Toggle
  $("#menuToggle").on("click", function () {
    var $nav = $("#primaryNav");
    $nav.toggleClass("open");
    var expanded = $nav.hasClass("open");
    $(this).attr("aria-expanded", expanded);
  });

  // 4. Theme Toggle (Light / Dark) with localStorage persistence
  var savedTheme = localStorage.getItem("assignment1_theme") || "light";
  applyTheme(savedTheme);

  $("#themeToggle").on("click", function () {
    var nextTheme =
      document.documentElement.getAttribute("data-theme") === "dark"
        ? "light"
        : "dark";
    applyTheme(nextTheme);
    localStorage.setItem("assignment1_theme", nextTheme);
  });

  function applyTheme(theme) {
    document.documentElement.setAttribute("data-theme", theme);
    $("#themeToggle").text(theme === "dark" ? "Light Mode" : "Dark Mode");
  }

  // 5. Resume Skill Category Filter (jQuery)
  $(".filter-btn").on("click", function () {
    var category = $(this).data("filter");
    $(".filter-btn").removeClass("active");
    $(this).addClass("active");

    if (category === "all") {
      $(".skill-tag").fadeIn(180);
    } else {
      $(".skill-tag").each(function () {
        var itemCat = $(this).data("category");
        if (itemCat === category) {
          $(this).fadeIn(180);
        } else {
          $(this).hide();
        }
      });
    }
  });

  // 6. Collapsible Project Descriptions (jQuery slideToggle)
  $(".project-header").on("click", function () {
    var $details = $(this).next(".project-details");
    var $indicator = $(this).find(".toggle-indicator");
    $details.slideToggle(200, function () {
      $indicator.text($details.is(":visible") ? "Hide" : "Details");
    });
  });

  // 7. Print Resume / Bio-data
  $("#printBtn").on("click", function () {
    window.print();
  });

  // 8. Back-to-Top Floating Button
  $(window).on("scroll", function () {
    if ($(this).scrollTop() > 220) {
      $("#backToTop").fadeIn(180);
    } else {
      $("#backToTop").fadeOut(180);
    }
  });

  $("#backToTop").on("click", function () {
    $("html, body").animate({ scrollTop: 0 }, 300);
  });
});
