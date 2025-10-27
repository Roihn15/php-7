<html>
<head>
    <title>Menghitung Gaji Bersih Karyawan</title>
</head>
<body>
<h1>Menghitung Gaji Bersih Karyawan</h1>
<?php
$gajiPokok = 1000000;
$tunjangan = 500000;
$gajiKotor = $gajiPokok + $tunjangan;
$pajak = 0.15 * $gajiKotor;
$gajiBersih = $gajiKotor - $pajak;
echo "<p>Gaji bersih: Rp." . $gajiBersih . "</p>";
?>
</body>
</html>
