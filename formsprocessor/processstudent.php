<?php
// echo "processing student data...";

// if($_SERVER['REQUEST_METHOD'] === 'POST') 
// echo "your method is POST";
// }
// else {
//  echo "your method is GET";
// 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "studentdb";

// $conn = new mysqli(); 
$conn = new mysqli($servername, $username, $password, $dbname);

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST["firstname"];
    $lname = $_POST["lastname"];
    $email = $_POST["emails"];
    $role = $_POST["roles"];

// echo $fname;

}
// query is a variable and students is the table name 
// $query = "UPDATE students SET firstname='$fname', "
$query="INSERT INTO students (firstname, lastname, email, role) VALUES ('$fname', '$lname', '$email', '$role')";
if ($conn->query($query) === TRUE) {
    echo "new student added";
    
} else {
    echo "error";
}
;





?>