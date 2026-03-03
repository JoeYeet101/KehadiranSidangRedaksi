<?php
# memulakan fungsi session
session_start();

# memanggil fail kawalanAdmin.php
include('kawalanAdmin.php');

# menyemak kewujudan data GET nokp ahli
if(!empty($_GET))
{
    # memanggil fail connection
    include('connection.php');

    # arahan SQL untuk memadam data ahli berdasarkan nokp yang dihantar
    $arahan = "delete from ahli where nokp='".$_GET['nokp']."'";

    # melaksanakan arahan SQL padam data dan menguji proses padam data
    if(mysqli_query($condb,$arahan))
    {
        # jika data berjaya dipadam
        echo "<script>alert('Akaun dipadamkan! :D');
        window.location.href='senaraiAhli.php';</script>";
    }
    else
    {
        # jika data gagal dipadam
        echo "<script>alert('Akaun masih ada... :(');
        window.location.href='senaraiAhli.php';</script>";
    }
}
else
{
    # jika data GET tidak wujud (empty)
    die("<script>alert('Ralat! akses secara terus');
    window.location.href='senaraiAhli.php';</script>");
}
?>
