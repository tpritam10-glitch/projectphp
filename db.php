<?php 
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'onepiece';


try{
$conn = new mysqli($servername,$username,$password,$dbname);
    // header('location:./dashboard.php');
// echo 'sql is connected successful';

}catch(Exception $e)
{
 echo 'Error 404 ';
}



?>