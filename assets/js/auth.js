// auth.js — log in and register without reloading the page

// after login go back to the page the user wanted (only our own pages)
function goNext() {
  const next = new URLSearchParams(location.search).get('next') || '';
  location.href = /^[a-z]+\.php(\?[\w=&%-]*)?$/.test(next) ? next : 'index.php';
}

document.getElementById('loginForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const json = await api('api/login.php', { method: 'POST', body: new FormData(e.target) });
  if (!json.ok) return showError(json.error);
  goNext();
});

document.getElementById('registerForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const json = await api('api/register.php', { method: 'POST', body: new FormData(e.target) });
  if (!json.ok) return showError(json.error);
  goNext();
});
