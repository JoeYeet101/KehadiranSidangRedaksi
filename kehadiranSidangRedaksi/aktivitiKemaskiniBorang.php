<?php
# Memulakan fungsi session
session_start();

# Memanggil fail header dan fail kawalanAdmin.php
include('header.php');
include('kawalanAdmin.php');
include('connection.php');
 
# Menyemak kewujudan data GET. Jika data GET empty, buka fail senarai-kativiti
if(empty($_GET)) {
 die("<script>window.location.href='senaraiAktiviti.php';</script>");
}

# Mendapatkan maklumat aktiviti dari pangkalan data
$arahan_sql_pilih = "select * from aktiviti where idAktiviti ='".$_GET['idAktiviti']."' ";
$laksana_arahan = mysqli_query($condb,$arahan_sql_pilih);
$m = mysqli_fetch_array($laksana_arahan);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
        <link rel="stylesheet" type="text/css" href="borang.css?v=<?php echo time(); ?>" />
    <title> Kemaskini </title>
</head>
<body>
    <form action='aktivitiKemaskiniProses.php?idAktiviti=<?= $m['idAktiviti'] ?>' method='POST'>
        <h2> KEMASKINI AKTIVITI </h2>

        <label> Nama Aktiviti </label>
        <input type='text' name='namaAktiviti' value='<?= $m['namaAktiviti'] ?>' required><br>

        <label> Tarikh Aktiviti </label>
        <input type='date' name='tarikhAktiviti' min='<?= date("Y-m-d") ?>' value='<?= $m['tarikhAktiviti'] ?>'
        required><br>

        <label> Masa Mula </label>
        <input type='text' name='masaMula' value='<?= $m['masaMula'] ?>' required><br>

        <button type='submit'> KEMASKINI </button>
        <a href="senaraiAktiviti.php" class="ca"> Sudah Kemaskini? </a>

    </form>
</body>
</html>

<?php include ('footer.php'); ?>
