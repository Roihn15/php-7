<html>
<head>
    <title>Konversi jumlah detik ke satuan jam-menit-detik</title>
</head>
<body>
<h1>Konversi jumlah detik ke satuan jam-menit-detik</h1>
<?php
$totalDetik = 15789;
$dalamJam = floor($totalDetik / 3600);
$sisa = $totalDetik % 3600;
$dalamMenit = floor($sisa / 60);
$dalamDetik = $sisa % 60;
echo "<p>Hasil konversinya adalah: " . $dalamJam . " jam: " . $dalamMenit . " menit: " . $dalamDetik . " detik</p>";
?>
</body>
</html>
