<?php
# memulakan fungsi session
session_start();

#memanggil fail header.php, connection.php dan guard-aktiviti.php
include('header.php');
include('connection.php');
include('kawalanAdmin.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
        <link rel="stylesheet" type="text/css" href="senarai.css?v=<?php echo time(); ?>" />
    <title> Senarai Aktiviti </title>
</head>
<body>
    <br>
    <!-- Header bagi jadual untuk memaparkan senarai aktiviti -->
    <h1 style="font-size:45px;  
               text-shadow: -5px 5px 3px #000000;" 
               align='center'> 
    SENARAI &nbsp;AKTIVITI 
    </h1>

    <div class='settings'>
        <form action='' method='POST'>
            <input type='text' name='namaAktiviti' placeholder='Carian aktiviti'>
            <button type='submit'> CARI </button>
        </form>
        <hr style='height:7px; border:#181716;'>
        <?php include('butangSaiz.php'); ?>
        <a href='aktivitiDaftarBorang.php' style='float:right;' id='pendaftaran'> PENDAFTARAN AKTIVITI BARU </a> 
    </div>

    <table align='center' width='90%' id='saiz'>
        <tr>
            <th> Nama Aktiviti </th>
            <th> Tarikh </th>
            <th> Masa </th>
            <th> Tindakan </th>
        </tr>
    
    <?php

    # syarat tambahan yang akan dimasukkan dalam arahan(query) senarai aktiviti
    $tambahan="";
    if(!empty($_POST['namaAktiviti']))
    {
    $tambahan= "where namaAktiviti like '%".$_POST['namaAktiviti']."%'";
    }
    # arahan query untuk mencari senarai Aktiviti
    $arahan_papar="select* from aktiviti $tambahan ";

    # laksanakan arahan mencari data aktiviti
    $laksana = mysqli_query($condb,$arahan_papar);

        # Mengambil data yang ditemui
        while($m = mysqli_fetch_array($laksana))
        {
            # memaparkan senarai nama dalam jadual
            echo"<tr>
            <td>".$m['namaAktiviti']."</td>
            <td>".$m['tarikhAktiviti']." </td> 
            <td>".$m['masaMula']."</td> ";

            # memaparkan navigasi untuk kemaskini dan hapus data aktiviti
            echo"<td><div class='tindakan'><strong>
            <a href='aktivitiKemaskiniBorang.php?idAktiviti=".$m['idAktiviti']."' id='kemaskini'>
            Kemaskini</a>

            <a href='aktivitiPadamProses.php?idAktiviti=".$m['idAktiviti']."'
            onClick=\"return confirm('Anda pasti anda ingin memadam data ini.')\" id='hapus'>
            Hapus</a>

            <a href='kehadiranBorang.php?idAktiviti=".$m['idAktiviti']."' id='pengesahan'>
            Pengesahan Kehadiran</a> 
            </div>
            </strong>
            </td>
            </tr>";
        }
    ?>
    </table>
</body>
</html>

<?php include ('footer.php'); ?>