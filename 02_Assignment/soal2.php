<?php
$jumlahUang = 1575250;

// Variabel $a s/d $f sesuai keterangan di gambar
// $sisa adalah variabel untuk menyimpan sisa uang setelah dihitung per pecahan

// Menghitung pecahan Rp. 100.000
$a = floor($jumlahUang / 100000);
$sisa = $jumlahUang % 100000;

// Menghitung pecahan Rp. 50.000 dari sisa
$b = floor($sisa / 50000);
$sisa = $sisa % 50000;

// Menghitung pecahan Rp. 20.000 dari sisa
$c = floor($sisa / 20000);
$sisa = $sisa % 20000;

// Menghitung pecahan Rp. 5.000 dari sisa
$d = floor($sisa / 5000);
$sisa = $sisa % 5000;

// Menghitung pecahan Rp. 100 dari sisa
$e = floor($sisa / 100);
$sisa = $sisa % 100;

// Menghitung pecahan Rp. 50 dari sisa
$f = floor($sisa / 50);

echo "Jumlah Rp. 100.000 : ".$a."<br />";
echo "Jumlah Rp. 50.000 : ".$b."<br />";
echo "Jumlah Rp. 20.000 : ".$c."<br />";
echo "Jumlah Rp. 5.000 : ".$d."<br />";
echo "Jumlah Rp. 100 : ".$e."<br />";
echo "Jumlah Rp. 50 : ".$f."<br />";
?>