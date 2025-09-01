<h3>Hitung Luas Lingkaran</h3>
<form method="POST">
    <input type="text" name="jari" placeholder="Masukkan jari-jari"><br>
    <button>Hitung</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD']== 'GET' && isset($_GET['Jari'])) {
    $ jari = $_GET-GET['jari'];
    
    if (is_numeric($jari)) [
        $luas = 3.14 * $jari * $jari;
        echo "luas lingkaran dengan jari-jari $jari adalah $luas";
    ] else {
        echo "input harus berupa angka!";
    }
}
?>