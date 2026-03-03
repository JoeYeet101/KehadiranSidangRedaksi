<?php
# memulakan fungsi SESSION
session_start();
# Memanggil fail Connection.php
include ('connection.php');

# menyemak kewujudan data post
if(isset($_POST))
{

    # Mengambil data yang dihantar dari fail signup-borang.php
    $nama = $_POST['nama'];
    $nokp = $_POST['nokp'];
    $idKelas = $_POST['idKelas'];
    $kataLaluan = $_POST['kataLaluan'];
    $re_kataLaluan = $_POST['re_kataLaluan'];
    
    #Memaparkan mesej error pada url jika tiada 
    if (empty($nama)){
        header ("Location: daftarMasukBorang.php?error=Nama penuh diperlukan");
        exit();
    }
    elseif (empty($nokp)){
        header ("Location: daftarMasukBorang.php?error=Nombor Kad Pengenalan diperlukan");
        exit();
    }
    # data validation : had atas had bawah
    # nokp yang dimasukkan hendaklah 12 digit dan tidak mempunyai huruf atau simbol
    elseif(strlen($nokp) != 12 or !is_numeric($nokp))
    {
        header ("Location: daftarMasukBorang.php?error=No. Kad Pengenalan yang dimasukkan hendaklah 12 digit dan tidak mempunyai huruf atau simbol.");
        exit(); 
    }
    elseif (empty($idKelas)){
        header ("Location: daftarMasukBorang.php?error=Sila pilih kelas anda");
        exit();
    }
    elseif (empty($kataLaluan)){
        header ("Location: daftarMasukBorang.php?error=Kata laluan diperlukan");
    exit();
    }
    elseif (empty($re_kataLaluan)){
        header ("Location: daftarMasukBorang.php?error=Sila masukkan semula kata laluan");
        exit();
    }
    elseif ($kataLaluan != $re_kataLaluan){
        header ("Location: daftarMasukBorang.php?error=Pengesahan kata laluan tidak sama");
        exit();
    } 
    # menyemak adakah nokp yang dimasukkan telah wujud dalam pangkalan data
    $arahan_sql_semak = "select* from ahli where nokp='$nokp' limit 1";
    $laksana_arahan_semak = mysqli_query($condb,$arahan_sql_semak);
    if(mysqli_num_rows($laksana_arahan_semak)==1)
    {
        # jika nokp yang dimasukkan telah wujud. aturcara akan dihentikan.
        header ("Location: daftarMasukBorang.php?error=No. Kad Pengenalan yang dimasukkan telah digunakan");
        exit();
    } 

    # arahan SQL (query) untuk menyimpan data ahli baru
    $arahan_sql_simpan = "insert into ahli
    (nokp, nama, idKelas, kataLaluan, tahap)
    values
    ('$nokp', '$nama', '$idKelas', '$kataLaluan','BIASA') ";

    # Melaksanakan arahan SQL menyimpan data ahli baru
    $laksana_arahan_simpan = mysqli_query($condb,$arahan_sql_simpan);
    
    # menguji jika proses menyimpan data berjaya atau tidak
    if($laksana_arahan_simpan)
    {
        # jika data berjaya disimpan. papar popup dan buka fail ahli-login-borang
        echo"<script>alert('Anda berjaya mendaftar! Sila log masuk. :D');
         window.location.href='logMasukBorang.php';
        </script>";
        
    }
    else
    {
        # jika data tidak berjaya disimpan. papar popup dan buka fail signup-borang
        header ("Location: daftarMasukBorang.php?error=Ralat masa larian, tidak menyimpan data");
        exit();
    }
}
else{
    exit();
}
?>
