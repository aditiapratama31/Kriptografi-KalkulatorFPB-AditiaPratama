<?php
//Nama: Aditia Pratama
//NIM: 231220025
// Dokumentasi Mengunakan Exstension "CodeSnap"

// Inisialisasi variabel untuk menghindari error undefined variable di HTML
$angka1 = '';
$angka2 = '';
$fpb = null;
$pesan = '';
$status_class = '';

/**
 * Fungsi untuk menghitung FPB menggunakan Algoritma Euclidean
 * @param int $A
 * @param int $B
 * @return int
 */
function hitungFPBEuclidean($a, $b) {
    $a = abs($a);
    $b = abs($b);
    while ($b != 0) {
        $temp = $b;
        $b = $a % $b;
        $a = $temp;
    }
    return $a;
}

// Cek apakah ada request POST dari form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = isset($_POST['angka1']) ? (int)$_POST['angka1'] : 0;
    $angka2 = isset($_POST['angka2']) ? (int)$_POST['angka2'] : 0;

    if ($angka1 == 0 && $angka2 == 0) {
        $pesan = "Angka 1 dan Angka 2 tidak boleh keduanya nol.";
        $status_class = "error";
    } else {
        $fpb = hitungFPBEuclidean($angka1, $angka2);
        if ($fpb == 1) {
            $pesan = "Kedua angka RELATIF PRIMA";
            $status_class = "success";
        } else {
            $pesan = "TIDAK RELATIF PRIMA";
            $status_class = "warning";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kalkulator FPB online menggunakan Algoritma Euclidean untuk mengecek apakah dua angka relatif prima.">
    <title>Kalkulator FPB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<canvas id="particles-canvas"></canvas>

<div class="container">

    <!-- HEADER -->
    <header class="header">
        <div class="header-icon">
            <!-- Calculator SVG icon -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="4" y="2" width="16" height="20" rx="2"/>
                <line x1="8" y1="6" x2="16" y2="6"/>
                <line x1="8" y1="10" x2="8" y2="10"/>
                <line x1="12" y1="10" x2="12" y2="10"/>
                <line x1="16" y1="10" x2="16" y2="10"/>
                <line x1="8" y1="14" x2="8" y2="14"/>
                <line x1="12" y1="14" x2="12" y2="14"/>
                <line x1="16" y1="14" x2="16" y2="14"/>
                <line x1="8" y1="18" x2="12" y2="18"/>
                <line x1="16" y1="18" x2="16" y2="18"/>
            </svg>
        </div>
        <h1>Kalkulator <span>FPB</span></h1>
        <p>Faktor Persekutuan Terbesar <span class="highlight-text">Algoritma Euclidean</span></p>
    </header>

    <!-- CARD -->
    <main class="card">
        <p class="section-label">Masukkan Dua Bilangan</p>

        <form action="" method="POST">
            <div class="input-row">

                <!-- Angka 1 -->
                <div class="input-group">
                    <label for="angka1">
                        Angka A
                    </label>
                    <input
                        type="number"
                        id="angka1"
                        name="angka1"
                        required
                        placeholder="Contoh: 12"
                        value="<?php echo htmlspecialchars($angka1); ?>"
                    >
                </div>

                <!-- Angka 2 -->
                <div class="input-group">
                    <label for="angka2">
                        Angka B
                    </label>
                    <input
                        type="number"
                        id="angka2"
                        name="angka2"
                        required
                        placeholder="Contoh: 18"
                        value="<?php echo htmlspecialchars($angka2); ?>"
                    >
                </div>

            </div>

            <div class="divider">
                <span class="divider-line"></span>
                <span class="divider-text">kemudian</span>
                <span class="divider-line"></span>
            </div>

            <button type="submit" id="btn-hitung" class="btn-submit">
                <!-- Zap / calculate icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 8 12 12 14 14"/>
                </svg>
                Hitung FPB
            </button>
        </form>

        <?php if (!is_null($fpb) || ($status_class === 'error')): ?>
        <div class="result-box <?php echo $status_class; ?>">

            <div class="result-header">Hasil Perhitungan</div>

            <?php if ($status_class !== 'error'): ?>
            <div class="result-details">
                <div class="result-item">
                    <span class="label">Angka A</span>
                    <span class="value"><?php echo $angka1; ?></span>
                </div>
                <div class="result-item">
                    <span class="label">Angka B</span>
                    <span class="value"><?php echo $angka2; ?></span>
                </div>
                <div class="result-item highlight">
                    <span class="label">Nilai FPB</span>
                    <span class="value"><?php echo $fpb; ?></span>
                </div>
            </div>
            <?php endif; ?>

            <div class="status-bar">
                <?php if ($status_class === 'success'): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                <?php elseif ($status_class === 'warning'): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                        <line x1="12" y1="9" x2="12" y2="13"/>
                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                <?php else: ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="15" y1="9" x2="9" y2="15"/>
                        <line x1="9" y1="9" x2="15" y2="15"/>
                    </svg>
                <?php endif; ?>
                <?php echo $pesan; ?>
            </div>

        </div>
        <?php endif; ?>

    </main>

    <footer>
        <p>&copy; 2026 Aditia Pratama. All rights reserved</p>
    </footer>

</div>

<script>
  const canvas = document.getElementById('particles-canvas');
  const ctx = canvas.getContext('2d');

  function resize() {
    canvas.width  = window.innerWidth;
    canvas.height = window.innerHeight;
  }
  resize();
  window.addEventListener('resize', resize);

  const TOTAL = 90;
  const particles = [];

  for (let i = 0; i < TOTAL; i++) {
    particles.push({
      x:    Math.random() * window.innerWidth,
      y:    Math.random() * window.innerHeight,
      r:    Math.random() * 2.5 + 0.8,       // radius 0.8–3.3
      dx:   (Math.random() - 0.5) * 0.6,     // kecepatan x
      dy:   (Math.random() - 0.5) * 0.6,     // kecepatan y
      alpha: Math.random() * 0.5 + 0.2       // transparansi
    });
  }

  function draw() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    particles.forEach(p => {
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(58, 157, 102, ${p.alpha})`;
      ctx.fill();

      // Gerakkan partikel
      p.x += p.dx;
      p.y += p.dy;

      // Wrap around — kalau keluar layar, masuk dari sisi seberang
      if (p.x < -5) p.x = canvas.width + 5;
      if (p.x > canvas.width + 5) p.x = -5;
      if (p.y < -5) p.y = canvas.height + 5;
      if (p.y > canvas.height + 5) p.y = -5;
    });

    requestAnimationFrame(draw);
  }

  draw();
</script>

</body>
</html>
