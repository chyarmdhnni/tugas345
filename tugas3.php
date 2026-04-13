<?php
// Membuat array sayur
$arrString = ["Bayam", "Kangkung", "Wortel", "Kubis", "Terong"];

// Mengecek apakah variabel adalah array
if (is_array($arrString)) {
    echo "Ini adalah array nama sayur\n\n";
}

// Menghitung jumlah data
$total = count($arrString);
echo "Jumlah sayur: $total \n\n";

// Ambil data pertama + substr
$contoh = $arrString[0];
$sub = substr($contoh, 0, 3);
echo "Nama sayur pertama: $contoh \n";
echo "3 huruf pertama: $sub \n\n";

// Sebelum sort
echo "Sebelum sort: ";
for ($i = 0; $i < count($arrString); $i++) {
    echo $arrString[$i] . " ";
}

// sort()
sort($arrString);
echo "\nSetelah sort: ";
for ($i = 0; $i < count($arrString); $i++) {
    echo $arrString[$i] . " ";
}

// shuffle()
shuffle($arrString);
echo "\nSetelah shuffle: ";
for ($i = 0; $i < count($arrString); $i++) {
    echo $arrString[$i] . " ";
}
?>