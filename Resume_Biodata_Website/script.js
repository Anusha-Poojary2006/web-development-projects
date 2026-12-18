"use strict";

document.addEventListener("DOMContentLoaded", function () {
  var currentPage = document.body.dataset.page;
  var currentLink = document.querySelector('[data-nav="' + currentPage + '"]');
  if (currentLink) {
    currentLink.setAttribute("aria-current", "page");
  }

  document.querySelectorAll("[data-year]").forEach(function (yearElement) {
    yearElement.textContent = new Date().getFullYear();
  });

  var menuButton = document.querySelector(".menu-toggle");
  var menu = document.getElementById("primary-menu");
  if (menuButton && menu) {
    menuButton.addEventListener("click", function () {
      var isExpanded = menuButton.getAttribute("aria-expanded") === "true";
      menuButton.setAttribute("aria-expanded", String(!isExpanded));
      menu.classList.toggle("is-open", !isExpanded);
    });

    menu.addEventListener("click", function (event) {
      if (event.target.closest("a")) {
        menuButton.setAttribute("aria-expanded", "false");
        menu.classList.remove("is-open");
      }
    });
  }

  var printButton = document.querySelector("[data-print]");
  if (printButton) {
    printButton.addEventListener("click", function () {
      window.print();
    });
  }
});
