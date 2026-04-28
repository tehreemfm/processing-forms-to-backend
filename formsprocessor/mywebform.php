<!DOCTYPE html>
<html>
<head>
<title>Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <!-- 5 operations
create save update delete view/select
static vs dynamic website
obile device=move from one place to another like laptop
static website dont have backend

create= like creating database
insert= saves data inside a db

view= to view the database entries
SELECT * FROM `students` WHERE 1
*= field name
where []= specific record like 'ali'

select * from table where id

fetch asoc= jo jahan pe data para hai usko khud ba khud khench le

delete * from table = WRONGG X -->



<div id="reg" class="active view">

<h2>Register</h2>
<form action="processstudent.php" method="post">
    <!-- sends the data to that file in action  -->
<input id="fname" placeholder="First name" name="firstname">
<input id="lname" placeholder="Last name" name="lastname">
<input id="email" placeholder="Email" name="emails">
<select id="role" name="roles">

<option value="">Select role</option>
<option>Student</option>
<option>Teacher</option>
<option>Other</option>

</select>

<button onclick="add()">Submit</button>
</form>

</div>


</body>
</html>