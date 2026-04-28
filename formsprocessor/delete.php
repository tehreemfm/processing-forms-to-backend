<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "studentdb";

// $conn = new mysqli(); 
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("connection failed" . $conn->connect_error);
}
$query = "DELETE FROM students WHERE ID=" .$_GET['id'];
if ($conn->query($query) === TRUE) {
    echo "RECORD DELETED SUCCESSFULLY";
    header("location:grid.php");
} else {
    echo "error deleting record: " . $conn->error;
}
$conn->closed();
?>