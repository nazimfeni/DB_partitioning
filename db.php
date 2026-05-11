<?php
$host = 'localhost';
$user = 'root';
$pass = 'root';
$db   = 'crud_demo';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}
