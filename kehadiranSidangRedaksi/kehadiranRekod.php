<?php
# memulakan fungsi session
session_start();

# memanggil fail luaran dan istihar pemboleh ubah.
include('header.php');
include('kawalanAdmin.php');
include('connection.php');
$masa=date("H:i:s"); 
$status=""; # digunakan untuk memaparkan status kehadiran
$warna=""; # digunakan untuk warna latar belakang status

# menyemak kewujudan data POST
if(!empty($_POST['nokp'])){

    # menyemak adakah nokp yang dimasukkan telah wujud dalam pangkalan data
    $arahan_sql_semak = "select* from ahli where nokp = '".$_POST['nokp']."' ";
    $laksana_arahan_semak = mysqli_query($condb,$arahan_sql_semak);
    if(mysqli_num_rows($laksana_arahan_semak)!=1)
    {
        # jika nokp yang dimasukkan telah wujud.
        $status ="Nombor Kad Pengenalan yang dimasukan tiada dalam sistem.";
        $warna="#5E5450";
    } else {
        # Proses Menyemak nokp yang dimasukan telah merekodkan kehadiran atau tidak
        $arahan_semak = "select* from kehadiran where nokp='".$_POST['nokp']."'
        and idAktiviti ='".$_GET['idAktiviti']."' limit 1";

        $laksana_arahan = mysqli_query($condb,$arahan_semak);
        if(mysqli_num_rows($laksana_arahan)==1)
        {
            $status ="Anda telah mengesahkan kehadiran sebelum ini.";
            $warna="#5E5450";

        } else {

            # Proses Menyimpan data kehadiran
            $simpandata=mysqli_query($condb,"insert into kehadiran
            (nokp,idAktiviti,masaHadir) values
            ('".$_POST['nokp']."','".$_GET['idAktiviti']."','$masa') ");
            

            # menyemak adakah proses menyimpan data berjaya
            if($simpandata)
            {
            $status ="Kehadiran Telah Disahkan";
            $warna="green";
            }
            else
            {
            $status="Kehadiran Gagal direkodkan";
            $warna="#5E5450";
            }
        }
    }
}
# Menyemak kewujudan data GET['idAktiviti']
if(!empty($_GET['idAktiviti']))
{
# Proses mendapatkan data aktiviti
$sql_aktiviti = "select* from aktiviti where idAktiviti = '".$_GET['idAktiviti']."'";
$laksana_aktiviti = mysqli_query($condb,$sql_aktiviti);
$ma=mysqli_fetch_array($laksana_aktiviti);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
        <link rel="stylesheet" type="text/css" href="rekod.css?v=<?php echo time(); ?>" />
    <title> Rekod Kehadiran </title>
</head> 
<body>
    <br>
    <h1 style='font-size:45px;' align='center'> Laman Rekod Kehadiran Kaunter Urusetia </h1>
    <h3 style='font-size:25px;' align='center'>
    <!-- Borang carian Aktiviti -->
    <form action='' method='GET'>
        <label> Aktiviti </label> 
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
    </form> <br><hr><br>
    
    <div class='aktiviti'>
    <?php if(!empty($_GET['idAktiviti'])) { ?>
    <!-- Header bagi jadual untuk memaparkan senarai aktiviti -->
        <?= $ma['namaAktiviti'] ?><br>
        <?= $ma['tarikhAktiviti'] ?> | <?= $ma['masaMula'] ?><br><br>
    </div>

    <form align='center' action='' method='POST'>
        <label style="font-size:20px;"> Imbas Nombor Kad Pengenalan </label><br>
        <input type='text' name='nokp' autofocus autocomplete="off" requi#5E5450 onblur="this.focus()" > 
    
        <button type='submit'> REKOD KEHADIRAN </button>
    </form>
    </h3>

    <!-- TABLE -->

    <table width='60%' align='center'>
        <caption style="background-color :<?= $warna ?>"><h3><?= $status; ?></h3></caption>
        <tr>
            <th>Bil.</th>
            <th>Nama</th>
            <th>Nombor Kad Pengenalan</th>
            <th>Kelas</th>
            <th>Masa Hadir</th>
        </tr>
        <?php
        $bil=0;

        # Proses untuk memaparkan data kehadiran dalam bentuk jadual
        $arahan_sql_kehadiran = "select* from ahli,aktiviti, kehadiran, kelas
        where
            ahli.nokp = kehadiran.nokp
        and ahli.idKelas = kelas.idKelas
        and aktiviti.idAktiviti = kehadiran.idAktiviti
        and kehadiran.idAktiviti = '".$_GET['idAktiviti']."'
        order by kehadiran.masaHadir DESC";

        $laksana_kehadiran = mysqli_query($condb,$arahan_sql_kehadiran);
        
        while($m = mysqli_fetch_array($laksana_kehadiran))
        {
            echo " <tr>
                        <td>".++$bil."</td>
                        <td>".$m['nama']."</td>
                        <td>".$m['nokp']."</td>
                        <td>".$m['tingkatan']." ".$m['namaKelas']."</td>
                        <td>".$m['masaHadir']."</td>
                </tr>" ;
        }
    ?>
    </table> 
    <?php } ?>
    <br> <br> <br>
</body>
</html>

<?php include('footer.php'); ?>