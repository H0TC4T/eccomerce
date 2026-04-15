<?php
$host = 'cpanel.synergy-college.org';
$db = 'synergy1_yuanhan_ecommerce';
$user = 'synergy1_yuanhan';
$pass = 'ahboystomen999';

$conn = new mysqli($host, $user, $pass, $db,3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
