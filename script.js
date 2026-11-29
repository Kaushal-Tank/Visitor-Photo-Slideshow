/* ==========================================================
   Visitor Slideshow – frontend interactions
   1. Config   2. Slideshow   3. Modal
   4. Selection & validation 5. Upload   6. Toasts
   ========================================================== */
(() => {
  'use strict';

  /* 1. Config --------------------------------------------- */
  const SLIDE_DURATION = 5000;          // ms, matches the 5s CSS progress animation
  const REFRESH_INTERVAL = 30000;       // ms, how often the photo list is re-fetched
  const MAX_FILES = 10;
  const MAX_SIZE = 5 * 1024 * 1024;     // 5 MB
  const ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];

  let slides = [];                      // [{ id, src, name }] loaded from photos.php
  let initialised = false;

  /* DOM refs */
  const $ = (id) => document.getElementById(id);
  const stage = $('stage'), slidesEl = $('slides'), emptyEl = $('empty');
  const captionEl = $('caption'), captionName = $('captionName');
  const indicatorsEl = $('indicators'), counterEl = $('counter');
  const progressBar = $('progressBar'), playBtn = $('playBtn');

  /* 2. Slideshow ------------------------------------------ */
  let current = -1;
  let playing = true;

  function buildSlides(keepId = null) {
    slidesEl.innerHTML = '';
    indicatorsEl.innerHTML = '';
    slides.forEach((s, i) => {
      const el = document.createElement('div');
      el.className = 'slide';
      el.setAttribute('role', 'group');
      el.setAttribute('aria-label', `Photo ${i + 1} of ${slides.length}, shared by ${s.name}`);

      const bg = document.createElement('div');
      bg.className = 'slide-bg';
      bg.style.backgroundImage = `url("${s.src}")`;

      const img = document.createElement('img');
      img.className = 'slide-img';
      img.src = s.src;
      img.alt = `Photo shared by ${s.name}`;

      el.append(bg, img);
      slidesEl.appendChild(el);

      const dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'dot';
      dot.setAttribute('role', 'tab');
      dot.setAttribute('aria-label', `Go to photo ${i + 1}`);
      dot.addEventListener('click', () => goTo(i));
      indicatorsEl.appendChild(dot);
    });

    const empty = slides.length === 0;
    stage.classList.toggle('is-empty', empty);
    emptyEl.hidden = !empty;
    captionEl.hidden = empty;
    current = -1;
    if (!empty) {
      const keep = slides.findIndex((s) => s.id === keepId);
      goTo(keep >= 0 ? keep : 0);
    }
  }

  // Fetches the photo list from the server and rebuilds the slideshow only if it changed.
  async function loadPhotos() {
    try {
      const res = await fetch('photos.php', { cache: 'no-store' });
      const data = await res.json();
      if (!data.success) throw new Error(data.message);

      const incoming = data.photos.map((p) => ({ id: p.id, src: p.url, name: p.name }));
      const unchanged = initialised && incoming.length === slides.length &&
        incoming.every((p, i) => p.id === slides[i].id);
      if (unchanged) return;

      const keepId = current >= 0 && slides[current] ? slides[current].id : null;
      slides = incoming;
      initialised = true;
      buildSlides(keepId);
    } catch (err) {
      if (!initialised) {
        initialised = true;
        buildSlides();
        toast('Could not load photos from the server.', 'error');
      }
    }
  }

  function goTo(index) {
    if (!slides.length) return;
    index = (index + slides.length) % slides.length;

    const els = slidesEl.children;
    const dots = indicatorsEl.children;
    if (current >= 0 && els[current]) {
      els[current].classList.remove('active');
      dots[current].classList.remove('active');
      dots[current].setAttribute('aria-selected', 'false');
    }
    els[index].classList.add('active');
    dots[index].classList.add('active');
    dots[index].setAttribute('aria-selected', 'true');

    // Caption cross-fade
    if (current !== index) {
      captionEl.classList.add('swap');
      setTimeout(() => {
        captionName.textContent = slides[index].name;
        captionEl.classList.remove('swap');
      }, current === -1 ? 0 : 250);
    }
    counterEl.textContent = `${index + 1} / ${slides.length}`;
    current = index;
    restartProgress();
  }

  const next = () => goTo(current + 1);
  const prev = () => goTo(current - 1);

  // The CSS progress bar animation is the 5s timer: when it ends, show the next photo.
  function restartProgress() {
    progressBar.classList.remove('run');
    void progressBar.offsetWidth;                 // restart the animation
    progressBar.classList.add('run');
    progressBar.classList.toggle('hold', !playing);
  }
  progressBar.addEventListener('animationend', () => { if (playing) next(); });

  function setPlaying(state) {
    playing = state;
    progressBar.classList.toggle('hold', !playing);
    playBtn.classList.toggle('paused', !playing);
    playBtn.setAttribute('aria-label', playing ? 'Pause slideshow' : 'Play slideshow');
  }

  $('nextBtn').addEventListener('click', next);
  $('prevBtn').addEventListener('click', prev);
  playBtn.addEventListener('click', () => setPlaying(!playing));

  document.addEventListener('keydown', (e) => {
    if (modal.classList.contains('is-open')) return;
    if (e.key === 'ArrowRight') next();
    else if (e.key === 'ArrowLeft') prev();
    else if (e.key === ' ' && document.activeElement === document.body) { e.preventDefault(); setPlaying(!playing); }
  });

  // Pause automatically while the upload modal is open
  let resumeAfterModal = false;

  /* 3. Modal ---------------------------------------------- */
  const modal = $('uploadModal');
  const form = $('uploadForm');
  let lastFocus = null;
  let uploading = false;

  function openModal() {
    lastFocus = document.activeElement;
    resumeAfterModal = playing;
    setPlaying(false);
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    setTimeout(() => $('visitorName').focus(), 120);
  }

  function closeModal() {
    if (uploading) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    if (resumeAfterModal) setPlaying(true);
    if (lastFocus) lastFocus.focus();
  }

  $('openModal').addEventListener('click', openModal);
  $('cancelBtn').addEventListener('click', () => { closeModal(); resetForm(); });
  modal.querySelectorAll('[data-close]').forEach((el) =>
    el.addEventListener('click', () => { closeModal(); }));

  document.addEventListener('keydown', (e) => {
    if (!modal.classList.contains('is-open')) return;
    if (e.key === 'Escape') closeModal();
    if (e.key === 'Tab') trapFocus(e);
  });

  function trapFocus(e) {
    const focusables = [...modal.querySelectorAll('button, input, [href]')]
      .filter((el) => !el.disabled && el.offsetParent !== null && !el.classList.contains('sr-only') || el.id === 'photoInput');
    const list = focusables.filter((el) => el.id !== 'photoInput');
    if (!list.length) return;
    const first = list[0], last = list[list.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  }

  /* 4. Selection & validation ----------------------------- */
  const nameInput = $('visitorName'), fileInput = $('photoInput'), dropzone = $('dropzone');
  const previewsEl = $('previews'), consent = $('consent');
  let selected = [];                                  // [{ id, file, url }]
  let uid = 0;

  function addFiles(fileList) {
    const problems = [];
    for (const file of fileList) {
      if (!ALLOWED.includes(file.type)) { problems.push(`"${file.name}" is not a supported image.`); continue; }
      if (file.size > MAX_SIZE) { problems.push(`"${file.name}" is larger than 5 MB.`); continue; }
      if (selected.some((s) => s.file.name === file.name && s.file.size === file.size && s.file.lastModified === file.lastModified)) continue;
      if (selected.length >= MAX_FILES) { problems.push(`You can add up to ${MAX_FILES} photos at once.`); break; }
      selected.push({ id: ++uid, file, url: URL.createObjectURL(file) });
    }
    renderPreviews();
    problems.length ? setError('photo', problems.join(' ')) : clearError('photo');
    fileInput.value = '';                              // allow re-selecting the same file
  }

  function renderPreviews() {
    previewsEl.innerHTML = '';
    selected.forEach((item) => {
      const li = document.createElement('li');
      li.className = 'preview';
      li.innerHTML = `<img alt="Preview of ${escapeHtml(item.file.name)}">
        <button type="button" class="preview-remove" aria-label="Remove ${escapeHtml(item.file.name)}">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>`;
      li.querySelector('img').src = item.url;
      li.querySelector('button').addEventListener('click', () => removeFile(item.id, li));
      previewsEl.appendChild(li);
    });
    $('uploadBtnText').textContent = selected.length > 1 ? `Upload ${selected.length} photos` : 'Upload';
  }

  function removeFile(id, li) {
    li.classList.add('removing');
    setTimeout(() => {
      const item = selected.find((s) => s.id === id);
      if (item) URL.revokeObjectURL(item.url);
      selected = selected.filter((s) => s.id !== id);
      renderPreviews();
    }, 200);
  }

  fileInput.addEventListener('change', () => addFiles(fileInput.files));
  ['dragenter', 'dragover'].forEach((t) => dropzone.addEventListener(t, (e) => { e.preventDefault(); dropzone.classList.add('dragover'); }));
  ['dragleave', 'drop'].forEach((t) => dropzone.addEventListener(t, (e) => { e.preventDefault(); dropzone.classList.remove('dragover'); }));
  dropzone.addEventListener('drop', (e) => addFiles(e.dataTransfer.files));

  function setError(field, msg) {
    $(field + 'Error').textContent = msg;
    $(field + 'Error').closest('.field').classList.add('has-error');
  }
  function clearError(field) {
    $(field + 'Error').textContent = '';
    $(field + 'Error').closest('.field').classList.remove('has-error');
  }
  nameInput.addEventListener('input', () => clearError('name'));
  consent.addEventListener('change', () => clearError('consent'));

  function validate() {
    let firstBad = null;
    const name = nameInput.value.trim().replace(/\s+/g, ' ');

    if (name.length < 2) { setError('name', 'Please enter your name (at least 2 characters).'); firstBad = firstBad || nameInput; }
    else clearError('name');

    if (!selected.length) { setError('photo', 'Please choose at least one photo.'); firstBad = firstBad || fileInput; }
    else if (!$('photoError').textContent.includes('"')) clearError('photo');

    if (!consent.checked) { setError('consent', 'Please confirm that your photos may be displayed publicly.'); firstBad = firstBad || consent; }
    else clearError('consent');

    if (firstBad) { firstBad.focus(); return null; }
    return name;
  }

  function resetForm() {
    selected.forEach((s) => URL.revokeObjectURL(s.url));
    selected = [];
    form.reset();
    renderPreviews();
    ['name', 'photo', 'consent'].forEach(clearError);
    $('uploadProgress').hidden = true;
    $('uploadBar').style.width = '0';
  }

  /* 5. Upload to the server ------------------------------- */
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    if (uploading) return;
    const name = validate();
    if (!name) return;
    uploadPhotos(name);
  });

  function setUploading(state) {
    uploading = state;
    $('uploadBtn').disabled = state;
    $('cancelBtn').disabled = state;
    $('uploadBtn').classList.toggle('is-loading', state);
    $('uploadProgress').hidden = !state;
    $('uploadBtnText').textContent = state ? 'Uploading…' : (selected.length > 1 ? `Upload ${selected.length} photos` : 'Upload');
    if (state) setProgress(0);
  }

  function setProgress(pct) {
    $('uploadBar').style.width = pct + '%';
    $('uploadPercent').textContent = Math.round(pct) + '%';
  }

  function uploadPhotos(name) {
    const data = new FormData();
    data.append('visitor_name', name);
    data.append('consent', consent.checked ? '1' : '0');
    selected.forEach((item) => data.append('photos[]', item.file));

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'upload.php');
    xhr.responseType = 'json';
    xhr.upload.addEventListener('progress', (e) => {
      if (e.lengthComputable) setProgress((e.loaded / e.total) * 100);
    });
    xhr.addEventListener('load', () => {
      const res = xhr.response;
      if (res && res.success) uploadSucceeded(res);
      else uploadFailed(res || {});
    });
    xhr.addEventListener('error', () => uploadFailed({ message: 'Could not reach the server. Please try again.' }));

    setUploading(true);
    xhr.send(data);
  }

  async function uploadSucceeded(res) {
    setUploading(false);
    resetForm();
    resumeAfterModal = true;
    closeModal();

    await loadPhotos();                                // new photos appear immediately
    const idx = slides.findIndex((s) => s.id === res.photos[0].id);
    if (idx >= 0) goTo(idx);

    toast(res.message);
    if (res.errors && res.errors.length) toast(res.errors.join(' '), 'error');
  }

  function uploadFailed(res) {
    setUploading(false);
    const message = res.message || 'Upload failed. Please try again.';
    toast(message, 'error');
    if (res.field && $(res.field + 'Error')) setError(res.field, (res.errors || [message]).join(' '));
  }

  /* 6. Toasts & helpers ----------------------------------- */
  function toast(message, type = 'success') {
    const el = document.createElement('div');
    el.className = 'toast' + (type === 'error' ? ' error-toast' : '');
    el.textContent = message;
    $('toasts').appendChild(el);
    setTimeout(() => {
      el.classList.add('leaving');
      el.addEventListener('animationend', () => el.remove());
    }, 4000);
  }

  function escapeHtml(str) {
    return str.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  }

  /* Init */
  loadPhotos();
  setInterval(loadPhotos, REFRESH_INTERVAL);
})();
