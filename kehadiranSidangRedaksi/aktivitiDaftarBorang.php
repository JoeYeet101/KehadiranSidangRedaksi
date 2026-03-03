<?php
# Memulakan fungsi session
session_start();

# Memanggil fail header dan fail kawalanAdmin.php
include('header.php');
include('kawalanAdmin.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
    <link rel="stylesheet" type="text/css" href="borang.css?v=<?php echo time(); ?>" />
    <title> Pendaftaran </title>
</head>
<body>
    <!-- borang untuk menerima data dari pengguna -->
    <form action='aktivitiDaftarProses.php' method='POST'>
        <h2> PENDAFTARAN <br> AKTIVITI BAHARU </h2><br>

        <label> Nama Aktiviti </label>
        <input type='text' name='namaAktiviti' required><br>

        <label> Tarikh Aktiviti </label>
        <input type='date' name='tarikhAktiviti' min='<?= date("Y-m-d") ?>' required><br>

        <label> Masa Mula </label>
        <input type='text' name='masaMula' required><br>

        <button type='submit'> DAFTAR </button>
        <a href="senaraiAktiviti.php" class="ca"> Sudah daftar? </a>

    </form>
</body> 
</html>

<?php include ('footer.php'); ?>