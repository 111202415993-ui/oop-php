<?php

include "mahasiswa.php";

//objek 1
$mahasiswa1 = new Mahasiswa();

$mahasiswa1->setData(
'A11.2024.15993',
'Daffa Wijaya',
'Teknik Informatika'
);

print_r($mahasiswa1->getData());

echo "<br><br>";


//objek 2
$mahasiswa2 = new Mahasiswa();

$mahasiswa2->setData(
'A11.2024.12345',
'Rizky Pratama',
'Sistem Informasi'
);

print_r($mahasiswa2->getData());

echo "<br><br>";


//objek 3
$mahasiswa3 = new Mahasiswa();

$mahasiswa3->setData(
'A11.2024.54321',
'Salsa Putri',
'Ilmu Komunikasi'
);

print_r($mahasiswa3->getData());

echo "<br><br>";


//method tambahan
echo "<h3>Output Method tampilData()</h3>";

$mahasiswa1->tampilData();
$mahasiswa2->tampilData();
$mahasiswa3->tampilData();

?>