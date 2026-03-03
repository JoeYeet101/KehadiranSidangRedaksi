<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengesahan Kehadiran Sidang Redaksi</title>
    <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
    <link rel="stylesheet" type="text/css" href="header.css?v=<?php echo time(); ?>" />
</head>
<body>

    <!-- Banner -->
    <div class="banner">
        <h4 style="font-family: 'Times New Roman', Times, serif;
    text-align: center; font-size: 50px;"> Sistem Pengesahan Kehadiran Sidang Redaksi </h4>
        <h5 style="font-family: 'Times New Roman', Times, serif;
    text-align: center;font-size: 30px;"> SMK Taman Bukit Maluri </h5>
    </div> 

    <!--- Navigation bar --->
    <?PHP if(!empty($_SESSION['tahap']) and $_SESSION['tahap'] == "ADMIN") { ?>
        <!-- Menu admin : dipaparkan sekiranya admin telah login -->
        <ul>
            <li><a class="active" href="index.php"> Laman Utama </a></li>
            <li><a href='profil.php' > Profil </a></li>
            <li><a href='senaraiAhli.php' > Senarai Ahli </a></li>
            <li><a href='senaraiAktiviti.php' > Senarai Aktiviti </a></li>
            <li><a href='kehadiranRekod.php' > Kaunter Kehadiran </a></li>
            <li><a href='kehadiranLaporan.php' > Laporan Kehadiran </a></li>
            <li style= "float: right;"><a href='logKeluar.php' > Log Keluar </a></li>
        </ul>
 
    <?php } else if(!empty($_SESSION['tahap']) and $_SESSION['tahap'] == "BIASA"){ ?>
        <!-- Menu ahli biasa : dipaparkan sekiranya ahli telah login -->
        <ul>
            <li><a class="active" href="index.php"> Laman Utama </a></li>
            <li><a href='profil.php' > Profil </a></li>
            <li><a href='logKeluar.php' > Log Keluar </a></li>
        </ul>
 
    <?php } else { ?>
        <!-- Menu Laman Utama : dipaparkan sekiranya admin atau ahli tidak login -->
        <ul>
            <li><a class="active" href="index.php"> Laman Utama </a></li>
            <li><a href='daftarMasukBorang.php' > Daftar Masuk Ahli </a></li>
            <li><a href='logMasukBorang.php' > Log Masuk Ahli </a></li>
        </ul>
 
    <?php } ?>

</body>
</html>