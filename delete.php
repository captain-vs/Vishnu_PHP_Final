<?php 
session_start(); 
include 'db.php'; 

if (isset($_GET['id'])) { 
    $id = $_GET['id']; 
    $sql = $conn->prepare("delete from menu where id=?"); 
    $sql->bind_param("i", $id); 
    if($sql->execute()){
        header("Location: dashboard.php");
    } 
} 


 
?> 