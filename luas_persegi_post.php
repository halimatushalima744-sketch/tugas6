<h3>Hitung Luas Lingkaran</h3>
<form method="POST">
    <input type="text" name="sisi" placeholder="sisi"><br>
    <input type="text" name="sisi" placeholder="sisi"><br><button>Hitung</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD']== 'POST') {
    $Angka1 = $_GET['sisi'];
    $Angka2 = $_GET['sisi'];
    //perkalian
    $hasil = $angka1 * $angka2;
    echo " luas persegi $hasil";
    }
?>