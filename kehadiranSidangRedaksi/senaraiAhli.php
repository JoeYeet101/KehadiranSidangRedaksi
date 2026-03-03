<?php
# memulakan fungsi session
session_start();

#memanggil fail header.php, connection.php dan kawalanAdmin.php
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
    <title> Senarai Ahli </title>
</head>
<body> 
    <br>
    <!-- Header bagi jadual untuk memaparkan senarai ahli -->
    <h1 style="font-size:45px;  
               text-shadow: -5px 5px 3px #000000;" 
               align='center'> 
    SENARAI &nbsp;AHLI 
    </h1>

    <div class='settings'>
        <form action='' method='POST' >
            <input type='text' name='nama' placeholder='Carian nama ahli'>
            <button type='submit'> CARI </button>
        </form>
        <hr style='height:7px; border:#181716;'>
        <?php include('butangSaiz.php'); ?> 
        <a href='muatNaik.php' style='float:right;' id='muatNaik'> MUAT NAIK AHLI </a> 
    </div>

    <table align='center' width='90%' id='saiz'>
        <tr>
            <th width='35%'>Nama</th>
            <th width='15%'>Nombor Kad Pengenalan</th>
            <th width='10%'>Kelas</th>
            <th width='10%'>Kata Laluan</th>
            <th width='10%'>Tahap</th>
            <th width='20%'>Tindakan</th>
        </tr>

    <?php

    # syarat tambahan yang akan dimasukkan dalam arahan(query) senarai ahli
    $tambahan="";
    if(!empty($_POST['nama']))
    {
        $tambahan= " and ahli.nama like '%".$_POST['nama']."%'";
    }
    # arahan query untuk mencari senarai nama ahli
    $arahan_papar="select* from ahli, kelas
    where ahli.idKelas = kelas.idKelas
    $tambahan ";

    # laksanakan arahan mencari data ahli
    $laksana = mysqli_query($condb,$arahan_papar);

    # Mengambil data yang ditemui
        while($m = mysqli_fetch_array($laksana))
        {
            # umpukkan data kepada tatasusunan bagi tujuan kemaskini ahli
            $data_get=array(
                'nama' => $m['nama'],
                'nokp' => $m['nokp'],
                'kataLaluan' => $m['kataLaluan'],
                'tahap' => $m['tahap'],
                'idKelas' => $m['idKelas'],
                'tingkatan' => $m['tingkatan'],
                'namaKelas' => $m['namaKelas']

            );

            # memaparkan senarai nama dalam jadual
            echo"<tr>
            <td>".$m['nama']."</td>
            <td>".$m['nokp']."</td>
            <td>".$m['tingkatan']." ".$m['namaKelas']."</td>
            <td>".$m['kataLaluan']."</td>
            <td>".$m['tahap']."</td> ";

            # memaparkan navigasi untuk kemaskini dan hapus data ahli
            echo"<td><div class='tindakan'><strong>
            <a href='ahliKemaskiniBorang.php?".http_build_query($data_get)."' id='kemaskini'>
            Kemaskini</a>

            <a href='ahliPadamProses.php?nokp=".$m['nokp']."'
            onClick=\"return confirm('Anda pasti anda ingin memadam data ini.')\" id='hapus'>
            Hapus</a>
            </div>
            </strong></td>
            </tr>";
    }
    ?>
    </table>
</body>
</html>
<?php include ('footer.php'); ?>
