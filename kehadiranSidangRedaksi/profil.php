<?php
# Memulakan fungsi session 
session_start();

# Memanggil fail header.php dan fail connection.php
include('header.php');
include('connection.php');

# Menyemak kewujudan nilai pembolehubah session['nokp']
if(empty($_SESSION['nokp'])){

    # jika nilai session nokp tidak wujud/kosong. aturcara akan dihentikan
    die("<script>alert('Sila log masuk.');
    window.location.href='logKeluar.php';</script>");
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
    <link rel="stylesheet" type="text/css" href="profil.css?v=<?php echo time(); ?>" />
    <title> Profil </title>
</head>
<body>
    <div class='rekod'>
        <br>
        <h1 style='font-size:45px;'> Rekod Kehadiran </h1>
        <p1 style="font-size:20px;
                   font-family: 'Lucida Sans', 'Lucida Sans Regular', 
                   'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, 
                   sans-serif;">
            Pengesahan Kendiri hanya boleh dilakukan pada tarikh aktiviti
            dilaksana sahaja &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        </p1>  

        <!-- Header bagi jadual untuk memaparkan senarai aktiviti -->
        <table width='100%' id='saiz' >
            <tr align='center' >
                <th>Nama Aktiviti</th>
                <th>Tarikh | Masa</th>
                <th>Kehadiran</th>
            </tr>
            <?php

            # arahan query untuk mencari senarai Aktiviti
            $arahan_papar="select* from aktiviti";

            # laksanakan arahan mencari data aktiviti
            $laksana = mysqli_query($condb,$arahan_papar);

            # Mengambil data yang ditemui
            while($m = mysqli_fetch_array($laksana)){
                # memaparkan senarai nama dalam jadual
                echo"<tr >
                <td>".$m['namaAktiviti']."</td>
                <td>".$m['tarikhAktiviti']." | ".$m['masaMula']." </td>
                <td align='center'>";

                # Arahan mendapatkan data kehadiran ahli bagi setiap aktiviti
                $arahan_sql_hadir = "select * from kehadiran where
                nokp ='".$_SESSION['nokp']."' and idAktiviti ='".$m['idAktiviti']."' ";

                # melaksanakan arahan sql mendapatkan data
                $laksana_hadir=mysqli_query($condb, $arahan_sql_hadir);

                if(mysqli_num_rows($laksana_hadir)==1) {
                    echo "&#9989;";
                } else {
                    echo "&#10060; <br>";

                    if(date("Y-m-d") == $m['tarikhAktiviti']){
                        # Pengesahan Kehadiran Kendiri
                        echo "<br><a href='profilSahkendiri.php?idAktiviti="
                        .$m['idAktiviti']."' id='pengesahan'>
                        PENGESAHAN KENDIRI</a><br>";
                    }
                }
                echo"</td></tr>";
            } 
            ?>
        </table> 
    </div>

    <div class='QR'>
        <h1 style='font-size:35px;' align='center'> 
            IMBAS CODE UNTUK SAH KEHADIRAN 
        </h1><br>
        <p style="font-size:18px;
                   font-family: 'Lucida Sans', 'Lucida Sans Regular', 
                   'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, 
                   sans-serif;">
            Nama : <?= $_SESSION['nama'] ?><br>
            Nombor Kad Pengenalan : <?= $_SESSION['nokp'] ?><br><br>

        </p>

        <?PHP
        # mengambil data untuk dijadikan QR code atau bar code
        $data = $_SESSION['nokp'];
        $saiz = "200x200";
        # set umpukkan data API untuk memaparkan QR kod
        $qr_api = "https://chart.googleapis.com/chart?chs=$saiz&cht=qr&chl=".$data;
        echo "<div align='center'><img width='50%' src='Sidang_Redaksi.png'></div>";
        ?>
        <br> <br>
    </div>
</body>
</html>

<?php include ('footer.php'); ?>