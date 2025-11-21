<?php

$angka = 15; // kamu bisa ganti angkanya

if ($angka % 2 == 0) {
    echo "$angka adalah bilangan GENAP";
} else {
    echo "$angka adalah bilangan GANJIL";
}

for ($i = 100; $i >= 0; $i--) {
    echo $i . "<br>";
}

for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 != 0) {
        echo $i . "<br> ";
    }
}

for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 == 0) {
        echo $i . "<br> ";
    }
}

for ($i = 100; $i >= 0; $i--) {
    echo $i . "<br> ";
}
