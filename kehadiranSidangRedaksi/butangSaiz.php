<style>
    input{
        background-color: #FAF9F6;
        padding: 10px 15px;
        color: #181716;
        border-radius: 5px;
        margin-right: 10px;
        border: none;
    } 

    button{
    font-weight: bold; 
    background-color: #FAF9F6;
    padding: 10px 15px;
    color: #EB5435;
    border-radius: 5px;
    margin-right: 10px;
    border: none;
    }

    button:hover{
        cursor: pointer;
        outline: 3px solid #5E5450;
    }
</style>

<!-- fungsi mengubah saiz tulisan bagi kepelbagaian pengguna-->
<script>

function ubahsaiz(gandaan) {
    //mendapatkan saiz semasa tulisan pada jadual
    var saiz = document.getElementById("saiz");
    var saiz_semasa = saiz.style.fontSize || 1;

    /* menyemak jika pengguna menekan butang, nilai yang akan dihantar
    butang reset - nilai 2 dihantar - kembali kepada saiz asal tulisan
    butang + - nilai 1 dihantar - besarkan saiz tulisan
    butang - - nilai -1 dihantar - kecilkan saiz tulisan
    */
    if(gandaan==2)
    {
    saiz.style.fontSize = "1em";
    }
    else
    {
    saiz.style.fontSize = ( parseFloat(saiz_semasa) + (gandaan * 0.2)) + "em";
    }
}
</script>

<!-- Kod untuk butang mengubah saiz tulisan -->
<strong style="font-family: 'Lucida Sans', 'Lucida Sans Regular', 
               'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana,
               sans-serif;"> 
    Ubah saiz tulisan :  
</strong>
<button name='reSize1' onclick="ubahsaiz(2)"> RESET </button>
<button name='reSize' onclick="ubahsaiz(1)"> + </button>
<button name='reSize2' onclick="ubahsaiz(-1)"> - </button>
 
<button onclick="window.print()">CETAK</button>
