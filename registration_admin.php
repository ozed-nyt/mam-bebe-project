<?php 
include "connect.php";

if(isset($_POST['add'])){
$admin_name = $_POST['admin_name'];
$shop_name = $_POST['shop_name'];
$admin_number = $_POST['admin_number'];
$admin_email = $_POST['admin_email'];
$check = $_POST['check_box'];

$sql ="INSERT INTO admin($admin_name,$shop_name,$admin_number,$admin_email,$check) VALUES
 ('admin_name' , 'shop_name' , 'admin_number' , 'admin_email' , 'check_box')";

 if(mysqli_query($conn , $sql)){
    header(location:"admin.php");
    echo "registed successfully";
 }else{
    header(location:"admin.php");
    echo "please check again your entered data";
 }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>