/*
 * demo-hint.js
 * Zeigt Besuchern einen Hinweis, dass ihre Änderungen nur für sie gelten (siehe api/session.php).
 * Die angemeldete Besitzerin sieht ihn nicht.
 */
(function () {
  fetch("api/session.php", { credentials: "same-origin" })
    .then((r) => r.json())
    .then((s) => {
      const el = document.getElementById("demo-hint");
      if (el && !s.admin) el.hidden = false;
    })
    .catch(() => {});
})();
