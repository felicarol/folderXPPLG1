<?php include 'sistim.php' ; ?><html>
    <head>
        <title> Kalkulator Luas Segitiga </title>
    </head>
    <body>
        <h1>Sisi = <?= cek_data("Sisi"); ?></h1>
        <h1>Luas = <?= Luas_Segitiga("Alas","Tinggi"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>Alas </label>
            <input type="number" name="Alas">
            <br>
            <label>Tinggi</label>
            <input type="number" name="Tinggi">
            <br>
            <h1><input type="submit" value="jumlahkan"></h1>

    </body>
</html>