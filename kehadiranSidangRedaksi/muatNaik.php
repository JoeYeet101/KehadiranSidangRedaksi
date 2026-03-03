<?php
# memulakan fungsi session
session_start();

# memanggil fail header, kawalanAdmin
include('header.php');
include('kawalanAdmin.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Kod "?v=<php echo time(); ?>" ialah utk hard reset bagi memuatkan css --->
    <link rel="stylesheet" type="text/css" href="muatNaik.css?v=<?php echo time(); ?>" />
    <title> Muat Naik </title>
</head>
<body>
    <main>
        <br>
        <!-- Tajuk laman -->
        <h1 style='font-size:35px; 
                font-family: "Times New Roman", Times, serif;'
                align='center'> 
            Muat Naik Data ahli (*.txt) 
        </h1>

        <!-- Borang untuk memuat naik fail -->
        <form action='' method='POST' enctype='multipart/form-data'>

            <p><b> 
                Sila pilih fail txt yang anda ingin memuat naik:
            </b></p> <br>
            <input type='file' name='dataAhli'>
            <button type='submit' name='btn-upload'> MUAT NAIK </button><br>   

        </form>

        <!-- Bahagian Memproses Data yang dimuat naik -->
        <?PHP
        # data validation : menyemak kewujudan data dari borang
        if (isset($_POST['btn-upload']))
        {
            # memanggil fail connection
            include ('connection.php');

            # mengambil nama sementara fail
            $namafailsementara=$_FILES["dataAhli"]["name"];

            # mengambil nama fail
            $namafail=$_FILES['dataAhli']['name'];

            # mengambil jenis fail
            $jenisfail=pathinfo($namafail,PATHINFO_EXTENSION);

            # menguji jenis fail dan sail fail
            if($_FILES["dataAhli"]["size"]>0 AND $jenisfail=="txt")
            {
                # membuka fail yang diambil
                $fail_dataAhli=fopen($namafailsementara,"r");
                
                # mendapatkan data dari fail baris demi baris
                while (!feof($fail_dataAhli))
                {
                    # mengambil data sebaris sahaja bg setiap pusingan
                    $ambilbarisdata = fgets($fail_dataAhli);

                    # memecahkan baris data mengikut tanda pipe
                    $pecahkanbaris = explode("|",$ambilbarisdata);

                    # selepas pecahan tadi akan diumpukan kepada 5
                    list($nokp,$nama,$idKelas,$kataLaluan,$tahap) = $pecahkanbaris;

                    # arahan SQL untuk menyimpan data
                    $arahan_sql_simpan="insert into ahli
                    (nokp,nama,idKelas,kataLaluan,tahap) values
                    ('$nokp','$nama','$idKelas','$kataLaluan','$tahap')";
                    
                    # memasukkan data kedalam jadual ahli
                    $laksana_arahan_simpan=mysqli_query($condb, $arahan_sql_simpan);
                    echo"<script>alert('Import fail data berjaya! :D');
                    window.location.href='senaraiAhli.php';
                    </script>";
                }   
            # menutup fail txt yang dibuka
            fclose($fail_dataAhli);
            }
            else
            {
                # jika fail yang dimuat naik kosong atau tersalah format.
                echo "<script>alert('Hanya fail berformat txt sahaja dibenarkan.');</script>";
            }
        }
    ?>
    </main>
</body>
</html>

<?php include ('footer.php'); ?>
