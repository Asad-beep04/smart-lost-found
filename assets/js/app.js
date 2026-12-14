// app.js — small helpers shared by every page

// Escape text before putting it into HTML (stops XSS)
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => (
  { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
));

// Call our PHP API and always get back an object like { ok, error, ... }
async function api(url, options = {}) {
  try {
    const res = await fetch(url, options);
    return await res.json().catch(() => ({ ok: false, error: `Server error (${res.status})` }));
  } catch (e) {
    return { ok: false, error: 'Network error. Check your connection.' };
  }
}

// Small pop-up messages in the corner
function showToast(message, type = 'success') {
  const el = document.createElement('div');
  el.className = `toast align-items-center text-bg-${type} border-0`;
  el.setAttribute('role', 'status');
  el.innerHTML = `<div class="d-flex"><div class="toast-body">${esc(message)}</div>
    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>`;
  document.getElementById('toastBox').appendChild(el);
  new bootstrap.Toast(el, { delay: 4000 }).show();
  el.addEventListener('hidden.bs.toast', () => el.remove());
}
const showError = (message) => showToast(message || 'Something went wrong.', 'danger');

const buildingName = (code) => (APP.buildings[code] ? APP.buildings[code].name : code);

const statusBadge = (s) => `<span class="badge ${({
  open: 'bg-secondary', matched: 'bg-info text-dark', returned: 'bg-success',
  pending: 'bg-warning text-dark', approved: 'bg-success', rejected: 'bg-danger',
})[s] || 'bg-secondary'}">${esc(s)}</span>`;

const typeBadge = (t) => (t === 'lost'
  ? '<span class="badge badge-lost">LOST</span>'
  : '<span class="badge badge-found">FOUND</span>');

// One item as a card in the search grid
function itemCard(it) {
  const img = it.photo
    ? `<img src="${esc(it.photo)}" class="card-img-top item-img" alt="${esc(it.title)}">`
    : '<div class="item-img placeholder-img"><i class="bi bi-image"></i></div>';
  return `<div class="col-sm-6 col-lg-4 col-xl-3">
    <a class="card h-100 item-card text-decoration-none shadow-sm" href="item.php?id=${Number(it.id)}">
      ${img}
      <div class="card-body">
        <div class="mb-2">${typeBadge(it.type)} ${statusBadge(it.status)}</div>
        <h2 class="h6 card-title text-dark">${esc(it.title)}</h2>
        <p class="card-text small text-muted mb-0">
          <i class="bi bi-tag"></i> ${esc(it.category)} · <i class="bi bi-geo-alt"></i> ${esc(buildingName(it.building))}<br>
          <i class="bi bi-calendar"></i> ${esc(it.item_date)}
        </p>
      </div>
    </a>
  </div>`;
}
