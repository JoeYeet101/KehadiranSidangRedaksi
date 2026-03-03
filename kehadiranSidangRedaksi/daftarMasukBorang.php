<?php
# memulakan fungsi SESSION 
session_start();

# Memanggil fail header.php & fail connection.php
include('header.php');
include('connection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Pendaftaran Ahli Baru </title>
    <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
    <link rel="stylesheet" type="text/css" href="borang.css?v=<?php echo time(); ?>">

</head>
<body> 
    <form action="daftarMasukProses.php" method="POST">
        <h2> DAFTAR MASUK </h2><br>

        <!-- Memaparkan mesej error--->
        <?php if (isset($_GET["error"])){ ?>
            <p class="error"><?php echo $_GET["error"] ?></p>
        <?php } ?>

        <label> Nama Penuh </label>
        <input type="text" name="nama" placeholder="Nama Penuh"> <br>

        <label> No. Kad Pengenalan </label>
        <input type="number" name="nokp" placeholder="Nombor Kad Pengenalan"> <br>
        
        <label> Tingkatan </label> <select name='idKelas'><br>
        <option selected disabled value>Sila Pilih Kelas</option>
        <?php
        # Proses memaparkan senarai kelas dalam bentuk drop down list
        $arahan_sql_pilih = "select * from kelas";
        $laksana_arahan_pilih = mysqli_query($condb,$arahan_sql_pilih);
        while($m=mysqli_fetch_array($laksana_arahan_pilih))
        {
        echo "<option value='".$m['idKelas']."'>
        ".$m['tingkatan']." ".$m['namaKelas']." 
        </option>";
        }
        ?>
        </select> <br> <br>
        
        <label> Kata Laluan </label>
        <input type="password" name="kataLaluan" placeholder="Kata Laluan">  
        <input type="password" name="re_kataLaluan" placeholder="Masukkan Semula Kata Laluan"> <br>

        <button type="submit"> DAFTAR </button>

        <a href="logMasukBorang.php" class="ca"> Sudah daftar? </a>
    </form> 
</body>
</html>

<?php include ('footer.php');?>

