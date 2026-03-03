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

    # pengesahan data (validation) nokp ahli
    if(strlen($_POST['nokp']) != 12 or !is_numeric($_POST['nokp']))
    {
        die("<script>alert('No. Kad Pengenalan yang dimasukkan hendaklah 12 digit dan tidak mempunyai huruf atau simbol.');
        window.history.back();</script>");
    }

    # arahan SQL (query) untuk kemaskini maklumat ahli
    $arahan = "update ahli set
    nama = '".$_POST['nama']."',
    nokp = '".$_POST['nokp']."',
    kataLaluan = '".$_POST['kataLaluan']."',
    idKelas = '".$_POST['idKelas']."',
    tahap = '".$_POST['tahap']."'
    where
    nokp = '".$_GET['nokp_lama']."' ";

    # melaksana dan menyemak proses kemaskini
    if(mysqli_query($condb,$arahan))
    {
        # kemaskini berjaya
        echo "<script>alert('Kemaskini berjaya! :D');
        window.location.href='senaraiAhli.php';</script>";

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
    # jika data GET tidak wujud. kembali ke fail senaraiAhli.php
    die("<script>alert('Sila lengkapkan maklumat penuh.');
    window.location.href='senaraiAhli.php';</script>");
    }
?>
