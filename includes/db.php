<?php
// includes/db.php
$host = 'localhost';
$dbname = 'cafe_management';
$username = 'root'; // default XAMPP username
$password = ''; // default XAMPP password

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Database Connection failed: " . mysqli_connect_error());
}
?>