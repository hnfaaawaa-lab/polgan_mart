<?php
session_start();

// Jika belum login
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<body>

<h3>Selamat datang, <?php echo $_SESSION['username']; ?>!</h3>
<a href="logout.php">Logout</a>

<h1>-- POLGAN MART --</h1>

<?php
// Commit 5 – Array Produk
$kode_barang = ["B01", "B02", "B03", "B04", "B05"];
$nama_barang = ["Sabun", "Shampoo", "Susu", "Roti", "Teh"];
$harga_barang = [8000, 12000, 15000, 10000, 5000];

// Commit 6 – Penjualan Random
$beli = [];
$jumlah = [];
$total = [];

for ($i = 0; $i < 5; $i++) {
    $beli[$i] = rand(0, 4);         // Pilih barang acak
    $jumlah[$i] = rand(1, 5);       // Jumlah beli acak
}

// Commit 7 – Hitung Total
$grandtotal = 0;

echo "<h3>Daftar Penjualan</h3>";
foreach ($beli as $i => $idx_barang) {
    $nama = $nama_barang[$idx_barang];
    $harga = $harga_barang[$idx_barang];
    $qty = $jumlah[$i];

    $total[$i] = $harga * $qty;
    $grandtotal += $total[$i];

    echo $nama . " (Rp " . number_format($harga) . ") x " . $qty .
         " = Rp " . number_format($total[$i]) . "<br>";
}

// Commit 8 – Total Belanja
echo "<h3>Total Belanja: Rp " . number_format($grandtotal) . "</h3>";

// Commit 9 – Diskon
if ($grandtotal < 50000) {
    $diskon = 0.05;
} elseif ($grandtotal <= 100000) {
    $diskon = 0.10;
} else {
    $diskon = 0.15;
}

$jumlah_diskon = $grandtotal * $diskon;
$total_akhir = $grandtotal - $jumlah_diskon;

echo "Diskon (" . ($diskon * 100) . "%): Rp " . number_format($jumlah_diskon) . "<br>";
echo "<h3>Total Akhir: Rp " . number_format($total_akhir) . "</h3>";

?>
</body>
</html>