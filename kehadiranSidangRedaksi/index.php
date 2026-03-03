<?php
# Memulakan fungsi session
session_start();

# Memanggil fail header.php
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Sistem Pengesahan Kehadiran Sidang Redaksi </title>
    <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
    <link rel="stylesheet" type="text/css" href="index.css?v=<?php echo time(); ?>" />
</head>
<body>  
    <div class='content'>
        <?PHP if(!empty($_SESSION['tahap']) and $_SESSION['tahap'] == "ADMIN") { ?>
            <h1> Selamat kembali, <?php echo $_SESSION['nama']?>! </h1>
            <p> Sila mengesahkan kehadiran! :D </p>

        <?php } else if(!empty($_SESSION['tahap']) and $_SESSION['tahap'] == "BIASA"){ ?>
            <h1> Selamat kembali, <?php echo $_SESSION['nama']?>! </h1>
            <p> Sila mengemaskini kehadiran! :D </p>

        <?php } else { ?>
            <h1> Selamat datang! </h1>
            <p> Sila log atau daftar masuk! :D </p> <br>
 
                <a href="daftarMasukBorang.php"><button class="button"><span>DAFTAR MASUK </span> </button></a>
                <a href="logMasukBorang.php"><button class="button"><span> LOG MASUK </span> </button></a>  
        <?php } ?>

    </div>
</body>
</html>

<?php include ('footer.php'); ?>
