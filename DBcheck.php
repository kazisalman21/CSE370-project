<?php
$servername="Localhost";
$username="root";
$password="";
$dbname="lab_checker";

$conn= new mysqli($servername,$username,$password);

if ($conn -> connect_error)
{
    die("Connection failed: " . $conn -> connect_error);
}
else
{
// echo "Connection Successfull";
mysqli_select_db($conn, $dbname);
}

?>
