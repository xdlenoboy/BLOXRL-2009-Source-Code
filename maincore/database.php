<?php
require_once("peachepe.php");
error_reporting(0);
$host = 'hosthere';
$dbname = 'dbnamehere';
$username = 'userhere';
$password = 'passwordhere';

$loggedin = 'no';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $con = $db; //coneccion p insano
    $conn = $db;
} catch (PDOException $e) {
    echo "db connection failed: " . $e->getMessage();
}
?>
