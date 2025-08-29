<html>
    <head>
        <body>
            <?php
// jumlah data yang mau ditampilkan
$jumlah = 10;

// angka awal
echo "4, ";

// loop untuk kelipatan 3
for ($i = 1; $i < $jumlah; $i++) {
    $kelipatan = 3 * $i * 4; // sesuai pola: 12, 33, dst.
    echo $kelipatan . ", " . ($kelipatan - 1);

    if ($i < $jumlah - 1) {
        echo ", ";
    }
}
?>
        </body>
    </head>
</html>