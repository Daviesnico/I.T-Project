<?php
require_once __DIR__ . '/includes/functions.php';

// Build the destination from the address currently used in the browser.
// This preserves localhost for computer testing and the LAN IP when opened
// through the computer's network address.
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$publicUrl = $scheme . '://' . $host . app_url('index.php');

header_html('SCIRMS QR code');
?>
<section class="panel" style="max-width:720px;margin:25px auto;text-align:center">
  <h1>SCIRMS Access QR Code</h1>
  <p class="muted">Scan this code to open the SCIRMS homepage.</p>
  <div id="qrcode" role="img" aria-label="QR code for SCIRMS" style="display:inline-flex;align-items:center;justify-content:center;background:#fff;padding:16px;border:1px solid #e2e8ec;border-radius:12px;min-height:220px;min-width:220px">
    <span class="muted">Preparing QR code…</span>
  </div>
  <p><strong>Website address:</strong></p>
  <p style="overflow-wrap:anywhere"><a href="<?=e($publicUrl)?>"><?=e($publicUrl)?></a></p>
  <button class="btn" type="button" onclick="window.print()">Print QR code</button>
  <a class="btn light" href="<?=e(app_url('index.php'))?>">Back to homepage</a>
  <div class="alert" style="text-align:left;margin-top:18px">
    <strong>Important:</strong> A QR code opened with <code>localhost</code> works only on this computer. For a phone on the same Wi-Fi, open this page in Chrome using your computer's local IPv4 address (for example, <code>http://192.168.1.5/SCIRMS_TEST/SCIRMS/qr.php</code>) and scan the newly generated code. The phone and computer must be on the same Wi-Fi, and Apache must be running.
  </div>
  <p id="qr-status" class="muted small" aria-live="polite">Loading QR generator…</p>
</section>
<script>
(function () {
  const destination = <?=json_encode($publicUrl, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)?>;
  const box = document.getElementById('qrcode');
  const status = document.getElementById('qr-status');
  let rendered = false;

  function renderQR() {
    if (rendered || !window.QRCode) return false;
    box.innerHTML = '';
    new QRCode(box, {
      text: destination,
      width: 220,
      height: 220,
      colorDark: '#10354a',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.H
    });
    rendered = true;
    status.textContent = 'QR code ready. Scan it with your phone camera.';
    return true;
  }

  function loadScript(url, onFail) {
    const script = document.createElement('script');
    script.src = url;
    script.onload = function () {
      if (!renderQR() && onFail) onFail();
    };
    script.onerror = function () { if (onFail) onFail(); };
    document.head.appendChild(script);
  }

  // Try jsDelivr first, then cdnjs as a fallback.
  loadScript('https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js', function () {
    if (window.QRCode && renderQR()) return;
    loadScript('https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js', function () {
      if (window.QRCode && renderQR()) return;
      box.innerHTML = '<p style="max-width:210px;color:#9b2c2c">QR generator could not load. Check your internet connection and refresh this page. You can still open the website using the address shown above.</p>';
      status.textContent = 'QR code unavailable; the website link above is still usable.';
    });
  });
})();
</script>
<style>
@media print {
  .topbar, .footer, .btn, #qr-status { display:none !important; }
  body { background:#fff; }
  .container { margin:0; padding:0; }
  .panel { box-shadow:none; border:0; }
}
</style>
<?php footer_html(); ?>
