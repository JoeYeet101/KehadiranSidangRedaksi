<?php
# Menyemak nilai pembolehubah session['tahap']
if(!empty($_SESSION['tahap'])){
    if($_SESSION['tahap'] != "ADMIN")
    {
        # jika nilainya tidak sama dengan BIASA. aturcara akan dihentikan
        die("<script>alert('Sila log masuk.');
        window.location.href='logKeluar.php';</script>");
    }
}else{
        # jika nilai session empty.
        die("<script>alert('Sila log masuk.');
        window.location.href='logKeluar.php';</script>");
}
?>
