<?php
// kalkulator_fix.php
$hasil = '';
$rumus = '';
$error = '';
$pilihan = $_POST['pilihan'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // hanya lakukan perhitungan saat tombol "hitung" ditekan
    if (isset($_POST['hitung'])) {
        $pilihan = $_POST['pilihan'] ?? '';

        if ($pilihan === 'persegi') {
            $sisi = trim($_POST['sisi'] ?? '');
            if ($sisi === '' || !is_numeric($sisi)) $error = 'Masukkan nilai sisi yang valid.';
            else { $hasil = floatval($sisi) * floatval($sisi); $rumus = 'Luas Persegi = sisi × sisi'; }
        }
        elseif ($pilihan === 'persegi_panjang') {
            $panjang = trim($_POST['panjang'] ?? ''); $lebar = trim($_POST['lebar'] ?? '');
            if ($panjang === '' || $lebar === '' || !is_numeric($panjang) || !is_numeric($lebar)) $error = 'Masukkan panjang & lebar yang valid.';
            else { $hasil = floatval($panjang) * floatval($lebar); $rumus = 'Luas Persegi Panjang = panjang × lebar'; }
        }
        elseif ($pilihan === 'segitiga') {
            $alas = trim($_POST['alas'] ?? ''); $tinggi = trim($_POST['tinggi'] ?? '');
            if ($alas === '' || $tinggi === '' || !is_numeric($alas) || !is_numeric($tinggi)) $error = 'Masukkan alas & tinggi yang valid.';
            else { $hasil = 0.5 * floatval($alas) * floatval($tinggi); $rumus = 'Luas Segitiga = ½ × alas × tinggi'; }
        }
        elseif ($pilihan === 'trapesium') {
            $atas = trim($_POST['atas'] ?? ''); $bawah = trim($_POST['bawah'] ?? ''); $t = trim($_POST['tinggi'] ?? '');
            if ($atas === '' || $bawah === '' || $t === '' || !is_numeric($atas) || !is_numeric($bawah) || !is_numeric($t)) $error = 'Masukkan atas, bawah & tinggi yang valid.';
            else { $hasil = 0.5 * (floatval($atas) + floatval($bawah)) * floatval($t); $rumus = 'Luas Trapesium = ½ × (atas + bawah) × tinggi'; }
        }
        elseif ($pilihan === 'lingkaran') {
            $jari = trim($_POST['jari'] ?? '');
            if ($jari === '' || !is_numeric($jari)) $error = 'Masukkan jari-jari yang valid.';
            else { $hasil = pi() * floatval($jari) * floatval($jari); $rumus = 'Luas Lingkaran = π × r²'; }
        } else {
            $error = 'Pilih perhitungan terlebih dahulu.';
        }
    }
    // jika tidak ada tombol hitung, berarti form dikirim karena onchange select (hanya untuk menampilkan field) -> jangan hitung
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kalkulator Bangun Datar</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body{font-family:Arial,Helvetica,sans-serif;background:linear-gradient(135deg,#74ebd5,#ACB6E5);margin:0;padding:40px;display:flex;justify-content:center}
.container{background:#fff;padding:24px;border-radius:16px;width:380px;box-shadow:0 8px 24px rgba(0,0,0,0.12)}
h2{text-align:center;color:#333;margin:0 0 14px}
label{font-size:14px;color:#333}
select,input{width:100%;padding:10px;margin:8px 0;border-radius:10px;border:1px solid #ddd;font-size:14px}
select:focus,input:focus{outline:none;border-color:#4facfe;box-shadow:0 0 8px rgba(79,172,254,0.25)}
input[type=submit]{background:linear-gradient(90deg,#4facfe,#00c6ff);color:#fff;border:none;padding:10px;border-radius:10px;cursor:pointer;font-weight:700}
.hasil{margin-top:14px;padding:12px;background:#f0f9ff;border-left:5px solid #00c6ff;border-radius:8px}
.error{margin-top:12px;padding:10px;background:#ffecec;color:#a61b1b;border-radius:8px}
.small{font-size:13px;color:#555;margin-top:6px}
</style>
</head>
<body>
<div class="container">
  <h2>Kalkulator Bangun Datar</h2>

  <form method="post">
    <label>Pilih Perhitungan</label>
    <select name="pilihan" required onchange="this.form.submit()">
      <option value="">-- Pilih --</option>
      <option value="persegi" <?php if($pilihan==='persegi') echo 'selected'; ?>>Luas Persegi</option>
      <option value="persegi_panjang" <?php if($pilihan==='persegi_panjang') echo 'selected'; ?>>Luas Persegi Panjang</option>
      <option value="segitiga" <?php if($pilihan==='segitiga') echo 'selected'; ?>>Luas Segitiga</option>
      <option value="trapesium" <?php if($pilihan==='trapesium') echo 'selected'; ?>>Luas Trapesium</option>
      <option value="lingkaran" <?php if($pilihan==='lingkaran') echo 'selected'; ?>>Luas Lingkaran</option>
    </select>

    <!-- tampilkan field sesuai pilihan -->
    <?php if ($pilihan === 'persegi'): ?>
      <input type="text" name="sisi" placeholder="Masukkan sisi" value="<?php echo htmlspecialchars($_POST['sisi'] ?? ''); ?>">
    <?php elseif ($pilihan === 'persegi_panjang'): ?>
      <input type="text" name="panjang" placeholder="Masukkan panjang" value="<?php echo htmlspecialchars($_POST['panjang'] ?? ''); ?>">
      <input type="text" name="lebar" placeholder="Masukkan lebar" value="<?php echo htmlspecialchars($_POST['lebar'] ?? ''); ?>">
    <?php elseif ($pilihan === 'segitiga'): ?>
      <input type="text" name="alas" placeholder="Masukkan alas" value="<?php echo htmlspecialchars($_POST['alas'] ?? ''); ?>">
      <input type="text" name="tinggi" placeholder="Masukkan tinggi" value="<?php echo htmlspecialchars($_POST['tinggi'] ?? ''); ?>">
    <?php elseif ($pilihan === 'trapesium'): ?>
      <input type="text" name="atas" placeholder="Masukkan sisi atas" value="<?php echo htmlspecialchars($_POST['atas'] ?? ''); ?>">
      <input type="text" name="bawah" placeholder="Masukkan sisi bawah" value="<?php echo htmlspecialchars($_POST['bawah'] ?? ''); ?>">
      <input type="text" name="tinggi" placeholder="Masukkan tinggi" value="<?php echo htmlspecialchars($_POST['tinggi'] ?? ''); ?>">
    <?php elseif ($pilihan === 'lingkaran'): ?>
      <input type="text" name="jari" placeholder="Masukkan jari-jari" value="<?php echo htmlspecialchars($_POST['jari'] ?? ''); ?>">
    <?php endif; ?>

    <!-- tombol hitung muncul hanya ketika ada pilihan -->
    <?php if ($pilihan !== ''): ?>
      <input type="submit" name="hitung" value="Hitung">
    <?php endif; ?>
  </form>

  <?php if ($error !== ''): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <?php if ($hasil !== '' && $error === ''): ?>
    <div class="hasil">
      <div class="small"><strong><?php echo htmlspecialchars($rumus); ?></strong></div>
      <div style="font-size:18px;margin-top:6px"><b><?php echo number_format($hasil, 2, ',', '.'); ?></b></div>
      <div class="small">(dibulatkan 2 desimal)</div>
    </div>
  <?php endif; ?>

</div>
</body>
</html>
