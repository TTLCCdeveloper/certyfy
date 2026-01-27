<?php 
$host = 'localhost';
$user = 'root';
$pw = '';
$dbname = 'certificates';

$conn = new mysqli($host, $user, $pw, $dbname);
if(!$conn){
    die("Database connection failed. Error: ".$conn->error);
}
