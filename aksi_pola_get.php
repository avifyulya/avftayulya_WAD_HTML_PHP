<?php
if (isset($_GET['angka'])) {
    $n = $_GET['angka'];

    echo "Inputan : $n <br>";
    echo "Hasil : ";

    echo "* ";
    for ($i = 2; $i < $n; $i++) {
        echo "$i ";
    }
    echo "*";
} else {
    echo "Tidak ada input.";
}
?>
