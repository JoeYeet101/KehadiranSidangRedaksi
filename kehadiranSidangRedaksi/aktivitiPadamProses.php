<?php
# memulakan fungsi session
session_start();

# memanggil fail kawalanAdmin.php
include('kawalanAdmin.php');

# menyemak kewujudan data GET idAktiviti aktiviti
if(!empty($_GET))
{
    # memanggil fail connection
    include('connection.php');

    # arahan SQL untuk memadam data aktiviti berdasarkan idAktiviti yang dihantar
    $arahan = "delete from aktiviti where
               idAktiviti = '".$_GET['idAktiviti']."'";

    # melaksanakan arahan SQL padam data dan menguji proses padam data
    if(mysqli_query($condb,$arahan))
    {
        # jika data berjaya dipadam
        echo "<script>alert('Padam data berjaya! :D');
        window.location.href='senaraiAktiviti.php';</script>";
    }
    else
    {
        # jika data gagal dipadam
        echo "<script>alert('Padam data gagal... :(');
        window.location.href='senaraiAktiviti.php';</script>";
    }
    }
    else
    {
        # jika data GET tidak wujud (empty)
        die("<script>alert('Ralat! akses secara terus');
        window.location.href='senaraiAktiviti.php';</script>");
}
?>
