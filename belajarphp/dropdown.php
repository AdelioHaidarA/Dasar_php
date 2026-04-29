<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- <?php
function hari($namahari)
{
    $hari = array("minggu", "senin", "selasa", "rabu", "kamis", "jumat", "sabtu");

    echo "<select name='$namahari'>";
    for ($i = 0; $i < count($hari); $i++) {
        echo "<option value='$hari[$i]'>$hari[$i]</option>";
    }
    echo "</select>";
}

echo "Hari lahir anda: ";
hari("harilahir");
?> -->

<!-- Bulan -->

<?php
function bulan($namabulan)
{
    $bulan = array("january", "febuary", "maret", "april", "mei", "juni", "juli", "agustus", "september", "oktober", "november", "desember");

    echo "<select name='$namabulan'>";
    for ($i = 0; $i<12; $i++) {
        echo "<option value='$bulan[$i]'>$bulan[$i]</option>";
    }
    echo "</select>";
}

echo "Bulan Lahir Anda: ";
bulan("bulanlahir");
?>

</body>
</html>