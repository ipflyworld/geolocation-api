(() => {
  const widgets = document.querySelectorAll('[data-ipfly-live]');
  if (!widgets.length) return;
  async function refresh() {
    try {
      if (document.hidden) return;
      const response = await fetch(widgets[0].dataset.ipflyLive, {cache:'no-store', credentials:'omit', mode:'same-origin'});
      const rows = response.ok ? await response.json() : [];
      for (const widget of widgets) {
        const body = widget.querySelector('tbody');
        body.replaceChildren();
        for (const item of rows) {
          const row = body.insertRow();
          row.insertCell().textContent = item.place;
          row.insertCell().textContent = item.time;
        }
        if (!rows.length) {
          const cell = body.insertRow().insertCell();
          cell.colSpan = 2;
          cell.textContent = response.ok ? 'No recent visits' : 'Visitor list unavailable';
        }
      }
    } catch { /* Retry after a network interruption. */ }
    finally { setTimeout(refresh,30000); }
  }
  setTimeout(refresh,30000);
})();
