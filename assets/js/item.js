// item.js — show one item, its pickup point on the map, and the claim form
const box = document.getElementById('item');

async function loadItem() {
  const json = await api('api/items.php?id=' + encodeURIComponent(box.dataset.id));
  if (!json.ok) {
    box.innerHTML = `<div class="alert alert-warning">${esc(json.error)}</div>`;
    return;
  }
  const it = json.item;
  const canClaim = APP.me && it.type === 'found' && it.status !== 'returned' && !it.is_mine;

  let claimHtml = '';
  if (it.type === 'found' && it.status !== 'returned') {
    if (!APP.me) {
      claimHtml = `<div class="alert alert-light border">Is this yours? <a href="login.php?next=${encodeURIComponent('item.php?id=' + it.id)}">Log in</a> to claim it.</div>`;
    } else if (canClaim) {
      claimHtml = `<form id="claimForm" class="card card-body bg-light border-0">
          <h2 class="h5">Is this yours? Claim it</h2>
          <label class="form-label" for="secret">Describe something only the owner would know</label>
          <textarea class="form-control mb-2" id="secret" name="secret_answer" rows="3" required minlength="5" maxlength="500"
            placeholder="e.g. the lock-screen picture, a sticker, what is inside"></textarea>
          <input type="hidden" name="item_id" value="${Number(it.id)}">
          <button class="btn btn-accent" type="submit">Send claim to the admin office</button>
        </form>`;
    }
  }

  box.innerHTML = `<div class="row g-4">
    <div class="col-md-5">
      ${it.photo ? `<img src="${esc(it.photo)}" class="img-fluid rounded shadow-sm w-100" alt="${esc(it.title)}">`
                 : '<div class="placeholder-img rounded" style="height:260px"><i class="bi bi-image"></i></div>'}
    </div>
    <div class="col-md-7">
      <div class="mb-2">${typeBadge(it.type)} ${statusBadge(it.status)}</div>
      <h1 class="h3">${esc(it.title)}</h1>
      <p class="text-muted">
        <i class="bi bi-tag"></i> ${esc(it.category)} ·
        <i class="bi bi-geo-alt"></i> ${esc(buildingName(it.building))} ·
        <i class="bi bi-calendar"></i> ${esc(it.item_date)} ·
        <i class="bi bi-person"></i> reported by ${esc(it.reporter)}
      </p>
      ${it.description ? `<p>${esc(it.description)}</p>` : ''}
      ${it.hidden_detail ? `<div class="alert alert-secondary small"><b>Private detail</b> (only you / admin see this): ${esc(it.hidden_detail)}</div>` : ''}
      ${claimHtml}
      <h2 class="h6 mt-4">Pickup point</h2>
      <div id="map" class="map rounded border"></div>
    </div>
  </div>`;

  renderMap(APP.buildings[it.building]);
  const claimForm = document.getElementById('claimForm');
  if (claimForm) claimForm.addEventListener('submit', sendClaim);
}

async function sendClaim(e) {
  e.preventDefault();
  const json = await api('api/claims.php', { method: 'POST', body: new FormData(e.target) });
  if (!json.ok) return showError(json.error);
  showToast('Claim sent. The admin office will check it.');
  e.target.innerHTML = '<div class="text-success"><i class="bi bi-check-circle"></i> Claim sent. You can follow it under “My items”.</div>';
}

// Google Maps JavaScript API if a key is set, otherwise a simple embedded Google map
function renderMap(b) {
  const el = document.getElementById('map');
  if (!b) { el.remove(); return; }
  if (APP.mapsKey) {
    window.initMap = () => {
      const pos = { lat: b.lat, lng: b.lng };
      const map = new google.maps.Map(el, { center: pos, zoom: 17 });
      new google.maps.Marker({ position: pos, map, title: b.name });
    };
    const s = document.createElement('script');
    s.src = `https://maps.googleapis.com/maps/api/js?key=${encodeURIComponent(APP.mapsKey)}&callback=initMap`;
    s.async = true;
    document.head.appendChild(s);
  } else {
    el.innerHTML = `<iframe title="Pickup point: ${esc(b.name)}" class="w-100 h-100 border-0" loading="lazy"
      src="https://www.google.com/maps?q=${Number(b.lat)},${Number(b.lng)}&z=17&output=embed"></iframe>`;
  }
}

loadItem();
