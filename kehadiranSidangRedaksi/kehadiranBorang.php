<?php
# memulakan fungsi session
session_start();

#memanggil fail header.php, connection.php dan guard-admin.php
include('header.php');
include('connection.php');
include('kawalanAdmin.php');

# Mendapatkan maklumat aktiviti dari pangkalan data
$arahan_sql_aktiviti = "select * from aktiviti where idAktiviti ='".$_GET['idAktiviti']."' ";
$laksana_aktiviti = mysqli_query($condb,$arahan_sql_aktiviti);
$n = mysqli_fetch_array($laksana_aktiviti);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
        <link rel="stylesheet" type="text/css" href="kehadiran.css?v=<?php echo time(); ?>" />
    <title> Pengesahan Kehadiran </title>
</head>
<body>
    <div class='settings'>
        <br>
        <h1 style='font-size:45px;'> PENGESAHAN KEHADIRAN AHLI </h1>

        <p style='font-size:25px;'>
            Nama Aktiviti : <?= $n['namaAktiviti'] ?> <br>
            Tarikh | Masa : <?= $n['tarikhAktiviti']." | ".$n['masaMula'] ?><br>
        </p>
    <br><br>
    <?php include('butangSaiz.php'); ?> <br>
    </div>

    <form action='kehadiranProses.php?idAktiviti=<?= $_GET['idAktiviti'] ?>' method='POST'>
    <table id='saiz' width='90%'>
        <tr>
            <th>Bil.</th>
            <th>Nama</th>
            <th>Nombor Kad Pengenalan</th>
            <th>Kelas</th>
            <th>Kehadiran</th>
        </tr>

    <?php

    # Arahan untuk mendapatkan data kehadiran setiap ahli
    $arahan_sql_kehadiran = "SELECT
    ahli.nokp, ahli.nama,
    kelas.tingkatan, kelas.namaKelas,
    kehadiran.idAktiviti
    FROM ahli
    LEFT JOIN kelas
    ON ahli.idKelas = kelas.idKelas
    LEFT JOIN kehadiran
    ON ahli.nokp = kehadiran.nokp
    AND kehadiran.idAktiviti='".$_GET['idAktiviti']."'
    ORDER BY ahli.nama";

    # Laksanakan arahan untuk memproses data
    $laksana_kehadiran = mysqli_query($condb,$arahan_sql_kehadiran);
    $bil=0;

    # Mengambil dan memaparkan semua data kehadiran yang ditemui
    while($m=mysqli_fetch_array($laksana_kehadiran)){ ?>
        <tr>
            <td><?= ++$bil; ?></td>
            <td><?= $m['nama'] ?></td>
            <td><?= $m['nokp'] ?></td>
            <td><?= $m['tingkatan']." ".$m['namaKelas'] ?> </td>
            <td><?php

            if($m['idAktiviti'] != null)
            {
            $tanda='checked';
            } else
            $tanda="";
            ?>
            
            <label class='container'>
                <input <?= $tanda ?> type='checkbox' name='kehadiran[]'
                value='<?= $m['nokp'] ?> '>
                <span class='checkmark'></span>
            </label>
            </td>
        </tr>
        <?PHP
    }
    ?> 
    </table>
        <button type='submit' id='simpan'> SIMPAN </button>
    </form>     
</body>
</html>

<?php include ('footer.php'); ?>