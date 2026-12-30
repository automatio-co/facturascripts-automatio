/* The tab "Automatio": the button that adds the company, deleting a saved answer, and the form token of each call. */
document.addEventListener("DOMContentLoaded", function () {
  "use strict";
  var desk = document.querySelector("[data-automatio-desk]");
  if (!desk) return;

  document.addEventListener("click", function (event) {
    var take = event.target.closest(".automatio-take");
    if (take) {
      var box = desk.querySelector("textarea");
      if (box.disabled) return;
      box.value = box.value.trim() + "\n\n" + take.dataset.text;
      box.rows = 6;
      box.focus();
      box.setSelectionRange(0, 0);
    }
    var remove = event.target.closest(".automatio-delete");
    if (remove) {
      var item = remove.closest("details");
      var fields = Object.assign(JSON.parse(desk.dataset.fields), { "do": "delete", id: item.dataset.id });
      remove.disabled = true;
      fetch(desk.dataset.url, { method: "POST", credentials: "same-origin", body: new URLSearchParams(fields) })
        .then(function (response) { return response.json(); })
        .then(function (result) {
          if (result.ok) item.remove();
          else remove.disabled = false;
        }, function () { remove.disabled = false; });
    }
  });
});
