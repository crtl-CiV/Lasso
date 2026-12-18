// =========================================================
// LASSO — shared fetch helper for all pages
// =========================================================
const API_BASE = '/api';

// Base URL for files stored in Supabase's public bucket (covers, ID photos,
// profile photos). Fill in your project's URL from Supabase -> Settings -> API.
// Cover/photo paths returned by the API (e.g. 'covers/cover_1_123.jpg') get
// appended to this to form the full image URL.
const SUPABASE_PUBLIC_URL = 'https://rghdjktjaxatbxybtwsu.supabase.co/storage/v1/object/public/lasso-public/';

/** Reads an API reply. If the account logged in on another device, goes to the login page and says why. */
async function apiJson(res) {
  const data = await res.json();
  if (res.status === 401 && data && data.reason === 'replaced') {
    window.location.href = '/index.html?loggedout=device';
    return new Promise(() => {});   // stop the caller here; the page is leaving
  }
  return data;
}

async function apiGet(path) {
  const res = await fetch(API_BASE + path, { credentials: 'same-origin' });
  return apiJson(res);
}

async function apiPost(path, body) {
  const res = await fetch(API_BASE + path, {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(body || {}),
  });
  return apiJson(res);
}

async function apiUpload(path, formData) {
  const res = await fetch(API_BASE + path, {
    method: 'POST',
    credentials: 'same-origin',
    body: formData,
  });
  return apiJson(res);
}

