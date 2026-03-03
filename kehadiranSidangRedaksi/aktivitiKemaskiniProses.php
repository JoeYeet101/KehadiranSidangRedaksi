<?php
# memulakan fungsi session
session_start();

# memanggil fail kawalanAdmin.php
include('kawalanAdmin.php');

# menyemak kewujudan data POST
if(!empty($_POST))
{
    # memanggil fail connection.php
    include('connection.php');

    # arahan SQL (query) untuk kemaskini maklumat aktiviti
    $arahan = "update aktiviti set
    namaAktiviti = '".$_POST['namaAktiviti']."',
    tarikhAktiviti = '".$_POST['tarikhAktiviti']."',
    masaMula = '".$_POST['masaMula']."'
    where
    idAktiviti = '".$_GET['idAktiviti']."' ";

    # melaksana dan menyemak proses kemaskini
    if(mysqli_query($condb,$arahan))
    {
        # kemaskini berjaya
        echo "<script>alert('Kemaskini berjaya! :D');
        window.location.href='senaraiAktiviti.php';</script>";

    }
    else
    {
        # kemaskini gagal
        echo "<script>alert('Kemaskini gagal... :(');
        window.history.back();</script>";
    }
}
else
{
    # jika data GET tidak wujud. kembali ke fail senaraiAktiviti.php
    die("<script>alert('Sila lengkapkan maklumat dengan penuh.');
    window.location.href='senaraiAktiviti.php';</script>");
}
?>