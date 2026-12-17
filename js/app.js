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