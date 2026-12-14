// my.js — my reports (with matches) and my claims
async function loadMine() {
  const [items, claims] = await Promise.all([api('api/items.php?mine=1'), api('api/claims.php')]);

  const itemBox = document.getElementById('myItems');
  if (!items.ok) { showError(items.error); itemBox.innerHTML = ''; }
  else if (!items.items.length) itemBox.innerHTML = '<div class="text-muted">No reports yet. <a href="report.php">Report an item</a>.</div>';
  else {
    itemBox.innerHTML = items.items.map((it) => `<div class="card shadow-sm"><div class="card-body">
        <div class="d-flex justify-content-between">
          <a class="fw-semibold" href="item.php?id=${Number(it.id)}">${esc(it.title)}</a>
          <span>${typeBadge(it.type)} ${statusBadge(it.status)}</span>
        </div>
        <div class="small text-muted">${esc(it.category)} · ${esc(buildingName(it.building))} · ${esc(it.item_date)}</div>
        ${it.matches.length ? `<div class="mt-2 small"><b>Possible matches:</b> ${it.matches.map((m) =>
          `<a href="item.php?id=${Number(m.id)}">${esc(m.title)}</a> (${esc(m.type)}, ${esc(m.item_date)})`).join(' · ')}</div>` : ''}
      </div></div>`).join('');
  }

  const claimBox = document.getElementById('myClaims');
  if (!claims.ok) { showError(claims.error); claimBox.innerHTML = ''; }
  else if (!claims.claims.length) claimBox.innerHTML = '<div class="text-muted">No claims yet.</div>';
  else {
    claimBox.innerHTML = claims.claims.map((c) => `<a class="list-group-item list-group-item-action d-flex justify-content-between"
        href="item.php?id=${Number(c.item_id)}"><span>${esc(c.title)}</span>${statusBadge(c.status)}</a>`).join('');
  }
}
loadMine();
