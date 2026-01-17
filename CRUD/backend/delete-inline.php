<?php 
    require "db_con.php";
    if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM `crud1` WHERE `S_ID` = $id";
    $sql = mysqli_query($con , $query) or die("Data not added error : " . mysqli_connect_error());
     mysqli_close($con);
     header("location:../index.php");
    }
?>