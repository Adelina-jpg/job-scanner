/*
 * claude-shim.js
 * Die Seite wurde ursprünglich als Claude-Artefakt gebaut und spricht mit Claude über window.claude:
 *   - window.claude.use("db")  → Datenbank (collection, onSnapshot, doc().update())
 *   - window.claude.use("mcp") → geplante Aufgaben starten (Buttons)
 * Diese Datei stellt genau diese Schnittstelle nach, leitet aber alles an die eigene PHP-API weiter.
 * So bleibt der Code in index.html fast unverändert.
 */
(function () {
  const API = "api/";
  const POLL_MS = 60 * 1000; // so oft holt die Seite neue Daten (statt Echtzeit wie in Claude)

  // Die IDs der geplanten Claude-Aufgaben aus index.html und was sie jetzt auslösen
  const TRIGGERS = {
    trig_017QSgCPAtYyhTxsTsgUidQs: () => post("scan.php"),          // «Jetzt Jobportale prüfen»
    trig_01CYrCJohs6pxwnG6wAFBthp: () => post("bewerbung.php?id=" + encodeURIComponent(lastBewerbungJob || "")) // «Bewerbung schreiben»
  };
  let lastBewerbungJob = null;

  async function request(path, options) {
    const res = await fetch(API + path, Object.assign({ credentials: "same-origin" }, options));
    let body = null;
    try { body = await res.json(); } catch (e) { /* leere Antwort */ }
    if (!res.ok) {
      const err = new Error((body && body.error) || "HTTP " + res.status);
      err.code = "tool_error";
      throw err;
    }
    return body;
  }
  const post = (path) => request(path, { method: "POST" });

  /* ---------- Datenbank ---------- */

  const listeners = { companies: [], jobs: [] };

  // Feldnamen anpassen: index.html erwartet den Link zur Bewerbung als absolute https-Adresse
  function adapt(name, docs) {
    if (name !== "jobs") return docs;
    return docs.map((d) => d.bewerbungUrl ? Object.assign({}, d, { bewerbungFigma: new URL(d.bewerbungUrl, location.href).href }) : d);
  }

  async function refresh(name) {
    const docs = adapt(name, await request(name + ".php"));
    const snap = { docs: docs.map((d) => ({ id: d.id, data: () => d })) };
    for (const l of listeners[name]) l.onNext(snap);
  }
  const refreshAll = () => Promise.all(Object.keys(listeners).filter((n) => listeners[n].length).map((n) => refresh(n).catch(() => {})));

  function collection(name) {
    return {
      onSnapshot(onNext, onError) {
        listeners[name].push({ onNext, onError });
        const load = () => refresh(name).catch((e) => onError && onError(e));
        load();
        setInterval(load, POLL_MS);
        return () => {};
      },
      doc(id) {
        return {
          async update(fields) {
            // Firmen werden nur vom Scanner geändert. Das Frontend setzt hier nur requestedAt,
            // das übernimmt jetzt api/scan.php selbst.
            if (name !== "jobs") return;
            if (fields.bewerbung === "angefragt") lastBewerbungJob = id;
            await request("jobs.php?id=" + encodeURIComponent(id), {
              method: "PATCH",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify(fields)
            });
            await refresh("jobs");
          }
        };
      }
    };
  }

  /* ---------- Buttons ---------- */

  const mcp = {
    async callTool(server, tool, args) {
      const run = TRIGGERS[args && args.trigger_id];
      if (!run) {
        const err = new Error("Unbekannte Aufgabe");
        err.code = "tool_error";
        throw err;
      }
      const result = await run();
      await refreshAll();
      return result;
    }
  };

  window.claude = {
    use(capability) {
      if (capability === "db") return Promise.resolve({ collection });
      if (capability === "mcp") return Promise.resolve(mcp);
      return Promise.reject(new Error("Nicht verfügbar: " + capability));
    }
  };
})();
