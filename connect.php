<?php
$conn = mysqli_connect("localhost","root","","mama_bebe");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>