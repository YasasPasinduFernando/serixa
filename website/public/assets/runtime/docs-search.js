(function () {
  var root = document.querySelector('[data-docs-search]');
  if (!root) return;
  var input = root.querySelector('.docs-search__input');
  var results = root.querySelector('.docs-search__results');
  if (!input || !results) return;

  var indexCache = null;
  var loading = false;

  function loadIndex(cb) {
    if (indexCache) {
      cb(indexCache);
      return;
    }
    if (loading) return;
    loading = true;
    fetch('/assets/search-index.json')
      .then(function (r) { return r.ok ? r.json() : []; })
      .then(function (items) {
        indexCache = Array.isArray(items) ? items : [];
        loading = false;
        cb(indexCache);
      })
      .catch(function () {
        loading = false;
        indexCache = [];
        cb([]);
      });
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function closeResults() {
    results.setAttribute('hidden', 'hidden');
    input.setAttribute('aria-expanded', 'false');
    results.innerHTML = '';
  }

  function renderMatches(items, query) {
    var q = query.trim().toLowerCase();
    if (!q) {
      closeResults();
      return;
    }
    var terms = q.split(/\s+/).filter(Boolean);
    var matches = items.filter(function (entry) {
      var hay = (entry.title + ' ' + entry.group + ' ' + entry.text).toLowerCase();
      return terms.every(function (t) { return hay.indexOf(t) !== -1; });
    }).slice(0, 8);

    if (!matches.length) {
      results.innerHTML = '<div class="docs-search__empty">No documentation matches "' + escapeHtml(query) + '".</div>';
    } else {
      results.innerHTML = matches.map(function (entry) {
        return '<a class="docs-search__item" href="' + escapeHtml(entry.url) + '">'
          + '<span class="docs-search__item-group">' + escapeHtml(entry.group) + '</span>'
          + '<span class="docs-search__item-title">' + escapeHtml(entry.title) + '</span>'
          + '<span class="docs-search__item-snippet">' + escapeHtml(entry.snippet) + '</span>'
          + '</a>';
      }).join('');
    }
    results.removeAttribute('hidden');
    input.setAttribute('aria-expanded', 'true');
  }

  input.addEventListener('focus', function () {
    loadIndex(function (items) {
      if (input.value.trim()) renderMatches(items, input.value);
    });
  });

  input.addEventListener('input', function () {
    loadIndex(function (items) {
      renderMatches(items, input.value);
    });
  });

  input.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeResults();
      input.blur();
    }
  });

  document.addEventListener('click', function (e) {
    if (!root.contains(e.target)) {
      closeResults();
    }
  });
})();
