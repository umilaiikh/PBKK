<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h4 class="mb-3">Check-in Tiket (QR Scanner)</h4>
<div class="row g-4">
<div class="col-lg-6"><div class="card card-body shadow-sm">
  <label class="form-label">Acara</label>
  <select id="event_id" class="form-select mb-3">
    <?php foreach ($events as $e): ?><option value="<?= $e['id'] ?>"><?= esc($e['event_name']) ?> (<?= tgl($e['event_date']) ?>)</option><?php endforeach; ?>
  </select>
  <?php if (! $events): ?><div class="alert alert-warning">Belum ada acara yang ditugaskan kepada Anda.</div><?php endif; ?>
  <div id="reader" class="mb-3" style="max-width:420px"></div>
  <button id="btnCam" class="btn btn-primary mb-3">Aktifkan Kamera</button>
  <div class="input-group"><input id="manual" class="form-control" placeholder="Atau ketik kode tiket (ETK-XXXX)"><button id="btnManual" class="btn btn-outline-primary">Validasi</button></div>
  <small class="text-muted">Kamera butuh HTTPS atau localhost.</small>
</div></div>
<div class="col-lg-6">
  <div id="result" class="alert alert-secondary">Hasil validasi akan tampil di sini.</div>
  <h6>Riwayat Check-in Anda</h6>
  <ul class="small" id="hist"><?php foreach ($history as $h): ?><li><?= esc($h['checkin_time']) ?> - <?= esc($h['attendee_name']) ?> (<?= esc($h['ticket_code']) ?>)</li><?php endforeach; ?></ul>
</div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const csrf = <?= json_encode(csrf_hash()) ?>;
const url  = <?= json_encode(site_url('officer/checkin/scan')) ?>;
let last = '', lastAt = 0;
async function send(token) {
  const body = new URLSearchParams({token: token, event_id: document.getElementById('event_id').value});
  const r = await fetch(url, {method: 'POST', headers: {'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest'}, body});
  const d = await r.json();
  const box = document.getElementById('result');
  box.className = 'alert ' + (d.ok ? 'alert-success' : 'alert-danger');
  box.textContent = '';
  const b = document.createElement('strong'); b.textContent = d.message; box.appendChild(b);
  if (d.ok) { box.appendChild(document.createElement('br')); box.append(d.attendee + ' | ' + d.ticket + ' | ' + d.time);
    const li = document.createElement('li'); li.textContent = d.time + ' - ' + d.attendee; document.getElementById('hist').prepend(li); }
}
document.getElementById('btnManual').onclick = () => { const v = document.getElementById('manual').value.trim(); if (v) send(v); };
document.getElementById('btnCam').onclick = () => {
  const sc = new Html5Qrcode('reader');
  sc.start({facingMode: 'environment'}, {fps: 10, qrbox: 240}, (txt) => {
    if (txt !== last || Date.now() - lastAt > 4000) { last = txt; lastAt = Date.now(); send(txt); }
  }).catch(e => alert('Kamera gagal dibuka: ' + e));
};
</script>
<?= $this->endSection() ?>
