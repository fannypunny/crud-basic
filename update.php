<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require "function.php";

$id = $_GET["id"];

if(isset($_POST["update"])){
    $nama = $_POST["nama"];
    $status = $_POST["status"];
    $hasil = update($id, $nama, $status);
    if($hasil >= 0){
        header("Location:beranda.php");
        exit;
    }
}

$tampil = tampilUpdate($id);
$baris = mysqli_fetch_assoc($tampil);
?>

<!DOCTYPE html>
<html>
<body>
    <form action="" method="post">
        <label>nama</label>
        <input type="text" name="nama" value="<?php echo $baris['nama']; ?>">
        <br>
        <label>status</label>
        <select name="status">
            <option value="mama" <?php echo ($baris['status'] == 'mama') ? 'selected' : ''; ?>>mama</option>
            <option value="papa" <?php echo ($baris['status'] == 'papa') ? 'selected' : ''; ?>>papa</option>
            <option value="anak" <?php echo ($baris['status'] == 'anak') ? 'selected' : ''; ?>>anak</option>
        </select>
        <br>
        <button name="update">update</button>
    </form>
</body>
</html>