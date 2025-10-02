<?php
if (isset($_POST['angka'])) {
    $angka = $_POST['angka'];

    if ($angka % 2 == 0) {
        echo "$angka adalah bilangan genap";
    } else {
        echo "$angka adalah bilangan ganjil";
    }
} else {
    echo "Tidak ada input yang diterima.";
}
?>