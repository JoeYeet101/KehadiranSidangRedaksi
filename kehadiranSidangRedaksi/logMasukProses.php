<?php
# memulakan fungsi session
session_start();
# memanggil fail connection.php
include ('connection.php');

# menyemak kewujudan data post yang dihantar dari login-borang.php
if(empty($_POST['nokp']) and empty($_POST['kataLaluan']))
{
    # data yang dihantar dari laman login-borang.php kosong
    header ("Location: logMasukBorang.php?error=Sila lengkapkan maklumat di bawah.");
    exit();
}

elseif(isset($_POST["nokp"]) and isset($_POST["kataLaluan"]))
{

    # Mengambil data yang di POST dari fail Borang
    $nokp = $_POST['nokp'];
    $kataLaluan = $_POST['kataLaluan'];

        if (empty($nokp)){
            header ("Location: logMasukBorang.php?error=Nombor Kad Pengenalan diperlukan");
            exit();
        }
        elseif (empty($kataLaluan)){
            header ("Location: logMasukBorang.php?error=Kata laluan diperlukan");
            exit();
        }
        else{

            # Arahan SQL (query) untuk membandingkan data yang dimasukkan
            # wujud di pangkalan data atau tidak
            $query_login = "select * from ahli
            where
            nokp = '$nokp'
            and kataLaluan = '$kataLaluan' LIMIT 1";

            # melaksakan arahan membandingkan data
            $laksana_query = mysqli_query($condb,$query_login);

            # jika terdapat 1 data yang sepadan, login berjaya
            if(mysqli_num_rows($laksana_query)==1)
            {
                # mengambil data yang ditemui
                $m = mysqli_fetch_array($laksana_query);
                
                # mengumpukkan kepada pembolehubah session
                $_SESSION['nokp'] = $m['nokp'];
                $_SESSION['tahap'] = $m['tahap'];
                $_SESSION['nama'] = $m['nama'];
                
                # membuka laman index.php
                echo"<script>alert('Anda berjaya log masuk! :D');
                 window.location.href='index.php';
                </script>";                
            }
            else
            {
                # login gagal. kembali ke laman login-borang.php
                header ("Location: logMasukBorang.php?error=Nombor Kad Pengenalan atau kata laluan yang salah.");
                exit();
            }
        }
} 
else{ 
    exit();
}
?>
