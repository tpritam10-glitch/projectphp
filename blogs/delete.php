<?php
//$id = $_GET['id'];
//$sql = "DELETE FROM blog WHERE id = $id";
// $result = $conn->query($sql);
//if($result === TRUE){
 //  header('Location: s.php');
 //  exit
 // } else {
 //  echo "some error"; ;

include '../db.php';
if(isset($_GET['delete'])){
    $deleteId = $_GET['delete'];
    $conn->query("DELETE FROM blog WHERE id = $deleteId");
    header('Location: s.php');
 }
 ?>