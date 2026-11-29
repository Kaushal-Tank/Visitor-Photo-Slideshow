<?php
// Only used to render the interface and cache-bust assets. No backend logic.
$appName = 'Visitor Slideshow';
$v = fn(string $f) => file_exists(__DIR__ . "/$f") ? filemtime(__DIR__ . "/$f") : 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($appName) ?></title>
  <link rel="stylesheet" href="style.css?v=<?= $v('style.css') ?>">
</head>
<body>

  <!-- Top bar -->
  <header class="topbar">
    <div class="brand">
      <span class="brand-mark" aria-hidden="true"></span>
      <span class="brand-name"><?= htmlspecialchars($appName) ?></span>
    </div>
    <button type="button" class="add-btn" id="openModal" aria-haspopup="dialog" aria-controls="uploadModal">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
      <span class="add-btn-label">Add photos</span>
      <span class="sr-only">Add your photos</span>
    </button>
  </header>

  <!-- Slideshow -->
  <main class="stage" id="stage" aria-roledescription="carousel" aria-label="Visitor photo slideshow">
    <div class="slides" id="slides" aria-live="off"></div>

    <div class="empty" id="empty" hidden>
      <div class="empty-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="1.8"/><path d="m21 16-5-5-8 8"/></svg>
      </div>
      <h1>No photos yet</h1>
      <p>Be the first to share a moment. Tap the <strong>+</strong> button to add your photos.</p>
    </div>

    <div class="caption" id="caption" hidden>
      <span class="caption-by">Shared by</span>
      <span class="caption-name" id="captionName"></span>
    </div>

    <div class="controls" id="controls">
      <div class="indicators" id="indicators" role="tablist" aria-label="Choose photo"></div>
      <div class="buttons">
        <button type="button" class="ctrl" id="prevBtn" aria-label="Previous photo">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
        </button>
        <button type="button" class="ctrl ctrl-main" id="playBtn" aria-label="Pause slideshow">
          <svg class="icon-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14M16 5v14"/></svg>
          <svg class="icon-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13l11-6.5z"/></svg>
        </button>
        <button type="button" class="ctrl" id="nextBtn" aria-label="Next photo">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
        </button>
      </div>
      <span class="counter" id="counter" aria-live="polite"></span>
    </div>

    <div class="progress" aria-hidden="true"><span id="progressBar"></span></div>
  </main>

  <!-- Upload modal -->
  <div class="modal" id="uploadModal" aria-hidden="true">
    <div class="modal-backdrop" data-close></div>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <button type="button" class="modal-x" data-close aria-label="Close">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
      </button>

      <h2 id="modalTitle">Share your photos</h2>
      <p class="modal-sub">Your photos will appear in the slideshow right away.</p>

      <form id="uploadForm" novalidate>
        <div class="field">
          <label for="visitorName">Your name</label>
          <input type="text" id="visitorName" name="visitor_name" maxlength="100" autocomplete="name"
                 placeholder="e.g. Maya Patel" aria-describedby="nameError" required>
          <p class="error" id="nameError" role="alert"></p>
        </div>

        <div class="field">
          <span class="label" id="photosLabel">Photos</span>
          <label class="dropzone" id="dropzone" for="photoInput">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
            <strong>Choose photos</strong>
            <span>or drag and drop here</span>
            <small>JPG, PNG or WebP &middot; up to 5 MB each &middot; max 10 photos</small>
          </label>
          <input type="file" id="photoInput" class="sr-only" accept="image/jpeg,image/png,image/webp" multiple aria-labelledby="photosLabel" aria-describedby="photoError">
          <p class="error" id="photoError" role="alert"></p>

          <ul class="previews" id="previews" aria-label="Selected photos"></ul>
        </div>

        <div class="field">
          <label class="check">
            <input type="checkbox" id="consent" aria-describedby="consentError">
            <span class="box" aria-hidden="true"></span>
            <span>I understand my uploaded photos will be <strong>publicly displayed</strong> in the slideshow.</span>
          </label>
          <p class="error" id="consentError" role="alert"></p>
        </div>

        <div class="upload-progress" id="uploadProgress" hidden>
          <div class="bar"><span id="uploadBar"></span></div>
          <span id="uploadPercent">0%</span>
        </div>

        <div class="actions">
          <button type="button" class="btn btn-ghost" id="cancelBtn">Cancel</button>
          <button type="submit" class="btn btn-primary" id="uploadBtn">
            <span class="spinner" aria-hidden="true"></span>
            <span id="uploadBtnText">Upload</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Toasts -->
  <div class="toasts" id="toasts" role="status" aria-live="polite"></div>

  <script src="script.js?v=<?= $v('script.js') ?>"></script>
</body>
</html>