/** Escapes text before it is placed into HTML. */
function esc(v) {
  return String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

function peso(n) {
  return '\u20B1' + Number(n || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function toast(msg, type = 'info') {
  let el = document.getElementById('__toast');
  if (!el) {
    el = document.createElement('div');
    el.id = '__toast';
    el.setAttribute('role', 'status'); el.setAttribute('aria-live', 'polite');
    // never blocks taps (it used to sit invisibly over buttons at the bottom of the screen)
    el.style.cssText = 'position:fixed;bottom:calc(20px + env(safe-area-inset-bottom));left:50%;transform:translateX(-50%);z-index:999;padding:12px 20px;border-radius:8px;font-size:14px;font-weight:600;box-shadow:0 8px 24px rgba(15,23,42,.25);transition:opacity .3s;pointer-events:none;max-width:calc(100vw - 32px);text-align:center;';
    document.body.appendChild(el);
  }
  const colors = { info: '#4f46e5', success: '#16a34a', error: '#dc2626' };
  el.style.background = colors[type] || colors.info;
  el.style.color = '#fff';
  el.textContent = msg;
  el.style.opacity = '1';
  clearTimeout(el._t);
  el.style.visibility = 'visible';
  el._t = setTimeout(() => { el.style.opacity = '0'; setTimeout(() => { if (el.style.opacity === '0') el.style.visibility = 'hidden'; }, 320); }, 2800);
}

/** Guards a page: redirects to login if not authenticated as an allowed role.
 *  `role` can be a single role string ('admin') or an array (['admin','student']). */
async function requireAuth(role) {
  const r = await apiGet('/auth/me.php');
  const allowed = Array.isArray(role) ? role : (role ? [role] : null);
  if (!r.success || (allowed && !allowed.includes(r.user.role))) {
    window.location.href = '/index.html';
    return null;
  }
  startSessionWatch();
  return r.user;
}

/** Checks every 30 s that this login is still the newest one; apiJson handles the logout. */
const SESSION_CHECK_MS = 30000;
let sessionWatch = null;
function startSessionWatch() {
  if (sessionWatch) return;
  sessionWatch = setInterval(() => { apiGet('/auth/me.php').catch(() => {}); }, SESSION_CHECK_MS);
  // Coming back to a tab that sat in the background: check right away
  document.addEventListener('visibilitychange', () => { if (!document.hidden) apiGet('/auth/me.php').catch(() => {}); });
}

// ---------- Year level / semester tags (materials are tagged, students are matched against them) ----------
const YEAR_TAGS = [[1, '1st Year'], [2, '2nd Year'], [3, '3rd Year'], [4, '4th Year'], [5, '5th Year']];
const SEMESTER_TAGS = [[1, '1st Semester'], [2, '2nd Semester'], [3, 'Midyear (Jun–Jul)']];

/** A row of checkboxes (multi-select). `checked` is an array of numbers. */
function tagCheckboxesHtml(name, tags, checked) {
  const on = (checked || []).map(Number);
  return `<div class="check-group">` + tags.map(([v, l]) =>
    `<label class="check-pill"><input type="checkbox" name="${name}" value="${v}" ${on.includes(v) ? 'checked' : ''}> ${l}</label>`).join('') + `</div>`;
}
/** Numbers ticked in the checkbox group called `name`. */
function checkedTags(name) {
  return [...document.querySelectorAll(`input[name="${name}"]:checked`)].map(i => Number(i.value));
}
/** 5 -> [1,3] (bit n-1 = tag n). */
function maskToList(mask, max) {
  const out = []; for (let n = 1; n <= max; n++) if (mask & (1 << (n - 1))) out.push(n); return out;
}
function yearMaskLabel(mask) {
  if (mask === 31) return 'All Years';
  const short = { 1: '1st', 2: '2nd', 3: '3rd', 4: '4th', 5: '5th' };
  const l = maskToList(mask, 5).map(n => short[n]);
  return l.length ? l.join(', ') + ' Year' : '—';
}
function semesterMaskLabel(mask) {
  if (mask === 7) return 'All terms';
  if (mask === 3) return '1st & 2nd Semester';
  const names = { 1: '1st Semester', 2: '2nd Semester', 3: 'Midyear' };
  const l = maskToList(mask, 3).map(n => names[n]);
  return l.length ? l.join(' & ') : '—';
}

/** "CS - 105" / "it 108" -> "CS 105" / "IT 108", so one subject code spelled two ways groups together. */
function normSubjectCode(c) { return String(c || '').toUpperCase().replace(/\s*-\s*/g, ' ').replace(/\s+/g, ' ').trim(); }
/** Which subject group a material belongs to: its subject title, else its subject code, else "Other materials". */
function subjectOf(m) {
  const title = String(m.subject_title || '').trim(), code = normSubjectCode(m.subject_code);
  if (title) return { key: 't:' + title.toLowerCase(), title, code };
  if (code) return { key: 'c:' + code, title: code, code: '' };
  return { key: 'z:other', title: 'Other materials', code: '' };
}
/** Materials grouped by subject, groups sorted A–Z with "Other materials" last. */
function groupBySubject(list) {
  const groups = new Map();
  for (const m of list) {
    const s = subjectOf(m);
    if (!groups.has(s.key)) groups.set(s.key, { ...s, items: [] });
    const g = groups.get(s.key); g.items.push(m);
    if (!g.code && s.code) g.code = s.code;
  }
  return [...groups.values()].sort((a, b) => (a.key === 'z:other') - (b.key === 'z:other') || a.title.localeCompare(b.title));
}

// ---------- Subscription duration helpers (expiry is a YYYY-MM-DD date) ----------
function daysLeft(expiryDate) {
  const today = new Date(); today.setHours(0, 0, 0, 0);
  return Math.round((new Date(expiryDate + 'T00:00:00') - today) / 86400000);
}
function durationText(expiryDate) {
  const d = daysLeft(expiryDate);
  if (d >= 45) return `${Math.round(d / 30.4)} months left`;
  if (d >= 30) return '1 month left';
  if (d > 1) return `${d} days left`;
  if (d === 1) return '1 day left';
  if (d === 0) return 'Expires today';
  return `Expired ${Math.abs(d)} day${Math.abs(d) === 1 ? '' : 's'} ago`;
}
/** "3 months" for a number of 3-month semesters. */
function termsToMonths(n) { return `${(n || 1) * 3} months`; }
/** Short date: "Oct 24, 2026" from a YYYY-MM-DD string or a timestamp. */
function fmtDate(v) {
  if (!v) return '—';
  const d = new Date(/^\d{4}-\d{2}-\d{2}$/.test(v) ? v + 'T00:00:00' : v);
  return isNaN(d) ? '—' : d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}
function subIsActive(s) { return s.status === 'active' && daysLeft(s.expiry_date) >= 0; }

async function logout(redirectTo) {
  await apiPost('/auth/logout.php', {});
  window.location.href = redirectTo || '/index.html';
}

/* ---------------- passwords ---------------- */
// Same rules the server enforces (bootstrap.php passwordProblem)
const PW_RULES = [
  ['len', 'At least 8 characters', pw => pw.length >= 8],
  ['num', 'At least 1 number', pw => /[0-9]/.test(pw)],
  ['cap', 'At least 1 capital letter', pw => /[A-Z]/.test(pw)],
  ['sym', 'At least 1 special character (e.g. ! @ # $)', pw => /[^A-Za-z0-9]/.test(pw)],
];
function passwordOk(pw) { return PW_RULES.every(([, , test]) => test(pw)); }
/** Live checklist under a new-password box. Put <ul data-pw-rules-for="inputId"></ul> in the page. */
function bindPasswordRules(root = document) {
  root.querySelectorAll('[data-pw-rules-for]').forEach(ul => {
    if (ul.dataset.bound) return; ul.dataset.bound = '1';
    const input = document.getElementById(ul.dataset.pwRulesFor); if (!input) return;
    ul.classList.add('pw-rules');
    const draw = () => { ul.innerHTML = PW_RULES.map(([k, label, test]) => `<li class="${test(input.value) ? 'ok' : ''}">${label}</li>`).join(''); };
    input.addEventListener('input', draw); draw();
  });
}
/** Adds a show/hide (eye) button to every password box, including ones added later (modals). */
const EYE = '<path d="M2.06 12.35a1 1 0 0 1 0-.7 10.75 10.75 0 0 1 19.88 0 1 1 0 0 1 0 .7 10.75 10.75 0 0 1-19.88 0"/><circle cx="12" cy="12" r="3"/>';
const EYE_OFF = '<path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c4.97 0 8.4 3.6 9.94 6.65a1 1 0 0 1 0 .7 13 13 0 0 1-1.67 2.68"/><path d="M14.08 14.16a3 3 0 0 1-4.24-4.24"/><path d="M17.48 17.5A10.74 10.74 0 0 1 2.06 12.35a1 1 0 0 1 0-.7 13.16 13.16 0 0 1 4.46-5.15"/><path d="m2 2 20 20"/>';
function enhancePasswords(root = document) {
  root.querySelectorAll('input[type=password]:not([data-eye])').forEach(input => {
    input.dataset.eye = '1';
    const wrap = document.createElement('span'); wrap.className = 'pw-wrap';
    input.parentNode.insertBefore(wrap, input); wrap.appendChild(input);
    const btn = document.createElement('button');
    btn.type = 'button'; btn.className = 'pw-eye';
    const paint = () => {
      const shown = input.type === 'text';
      btn.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${shown ? EYE_OFF : EYE}</svg>`;
      btn.setAttribute('aria-label', shown ? 'Hide password' : 'Show password'); btn.title = shown ? 'Hide password' : 'Show password';
      btn.setAttribute('aria-pressed', shown);
    };
    btn.addEventListener('click', () => { input.type = input.type === 'password' ? 'text' : 'password'; paint(); input.focus(); });
    paint(); wrap.appendChild(btn);
  });
}
document.addEventListener('DOMContentLoaded', () => {
  enhancePasswords(); bindPasswordRules();
  new MutationObserver(() => { enhancePasswords(); bindPasswordRules(); }).observe(document.body, { childList: true, subtree: true });
});

// Basic piracy-deterrence measures on any page that includes this file.
// Student pages: no right-click menu anywhere (except in text boxes, so paste still works) and no
// Ctrl+S / Ctrl+U. Everywhere: no right-click on a page of a material.
const STUDENT_AREA = location.pathname.startsWith('/student/');
document.addEventListener('contextmenu', (e) => {
  const inField = e.target.closest && e.target.closest('input, textarea, select, [contenteditable="true"]');
  if (e.target.closest('.protected') || (STUDENT_AREA && !inField)) e.preventDefault();
});
document.addEventListener('keydown', (e) => {
  if (STUDENT_AREA && (e.ctrlKey || e.metaKey) && ['s', 'u'].includes(String(e.key).toLowerCase())) { e.preventDefault(); return; }
  // Block common copy / save / print / dev-tools shortcuts while a viewer is open
  if (document.querySelector('.protected') && (
    e.key === 'PrintScreen' ||
    ((e.ctrlKey || e.metaKey) && ['s', 'p', 'u', 'c', 'x', 'a'].includes(e.key.toLowerCase())) ||
    (e.key === 'F12')
  )) {
    e.preventDefault();
  }
});
// No copying, cutting, selecting or dragging anything out of an open reader
['copy', 'cut'].forEach(type => document.addEventListener(type, (e) => {
  if (document.getElementById('pageReader')) { e.preventDefault(); if (e.clipboardData) e.clipboardData.setData('text/plain', ''); }
}));
['selectstart', 'dragstart'].forEach(type => document.addEventListener(type, (e) => {
  if (e.target.closest && e.target.closest('#pageReader')) e.preventDefault();
}));


// ---------- LASSO Android app ----------
// Inside the app, Android's WebView can't run window.print() or save <a download> files, so the
// app provides window.LassoApp. These helpers use it when present and the browser otherwise.
const IN_APP = !!(window.LassoApp && typeof window.LassoApp.print === 'function');

/** Prints a full HTML document. In the app: Android's print screen (any printer or "Save as PDF"). */
function printHtml(html, title) {
  if (IN_APP) { window.LassoApp.print(html, title || 'LASSO'); return true; }
  return false;   // caller prints the browser way
}

/** Saves a Blob as a file. In the app: into the phone's Downloads folder. */
async function saveBlob(blob, fileName) {
  if (IN_APP && typeof window.LassoApp.saveFile === 'function') {
    const buf = new Uint8Array(await blob.arrayBuffer());
    let bin = ''; for (let i = 0; i < buf.length; i += 0x8000) bin += String.fromCharCode.apply(null, buf.subarray(i, i + 0x8000));
    window.LassoApp.saveFile(btoa(bin), fileName, blob.type || 'application/octet-stream');
    return;
  }
  const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = fileName;
  document.body.appendChild(a); a.click(); a.remove(); setTimeout(() => URL.revokeObjectURL(a.href), 1000);
}
