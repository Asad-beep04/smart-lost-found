// admin.js — dashboard numbers, approve / reject claims, handover log
async function loadStats() {
  const s = await api('api/stats.php');
  if (!s.ok) return showError(s.error);
  document.getElementById('sOpen').textContent = s.open;
  document.getElementById('sMatched').textContent = s.matched;
  document.getElementById('sReturned').textContent = s.returned;
  document.getElementById('sPending').textContent = s.pending;

  document.getElementById('hotspots').innerHTML = s.hotspots.length
    ? s.hotspots.map((h) => `<li class="list-group-item d-flex justify-content-between"><span>${esc(h.name)}</span><b>${Number(h.total)}</b></li>`).join('')
    : '<li class="list-group-item text-muted">No reports yet.</li>';

  document.getElementById('logs').innerHTML = s.logs.length
    ? s.logs.map((l) => `<li class="list-group-item small">
        <span class="badge ${l.action === 'handover' ? 'bg-success' : 'bg-danger'}">${esc(l.action)}</span>
        <a href="item.php?id=${Number(l.item_id)}">${esc(l.title)}</a> · ${esc(l.details)}
        <span class="text-muted">· ${esc(l.admin_name)}, ${esc(l.created_at)}</span></li>`).join('')
    : '<li class="list-group-item text-muted">Nothing logged yet.</li>';
}

async function loadClaims() {
  const json = await api('api/claims.php?scope=admin');
  const rows = document.getElementById('claimRows');
  if (!json.ok) return showError(json.error);
  if (!json.claims.length) {
    rows.innerHTML = '<tr><td colspan="6" class="text-muted">No claims yet.</td></tr>';
    return;
  }
  rows.innerHTML = json.claims.map((c) => `<tr>
      <td><a href="item.php?id=${Number(c.item_id)}">${esc(c.title)}</a><div class="small text-muted">${esc(buildingName(c.building))} · found by ${esc(c.finder_name)}</div></td>
      <td class="small">${esc(c.hidden_detail || '—')}</td>
      <td class="small">${esc(c.secret_answer)}</td>
      <td class="small">${esc(c.claimant_name)}<br><span class="text-muted">${esc(c.claimant_uid)}</span></td>
      <td>${statusBadge(c.status)}</td>
      <td class="text-nowrap">${c.status === 'pending' ? `
        <button class="btn btn-sm btn-success" data-action="approve" data-id="${Number(c.id)}"><i class="bi bi-check-lg"></i> Approve</button>
        <button class="btn btn-sm btn-outline-danger" data-action="reject" data-id="${Number(c.id)}">Reject</button>` : ''}</td>
    </tr>`).join('');
}

// one click handler for every Approve / Reject button
document.getElementById('claimRows').addEventListener('click', async (e) => {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  btn.disabled = true;
  const body = new FormData();
  body.append('claim_id', btn.dataset.id);
  const json = await api(`api/claims.php?action=${btn.dataset.action}`, { method: 'POST', body });
  if (!json.ok) { btn.disabled = false; return showError(json.error); }
  showToast(btn.dataset.action === 'approve' ? 'Approved: item marked as returned and logged.' : 'Claim rejected.');
  loadClaims();
  loadStats();
});

loadStats();
loadClaims();
