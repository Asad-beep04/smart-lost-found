// report.js — send a lost / found report to the PHP API
const form = document.getElementById('reportForm');
const photo = document.getElementById('photo');
const preview = document.getElementById('preview');

// show a preview and check the photo before uploading
photo.addEventListener('change', () => {
  const file = photo.files[0];
  preview.classList.add('d-none');
  if (!file) return;
  if (file.size > 5 * 1024 * 1024) {
    showError('Photo must be under 5 MB.');
    photo.value = '';
    return;
  }
  preview.src = URL.createObjectURL(file);
  preview.classList.remove('d-none');
});

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  if (!form.checkValidity()) {              // HTML5 checks: required fields, lengths, date
    form.classList.add('was-validated');
    return;
  }
  const button = form.querySelector('button[type=submit]');
  button.disabled = true;
  document.getElementById('spinner').classList.remove('d-none');

  const data = new FormData(form);          // all fields + the photo file
  const json = await api('api/items.php', { method: 'POST', body: data });

  button.disabled = false;
  document.getElementById('spinner').classList.add('d-none');
  if (!json.ok) return showError(json.error);

  showToast('Report posted');
  form.reset();
  form.classList.remove('was-validated');
  preview.classList.add('d-none');
  showMatches(json.matches, json.id);
});

function showMatches(matches, id) {
  const box = document.getElementById('matchBox');
  const mine = `<a href="item.php?id=${Number(id)}">View your report</a>`;
  if (!matches.length) {
    box.innerHTML = `<div class="alert alert-info"><i class="bi bi-hourglass-split"></i>
      No match yet. When a matching report appears, it will show under “My items”. ${mine}</div>`;
    return;
  }
  box.innerHTML = `<div class="alert alert-success">
      <h2 class="h5"><i class="bi bi-stars"></i> ${matches.length} possible match(es) found!</h2>
      <p class="mb-2">Both of you can see it under “My items”. ${mine}</p>
      <ul class="mb-0">${matches.map((m) => `<li><a href="item.php?id=${Number(m.id)}">${esc(m.title)}</a>
        (${esc(m.type)}, ${esc(buildingName(m.building))}, ${esc(m.item_date)})</li>`).join('')}</ul>
    </div>`;
}
