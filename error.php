<?php 

echo "<h1>Error Handling in PHP</h1>";

// Notice Error
$subjek = "Full Stack Development" . "<br>";
$namaPensyarah = "Fareez";
echo "Subjek : " . $subjek; "<br>";
echo "Nama Pensyarah : " . $namaPensyarah . "<br>";

?>


<form method="POST" action="error.php">
    Nama: <input type="text" name="nama"> <br>
    Jabatan: <input type="text" name="jabatan"> <br>
    <button type="submit">HANTAR</button>
</form>


<?php
if (isset ($_POST)){
   // echo "<pre>";
    // var_dump($_POST);
    //echo "<pre>";

    //print_r($_POST);
}
echo "<br><br>";
echo "Welcome " . $_POST['nama']. "<br>";
echo "From " . $_POST['jabatan'];
?>