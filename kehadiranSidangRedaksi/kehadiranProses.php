<?php
# Memanggil fail connection.php
include('connection.php');

# Memadam data kehadiran lama agar dapat memasukkan data kehadiran baru
$sqlpadam=mysqli_query($condb,"delete from kehadiran where idAktiviti='".$_GET['idAktiviti']."'");

$masa=date("H:i:s");
foreach ($_POST['kehadiran'] as $nokp)
{
    # Menyimpan semula data kehadiran yang baru
    $simpandata=mysqli_query($condb,"insert into kehadiran
    (nokp,idAktiviti,masaHadir) values
    ('$nokp','".$_GET['idAktiviti']."','$masa') ");
}

echo"<script>alert('Kemaskini kehadiran berjaya! :D');
window.location.href='senaraiAktiviti.php?idAktiviti=".$_GET['idAktiviti']."';
</script>";

?>
