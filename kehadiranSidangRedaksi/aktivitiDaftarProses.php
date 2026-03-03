<?php
# memulakan fungsi SESSION
session_start();
include ('connection.php');

# menyemak kewujudan data post
if(!empty($_POST))
{

    # arahan SQL (query) untuk menyimpan data aktiviti baru
    $arahan_sql_simpan = "insert into aktiviti
    ( namaAktiviti, tarikhAktiviti, masaMula)
    values
    ('".$_POST['namaAktiviti']."', '".$_POST['tarikhAktiviti']."', '".$_POST['masaMula']."') ";

    # Melaksanakan arahan SQL menyimpan data aktiviti baru
    $laksana_arahan_simpan = mysqli_query($condb,$arahan_sql_simpan);

    # menguji jika proses menyimpan data berjaya atau tidak
    if($laksana_arahan_simpan)
    {
        # jika data berjaya disimpan. papar popup dan buka fail aktiviti-daftar-borang
        echo"<script>alert('Pendaftaran aktiviti berjaya! :D');
        window.location.href='senaraiAktiviti.php'; </script>";
    }
    else
    {
        # jika data tidak berjaya disimpan. papar popup dan buka fail aktiviti-daftar-borang
        echo"<script>alert('Pendaftaran gagal... :(');
        window.location.href='aktivitiDaftarBorang.php'; </script>";
    }
}
else
{
    # jika pengguna buka fail ini tanpa mengisi data.
    # papar popup dan buka fail aktiviti-daftar-borang.php
    echo"<script>alert('Sila lengkapkan maklumat dengan penuh.');
    window.location.href='aktivitiDaftarBorang.php'; </script>";
}
?>
