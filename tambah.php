<?php
require "function.php";
if(isset($_POST["tambah"])){
    if(tambah($_POST["nama"], $_POST["status"]) > 0){
        header("Location:beranda.php");
    }
}
?>
<form action="" method="post">
    <label>nama</label><input type="text" name="nama"><br>
    <label>status</label>
    <select name="status">
        <option value="mama">mama</option>
        <option value="papa">papa</option>
        <option value="anak">anak</option>
    </select><br>
    <button name="tambah">tambah</button>
</form>