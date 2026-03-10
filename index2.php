<?php include 'proses.php'; ?>

<html>
    <head>
        <title>OOP Sederhana</title>
    </head>
    <body>
        <h1><?= $cek->tampil_nama("nama") ?></h1>
        <h1><?= $cek->tampil_umur("umur") ?></h1>
        <h1><?= $cek->tampil_Jk("Jk") ?></h1>
        <hr>
        <form action="" method="get">
            <h1><label> Masukan Nama </label>
            <input type="text" name="nama"></h1>
            <h1><label> Masukan umur </label>
            <input type="number" name="umur"></h1>
            <h1><label> Masukan Jk </label>
            <input type="text" name="Jk"></h1>
            <input type="submit" value="KIRIM">
        </form>
        <a href="index2.php">
            <button>REFRESH</button>
    </a>
    </body>
</html>



