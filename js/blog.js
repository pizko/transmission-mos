(() => {
  const container = document.getElementById('blog-container');
  if (!container) return;

  // Create / reuse pager host
  let pager = document.getElementById('blog-pager');
  if (!pager) {
    pager = document.createElement('nav');
    pager.id = 'blog-pager';
    pager.setAttribute('aria-label', 'Навигация по страницам');
    container.parentNode.insertBefore(pager, container.nextSibling);
  }

  const PER_DEFAULT = 12;

  const qs = new URLSearchParams(location.search);
  const getInt = (k, d) => {
    const v = parseInt(qs.get(k), 10);
    return Number.isFinite(v) && v > 0 ? v : d;
  };

  const PER = Math.min(getInt('per', PER_DEFAULT), 50);

  const fmtDate = (iso) => {
    if (!iso) return '';
    try {
      const d = new Date(iso);
      return d.toISOString().slice(0,10);
    } catch { return ''; }
  };

  const el = (tag, attrs={}, children=[]) => {
    const n = document.createElement(tag);
    for (const [k,v] of Object.entries(attrs)) {
      if (k === 'class') n.className = v;
      else if (k === 'html') n.innerHTML = v;
      else n.setAttribute(k, v);
    }
    for (const c of [].concat(children)) {
      if (typeof c === 'string') n.appendChild(document.createTextNode(c));
      else if (c) n.appendChild(c);
    }
    return n;
  };

  const slugTitle = (href) => {
    const name = (href.split('/').pop() || '').replace(/\.(html?|php)$/i, '');
    return decodeURIComponent(name).replace(/[-_]+/g, ' ').replace(/\b\w/g, s => s.toUpperCase());
  };

  const renderCards = (items=[]) => {
    container.innerHTML = '';
    if (!items.length) {
      container.appendChild(el('div', {class:'text-muted'}, 'Материалов не найдено.'));
      return;
    }
    const row = el('div', {class:'row g-3'});
    items.forEach(it => {
      const col = el('div', {class:'col-12 col-md-6 col-lg-4'});
      const card = el('div', {class:'card h-100 bg-secondary text-light border-0 shadow-sm'}, [
        el('div', {class:'card-body'}, [
          el('div', {class:'small text-uppercase text-warning mb-2'}, fmtDate(it.mtime) || ''),
          el('h3', {class:'h5 card-title'}, it.title || slugTitle(it.href)),
          el('a', {href: it.href, class:'stretched-link'}, 'Читать')
        ])
      ]);
      col.appendChild(card);
      row.appendChild(col);
    });
    container.appendChild(row);
  };

  const buildPager = (state) => {
    const { page, pages } = state;
    pager.innerHTML = '';
    if (!pages || pages <= 1) return;
    const ul = el('ul', {class:'pagination justify-content-center mt-4'});

    const makeItem = (label, target, disabled=false, active=false) => {
      const li = el('li', {class:`page-item ${disabled?'disabled':''} ${active?'active':''}`});
      const a = el('a', {class:'page-link', href:'#'}, label);
      a.addEventListener('click', (e) => {
        e.preventDefault();
        if (!disabled && !active) go(target);
      });
      li.appendChild(a);
      return li;
    };

    // windowed numeric pager
    const windowSize = 5;
    const start = Math.max(1, page - Math.floor(windowSize/2));
    const end = Math.min(pages, start + windowSize - 1);
    const realStart = Math.max(1, end - windowSize + 1);

    ul.appendChild(makeItem('«', 1, page===1));
    ul.appendChild(makeItem('‹', page-1, page===1));
    for (let p = realStart; p <= end; p++) {
      ul.appendChild(makeItem(String(p), p, false, p===page));
    }
    ul.appendChild(makeItem('›', page+1, page===pages));
    ul.appendChild(makeItem('»', pages, page===pages));

    pager.appendChild(ul);
  };

  const fetchPage = async (page=1) => {
    const url = `/blog/list.php?page=${page}&per=${PER}`;
    const r = await fetch(url, {cache:'no-store'});
    if (!r.ok) throw new Error('list.php error');
    return r.json();
  };

  const go = async (page=1) => {
    try {
      const data = await fetchPage(page);
      renderCards(data.items);
      buildPager({page: data.page, pages: data.pages});
      const nextQs = new URLSearchParams(location.search);
      nextQs.set('page', data.page);
      nextQs.set('per', PER);
      history.replaceState(null, '', `${location.pathname}?${nextQs.toString()}`);
    } catch (e) {
      container.innerHTML = '';
      container.appendChild(el('div', {class:'text-danger'}, 'Ошибка загрузки списка.'));
      console.error(e);
    }
  };

  document.addEventListener('DOMContentLoaded', () => {
    const startPage = getInt('page', 1);
    go(startPage);
  });
})();