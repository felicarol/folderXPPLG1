<?php include 'kalkulasi.php'; ?>
<html>
    <head>
        <title> Konversi Mata Uang </title>
</head>
<body>
    <h1> Rp <?= $rp; ?> </h1>
    <h1> $ <?= $dollar; ?> </h1>
    <h1> ฿ <?= $baht; ?> </h1>
    <h1> ¥ <?= $yen; ?> </h1>
    <hr>
        <form action="" method="get">
            <p><label> Rupiah </label>
            <input type="number" name="rupiah">
            <input type="submit" name="dor" value="rp"></p>
        <form action="" method="get">
            <p><label> Dollar </label>
            <input type="number" name="dollar">
            <input type="submit" name="dar" value="dollar"></p>
        <form action="" method="get">
            <p><label> Baht </label>
            <input type="number" name="baht">
            <input type="submit" name="ler" value="baht"></p>
        <form action="" method="get">
            <p><label> Yen </label>
            <input type="number" name="yen">
            <input type="submit" name="lor" value="yen"></p>
        </form>
        <a href="index.php">
            <button>Bersihkan</button>
        </a>
</body>
</html>