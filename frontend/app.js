const $ = (s) => document.querySelector(s);
const getToken = () => localStorage.getItem('token');
const getRole = () => localStorage.getItem('userRole');
const clearSession = () => ['token', 'userRole', 'userName'].forEach((k) => localStorage.removeItem(k));
const goLogin = (kode) => location.replace('login.html?m=' + kode);

// auth:false dipakai login/register/logout: 401 di sana bukan "sesi berakhir"
async function apiFetch(endpoint, { auth = true, ...options } = {}) {
  const headers = { Accept: 'application/json', ...options.headers };
  if (options.body && !(options.body instanceof FormData)) headers['Content-Type'] = 'application/json';
  if (getToken()) headers.Authorization = `Bearer ${getToken()}`;

  let res;
  try {
    res = await fetch(API_BASE_URL + endpoint, { ...options, headers });
  } catch {
    throw new Error('Server tidak dapat dihubungi. Pastikan backend berjalan dan CORS benar.');
  }
  const body = await res.json().catch(() => null);
  if (res.ok) return body;

  if (res.status === 401 && auth) {
    clearSession();
    goLogin('expired');
  }
  const error = new Error(
    res.status === 403 ? 'Akses ditolak (403): akun Anda tidak berhak melakukan aksi ini.'
      : res.status === 401 && auth ? 'Sesi berakhir, silakan login kembali.'
      : body?.message || `Terjadi kesalahan (${res.status}).`);
  error.status = res.status;
  error.errors = body?.errors;
  throw error;
}

// Elemen dibuat lewat textContent (bukan innerHTML) agar aman dari XSS
function el(tag, props = {}, ...children) {
  const node = Object.assign(document.createElement(tag), props);
  node.append(...children.filter(Boolean));
  return node;
}

function showStatus(text, isError = false) {
  const box = $('#status');
  box.textContent = text;
  box.className = isError ? 'error' : '';
}

async function withLoading(button, label, task) {
  const original = button.textContent;
  button.disabled = true;
  button.textContent = label;
  try { return await task(); }
  finally { button.disabled = false; button.textContent = original; }
}

function clearErrors(form) {
  form.querySelectorAll('[data-error]').forEach((e) => (e.textContent = ''));
}

function showErrors(form, error) {
  Object.entries(error.errors || {}).forEach(([field, messages]) => {
    const target = form.querySelector(`[data-error="${field.split('.')[0]}"]`);
    if (target) target.textContent = messages[0];
  });
  showStatus(error.status === 422 ? 'Periksa kembali isian yang ditandai.' : error.message, true);
}

function renderPager(meta, load) {
  const button = (text, page) => el('button', { type: 'button', textContent: text, onclick: () => load(page) });
  $('#pager').replaceChildren(...[
    meta.current_page > 1 && button('Sebelumnya', meta.current_page - 1),
    meta.current_page < meta.last_page && button('Berikutnya', meta.current_page + 1),
  ].filter(Boolean));
}

function cover(media) {
  const empty = () => el('div', { className: 'cover', textContent: 'Tanpa sampul' });
  if (!media.thumbnail_url) return empty();
  const img = el('img', { className: 'cover', src: media.thumbnail_url, alt: `Sampul ${media.title}` });
  img.onerror = () => img.replaceWith(empty());
  return el('a', { href: media.thumbnail_url, target: '_blank', rel: 'noopener' }, img);
}

function renderNav() {
  const link = (href, textContent) => el('a', { href, textContent });
  const out = el('button', { type: 'button', textContent: 'Keluar' });
  out.onclick = () => withLoading(out, 'Keluar…', async () => {
    try { await apiFetch('/auth/logout', { method: 'POST', auth: false }); }
    catch { /* token tetap dihapus di browser */ }
    finally { clearSession(); goLogin('logout'); }
  });
  $('nav').replaceChildren(...[
    el('a', { href: 'index.html', className: 'brand', textContent: 'FlipPlay' }),
    link('index.html', 'Beranda'),
    getToken() && getRole() === 'creator' && link('creator.html', 'Creator Studio'),
    getToken() && el('span', { textContent: `${localStorage.getItem('userName')} (${getRole()})` }),
    getToken() ? out : link('login.html', 'Masuk'),
    !getToken() && link('register.html', 'Daftar'),
  ].filter(Boolean));
}
