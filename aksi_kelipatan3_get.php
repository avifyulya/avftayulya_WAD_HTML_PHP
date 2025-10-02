<?php
if (isset($_GET['angka'])) {
    $angka = $_GET['angka'];

    if ($angka % 3 == 0) {
        echo "$angka adalah bilangan kelipatan 3";
    } else {
        echo "$angka adalah bilangan bukan kelipatan 3";
    }
} else {
    echo "Tidak ada input yang diterima.";
}
?>
