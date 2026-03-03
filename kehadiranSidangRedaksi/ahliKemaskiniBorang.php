<?php
# Memulakan fungsi session
session_start();

# Memanggil fail header dan fail kawalanAdmin.php
include('header.php');
include('kawalanAdmin.php');
include('connection.php');

# Menyemak kewujudan data GET. Jika data GET empty, buka fail senaraiAhli
if(empty($_GET)) {
    die("<script>window.location.href='senaraiAhli.php';</script>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
    <link rel="stylesheet" type="text/css" href="borang.css?v=<?php echo time(); ?>" />
    <title> Kemaskini </title>
</head>
<body>
    <form action='ahliKemaskiniProses.php?nokp_lama=<?= $_GET['nokp'] ?>' method='POST'>
        <h2> KEMASKINI AHLI </h2>

        <label> Nama </label>
        <input type='text' name='nama' value='<?= $_GET['nama'] ?>' required><br>

        <label> Nombor Kad Pengenalan </label>
        <input type='text' name='nokp' value='<?= $_GET['nokp'] ?>' required><br>

        <label> Kata Laluan </label>
        <input type='text' name='kataLaluan' value='<?= $_GET['kataLaluan'] ?>' required><br>

        <label> Tahap </label>
        <select name='tahap'>
        <option value='<?= $_GET['tahap'] ?>'> <?= $_GET['tahap'] ?> </option> <br><br>
        <?php
            # Proses memaparkan senarai tahap dalam bentuk drop down list
            $arahan_sql_tahap = "select tahap from ahli group by tahap order by tahap";
            $laksana_arahan_tahap = mysqli_query($condb,$arahan_sql_tahap);
            while($n=mysqli_fetch_array($laksana_arahan_tahap))
            {
                if($n['tahap'] != $_GET['tahap']){
                    echo "<option value='".$n['tahap']."'>
                        ".$n['tahap']."
                        </option>";
                }
            }
        ?>
        </select> <br>  

        <label> Tingkatan </label>
        <select name='idKelas'>
        <option value='<?= $_GET['idKelas'] ?>'>
        <?= $_GET['tingkatan']." ".$_GET['namaKelas'] ?>
        </option>
        <?php
            # Proses memaparkan senarai kelas dalam bentuk drop down list
            $arahan_sql_pilih = "select* from kelas";
            $laksana_arahan_pilih = mysqli_query($condb,$arahan_sql_pilih);
            while($m=mysqli_fetch_array($laksana_arahan_pilih))
            {
                if($m['idKelas'] != $_GET['idKelas']){
                    echo "<option value='".$m['idKelas']."'>
                        ".$m['tingkatan']." ".$m['namaKelas']."
                        </option>";
                }
            }
        ?>
        </select> <br> 

        <button type='submit'> KEMASKINI </button>
        <a href="senaraiAhli.php" class="ca"> Sudah Kemaskini? </a>

    </form>

</body>
</html>

<?php include ('footer.php'); ?>