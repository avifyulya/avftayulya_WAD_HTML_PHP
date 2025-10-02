<?php
if (isset($_POST['angka'])) {
    $n = $_POST['angka'];

    echo "Inputan : $n <br>";
    echo "Hasil : ";

    echo "1 ";
    for ($i = 2; $i < $n; $i++) {
        echo "* ";
    }
    echo $n;
} else {
    echo "Tidak ada input.";
}
?>
