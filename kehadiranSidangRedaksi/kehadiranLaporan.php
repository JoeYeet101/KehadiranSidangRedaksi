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
         <link rel="stylesheet" type="text/css" href="laporan.css?v=<?php echo time(); ?>" />
    <title> Laporan Kehadiran </title>
</head>
<body>
    <br>
    <h1 style='font-size:45px;' align='center'> Laporan Kehadiran Aktiviti </h1>
    <h3 style='font-size:25px;' align='center'>
    
    <div class="carianAktiviti">
    <!-- Borang carian Aktiviti -->
    <form action='' method='GET'>
        <label> Aktiviti <label>  
            <select name='idAktiviti'>
        <option selected disabled value> Sila Pilih Aktiviti </option>

        <?php
        # Proses memaparkan senarai aktiviti dalam bentuk drop down list
        $arahan_sql_pilih = "select* from aktiviti";
        $laksana_arahan_pilih = mysqli_query($condb,$arahan_sql_pilih);
        while($n=mysqli_fetch_array($laksana_arahan_pilih))
        {
            echo "<option value='".$n['idAktiviti']."'>
                ".$n['idAktiviti']." | ".$n['namaAktiviti']."
                </option>";
        }
        ?>
        </select>
        <button type='submit'> CARI </button>
    </form><br><br><hr><br>
    </h3>
    </div>

    <?php
    # syarat tambahan yang akan dimasukkan dalam arahan(query) senarai aktiviti
    $tambahan="";
    if(!empty($_GET['idAktiviti']))
    {

        # Mengambil nilai data GET di URL
        $idAktiviti = $_GET['idAktiviti'];

        # proses mendapatkan maklumat aktiviti
        $sql_aktiviti = "select* from aktiviti where idAktiviti = '$idAktiviti'";
        $laksana_aktiviti = mysqli_query($condb,$sql_aktiviti);
        $ma=mysqli_fetch_array($laksana_aktiviti);

        # Mendapatkan Analisis Kehadiran (bil hadir & bil ahli)
        $arahanSQL=" SELECT
        ( SELECT COUNT(*) FROM kehadiran
        where idAktiviti = '".$ma['idAktiviti']."' ) AS bil_hadir,
        ( SELECT COUNT(*) FROM ahli ) AS bil_ahli ";
        $laksanaSQL = mysqli_query($condb, $arahanSQL);
        $da = mysqli_fetch_array($laksanaSQL);
    ?>

    <!-- Header bagi jadual untuk memaparkan senarai aktiviti -->
    <div class="aktiviti"> 
        <h3 style="font-size:30px;">
        <?= $ma['namaAktiviti'] ?><br>
        <?= $ma['tarikhAktiviti'] ?> | <?= $ma['masaMula'] ?><br>
        </h3> <br>
        Kehadiran : <?= $da['bil_hadir']." / ".$da['bil_ahli'] ?> <br>
        Peratus : <?php echo number_format(($da['bil_hadir']/$da['bil_ahli']*100),2); ?> % 
    </div>
    <br> 

    <div class='settings'>
        <form action='' method='POST'>
            <input type='text' name='nama' placeholder='Carian Nama Ahli'>
            <button type='submit'> CARI </button>
        </form> 
        <hr style='height:7px; border:#181716;'>
        <?php include('butangSaiz.php'); ?> 
        <a href='muatNaik.php' style='float:right;' id='muatNaik'> MUAT NAIK AHLI </a> 
    </div>

    <table align='center' width='90%' id='saiz'> 
        <tr bgcolor='#181716'>
            <th>Bil.</th>
            <th>Nama</th>
            <th>Nombor Kad Pengenalan</th>
            <th>Kelas</th>
            <th>Kehadiran</th>
        </tr>

    <?PHP

    # syarat tambahan yang akan dimasukkan dalam arahan(query) senarai ahli
    $tambahan="";
    if(!empty($_POST['nama']))
    {
        $tambahan= " where ahli.nama like '%".$_POST['nama']."%'";
    }

    # arahan query untuk mencari senarai Aktiviti
    $arahan_papar="
    SELECT *, ahli.nokp
    FROM ahli
    LEFT JOIN kelas
    ON ahli.idKelas = kelas.idKelas
    LEFT JOIN kehadiran
    ON ahli.nokp = kehadiran.nokp
    and idAktiviti like '%$idAktiviti%'
    $tambahan
    ORDER BY ahli.nama ";

    # laksanakan arahan mencari data aktiviti
    $laksana = mysqli_query($condb,$arahan_papar);
    $hadir=$takhadir=$bil=0;
    # Mengambil data yang ditemui
        while($m = mysqli_fetch_array($laksana))
        {

            # memaparkan senarai nama dalam jadual
            echo"<tr>
            <td>".++$bil."</td>
            <td>".$m['nama']."</td>
            <td>".$m['nokp']."</td>
            <td>".$m['tingkatan']." ".$m['namaKelas']." </td>
            <td align='center'>";

            if(strlen($m['idAktiviti'])>=1) {
                echo "&#9989;";
            } else {
                echo "&#10060;"; 
            }

        echo"</td>

        </tr>";
        }
    echo"</table>";
    }
    ?>
</body>
</html>

<?php include ('footer.php'); ?>
