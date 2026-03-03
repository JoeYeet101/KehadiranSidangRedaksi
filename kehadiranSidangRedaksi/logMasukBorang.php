<?php
# Memulakan fungsi session
session_start();

# memanggil fail header.php
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Log Masuk Ahli </title>
    <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
    <link rel="stylesheet" type="text/css" href="borang.css?v=<?php echo time(); ?>">
</head>
<body> 
    <form action="logMasukProses.php" method="POST">
        <h2> LOG MASUK </h2><br>

        <!-- Memaparkan mesej error--->
        <?php if (isset($_GET["error"])){ ?>
            <p class="error"><?php echo $_GET["error"] ?></p>
        <?php } ?>

        <label> No. Kad Pengenalan </label>
        <input type="number" name="nokp" placeholder="Nombor Kad Pengenalan"> <br>
       
        <label> Kata Laluan </label>
        <input type="password" name="kataLaluan" placeholder="Kata Laluan"> <br>
       
        <button type="submit"> LOG MASUK </button>

        <a href="daftarMasukBorang.php" class="ca"> Belum daftar? </a>
    </form>

</body> 
</html>  

<?php include ('footer.php'); ?>