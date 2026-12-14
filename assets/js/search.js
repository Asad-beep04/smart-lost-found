// search.js — load and filter items without reloading the page
const searchForm = document.getElementById('searchForm');

async function loadItems() {
  const params = new URLSearchParams(new FormData(searchForm));
  const json = await api('api/items.php?' + params.toString());
  if (!json.ok) return showError(json.error);

  document.getElementById('results').innerHTML = json.items.map(itemCard).join('');
  document.getElementById('empty').classList.toggle('d-none', json.items.length > 0);
  document.getElementById('count').textContent = `${json.items.length} item(s)`;
}

searchForm.addEventListener('submit', (e) => { e.preventDefault(); loadItems(); });
searchForm.addEventListener('change', loadItems);   // filters update the list at once
loadItems();
