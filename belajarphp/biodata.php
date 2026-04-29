<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        Nama : <br>
    <input type="text" name="nama"> <br>
        Usia : <br> 
    <input type="number" name="usia"> <br>
        Jurusan : <br>
    <input type="text" name="jurusan"> <br>
        Alamat : <br>
    <input type="text" name="alamat"> <br><br>
    <button type="submit">submit</button>
    </form>
    <?php
    $nama = $_POST['nama'];
    $usia = $_POST['usia'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];
    echo "<br>";
    echo "Nama : ", $nama;
    echo "<br>";
    echo "Usia : ", $usia;
    echo "<br>";
    echo "Jurusan :", $jurusan;
    echo "<br>";
    echo "Alamat : ", $alamat;
    ?>
</body>
</html>