<html>
    <head>
        <body>
                <?php
    $n = 10; // jumlah angka yang ingin ditampilkan
    $count = 0;

    for ($i = 1; $count < $n; $i++) {
        $angka = pow(5, $i);

        // cetak angka pangkat 5
        echo $angka . " ";
        $count++;
        if ($count >= $n) break;

        // cetak angka pangkat 5 dikurangi 2
        echo ($angka - 2) . " ";
        $count++;
    }
    ?>
        </body>
    </head>
</html>