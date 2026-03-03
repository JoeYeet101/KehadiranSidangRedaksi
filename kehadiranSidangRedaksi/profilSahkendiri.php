<?php
session_start();
# memanggil fail connection dan kawalan-biasa
include('connection.php');

$masa=date("H:i:s");

# Menyemak kewujudan data GET id_aktiviti
if(!empty($_GET['idAktiviti']) and !empty($_SESSION['nokp']))
{

    # Arahan Simpan data kehadiran
    $sql = "insert into kehadiran (idAktiviti,nokp,masaHadir)
    values ('".$_GET['idAktiviti']."', '".$_SESSION['nokp']."','$masa') ";

    # Laksana arahan Simpan
    $simpandata=mysqli_query($condb,$sql);
    
    # menguji proses simpan
    if($simpandata){
        echo "<script>
            alert('Kehadiran berjaya disahkan! :D');
            window.location.href='profil.php';
        </script>";
    }
    else {
        echo "<script>
            alert('Kehadiran gagal disahkan... :( Sila Ke Meja Urusetia.');
            window.location.href='profil.php';
        </script>";
    }
}
else
{
    echo "<script>
        alert('Akses secara terus.');
        window.location.href='logKeluar.php';
    </script>";
}
?>
