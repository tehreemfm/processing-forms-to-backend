<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">
  <title>Document</title>
</head>
<body>
<a href="mywebform.php" class="btn btn-primary">Add</a>


  <div class="container">
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4">
    <div class="col-md-2">First Name</div>
    <div class="col-md-2">Last Name</div>   
    <div class="col-md-2">Email</div>
    <div class="col-md-2">Role</div>
    <div class="col-md-2">Actions</div>
  </div>

  <?php
  $servername = "localhost";
  $username = "root"; 
  $password = "";
  $dbname = "studentdb";


  $connection = new mysqli($servername, $username, $password, $dbname);

  if ($connection->connect_error) {
      die("Connection failed: " . $connection->connect_error);
  }
  $que = "SELECT *FROM students";
  $result = $connection->query($que);
  if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
          echo "<div class='row row-cols-1 row-cols-sm-2 row-cols-md-4'>";
          echo "<div class='col-md-2'>" . $row["firstname"] . "</div>";
          echo "<div class='col-md-2'>" . $row["lastname"] . "</div>";
          echo "<div class='col-md-2'>" . $row["email"] . "</div>";
          echo "<div class='col-md-2'>" . $row["role"] . "</div>";
        //   echo "<div class='col-md-2'><a href='editStudent.php?id=" . $row["id"] . "' class='btn btn-sm btn-outline-primary'>Edit</a> <button class='btn btn-sm btn-outline-danger'>Delete</button></div>";
        echo "<div class col-md-2> <a href='delete.php?id=" . $row['ID'] . "' class='btn btn-sm btn-outline-danger'>Delete</a></div>";
          echo "</div>";
      }
  } else {
      echo "0 results";
  }

  $connection->close();

  ?>
 
</div>
</body>
</html>