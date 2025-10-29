<?php
require __DIR__ . '/vendor/autoload.php';
use chillerlan\QRCode\{QRCode, QROptions};

// Ambil input
$url   = trim($_GET['url'] ?? '');
$scale = (int)($_GET['scale'] ?? 8);
$ec    = strtoupper($_GET['ec'] ?? 'M');

if ($url !== '' && !preg_match('~^https?://~i', $url)) {
    $url = 'https://' . $url;
}

$qrImage = '';
if ($url !== '') {
    $eccMap = [
        'L' => QRCode::ECC_L,
        'M' => QRCode::ECC_M,
        'Q' => QRCode::ECC_Q,
        'H' => QRCode::ECC_H,
    ];
    $eccLevel = $eccMap[$ec] ?? QRCode::ECC_M;

    $options = new QROptions([
        'eccLevel'      => $eccLevel,
        'scale'         => $scale,
        'imageBase64'   => true,
        'addQuietzone'  => true,
        'quietzoneSize' => 4,
    ]);

    $qr = new QRCode($options);
    $qrImage = $qr->render($url);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="logo_kemenag.png">
<title>QR Code Generator - Kemenag Style</title>
<style>
:root {
  --green: #1c5d35;
  --dark: #144429;
  --light: #f5f9f7;
  --accent: #b4e0c1;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'Segoe UI', Arial, sans-serif;
  background: linear-gradient(135deg, var(--green), var(--dark));
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  color: #333;
}
.container {
  width: 100%;
  max-width: 480px;
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 8px 20px rgba(0,0,0,.15);
  padding: 32px 24px;
  animation: fadeIn 0.8s ease;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
header {
  text-align: center;
  margin-bottom: 1.5rem;
}
header img {
  width: 64px;
  height: 64px;
  margin-bottom: .5rem;
}
header h1 {
  font-size: 1.4rem;
  color: var(--green);
  font-weight: 700;
}
form label {
  display: block;
  margin-top: 1rem;
  font-weight: 600;
  color: var(--dark);
}
input, select {
  width: 100%;
  padding: .7rem .8rem;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-size: 1rem;
  margin-top: .25rem;
  transition: 0.2s ease;
}
input:focus, select:focus {
  outline: none;
  border-color: var(--green);
  box-shadow: 0 0 0 2px rgba(28,93,53,.1);
}
button {
  width: 100%;
  margin-top: 1.2rem;
  padding: .8rem;
  background: var(--green);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-weight: bold;
  font-size: 1.05rem;
  cursor: pointer;
  transition: 0.25s;
}
button:hover {
  background: var(--dark);
  transform: scale(1.02);
}
.result {
  margin-top: 2rem;
  text-align: center;
  animation: fadeIn 1s ease;
}
.result img {
  border-radius: 16px;
  background: #fff;
  border: 3px solid var(--accent);
  padding: 12px;
  box-shadow: 0 4px 8px rgba(0,0,0,.1);
  transition: transform 0.3s;
  cursor: zoom-in;
}
.result a {
  color: var(--green);
  font-weight: 600;
  text-decoration: none;
  word-break: break-all;
}
footer {
  text-align: center;
  margin-top: 1.5rem;
  font-size: .85rem;
  color: #666;
}
footer b { color: var(--green); }
@media (max-width: 500px) {
  .container { padding: 24px 18px; }
  header h1 { font-size: 1.2rem; }
}

/* ==== MODAL ZOOM ==== */
.modal {
  display: none;
  position: fixed;
  z-index: 999;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.8);
  justify-content: center;
  align-items: center;
  cursor: zoom-out;
}
.modal img {
  max-width: 90%;
  max-height: 90%;
  border-radius: 12px;
  box-shadow: 0 8px 16px rgba(0,0,0,.3);
  animation: zoomIn 0.3s ease;
}
@keyframes zoomIn {
  from { transform: scale(0.8); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
</style>
</head>
<body>
<div class="container">
  <header>
    <img src="logo_kemenag.png" alt="Logo Kemenag">
    <h1>QR Code Generator<br><small>Seksi PHU Kemenag Indramayu</small></h1>
  </header>

  <form method="get">
    <label>Masukkan Link Website:</label>
    <input type="url" name="url" placeholder="https://phuindramayu.org" required value="<?= htmlspecialchars($url) ?>">

    <label>Ukuran (Scale 1–20):</label>
    <input type="number" name="scale" min="1" max="20" value="<?= $scale ?>">

    <label>Error Correction Level:</label>
    <select name="ec">
      <?php foreach (['L','M','Q','H'] as $v): ?>
        <option value="<?= $v ?>" <?= $ec===$v?'selected':'' ?>><?= $v ?></option>
      <?php endforeach; ?>
    </select>

    <button type="submit">Generate QR</button>
  </form>

  <?php if ($qrImage): ?>
  <div class="result">
    <h2 style="color:var(--green);margin-bottom:.5rem;">Hasil QR Code</h2>
    <img id="qrImg" src="<?= $qrImage ?>" alt="QR Code" width="240" height="240">
    <p style="margin-top:.8rem;">🔗 <a href="<?= htmlspecialchars($url) ?>" target="_blank"><?= htmlspecialchars($url) ?></a></p>
    <p style="margin-top:.6rem;font-size:.9rem;">Klik QR untuk memperbesar atau klik kanan → <b>Save image as...</b></p>
  </div>
  <?php endif; ?>

  <footer>
    &copy; <?= date('Y') ?> <b>Kemenag Indramayu</b> • Prakom Seksi Haji — Roufiqi Desma
  </footer>
</div>

<!-- Modal Zoom -->
<div id="qrModal" class="modal" onclick="closeModal()">
  <img id="modalImg" src="">
</div>

<script>
const qrImg = document.getElementById("qrImg");
const modal = document.getElementById("qrModal");
const modalImg = document.getElementById("modalImg");

if(qrImg){
  qrImg.addEventListener("click", ()=>{
    modal.style.display = "flex";
    modalImg.src = qrImg.src;
  });
}
function closeModal(){
  modal.style.display = "none";
}
</script>
</body>
</html>
