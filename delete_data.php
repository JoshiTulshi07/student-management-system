<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "internship";

$con = mysqli_connect($host, $username, $password, $dbname);

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $que = "DELETE s, d
              FROM students AS s
              LEFT JOIN students_detail AS d ON s.gr_no = d.gr_no
              WHERE s.id = '$id'";
   
    $res = mysqli_query($con, $que);

    if($res)
    {
        echo "<script>alert('Delete Data Successfully'); window.location='index.php';</script>";
    }
    else
    {
        echo "Error Deleting Record";
    }
}

?>