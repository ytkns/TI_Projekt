document.querySelector('.sidebar').addEventListener('click', function (e) {
  const link = e.target.closest('a');
  if (!link || link.hasAttribute('data-full')) return;

  e.preventDefault();
  loadContent(link.href, true);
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
  if (seat && !seat.disabled) {
    seat.classList.toggle('selected');
    updateSummary();
    return;
  }

  if (e.target.closest('#reserve-btn')) {
    reserve();
  }
});

function updateSummary() {
  const map = document.getElementById('seat-map');
  const summary = document.getElementById('seat-summary');
  const btn = document.getElementById('reserve-btn');
  if (!map || !summary) return;

  const count = map.querySelectorAll('.seat.selected').length;
  if (btn) btn.disabled = (count === 0);

  if (count === 0) {
    summary.textContent = 'Nie wybrano miejsc.';
    return;
  }
  const total = (count * parseFloat(map.dataset.price)).toFixed(2).replace('.', ',');
  summary.textContent = 'Wybrane miejsca: ' + count + ', razem: ' + total + ' zł';
}

function reserve() {
  const map = document.getElementById('seat-map');
  const msg = document.getElementById('reserve-msg');
  const btn = document.getElementById('reserve-btn');
  if (!map || !msg || !btn) return;

  const seats = Array.from(map.querySelectorAll('.seat.selected')).map(function (s) {
    return { row: parseInt(s.dataset.row, 10), number: parseInt(s.dataset.number, 10) };
  });
  if (seats.length === 0) return;

  btn.disabled = true;
  msg.className = '';
  msg.textContent = 'Zapisuję...';

  fetch('index.php?sub=Kino&action=reserve', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      screening_id: parseInt(map.dataset.screening, 10),
      seats: seats
    })
  })
    .then(function (response) {
      return response.json().then(function (data) {
        return { ok: response.ok, data: data };
      });
    })
    .then(function (result) {
      if (result.ok) {
        map.querySelectorAll('.seat.selected').forEach(function (s) {
          s.classList.remove('selected');
          s.classList.add('taken');
          s.disabled = true;
        });
        msg.className = 'success';
        msg.textContent = result.data.message;
        updateSummary();
      } else {
        msg.className = 'error-text';
        msg.textContent = result.data.error;
        btn.disabled = false;
      }
    })
    .catch(function () {
      msg.className = 'error-text';
      msg.textContent = 'Błąd połączenia z serwerem.';
      btn.disabled = false;
    });
}

document.addEventListener('submit', function (e) {
  const form = e.target;
  if (form.dataset.confirm && !confirm(form.dataset.confirm)) {
    e.preventDefault();
  }
});