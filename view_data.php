<?php
$con = mysqli_connect("localhost", "root", "", "internship");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $que = "SELECT s.*, d.* FROM students AS s 
            LEFT JOIN students_detail AS d ON s.gr_no = d.gr_no 
            WHERE s.id = '$id'";
    
    $res = mysqli_query($con, $que);
    $row = mysqli_fetch_assoc($res);

    if (!$row) {
        die("Student record not found!");
    }
} 
else 
{
    die("No student selected. Please click a student from the index page.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Profile: <?php echo $row['firstname'] ?? 'Student'; ?></title>
    <style>
        body {
           font-family: sans-serif; 
           background-color: #f4f7f6; 
           display: flex; 
           justify-content: center; 
           padding: 20px;
         }
        .card { 
            background: white; 
            width: 400px; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
         }
        h2 { 
            text-align: center; 
            color: #2c3e50; 
            border-bottom: 2px solid #eee; 
            padding-bottom: 10px; 
         }
        .data-row { 
            display: flex; 
            justify-content: space-between; 
            padding: 8px 0; 
            border-bottom: 1px solid #f1f1f1; 
         }
        .label { color: #7f8c8d; font-weight: bold; }
        .value { color: #2c3e50; }
        .btn-back { 
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            text-decoration: none; 
            color: white; 
            background: #3498db; 
            padding: 10px; 
            border-radius: 5px; 
         }
        .btn-update{ 
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            text-decoration: none; 
            color: white; 
            background: #008000; 
            padding: 10px; 
            border-radius: 5px; 
         }
         .btn-delete{ 
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            text-decoration: none; 
            color: white; 
            background: #ff0000; 
            padding: 10px; 
            border-radius: 5px; 
         }


    </style>
</head>
<body>

<div class="card">
    <h2>Student Profile</h2>
    
    <div class="data-row"><span class="label">GR No:</span> <span class="value"><?php echo $row['gr_no']; ?></span></div>

    <div class="data-row"><span class="label">Name:</span> <span class="value"><?php echo $row['firstname'] . " " . $row['middelname'] . " " . $row['lastname']; ?></span></div>

    <div class="data-row"><span class="label">Email:</span> <span class="value"><?php echo $row['email'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Phone:</span> <span class="value"><?php echo $row['phone'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Parent Phone:</span> <span class="value"><?php echo $row['parentphone'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Gender:</span> <span class="value"><?php echo $row['gender'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Birthdate:</span> <span class="value"><?php echo $row['birthday'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Address:</span> <span class="value"><?php echo $row['address'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Pin Code:</span> <span class="value"><?php echo $row['pin'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">State:</span> <span class="value"><?php echo $row['state'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Country:</span> <span class="value"><?php echo $row['country'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Hobby:</span> <span class="value"><?php echo $row['hobby'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Qualification:</span> <span class="value"><?php echo $row['qualification'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Course:</span> <span class="value"><?php echo $row['course'] ?? '-'; ?></span></div>

    <div class="data-row"><span class="label">Marks:</span> <span class="value"><?php echo $row['mark'] ?? '0'; ?></span></div>

    <?php echo "<a href='update_data.php?id=" . $row['id'] . "' class='btn-update'>Update</a>"?>
    
    <?php echo "<a href='delete_data.php?id=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>"?>

    <a href="index.php" class="btn-back">Back to List</a>
</div>

</body>
</html>


