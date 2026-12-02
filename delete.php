<?php
session_start();
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $sql = $conn->prepare("delete from menu where id = ?");

    $sql-> bind_param('i',$id);
    if($sql->execute()){
        header("location:dashboard.php");
    }
}
?>