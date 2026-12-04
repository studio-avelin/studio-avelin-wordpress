/* ==========================================================================
 * Studio Avelin — index filters (/work/).
 * Without JavaScript the filter bar stays hidden and every row is shown.
 * ======================================================================== */
(function () {
  "use strict";

  document.querySelectorAll("[data-sa-index]").forEach(function (index) {
    var bar = index.querySelector(".sa-idx__filters");
    if (!bar) return;
    var buttons = bar.querySelectorAll("[data-filter]");
    var items = index.querySelectorAll(".sa-idx__item");
    bar.hidden = false;

    function apply(filter) {
      buttons.forEach(function (b) {
        var on = b.getAttribute("data-filter") === filter;
        b.classList.toggle("is-active", on);
        b.setAttribute("aria-pressed", on ? "true" : "false");
      });
      items.forEach(function (item) {
        item.hidden = filter !== "all" && item.getAttribute("data-filter") !== filter;
      });
    }

    buttons.forEach(function (b) {
      b.addEventListener("click", function () { apply(b.getAttribute("data-filter")); });
    });
  });
})();
