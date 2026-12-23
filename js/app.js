document.querySelector('.sidebar').addEventListener('click', function (e) {
    const link = e.target.closest('a');
    if (!link || link.hasAttribute('data-full')) return;

    e.preventDefault();
    loadContent(link.href, true);
    });

document.addEventListener('submit', function (e) {
  const form = e.target;
  if (form.dataset.confirm && !confirm(form.dataset.confirm)) {
    e.preventDefault();
  }
});

window.addEventListener('popstate', function () {
    loadContent(location.href, false);
    });

    
function loadContent(url, pushHistory) {
  const sep = url.includes('?') ? '&' : '?';
  fetch(url + sep + 'partial=1')
    .then(function (response) {
      if (!response.ok) throw new Error('HTTP ' + response.status);
      return response.text();
    })
    .then(function (html) {
      document.getElementById('content').innerHTML = html;
      if (pushHistory) history.pushState(null, '', url);
    })
    .catch(function () {
      document.getElementById('content').innerHTML = '<p>Nie udało się załadować strony.</p>';
    });
}

document.getElementById('content').addEventListener('click', function (e) {
  const seat = e.target.closest('.seat');
  if (!seat || seat.disabled) return;

  seat.classList.toggle('selected');
  updateSummary();
});

function updateSummary() {
  const map = document.getElementById('seat-map');
  const summary = document.getElementById('seat-summary');
  if (!map || !summary) return;

  const count = map.querySelectorAll('.seat.selected').length;
  if (count === 0) {
    summary.textContent = 'Nie wybrano miejsc.';
    return;
  }
  const total = (count * parseFloat(map.dataset.price)).toFixed(2).replace('.', ',');
  summary.textContent = 'Wybrane miejsca: ' + count + ', razem: ' + total + ' zł';
}