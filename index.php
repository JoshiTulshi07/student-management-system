<!DOCTYPE html>
<html>
<head>
	<title>Student Detail</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
	<nav>
      <div class="logo"><img src="img/logo.png"></div>
       <h2>"Shree Patel Vidhya Mandir BCA College"</h2>
        <ul class="nav-list">
          <li><a href="add_student.php">+Add Student</a></li>
        </ul>
    </nav>
	<div class="header-container">
   
    <h2>Student Records</h2>
 </div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Gr No</th>
                <th>First Name</th>
                <th>Middle Name</th>
                <th>Last Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "internship";

$con = mysqli_connect($host, $username, $password, $dbname);

$que = "SELECT * FROM students";
$res = mysqli_query($con, $que);

        while($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['gr_no'] . "</td>";
                echo "<td>" . $row['firstname'] . "</td>";
                echo "<td>" . $row['middelname'] . "</td>";
                echo "<td>" . $row['lastname'] . "</td>";
            
                echo "<td><a href='view_data.php?id=" . $row['id'] . "' class='btn-show'>Detail</a></td>";
                
                echo "</tr>";
        }
        ?>
        </tbody>
    </table>
</div>

 </body>
</html>